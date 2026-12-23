<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Borrowing Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @php
                    $status = ($borrowing->status === 'borrowed' && $borrowing->due_at->lt(today())) ? 'overdue' : $borrowing->status;
                    $badge = [
                        'borrowed' => 'bg-blue-100 text-blue-800',
                        'overdue'  => 'bg-red-100 text-red-800',
                        'returned' => 'bg-green-100 text-green-800',
                    ][$status] ?? 'bg-gray-100 text-gray-800';
                @endphp

                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-gray-500">Book</dt>
                        <dd class="font-medium text-gray-900">{{ $borrowing->book->title }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Member</dt>
                        <dd class="font-medium text-gray-900">{{ $borrowing->member->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Borrow date</dt>
                        <dd class="font-medium text-gray-900">{{ $borrowing->borrowed_at->format('M d, Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Due date</dt>
                        <dd class="font-medium text-gray-900">{{ $borrowing->due_at->format('M d, Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Return date</dt>
                        <dd class="font-medium text-gray-900">{{ $borrowing->returned_at?->format('M d, Y') ?? 'Not returned yet' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Status</dt>
                        <dd>
                            <span class="rounded-full px-2 py-1 text-xs font-medium {{ $badge }}">
                                {{ ucfirst($status) }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Issued by</dt>
                        <dd class="font-medium text-gray-900">{{ $borrowing->issuer?->name ?? 'Unknown' }}</dd>
                    </div>
                    <div>
                        @php
                            $fine     = $borrowing->fines->sortByDesc('id')->first();
                            $daysLate = $borrowing->daysLate();
                            $rate     = '₱'.number_format(\App\Models\Fine::PER_DAY, 2).' per day';
                        @endphp
                        <dt class="text-gray-500">Fine</dt>
                        <dd class="font-medium text-gray-900">
                            @if ($fine?->paid_at)
                                ₱{{ number_format($fine->amount, 2) }}
                                <span class="font-normal text-gray-500">· paid {{ $fine->paid_at->format('M d, Y') }}</span>
                            @elseif ($fine)
                                ₱{{ number_format($fine->amount, 2) }}
                                <span class="font-normal text-gray-500">· unpaid ({{ $daysLate }} {{ Str::plural('day', $daysLate) }} late, {{ $rate }})</span>
                            @elseif ($borrowing->status !== 'returned' && $daysLate > 0)
                                ₱{{ number_format($borrowing->fineAmount(), 2) }} so far
                                <span class="font-normal text-gray-500">· {{ $daysLate }} {{ Str::plural('day', $daysLate) }} late, {{ $rate }}. Charged when the book is returned.</span>
                            @else
                                None
                            @endif
                        </dd>
                    </div>
                </dl>

                <div class="mt-6 flex items-center justify-end gap-3">
                    <a href="{{ route('borrowings.index') }}" class="text-sm text-gray-600 underline">Back to list</a>
                    @if ($borrowing->status !== 'returned')
                        <form method="POST" action="{{ route('borrowings.return', $borrowing) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                Mark as returned
                            </button>
                        </form>
                    @endif
                    @if ($fine && ! $fine->paid_at)
                        <form method="POST" action="{{ route('borrowings.fine.pay', $borrowing) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                Mark fine as paid
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('borrowings.edit', $borrowing) }}"
                       class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-xs font-semibold text-white hover:bg-gray-700">
                        Edit
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
