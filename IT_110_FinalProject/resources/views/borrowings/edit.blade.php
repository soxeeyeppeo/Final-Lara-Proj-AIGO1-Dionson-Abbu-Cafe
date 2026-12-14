<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Borrowing') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <dl class="mb-6 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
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
                </dl>

                <form method="POST" action="{{ route('borrowings.update', $borrowing) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="due_at" value="Due date" />
                        <input id="due_at" name="due_at" type="date"
                               value="{{ old('due_at', $borrowing->due_at->toDateString()) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <x-input-error :messages="$errors->get('due_at')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="status" value="Status" />
                        <select id="status" name="status"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @php $currentStatus = old('status', $borrowing->status === 'returned' ? 'returned' : 'borrowed'); @endphp
                            <option value="borrowed" @selected($currentStatus === 'borrowed')>Borrowed</option>
                            <option value="returned" @selected($currentStatus === 'returned')>Returned</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="returned_at" value="Return date" />
                        <input id="returned_at" name="returned_at" type="date"
                               value="{{ old('returned_at', optional($borrowing->returned_at)->toDateString()) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <x-input-error :messages="$errors->get('returned_at')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('borrowings.index') }}" class="text-sm text-gray-600 underline">Cancel</a>
                        <x-primary-button>{{ __('Save changes') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Fill in today's date when marked as returned, clear it when set back to borrowed
        (function () {
            const status   = document.getElementById('status');
            const returned = document.getElementById('returned_at');

            status.addEventListener('change', function () {
                if (status.value === 'returned' && !returned.value) {
                    returned.value = new Date().toISOString().slice(0, 10);
                } else if (status.value === 'borrowed') {
                    returned.value = '';
                }
            });
        })();
    </script>
</x-app-layout>
