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

        <details class="mt-3 text-sm">
            <summary class="w-fit cursor-pointer rounded text-gray-500 hover:text-gray-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">View as table</summary>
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
