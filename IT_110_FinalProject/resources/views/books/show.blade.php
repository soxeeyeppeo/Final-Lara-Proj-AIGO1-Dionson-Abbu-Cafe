<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Book Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-6">

                <div>
                    <h3 class="text-2xl font-bold text-gray-900">
                        {{ $book->title }}
                    </h3>
                    <p class="text-gray-500 mt-1">
                        {{ $book->authors->pluck('name')->join(', ') ?: 'No author assigned' }}
                    </p>
                </div>

                <div class="border-t border-gray-200 pt-5">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <div>
                            <dt class="text-sm font-medium text-gray-500">ISBN</dt>
                            <dd class="mt-1 text-gray-900">{{ $book->isbn ?? 'Not provided' }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Category</dt>
                            <dd class="mt-1 text-gray-900">{{ $book->category?->name ?? 'Uncategorized' }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Publisher</dt>
                            <dd class="mt-1 text-gray-900">{{ $book->publisher ?? 'Not provided' }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Year Published</dt>
                            <dd class="mt-1 text-gray-900">{{ $book->year_published ?? 'Not provided' }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Total Copies</dt>
                            <dd class="mt-1 text-gray-900">{{ $book->total_copies }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Available Copies</dt>
                            <dd class="mt-1 text-gray-900">{{ $book->available_copies }}</dd>
                        </div>

                    </dl>
                </div>

                <div class="flex justify-end gap-3 border-t border-gray-200 pt-5">
                    <a href="{{ route('books.index') }}"
                       class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50">
                        Back to Books
                    </a>

                    <a href="{{ route('books.edit', $book) }}"
                       class="rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-500">
                        Edit Book
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>