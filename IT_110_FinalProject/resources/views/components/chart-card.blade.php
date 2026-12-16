@props(['id', 'title', 'caption' => null, 'data', 'valueLabel' => 'Value', 'orientation' => 'vertical'])

{{-- A titled Chart.js bar chart. resources/js/dashboard.js finds every [data-chart]
     element and draws it from the JSON below. A table view is included so the
     numbers can be read without the chart. The optional "empty" slot says what to
     do when there is nothing to plot yet. --}}
@php $isEmpty = collect($data)->sum('value') === 0; @endphp

<div {{ $attributes->merge(['class' => 'rounded-lg bg-white p-5 shadow-sm']) }}>
    <h3 class="text-base font-semibold text-gray-900">{{ $title }}</h3>
    @if ($caption)
        <p class="mt-1 text-sm text-gray-500">{{ $caption }}</p>
    @endif

    @if ($isEmpty)
        {{-- Same height as a drawn chart, so the two cards stay aligned. --}}
        <div class="mt-4 flex h-64 flex-col items-center justify-center gap-1 rounded-md border border-dashed border-gray-200 px-6 text-center text-sm text-gray-500">
            {{ $empty ?? 'No data yet.' }}
        </div>
    @else
        <div class="relative mt-4 h-64">
            <canvas id="{{ $id }}"
                    data-chart
                    data-orientation="{{ $orientation }}"
                    data-value-label="{{ $valueLabel }}"
                    role="img"
                    aria-label="{{ $title }}: {{ collect($data)->map(fn ($d) => $d['label'].' '.$d['value'])->join(', ') }}"></canvas>
            <script type="application/json" data-chart-data="{{ $id }}">@json($data)</script>
        </div>

        <details class="group/table mt-3 text-sm">
            <summary class="flex w-fit cursor-pointer list-none items-center gap-1 rounded text-gray-500 transition-colors duration-150 mouse:hover:text-gray-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 [&::-webkit-details-marker]:hidden">
                <svg class="h-4 w-4 shrink-0 group-open/table:rotate-90 motion-safe:transition-transform motion-safe:duration-200 motion-safe:ease-[cubic-bezier(0.77,0,0.175,1)]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                </svg>
                View as table
            </summary>
            <table class="mt-2 w-full text-left">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-500">
                        <th class="py-1 font-medium">{{ $orientation === 'horizontal' ? 'Category' : 'Month' }}</th>
                        <th class="py-1 text-right font-medium">{{ $valueLabel }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $row)
                        <tr class="border-b border-gray-100">
                            <td class="py-1 text-gray-700">{{ $row['label'] }}</td>
                            <td class="py-1 text-right tabular-nums text-gray-900">{{ $row['value'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </details>
    @endif
</div>
