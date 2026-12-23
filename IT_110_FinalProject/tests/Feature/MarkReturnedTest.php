<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarkReturnedTest extends TestCase
{
    use RefreshDatabase;

    private function loan(int $dueInDays): Borrowing
    {
        $book = Book::create(['title' => 'Book', 'total_copies' => 2, 'available_copies' => 1]);
        $member = Member::create(['member_no' => 'M1', 'name' => 'Reader', 'joined_at' => now()]);

        return Borrowing::create([
            'book_id' => $book->id, 'member_id' => $member->id, 'status' => 'borrowed',
            'borrowed_at' => now()->subDays(10)->toDateString(),
            'due_at' => now()->addDays($dueInDays)->toDateString(),
        ]);
    }

    public function test_on_time_book_is_returned_today_and_copy_goes_back_to_stock(): void
    {
        $loan = $this->loan(3);

        $this->actingAs(User::factory()->create())
            ->patch(route('borrowings.return', $loan))
            ->assertRedirect(route('borrowings.index'))
            ->assertSessionHas('success', 'Book marked as returned.');

        $loan->refresh();
        $this->assertSame('returned', $loan->status);
        $this->assertTrue($loan->returned_at->isToday());
        $this->assertSame(2, $loan->book->available_copies);
        $this->assertSame(0, $loan->fines()->count());
    }

    public function test_late_book_is_fined_when_returned(): void
    {
        $loan = $this->loan(-4);

        $this->actingAs(User::factory()->create())
            ->patch(route('borrowings.return', $loan))
            ->assertSessionHas('success', 'Book marked as returned. A fine of ₱'
                .number_format(4 * Fine::PER_DAY, 2).' was charged for the late return.');

        $this->assertEquals(4 * Fine::PER_DAY, $loan->fines()->sole()->amount);
    }

    public function test_returning_twice_does_not_add_a_second_copy(): void
    {
        $loan = $this->loan(3);
        $user = User::factory()->create();

        $this->actingAs($user)->patch(route('borrowings.return', $loan));
        $this->actingAs($user)->patch(route('borrowings.return', $loan))
            ->assertSessionHas('success', 'This book was already returned.');

        $this->assertSame(2, $loan->book->fresh()->available_copies);
    }

    public function test_button_shows_only_for_books_still_out(): void
    {
        $loan = $this->loan(3);
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('borrowings.index'))->assertSee('Mark returned');
        $this->get(route('borrowings.show', $loan))->assertSee('Mark as returned');

        $this->patch(route('borrowings.return', $loan));

        $this->get(route('borrowings.index'))->assertDontSee('Mark returned');
        $this->get(route('borrowings.show', $loan))->assertDontSee('Mark as returned');
    }
}
