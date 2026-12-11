@props(['label', 'value', 'hint' => null, 'alert' => false])

{{-- A single summary number with a label. "alert" marks a value that needs attention
     (shown with an icon and text, never by colour alone). --}}
<div {{ $attributes->merge(['class' => 'bg-white shadow-sm sm:rounded-lg p-5']) }}>
    <div class="flex items-center gap-2 text-sm font-medium text-gray-500">
        @if ($alert)
            <svg class="h-4 w-4 text-amber-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 6a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 6zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
            </svg>
        @endif
        <span>{{ $label }}</span>
    </div>

    <div class="mt-2 text-3xl font-semibold tabular-nums text-gray-900">{{ $value }}</div>

    @if ($hint)
        <div class="mt-1 text-sm {{ $alert ? 'text-amber-700 font-medium' : 'text-gray-500' }}">
            {{ $alert ? 'Needs attention: ' : '' }}{{ $hint }}
        </div>
    @endif
</div>
