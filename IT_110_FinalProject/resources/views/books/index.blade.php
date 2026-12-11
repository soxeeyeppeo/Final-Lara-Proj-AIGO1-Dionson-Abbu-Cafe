<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Books') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-800">{{ session('error') }}</div>
            @endif

            @cannot('delete-records')
                <div class="rounded-md bg-gray-50 p-4 text-sm text-gray-600">
                    You are signed in as <strong>Staff</strong>. Only an Admin can delete records.
                </div>
            @endcannot

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Title</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Author(s)</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Category</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">ISBN</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-700">Available</th>
                                @can('delete-records')
                                    <th class="px-4 py-3 text-right font-semibold text-gray-700">Actions</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($books as $book)
                                <tr>
                                    <td class="px-4 py-3 text-gray-900">{{ $book->title }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $book->authors->pluck('name')->join(', ') ?: '—' }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $book->category?->name ?? '—' }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $book->isbn ?? '—' }}</td>
                                    <td class="px-4 py-3 text-right text-gray-600">{{ $book->available_copies }} / {{ $book->total_copies }}</td>
                                    @can('delete-records')
                                        <td class="px-4 py-3 text-right">
                                            <form method="POST" action="{{ route('books.destroy', $book) }}"
                                                  onsubmit="return confirm(@js('Delete "'.$book->title.'"? This cannot be undone.'));">
                                                @csrf
                                                @method('DELETE')
                                                <x-danger-button class="!px-3 !py-1">{{ __('Delete') }}</x-danger-button>
                                            </form>
                                        </td>
                                    @endcan
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">No books found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $books->links() }}
        </div>
    </div>
</x-app-layout>
