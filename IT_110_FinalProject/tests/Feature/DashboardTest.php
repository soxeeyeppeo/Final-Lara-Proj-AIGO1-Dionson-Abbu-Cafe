<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Fine;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_dashboard_shows_summary_numbers_and_chart_data(): void
    {
        $fiction = Category::create(['name' => 'Fiction']);
        $science = Category::create(['name' => 'Science']);

        $b1 = Book::create(['title' => 'A', 'category_id' => $fiction->id, 'total_copies' => 3, 'available_copies' => 2]);
        $b2 = Book::create(['title' => 'B', 'category_id' => $fiction->id, 'total_copies' => 2, 'available_copies' => 1]);
        Book::create(['title' => 'C', 'category_id' => $science->id, 'total_copies' => 1, 'available_copies' => 1]);

        $m = Member::create(['member_no' => 'M1', 'name' => 'Reader', 'joined_at' => now()]);
        Member::create(['member_no' => 'M2', 'name' => 'Suspended', 'joined_at' => now(), 'status' => 'suspended']);

        // One overdue loan, one loan still within its due date, one returned loan.
        Borrowing::create(['book_id' => $b1->id, 'member_id' => $m->id,
            'borrowed_at' => now()->subDays(20), 'due_at' => now()->subDays(6)]);
        Borrowing::create(['book_id' => $b2->id, 'member_id' => $m->id,
            'borrowed_at' => now()->subDay(), 'due_at' => now()->addDays(13)]);
        $returned = Borrowing::create(['book_id' => $b2->id, 'member_id' => $m->id,
            'borrowed_at' => now()->subDays(30), 'due_at' => now()->subDays(16),
            'returned_at' => now()->subDays(17), 'status' => 'returned']);

        Fine::create(['borrowing_id' => $returned->id, 'amount' => 25.50]);
        Fine::create(['borrowing_id' => $returned->id, 'amount' => 10, 'paid_at' => now()]);

        $response = $this->actingAs(User::factory()->create())->get('/dashboard');

        $response->assertOk();
        $stats = $response->viewData('stats');
        $this->assertSame(3, $stats['titles']);
        $this->assertSame(6, $stats['total_copies']);
        $this->assertSame(4, $stats['available_copies']);
        $this->assertSame(1, $stats['active_members']);
        $this->assertSame(2, $stats['on_loan']);
        $this->assertSame(1, $stats['overdue']);
        // 25.50 unpaid + the overdue loan's 6 days late x the daily rate. The paid fine is left out.
        $this->assertEquals(6 * Fine::PER_DAY, $stats['accruing_fines']);
        $this->assertEquals(25.50 + 6 * Fine::PER_DAY, $stats['unpaid_fines']);

        $this->assertSame(
            [['label' => 'Fiction', 'value' => 2], ['label' => 'Science', 'value' => 1]],
            $response->viewData('booksByCategory')->all()
        );

        $months = $response->viewData('borrowingsByMonth');
        $this->assertCount(6, $months);
        $this->assertSame(now()->format('M Y'), $months->last()['label']);

        $response->assertSee('booksByCategoryChart', false)
            ->assertSee('borrowingsByMonthChart', false)
            ->assertSee('Needs attention', false)
            ->assertSee(route('borrowings.index', ['status' => 'overdue']), false)
            ->assertSee(route('borrowings.index', ['status' => 'unpaid_fine']), false)
            ->assertSee(route('members.index', ['status' => 'active']), false);
    }

    public function test_dashboard_works_with_an_empty_library(): void
    {
        $this->actingAs(User::factory()->create())->get('/dashboard')
            ->assertOk()
            ->assertSee('No borrowings in the last 6 months.')
            ->assertSee(route('borrowings.create'), false);
    }
}
