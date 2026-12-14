<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('New Borrowing') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('borrowings.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <x-input-label for="book_id" value="Book" />
                        <select id="book_id" name="book_id"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select a book</option>
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>
                                    {{ $book->title }} ({{ $book->available_copies }} available)
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('book_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="member_id" value="Member" />
                        <select id="member_id" name="member_id"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select a member</option>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>
                                    {{ $member->name }} ({{ $member->member_no }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('member_id')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                        <div>
                            <x-input-label for="borrowed_at" value="Borrow date" />
                            <input id="borrowed_at" name="borrowed_at" type="date"
                                   value="{{ old('borrowed_at', now()->toDateString()) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <x-input-error :messages="$errors->get('borrowed_at')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="loan_days" value="Loan days" />
                            <input id="loan_days" type="number" min="1" max="60" value="7"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <x-input-label for="due_at" value="Due date" />
                            <input id="due_at" name="due_at" type="date" value="{{ old('due_at') }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <x-input-error :messages="$errors->get('due_at')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('borrowings.index') }}" class="text-sm text-gray-600 underline">Cancel</a>
                        <x-primary-button>{{ __('Save borrowing') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Auto-compute the due date from the borrow date + loan days
        (function () {
            const borrowed = document.getElementById('borrowed_at');
            const days     = document.getElementById('loan_days');
            const due      = document.getElementById('due_at');

            function compute() {
                const n = parseInt(days.value, 10);
                if (!borrowed.value || isNaN(n) || n < 1) return;

                const d = new Date(borrowed.value + 'T00:00:00');
                d.setDate(d.getDate() + n);

                const month = String(d.getMonth() + 1).padStart(2, '0');
                const day   = String(d.getDate()).padStart(2, '0');
                due.value   = d.getFullYear() + '-' + month + '-' + day;
            }

            borrowed.addEventListener('input', compute);
            days.addEventListener('input', compute);

            if (!due.value) compute();
        })();
    </script>
</x-app-layout>
