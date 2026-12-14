<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit User') }}: {{ $user->name }}
        </h2>
    </x-slot>

    @php $isSelf = $user->is(auth()->user()); @endphp

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Account details --}}
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <header>
                    <h3 class="text-lg font-medium text-gray-900">Account details</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        The email address is what this user types to log in.
                    </p>
                </header>

                <form method="POST" action="{{ route('users.update', $user) }}" class="mt-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                                      :value="old('name', $user->name)" required autocomplete="off" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                                      :value="old('email', $user->email)" required autocomplete="off" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="role" :value="__('Role')" />
                        @php $role = old('role', $user->role); @endphp
                        <select id="role" name="role" @disabled($isSelf)
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 disabled:bg-gray-100 disabled:text-gray-500">
                            <option value="staff" @selected($role === 'staff')>Staff: can add and edit, cannot delete</option>
                            <option value="admin" @selected($role === 'admin')>Admin: full access, can delete records</option>
                        </select>
                        @if ($isSelf)
                            <p class="mt-1 text-sm text-gray-500">You cannot change your own role.</p>
                        @endif
                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('users.index') }}"
                           class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50">
                            Cancel
                        </a>
                        <x-primary-button>{{ __('Save changes') }}</x-primary-button>
                    </div>
                </form>
            </div>

            {{-- Password reset for users who forgot theirs --}}
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <header>
                    <h3 class="text-lg font-medium text-gray-900">Reset password</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Use this when {{ $user->name }} forgets their password. Passwords are stored hashed,
                        so the old one cannot be shown. Set a new one and give it to them.
                    </p>
                </header>

                <form method="POST" action="{{ route('users.password.update', $user) }}" class="mt-6 space-y-5">
                    @csrf
                    @method('PUT')

                    @include('users.partials.password-fields')

                    <div class="flex justify-end">
                        <x-primary-button>{{ __('Set new password') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
