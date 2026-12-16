<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Member Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-gray-500">Member number</dt>
                        <dd class="font-medium text-gray-900">{{ $member->member_no }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Full name</dt>
                        <dd class="font-medium text-gray-900">{{ $member->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Email</dt>
                        <dd class="font-medium text-gray-900">{{ $member->email ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Phone</dt>
                        <dd class="font-medium text-gray-900">{{ $member->phone ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Date joined</dt>
                        <dd class="font-medium text-gray-900">{{ $member->joined_at->format('M d, Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Status</dt>
                        <dd>
                            <span class="rounded-full px-2 py-1 text-xs font-medium
                                {{ $member->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($member->status) }}
                            </span>
                        </dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-gray-500">Address</dt>
                        <dd class="font-medium text-gray-900">{{ $member->address ?? '-' }}</dd>
                    </div>
                </dl>

                <div class="mt-6 flex items-center justify-end gap-3">
                    <a href="{{ route('members.index') }}" class="text-sm text-gray-600 underline">Back to list</a>
                    <a href="{{ route('members.edit', $member) }}"
                       class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-xs font-semibold text-white hover:bg-gray-700">
                        Edit
                    </a>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="mb-4 text-base font-semibold text-gray-800">Borrowing history</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-gray-600">
                            <tr>
                                <th class="px-4 py-3 font-medium">Book</th>
                                <th class="px-4 py-3 font-medium">Borrowed</th>
                                <th class="px-4 py-3 font-medium">Due</th>
                                <th class="px-4 py-3 font-medium">Returned</th>
                                <th class="px-4 py-3 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($borrowings as $borrowing)
                                <tr>
                                    <td class="px-4 py-3">{{ $borrowing->book->title }}</td>
                                    <td class="px-4 py-3">{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                                    <td class="px-4 py-3">{{ $borrowing->due_at->format('M d, Y') }}</td>
                                    <td class="px-4 py-3">{{ $borrowing->returned_at?->format('M d, Y') ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ ucfirst($borrowing->display_status) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                        This member has not borrowed any books yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
