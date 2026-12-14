<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 text-sm">
                    <div>
                        <dt class="font-medium text-gray-500">Name</dt>
                        <dd class="mt-1 text-gray-900">{{ $user->name }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Email (used to log in)</dt>
                        <dd class="mt-1 text-gray-900">{{ $user->email }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Role</dt>
                        <dd class="mt-1">
                            <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $user->isAdmin() ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Joined</dt>
                        <dd class="mt-1 text-gray-900">{{ $user->created_at?->format('M d, Y') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Borrowings recorded</dt>
                        <dd class="mt-1 text-gray-900">{{ $user->issued_borrowings_count }}</dd>
                    </div>
                </dl>

                <div class="mt-6 flex items-center justify-end gap-3">
                    <a href="{{ route('users.index') }}"
                       class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50">
                        Back to list
                    </a>
                    <a href="{{ route('users.edit', $user) }}"
                       class="rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-500">
                        Edit or reset password
                    </a>
                </div>
            </div>

            {{-- Relationship: borrowings this user issued (borrowings.issued_by) --}}
            <div class="bg-white shadow-sm sm:rounded-lg">
                <h3 class="px-6 pt-6 text-lg font-medium text-gray-900">Latest borrowings recorded</h3>

                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold text-gray-700">Book</th>
                                <th class="px-6 py-3 text-left font-semibold text-gray-700">Member</th>
                                <th class="px-6 py-3 text-left font-semibold text-gray-700">Borrowed</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($recentBorrowings as $borrowing)
                                <tr>
                                    <td class="px-6 py-3 text-gray-900">{{ $borrowing->book?->title ?? '—' }}</td>
                                    <td class="px-6 py-3 text-gray-600">{{ $borrowing->member?->name ?? '—' }}</td>
                                    <td class="px-6 py-3 text-gray-600">{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-6 text-center text-gray-500">
                                        This user has not recorded any borrowings yet.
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
