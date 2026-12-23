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

        $borrowings = Borrowing::with(['book', 'member', 'fines'])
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
            // Unpaid fine: a late return not yet paid, or a book still out past its due date.
            ->when($status === 'unpaid_fine', fn ($q) => $q->where(function ($q) use ($today) {
                $q->whereHas('fines', fn ($f) => $f->whereNull('paid_at'))
                  ->orWhere(fn ($o) => $o->where('status', 'borrowed')->where('due_at', '<', $today));
            }))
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
        $borrowing->load(['book', 'member', 'issuer', 'fines']);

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

            // A late return creates (or updates) the fine; an on-time one removes it.
            $borrowing->syncFine();
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Borrowing updated successfully.');
    }

    // One-click return: returned today, a copy goes back to stock, and a late return is fined.
    public function markReturned(Borrowing $borrowing)
    {
        $returned = DB::transaction(function () use ($borrowing) {
            // Lock the row so a double click cannot return the same book twice.
            $loan = Borrowing::lockForUpdate()->findOrFail($borrowing->id);

            if ($loan->status === 'returned') {
                return false;
            }

            Book::lockForUpdate()->findOrFail($loan->book_id)->increment('available_copies');
            $loan->update(['status' => 'returned', 'returned_at' => today()->toDateString()]);
            $loan->syncFine();

            return true;
        });

        if (! $returned) {
            return redirect()->route('borrowings.index')
                ->with('success', 'This book was already returned.');
        }

        $fine = $borrowing->fines()->whereNull('paid_at')->value('amount');
        $message = 'Book marked as returned.'
            .($fine ? ' A fine of ₱'.number_format($fine, 2).' was charged for the late return.' : '');

        return redirect()->route('borrowings.index')->with('success', $message);
    }

    public function payFine(Borrowing $borrowing)
    {
        $paid = $borrowing->fines()->whereNull('paid_at')->update(['paid_at' => now()]);

        return redirect()->route('borrowings.index')
            ->with('success', $paid ? 'Fine marked as paid.' : 'This borrowing has no unpaid fine.');
    }

    public function destroy(Borrowing $borrowing)
    {
        // Only Admin can delete records
        abort_unless(auth()->user()->hasRole('admin'), 403, 'Only an Admin can delete records.');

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
