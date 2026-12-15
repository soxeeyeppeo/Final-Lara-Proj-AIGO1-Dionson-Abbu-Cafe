<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Members') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-100 p-4 text-sm text-green-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-md bg-red-100 p-4 text-sm text-red-800">{{ session('error') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <form method="GET" action="{{ route('members.index') }}" class="flex flex-wrap items-center gap-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Search name, member no., or email"
                               class="border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">

                        <select name="status"
                                class="border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All statuses</option>
                            <option value="active" @selected(request('status') === 'active')>Active</option>
                            <option value="suspended" @selected(request('status') === 'suspended')>Suspended</option>
                        </select>

                        <x-primary-button>{{ __('Filter') }}</x-primary-button>

                        @if (request()->hasAny(['search', 'status']))
                            <a href="{{ route('members.index') }}" class="text-sm text-gray-600 underline">Reset</a>
                        @endif
                    </form>

                    <a href="{{ route('members.create') }}"
                       class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-xs font-semibold text-white hover:bg-gray-700">
                        New member
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-gray-600">
                            <tr>
                                <th class="px-4 py-3 font-medium">Member no.</th>
                                <th class="px-4 py-3 font-medium">Name</th>
                                <th class="px-4 py-3 font-medium">Email</th>
                                <th class="px-4 py-3 font-medium">Phone</th>
                                <th class="px-4 py-3 font-medium">Joined</th>
                                <th class="px-4 py-3 font-medium">Books out</th>
                                <th class="px-4 py-3 font-medium">Status</th>
                                <th class="px-4 py-3 font-medium text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($members as $member)
                                <tr>
                                    <td class="px-4 py-3">{{ $member->member_no }}</td>
                                    <td class="px-4 py-3">{{ $member->name }}</td>
                                    <td class="px-4 py-3">{{ $member->email ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $member->phone ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $member->joined_at->format('M d, Y') }}</td>
                                    <td class="px-4 py-3">{{ $member->active_loans }}</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full px-2 py-1 text-xs font-medium
                                            {{ $member->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ ucfirst($member->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <a href="{{ route('members.show', $member) }}" class="text-gray-700 hover:underline">View</a>
                                        <a href="{{ route('members.edit', $member) }}" class="ml-3 text-indigo-600 hover:underline">Edit</a>
                                        @if (auth()->user()->hasRole('admin'))
                                            <button type="button"
                                                    class="js-delete-btn ml-3 text-red-600 hover:underline"
                                                    data-action="{{ route('members.destroy', $member) }}"
                                                    data-label="{{ $member->name }} ({{ $member->member_no }})">
                                                Delete
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                        No members found. Click "New member" to add one.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $members->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Delete confirmation modal --}}
    <div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-xl">
            <h3 class="text-lg font-semibold text-gray-900">Delete this member?</h3>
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
