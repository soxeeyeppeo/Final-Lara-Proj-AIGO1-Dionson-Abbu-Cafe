<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Fine;
use App\Models\Member;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = Carbon::today();

        // A loan is "out" until it has a returned_at date.
        $onLoan = Borrowing::whereNull('returned_at');

        $stats = [
            'titles' => Book::count(),
            'total_copies' => (int) Book::sum('total_copies'),
            'available_copies' => (int) Book::sum('available_copies'),
            'active_members' => Member::where('status', 'active')->count(),
            'on_loan' => (clone $onLoan)->count(),
            // Overdue = marked overdue, or still out after its due date.
            'overdue' => (clone $onLoan)
                ->where(fn ($q) => $q->where('status', 'overdue')->orWhere('due_at', '<', $today))
                ->count(),
        ];

        // Fines: unpaid fines from late returns, plus what overdue books still out have built up.
        $recordedFines = (float) Fine::whereNull('paid_at')->sum('amount');
        $accruingFines = (float) (clone $onLoan)->where('due_at', '<', $today)->get()
            ->sum(fn (Borrowing $b) => $b->fineAmount());

        $stats['unpaid_fines'] = $recordedFines + $accruingFines;
        $stats['accruing_fines'] = $accruingFines;

        // Chart 1: how many book titles each category holds.
        $booksByCategory = Category::withCount('books')
            ->orderByDesc('books_count')
            ->orderBy('name')
            ->get()
            ->map(fn (Category $c) => ['label' => $c->name, 'value' => $c->books_count]);

        $uncategorised = Book::whereNull('category_id')->count();
        if ($uncategorised > 0) {
            $booksByCategory->push(['label' => 'Uncategorised', 'value' => $uncategorised]);
        }

        // Chart 2: borrowings started in each of the last 6 months (including this one).
        $start = $today->copy()->startOfMonth()->subMonths(5);
        $counts = Borrowing::where('borrowed_at', '>=', $start)
            ->get(['borrowed_at'])
            ->countBy(fn (Borrowing $b) => $b->borrowed_at->format('Y-m'));

        $borrowingsByMonth = collect(range(0, 5))->map(function (int $i) use ($start, $counts) {
            $month = $start->copy()->addMonths($i);

            return ['label' => $month->format('M Y'), 'value' => $counts->get($month->format('Y-m'), 0)];
        });

        return view('dashboard', [
            'stats' => $stats,
            'booksByCategory' => $booksByCategory->values(),
            'borrowingsByMonth' => $borrowingsByMonth->values(),
        ]);
    }
}
