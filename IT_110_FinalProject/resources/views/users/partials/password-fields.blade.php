{{-- New password + confirmation, with a "Generate" button so the Admin can
     create a strong password and read it out to the user. --}}
<div x-data="{
        show: false,
        generate() {
            const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
            const random = crypto.getRandomValues(new Uint32Array(12));
            const password = Array.from(random, n => chars[n % chars.length]).join('');
            this.$refs.password.value = password;
            this.$refs.confirm.value = password;
            this.show = true;
        },
     }" class="space-y-4">
    <div>
        <x-input-label for="password" :value="__('New password')" />
        <div class="mt-1 flex gap-2">
            <input id="password" name="password" x-ref="password" :type="show ? 'text' : 'password'"
                   autocomplete="new-password" required
                   class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <x-secondary-button type="button" x-on:click="show = ! show" class="shrink-0"
                                x-text="show ? 'Hide' : 'Show'">Show</x-secondary-button>
        </div>
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="password_confirmation" :value="__('Confirm new password')" />
        <input id="password_confirmation" name="password_confirmation" x-ref="confirm"
               :type="show ? 'text' : 'password'" autocomplete="new-password" required
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    </div>

    <div class="flex flex-wrap items-center gap-3 text-sm text-gray-600">
        <x-secondary-button type="button" x-on:click="generate()">
            {{ __('Generate password') }}
        </x-secondary-button>
        <span>At least 8 characters. Write it down before saving: it cannot be viewed again.</span>
    </div>
</div>
