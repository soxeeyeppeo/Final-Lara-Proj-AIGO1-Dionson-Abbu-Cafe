@php $m = $member ?? null; @endphp

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <div>
        <x-input-label for="member_no" value="Member number" />
        <input id="member_no" name="member_no" type="text" maxlength="20"
               value="{{ old('member_no', $m?->member_no) }}"
               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <x-input-error :messages="$errors->get('member_no')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="name" value="Full name" />
        <input id="name" name="name" type="text"
               value="{{ old('name', $m?->name) }}"
               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="email" value="Email (optional)" />
        <input id="email" name="email" type="email"
               value="{{ old('email', $m?->email) }}"
               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="phone" value="Phone (optional)" />
        <input id="phone" name="phone" type="text" maxlength="30"
               value="{{ old('phone', $m?->phone) }}"
               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="status" value="Status" />
        <select id="status" name="status"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @php $currentStatus = old('status', $m?->status ?? 'active'); @endphp
            <option value="active" @selected($currentStatus === 'active')>Active</option>
            <option value="suspended" @selected($currentStatus === 'suspended')>Suspended</option>
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="joined_at" value="Date joined" />
        <input id="joined_at" name="joined_at" type="date"
               value="{{ old('joined_at', $m?->joined_at?->toDateString() ?? now()->toDateString()) }}"
               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <x-input-error :messages="$errors->get('joined_at')" class="mt-2" />
    </div>
</div>

<div class="mt-5">
    <x-input-label for="address" value="Address (optional)" />
    <textarea id="address" name="address" rows="3"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('address', $m?->address) }}</textarea>
    <x-input-error :messages="$errors->get('address')" class="mt-2" />
</div>

<script>
    // Keep the member number in capital letters while typing
    document.getElementById('member_no').addEventListener('input', function () {
        this.value = this.value.toUpperCase();
    });
</script>
