<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FineTest extends TestCase
{
    use RefreshDatabase;

    private function loanDueDaysAgo(int $days): Borrowing
    {
        $book = Book::create(['title' => 'Book', 'total_copies' => 1, 'available_copies' => 0]);
        $member = Member::create(['member_no' => 'M1', 'name' => 'Reader', 'joined_at' => now()]);

        return Borrowing::create([
            'book_id' => $book->id, 'member_id' => $member->id, 'status' => 'borrowed',
            'borrowed_at' => now()->subDays($days + 7)->toDateString(),
            'due_at' => now()->subDays($days)->toDateString(),
        ]);
    }

    private function markReturned(Borrowing $loan, string $returnedAt)
    {
        return $this->actingAs(User::factory()->create())->put(route('borrowings.update', $loan), [
            'due_at' => $loan->due_at->toDateString(),
            'status' => 'returned',
            'returned_at' => $returnedAt,
        ]);
    }

    public function test_late_return_creates_a_fine_for_each_day_late(): void
    {
        $loan = $this->loanDueDaysAgo(4);

        $this->markReturned($loan, now()->toDateString())->assertRedirect(route('borrowings.index'));

        $fine = $loan->fines()->sole();
        $this->assertEquals(4 * Fine::PER_DAY, $fine->amount);
        $this->assertNull($fine->paid_at);
    }

    public function test_on_time_return_has_no_fine(): void
    {
        $loan = $this->loanDueDaysAgo(4);

        $this->markReturned($loan, now()->subDays(5)->toDateString());

        $this->assertSame(0, $loan->fines()->count());
    }

    public function test_changing_the_return_date_recalculates_the_fine(): void
    {
        $loan = $this->loanDueDaysAgo(4);
        $this->markReturned($loan, now()->toDateString());

        $this->markReturned($loan->fresh(), now()->subDays(2)->toDateString());

        $this->assertEquals(2 * Fine::PER_DAY, $loan->fines()->sole()->amount);
    }

    public function test_undoing_a_return_removes_the_unpaid_fine(): void
    {
        $loan = $this->loanDueDaysAgo(4);
        $this->markReturned($loan, now()->toDateString());

        $this->put(route('borrowings.update', $loan), [
            'due_at' => $loan->due_at->toDateString(),
            'status' => 'borrowed',
        ]);

        $this->assertSame(0, $loan->fines()->count());
    }

    public function test_fine_can_be_marked_as_paid_and_is_then_left_alone(): void
    {
        $loan = $this->loanDueDaysAgo(4);
        $this->markReturned($loan, now()->toDateString());

        $this->patch(route('borrowings.fine.pay', $loan))->assertRedirect(route('borrowings.index'));
        $this->assertNotNull($loan->fines()->sole()->paid_at);

        // Editing the loan afterwards does not change a paid fine.
        $this->markReturned($loan->fresh(), now()->subDays(1)->toDateString());
        $this->assertEquals(4 * Fine::PER_DAY, $loan->fines()->sole()->amount);
    }

    public function test_unpaid_fine_filter_lists_only_loans_that_owe_money(): void
    {
        $book = Book::create(['title' => 'Book', 'total_copies' => 5, 'available_copies' => 1]);
        $loan = fn (string $name, array $extra) => Borrowing::create($extra + [
            'book_id' => $book->id,
            'member_id' => Member::create(['member_no' => $name, 'name' => $name, 'joined_at' => now()])->id,
            'borrowed_at' => now()->subDays(20)->toDateString(),
            'status' => 'returned',
        ]);

        $lateUnpaid = $loan('LateUnpaid', ['due_at' => now()->subDays(10), 'returned_at' => now()->subDays(7)]);
        $latePaid = $loan('LatePaid', ['due_at' => now()->subDays(10), 'returned_at' => now()->subDays(8)]);
        $loan('StillOut', ['due_at' => now()->subDays(2), 'status' => 'borrowed']);
        $loan('OnTime', ['due_at' => now()->subDays(10), 'returned_at' => now()->subDays(12)]);
        $loan('NotDueYet', ['due_at' => now()->addDays(3), 'status' => 'borrowed']);

        $lateUnpaid->syncFine();
        $latePaid->syncFine();
        $latePaid->fines()->update(['paid_at' => now()]);

        $this->actingAs(User::factory()->create())
            ->get(route('borrowings.index', ['status' => 'unpaid_fine']))
            ->assertOk()
            ->assertSee('LateUnpaid')
            ->assertSee('₱'.number_format(3 * Fine::PER_DAY, 2).' unpaid')
            ->assertSee('StillOut')
            ->assertSee('₱'.number_format(2 * Fine::PER_DAY, 2).' so far')
            ->assertDontSee('LatePaid')
            ->assertDontSee('OnTime')
            ->assertDontSee('NotDueYet');

        // Without the filter, the paid fine still shows in the Fine column.
        $this->get(route('borrowings.index'))
            ->assertSee('₱'.number_format(2 * Fine::PER_DAY, 2).' paid');
    }

    public function test_details_page_shows_the_fine(): void
    {
        $loan = $this->loanDueDaysAgo(3);
        $user = User::factory()->create();

        // Still out: shows the amount built up so far.
        $this->actingAs($user)->get(route('borrowings.show', $loan))
            ->assertSee('₱'.number_format(3 * Fine::PER_DAY, 2).' so far')
            ->assertDontSee('Mark fine as paid');

        $this->markReturned($loan, now()->toDateString());

        $this->get(route('borrowings.show', $loan))
            ->assertSee('unpaid')
            ->assertSee('Mark fine as paid');
    }
}
