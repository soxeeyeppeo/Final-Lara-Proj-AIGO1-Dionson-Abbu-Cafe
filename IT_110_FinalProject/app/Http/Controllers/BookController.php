<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookController extends Controller
{
    // Display books with search and pagination.
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $books = Book::with(['category', 'authors'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('isbn', 'like', "%{$search}%")
                      ->orWhere('publisher', 'like', "%{$search}%");
                });
            })
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return view('books.index', compact('books', 'search'));
    }

    // Show create form.
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $authors = Author::orderBy('name')->get();

        return view('books.create', compact('categories', 'authors'));
    }

    // Save new book.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:20', 'unique:books,isbn'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'year_published' => ['nullable', 'integer', 'min:1000', 'max:65535'],
            'total_copies' => ['required', 'integer', 'min:1'],
            'available_copies' => ['required', 'integer', 'min:0', 'lte:total_copies'],
            'author_ids' => ['nullable', 'array'],
            'author_ids.*' => ['exists:authors,id'],
        ]);

        $authorIds = $validated['author_ids'] ?? [];
        unset($validated['author_ids']);

        $book = Book::create($validated);
        $book->authors()->sync($authorIds);

        return redirect()->route('books.index')
            ->with('status', 'Book added successfully!');
    }

    // Display one book.
    public function show(Book $book): View
    {
        $book->load(['category', 'authors']);

        return view('books.show', compact('book'));
    }

    // Show edit form.
    public function edit(Book $book): View
    {
        $book->load('authors');

        $categories = Category::orderBy('name')->get();
        $authors = Author::orderBy('name')->get();

        return view('books.edit', compact('book', 'categories', 'authors'));
    }

    // Update existing book.
    public function update(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'isbn' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('books', 'isbn')->ignore($book->id),
            ],
            'category_id' => ['nullable', 'exists:categories,id'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'year_published' => ['nullable', 'integer', 'min:1000', 'max:65535'],
            'total_copies' => ['required', 'integer', 'min:1'],
            'available_copies' => ['required', 'integer', 'min:0', 'lte:total_copies'],
            'author_ids' => ['nullable', 'array'],
            'author_ids.*' => ['exists:authors,id'],
        ]);

        $authorIds = $validated['author_ids'] ?? [];
        unset($validated['author_ids']);

        $book->update($validated);
        $book->authors()->sync($authorIds);

        return redirect()->route('books.index')
            ->with('status', 'Book updated successfully!');
    }

    // Delete book. Admin only, and books with borrowing history are protected.
    public function destroy(Book $book): RedirectResponse
    {
        Gate::authorize('delete-records');

        if ($book->borrowings()->exists()) {
            return back()->with('error', "\"{$book->title}\" has borrowing history and cannot be deleted.");
        }

        $book->authors()->detach();
        $book->delete();

        return redirect()->route('books.index')
            ->with('status', "\"{$book->title}\" was deleted.");
    }
}