<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Borrowings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-100 p-4 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <form method="GET" action="{{ route('borrowings.index') }}" class="flex flex-wrap items-center gap-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Search member or book"
                               class="border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">

                        <select name="status"
                                class="border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All statuses</option>
                            @foreach (['borrowed' => 'Borrowed', 'overdue' => 'Overdue', 'returned' => 'Returned', 'unpaid_fine' => 'Unpaid fine'] as $value => $label)
                                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>

                        <x-primary-button>{{ __('Filter') }}</x-primary-button>

                        @if (request()->hasAny(['search', 'status']))
                            <a href="{{ route('borrowings.index') }}" class="text-sm text-gray-600 underline">Reset</a>
                        @endif
                    </form>

                    <a href="{{ route('borrowings.create') }}"
                       class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-xs font-semibold text-white hover:bg-gray-700">
                        New borrowing
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-gray-600">
                            <tr>
                                <th class="px-4 py-3 font-medium">#</th>
                                <th class="px-4 py-3 font-medium">Book</th>
                                <th class="px-4 py-3 font-medium">Member</th>
                                <th class="px-4 py-3 font-medium">Borrowed</th>
                                <th class="px-4 py-3 font-medium">Due</th>
                                <th class="px-4 py-3 font-medium">Returned</th>
                                <th class="px-4 py-3 font-medium">Status</th>
                                <th class="px-4 py-3 font-medium">Fine</th>
                                <th class="px-4 py-3 font-medium text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($borrowings as $borrowing)
                                @php
                                    $status = ($borrowing->status === 'borrowed' && $borrowing->due_at->lt(today())) ? 'overdue' : $borrowing->status;
                                    $badge = [
                                        'borrowed' => 'bg-blue-100 text-blue-800',
                                        'overdue'  => 'bg-red-100 text-red-800',
                                        'returned' => 'bg-green-100 text-green-800',
                                    ][$status] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <tr>
                                    <td class="px-4 py-3">{{ $borrowing->id }}</td>
                                    <td class="px-4 py-3">{{ $borrowing->book->title }}</td>
                                    <td class="px-4 py-3">{{ $borrowing->member->name }}</td>
                                    <td class="px-4 py-3">{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                                    <td class="px-4 py-3">{{ $borrowing->due_at->format('M d, Y') }}</td>
                                    <td class="px-4 py-3">{{ $borrowing->returned_at?->format('M d, Y') ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full px-2 py-1 text-xs font-medium {{ $badge }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap tabular-nums">
                                        @php $fine = $borrowing->fines->sortByDesc('id')->first(); @endphp
                                        @if ($fine?->paid_at)
                                            <span class="text-gray-500">₱{{ number_format($fine->amount, 2) }} paid</span>
                                        @elseif ($fine)
                                            <span class="font-medium text-red-700">₱{{ number_format($fine->amount, 2) }} unpaid</span>
                                        @elseif ($status === 'overdue')
                                            <span class="font-medium text-red-700">₱{{ number_format($borrowing->fineAmount(), 2) }} so far</span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        @if ($borrowing->status !== 'returned')
                                            <form method="POST" action="{{ route('borrowings.return', $borrowing) }}" class="mr-3 inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-green-700 hover:underline">Mark returned</button>
                                            </form>
                                        @endif
                                        <a href="{{ route('borrowings.show', $borrowing) }}" class="text-gray-700 hover:underline">View</a>
                                        <a href="{{ route('borrowings.edit', $borrowing) }}" class="ml-3 text-indigo-600 hover:underline">Edit</a>
                                        @if (auth()->user()->hasRole('admin'))
                                            <button type="button"
                                                    class="js-delete-btn ml-3 text-red-600 hover:underline"
                                                    data-action="{{ route('borrowings.destroy', $borrowing) }}"
                                                    data-label="{{ $borrowing->book->title }} borrowed by {{ $borrowing->member->name }}">
                                                Delete
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-4 py-8 text-center text-gray-500">
                                        No borrowings found. Click "New borrowing" to add one.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $borrowings->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Delete confirmation modal --}}
    <div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-xl">
            <h3 class="text-lg font-semibold text-gray-900">Delete this borrowing?</h3>
            <p id="deleteModalText" class="mt-2 text-sm text-gray-600"></p>
            <form id="deleteForm" method="POST" class="mt-6 flex justify-end gap-2">
                @csrf
                @method('DELETE')
                <button type="button" id="deleteCancel"
                        class="rounded-md border border-gray-300 px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                    Cancel
                </button>
                <button type="submit"
                        class="rounded-md bg-red-600 px-4 py-2 text-xs font-semibold text-white hover:bg-red-500">
                    Delete
                </button>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const modal  = document.getElementById('deleteModal');
            const form   = document.getElementById('deleteForm');
            const text   = document.getElementById('deleteModalText');
            const cancel = document.getElementById('deleteCancel');

            function openModal(action, label) {
                form.action = action;
                text.textContent = label + '. This cannot be undone.';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            document.querySelectorAll('.js-delete-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    openModal(btn.dataset.action, btn.dataset.label);
                });
            });

            cancel.addEventListener('click', closeModal);
            modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });
        })();
    </script>
</x-app-layout>
