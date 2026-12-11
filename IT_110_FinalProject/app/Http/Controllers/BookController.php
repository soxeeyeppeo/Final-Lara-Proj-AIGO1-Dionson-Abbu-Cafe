<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BookController extends Controller
{
    /**
     * List books. Admin and Staff can both view.
     */
    public function index(): View
    {
        $books = Book::with(['category', 'authors'])
            ->orderBy('title')
            ->paginate(10);

        return view('books.index', compact('books'));
    }

    /**
     * Delete a book. Admin only: the route uses the role:admin middleware,
     * and this check blocks the request even if that middleware is removed.
     */
    public function destroy(Book $book): RedirectResponse
    {
        Gate::authorize('delete-records');

        if ($book->borrowings()->exists()) {
            return back()->with('error', "\"{$book->title}\" has borrowing history and cannot be deleted.");
        }

        $book->delete();

        return back()->with('status', "\"{$book->title}\" was deleted.");
    }
}
