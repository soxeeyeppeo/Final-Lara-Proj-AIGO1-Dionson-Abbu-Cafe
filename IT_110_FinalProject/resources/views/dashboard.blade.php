<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Summary cards --}}
            <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3">
                <x-stat-card label="Book titles" :value="number_format($stats['titles'])"
                             hint="Distinct titles in the catalogue"
                             :href="route('books.index')" />

                <x-stat-card label="Copies available" :value="number_format($stats['available_copies'])"
                             :hint="'of '.number_format($stats['total_copies']).' total copies'"
                             :href="route('books.index')" />

                <x-stat-card label="Active members" :value="number_format($stats['active_members'])"
                             hint="Members allowed to borrow"
                             :href="route('members.index', ['status' => 'active'])" />

                <x-stat-card label="Books on loan" :value="number_format($stats['on_loan'])"
                             hint="Borrowed and not yet returned" />

                <x-stat-card label="Overdue" :value="number_format($stats['overdue'])"
                             hint="Still out after the due date"
                             :alert="$stats['overdue'] > 0"
                             :href="route('borrowings.index', ['status' => 'overdue'])" />

                <x-stat-card label="Unpaid fines" :value="'₱'.number_format($stats['unpaid_fines'], 2)"
                             :hint="$stats['accruing_fines'] > 0
                                 ? 'Includes ₱'.number_format($stats['accruing_fines'], 2).' still growing on overdue books'
                                 : 'Owed for late returns'"
                             :href="route('borrowings.index', ['status' => 'unpaid_fine'])" />
            </div>

            {{-- Charts --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <x-chart-card id="booksByCategoryChart"
                              title="Book titles per category"
                              caption="Number of titles in each category"
                              :data="$booksByCategory"
                              value-label="Titles"
                              orientation="horizontal">
                    <x-slot name="empty">
                        <p>No books in the catalogue yet.</p>
                        <a href="{{ route('books.create') }}" class="rounded font-medium text-indigo-600 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">Add a book</a>
                    </x-slot>
                </x-chart-card>

                <x-chart-card id="borrowingsByMonthChart"
                              title="Borrowings per month"
                              caption="Loans started in each of the last 6 months"
                              :data="$borrowingsByMonth"
                              value-label="Borrowings"
                              orientation="vertical">
                    <x-slot name="empty">
                        <p>No borrowings in the last 6 months.</p>
                        <a href="{{ route('borrowings.create') }}" class="rounded font-medium text-indigo-600 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">Record a borrowing</a>
                    </x-slot>
                </x-chart-card>
            </div>
        </div>
    </div>

    @vite('resources/js/dashboard.js')
</x-app-layout>
