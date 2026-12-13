<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $today  = today()->toDateString();

        $borrowings = Borrowing::with(['book', 'member'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('member', function ($m) use ($search) {
                        $m->where('name', 'like', "%{$search}%")
                          ->orWhere('member_no', 'like', "%{$search}%");
                    })->orWhereHas('book', function ($b) use ($search) {
                        $b->where('title', 'like', "%{$search}%");
                    });
                });
            })
            ->when($status === 'borrowed', fn ($q) => $q->where('status', 'borrowed')->where('due_at', '>=', $today))
            ->when($status === 'overdue', fn ($q) => $q->where('status', 'borrowed')->where('due_at', '<', $today))
            ->when($status === 'returned', fn ($q) => $q->where('status', 'returned'))
            ->latest('borrowed_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        // Only books with copies left and active members appear in the dropdowns
        $books   = Book::where('available_copies', '>', 0)->orderBy('title')->get();
        $members = Member::where('status', 'active')->orderBy('name')->get();

        return view('borrowings.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id'     => 'required|exists:books,id',
            'member_id'   => 'required|exists:members,id',
            'borrowed_at' => 'required|date',
            'due_at'      => 'required|date|after_or_equal:borrowed_at',
        ]);

        DB::transaction(function () use ($validated) {
            $book = Book::lockForUpdate()->findOrFail($validated['book_id']);

            if ($book->available_copies < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'No copies of this book are available right now.',
                ]);
            }

            Borrowing::create($validated + [
                'issued_by' => auth()->id(),
                'status'    => 'borrowed',
            ]);

            $book->decrement('available_copies');
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Borrowing recorded successfully.');
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['book', 'member', 'issuer']);

        return view('borrowings.show', compact('borrowing'));
    }

    public function edit(Borrowing $borrowing)
    {
        $borrowing->load(['book', 'member']);

        return view('borrowings.edit', compact('borrowing'));
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        $borrowedOn = $borrowing->borrowed_at->toDateString();

        $validated = $request->validate([
            'due_at'      => "required|date|after_or_equal:{$borrowedOn}",
            'status'      => 'required|in:borrowed,returned',
            'returned_at' => "nullable|date|after_or_equal:{$borrowedOn}",
        ]);

        DB::transaction(function () use ($borrowing, $validated) {
            $wasReturned = $borrowing->status === 'returned';
            $nowReturned = $validated['status'] === 'returned';
            $book        = Book::lockForUpdate()->findOrFail($borrowing->book_id);

            if ($nowReturned) {
                $validated['returned_at'] = $validated['returned_at'] ?? today()->toDateString();
            } else {
                $validated['returned_at'] = null;
            }

            // Book comes back: add a copy to stock
            if (! $wasReturned && $nowReturned) {
                $book->increment('available_copies');
            }

            // Return undone: take a copy out of stock again
            if ($wasReturned && ! $nowReturned) {
                if ($book->available_copies < 1) {
                    throw ValidationException::withMessages([
                        'status' => 'Cannot undo the return because no copies are in stock.',
                    ]);
                }
                $book->decrement('available_copies');
            }

            $borrowing->update($validated);
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Borrowing updated successfully.');
    }

    public function destroy(Borrowing $borrowing)
    {
        // Only Admin can delete records
        abort_unless(strtolower((string) auth()->user()->role) === 'admin', 403, 'Only an Admin can delete records.');

        DB::transaction(function () use ($borrowing) {
            // If the book was never returned, give the copy back to stock
            if ($borrowing->status !== 'returned') {
                $borrowing->book->increment('available_copies');
            }

            $borrowing->delete();
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Borrowing deleted successfully.');
    }
}
