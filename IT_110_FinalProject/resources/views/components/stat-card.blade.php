@props(['label', 'value', 'hint' => null, 'alert' => false, 'href' => null])

{{-- A single summary number with a label. "alert" marks a value that needs attention
     (shown with an icon and text, never by colour alone). With "href" the whole card
     becomes a link to the list behind the number. --}}
@php
    $tag = $href ? 'a' : 'div';
    $classes = 'block rounded-lg bg-white p-4 shadow-sm sm:p-5';
    if ($href) {
        // Colour fades on hover (mouse only); the card dips slightly while pressed.
        // Movement is skipped when the user has asked for reduced motion.
        $classes .= ' group [transition:background-color_150ms_ease,transform_160ms_cubic-bezier(0.23,1,0.32,1)]'
            .' mouse:hover:bg-gray-50 motion-safe:active:scale-[0.985]'
            .' focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 focus-visible:ring-offset-gray-100';
    }
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => $classes]) }}>
    <div class="flex items-center justify-between gap-2">
        <div class="flex items-center gap-2 text-sm font-medium text-gray-500">
            @if ($alert)
                <svg class="h-4 w-4 shrink-0 text-amber-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 6a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 6zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                </svg>
            @endif
            <span>{{ $label }}</span>
        </div>

        @if ($href)
            <svg class="h-4 w-4 shrink-0 text-gray-400 [transition:color_150ms_ease,transform_200ms_cubic-bezier(0.23,1,0.32,1)] mouse:group-hover:text-gray-600 motion-safe:mouse:group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
            </svg>
        @endif
    </div>

    <div class="mt-2 text-2xl font-semibold tabular-nums text-gray-900 sm:text-3xl">{{ $value }}</div>

    @if ($hint)
        <div class="mt-1 text-sm {{ $alert ? 'text-amber-700 font-medium' : 'text-gray-500' }}">
            {{ $alert ? 'Needs attention: ' : '' }}{{ $hint }}
        </div>
    @endif
</{{ $tag }}>
