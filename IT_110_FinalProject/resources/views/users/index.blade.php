<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Management') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ deleteAction: '', deleteName: '' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            {{-- How many accounts of each role exist --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <x-stat-card label="Total accounts" :value="$counts['total']" hint="Everyone who can log in" />
                <x-stat-card label="Admins" :value="$counts['admins']" hint="Full access, can delete records" />
                <x-stat-card label="Staff" :value="$counts['staff']" hint="Can add and edit, cannot delete" />
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <form method="GET" action="{{ route('users.index') }}" class="flex flex-1 gap-2">
                    <input type="text" name="search" value="{{ $search ?? '' }}"
                           placeholder="Search name or email..."
                           class="w-full rounded-md border-gray-300 shadow-sm">

                    <button type="submit"
                            class="rounded-md bg-gray-800 px-4 py-2 text-white hover:bg-gray-700">
                        Search
                    </button>

                    @if ($search)
                        <a href="{{ route('users.index') }}"
                           class="self-center text-sm text-gray-600 hover:underline">Reset</a>
                    @endif
                </form>

                <a href="{{ route('users.create') }}"
                   class="rounded-md bg-indigo-600 px-4 py-2 text-center text-white hover:bg-indigo-500">
                    + Add User
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Name</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Email</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Role</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Joined</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-700">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($users as $user)
                                @php $isSelf = $user->is(auth()->user()); @endphp
                                <tr>
                                    <td class="px-4 py-3 text-gray-900">
                                        {{ $user->name }}
                                        @if ($isSelf)
                                            <span class="ms-1 text-xs text-gray-500">(you)</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>

                                    <td class="px-4 py-3">
                                        <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $user->isAdmin() ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600' }}">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3 text-gray-600">{{ $user->created_at?->format('M d, Y') ?? '—' }}</td>

                                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                        <a href="{{ route('users.show', $user) }}" class="text-blue-600 hover:underline">View</a>
                                        <a href="{{ route('users.edit', $user) }}" class="text-indigo-600 hover:underline">Edit</a>

                                        @unless ($isSelf)
                                            <button type="button" class="text-red-600 hover:underline"
                                                    x-on:click="deleteAction = @js(route('users.destroy', $user)); deleteName = @js($user->name); $dispatch('open-modal', 'confirm-user-delete')">
                                                Delete
                                            </button>
                                        @endunless
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                        No users found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $users->links() }}
        </div>

        {{-- Delete confirmation modal --}}
        <x-modal name="confirm-user-delete" focusable>
            <form method="POST" x-bind:action="deleteAction" class="p-6">
                @csrf
                @method('DELETE')

                <h2 class="text-lg font-medium text-gray-900">
                    Delete <span x-text="deleteName"></span>'s account?
                </h2>

                <p class="mt-1 text-sm text-gray-600">
                    They will no longer be able to log in. Borrowings they recorded are kept. This cannot be undone.
                </p>

                <div class="mt-6 flex justify-end">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        {{ __('Cancel') }}
                    </x-secondary-button>

                    <x-danger-button class="ms-3">
                        {{ __('Delete account') }}
                    </x-danger-button>
                </div>
            </form>
        </x-modal>
    </div>
</x-app-layout>
