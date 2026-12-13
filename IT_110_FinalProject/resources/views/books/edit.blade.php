<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Book') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form method="POST" action="{{ route('books.update', $book) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Book Title *</label>
                        <input type="text" name="title" value="{{ old('title', $book->title) }}" required
                               class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                        @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">ISBN</label>
                        <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}"
                               class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                        @error('isbn') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Category</label>
                        <select name="category_id" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">Select category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(old('category_id', $book->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Publisher</label>
                        <input type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}"
                               class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                        @error('publisher') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Year Published</label>
                        <input type="number" name="year_published"
                               value="{{ old('year_published', $book->year_published) }}"
                               min="1000" max="65535"
                               class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                        @error('year_published') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Total Copies *</label>
                            <input type="number" name="total_copies"
                                   value="{{ old('total_copies', $book->total_copies) }}"
                                   min="1" required
                                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                            @error('total_copies') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Available Copies *</label>
                            <input type="number" name="available_copies"
                                   value="{{ old('available_copies', $book->available_copies) }}"
                                   min="0" required
                                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                            @error('available_copies') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Authors</label>
                        <select name="author_ids[]" multiple
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                            @php
                                $selectedAuthors = old('author_ids', $book->authors->pluck('id')->all());
                            @endphp

                            @foreach ($authors as $author)
                                <option value="{{ $author->id }}"
                                    @selected(in_array($author->id, $selectedAuthors))>
                                    {{ $author->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Hold Ctrl (Windows) to select multiple authors.</p>
                        @error('author_ids') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('books.index') }}"
                           class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50">
                            Cancel
                        </a>

                        <button type="submit"
                                class="rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-500">
                            Update Book
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>