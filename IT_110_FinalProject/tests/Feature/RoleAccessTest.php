<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_registrations_are_staff(): void
    {
        $this->post('/register', [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertSame(
            User::ROLE_STAFF,
            User::where('email', 'new@example.com')->first()->role
        );
    }

    public function test_registration_cannot_set_admin_role(): void
    {
        $this->post('/register', [
            'name' => 'Sneaky',
            'email' => 'sneaky@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'admin',
        ]);

        $this->assertSame(
            User::ROLE_STAFF,
            User::where('email', 'sneaky@example.com')->first()->role
        );
    }

    public function test_staff_and_admin_can_view_books(): void
    {
        $book = Book::create(['title' => 'Visible Book']);
        $deleteAction = 'action="' . route('books.destroy', $book) . '"';

        // Staff can view the book but cannot see its delete form.
        $this->actingAs(User::factory()->create())
            ->get('/books')
            ->assertOk()
            ->assertSee('Visible Book')
            ->assertDontSee($deleteAction, false);

        // Admin can view the book and see its delete form.
        $this->actingAs(User::factory()->admin()->create())
            ->get('/books')
            ->assertOk()
            ->assertSee('Visible Book')
            ->assertSee($deleteAction, false);
    }

    public function test_staff_cannot_delete_a_book(): void
    {
        $book = Book::create(['title' => 'Keep Me']);

        $this->actingAs(User::factory()->create())
            ->delete("/books/{$book->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('books', ['id' => $book->id]);
    }

    public function test_admin_can_delete_a_book(): void
    {
        $book = Book::create(['title' => 'Remove Me']);

        $this->actingAs(User::factory()->admin()->create())
            ->delete("/books/{$book->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_admin_cannot_delete_a_book_with_borrowing_history(): void
    {
        $book = Book::create(['title' => 'Borrowed Book']);

        $member = Member::create([
            'member_no' => 'M-001',
            'name' => 'Reader',
            'joined_at' => now(),
        ]);

        Borrowing::create([
            'book_id' => $book->id,
            'member_id' => $member->id,
            'borrowed_at' => now(),
            'due_at' => now()->addWeek(),
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->from('/books')
            ->delete("/books/{$book->id}")
            ->assertRedirect('/books')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('books', ['id' => $book->id]);
    }

            public function test_guests_cannot_view_or_delete_books(): void
    {
        $book = Book::create(['title' => 'Private']);

        $this->get('/books')->assertRedirect('/login');
        $this->delete("/books/{$book->id}")->assertRedirect('/login');
    }
}