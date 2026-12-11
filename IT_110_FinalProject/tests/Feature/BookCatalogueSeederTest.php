<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Database\Seeders\BookCatalogueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookCatalogueSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_stocks_the_library_with_at_least_100_books(): void
    {
        $this->seed(BookCatalogueSeeder::class);

        $this->assertGreaterThanOrEqual(100, Book::count());
        $this->assertSame(count(BookCatalogueSeeder::CATEGORIES), Category::count());

        // Every book has a category, at least one author and copies on the shelf.
        $this->assertSame(0, Book::whereNull('category_id')->count());
        $this->assertSame(0, Book::doesntHave('authors')->count());
        $this->assertSame(0, Book::whereColumn('available_copies', '!=', 'total_copies')->count());

        $book = Book::with('authors', 'category')->where('title', 'The C Programming Language')->sole();
        $this->assertSame('Computer Science', $book->category->name);
        $this->assertEqualsCanonicalizing(['Brian W. Kernighan', 'Dennis M. Ritchie'], $book->authors->pluck('name')->all());
    }

    public function test_running_it_twice_does_not_create_duplicates(): void
    {
        $this->seed(BookCatalogueSeeder::class);
        $counts = [Book::count(), Author::count(), Category::count()];

        $this->seed(BookCatalogueSeeder::class);

        $this->assertSame($counts, [Book::count(), Author::count(), Category::count()]);
    }

    public function test_every_book_gets_a_unique_valid_isbn_13(): void
    {
        $this->seed(BookCatalogueSeeder::class);

        $isbns = Book::pluck('isbn');
        $this->assertSame(Book::count(), $isbns->filter()->unique()->count());

        foreach ($isbns as $isbn) {
            $this->assertMatchesRegularExpression('/^\d{13}$/', $isbn);

            $sum = 0;
            foreach (str_split($isbn) as $i => $digit) {
                $sum += (int) $digit * ($i % 2 === 0 ? 1 : 3);
            }
            $this->assertSame(0, $sum % 10, "Bad check digit in {$isbn}.");
        }
    }

    public function test_it_fills_missing_isbns_without_overwriting_existing_ones(): void
    {
        $this->seed(BookCatalogueSeeder::class);
        Book::where('title', 'Dune')->update(['isbn' => '9780000000002']);
        Book::where('title', 'Holes')->update(['isbn' => null]);

        $this->seed(BookCatalogueSeeder::class);

        $this->assertSame('9780000000002', Book::where('title', 'Dune')->value('isbn'));
        $this->assertNotNull(Book::where('title', 'Holes')->value('isbn'));
    }

    public function test_book_data_is_consistent(): void
    {
        $categories = array_keys(BookCatalogueSeeder::CATEGORIES);
        $titles = array_column(BookCatalogueSeeder::BOOKS, 0);

        $this->assertSame(count($titles), count(array_unique($titles)), 'Duplicate titles in the list.');

        foreach (BookCatalogueSeeder::BOOKS as [$title, $authors, $category, , $year]) {
            $this->assertContains($category, $categories, "Unknown category for {$title}.");
            $this->assertNotEmpty($authors, "{$title} has no author.");
            $this->assertLessThanOrEqual((int) date('Y'), $year, "{$title} has a future year.");
        }
    }
}
