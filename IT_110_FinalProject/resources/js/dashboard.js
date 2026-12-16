// Draws the dashboard's Chart.js bar charts.
// Each chart is a <canvas data-chart> rendered by the <x-chart-card> Blade component,
// with its data in a sibling <script type="application/json" data-chart-data="{id}">.
import {
    BarController,
    BarElement,
    CategoryScale,
    Chart,
    LinearScale,
    Tooltip,
} from 'chart.js';

Chart.register(BarController, BarElement, CategoryScale, LinearScale, Tooltip);

const COLORS = {
    bar: '#257de0',      // single series: one hue
    barHover: '#1a64b8',
    text: '#6b7280',     // Tailwind gray-500, axis labels
    grid: '#e5e7eb',     // Tailwind gray-200, hairline grid
};

Chart.defaults.font.family = 'Figtree, ui-sans-serif, system-ui, sans-serif';
Chart.defaults.color = COLORS.text;

function drawChart(canvas) {
    const source = document.querySelector(`script[data-chart-data="${canvas.id}"]`);
    if (!source) return;

    const rows = JSON.parse(source.textContent);
    const horizontal = canvas.dataset.orientation === 'horizontal';
    const valueLabel = canvas.dataset.valueLabel || 'Value';

    // Axis that carries the numbers vs. the one that carries the labels.
    const valueAxis = {
        beginAtZero: true,
        ticks: { precision: 0 },        // counts: whole numbers only
        grid: { color: COLORS.grid, lineWidth: 1 },
        border: { display: false },
    };
    const labelAxis = {
        grid: { display: false },
        border: { color: COLORS.grid },
        ticks: {
            maxRotation: 0,
            // On narrow screens put "Dec 2026" on two lines instead of tilting it.
            callback(value) {
                const label = this.getLabelForValue(value);
                return !horizontal && this.chart.width < 480 ? label.split(' ') : label;
            },
        },
    };

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: rows.map((r) => r.label),
            datasets: [{
                label: valueLabel,
                data: rows.map((r) => r.value),
                backgroundColor: COLORS.bar,
                hoverBackgroundColor: COLORS.barHover,
                maxBarThickness: 24,
                borderRadius: 4,
                borderSkipped: 'start',   // rounded at the value end, square at the baseline
            }],
        },
        options: {
            indexAxis: horizontal ? 'y' : 'x',
            maintainAspectRatio: false,
            animation: false,          // a working screen: show the numbers, don't grow the bars on every load
            interaction: { mode: 'index', intersect: false },  // hover anywhere in the row/column
            scales: horizontal
                ? { x: valueAxis, y: labelAxis }
                : { x: labelAxis, y: valueAxis },
            plugins: {
                legend: { display: false },  // one series: the title names it
                tooltip: {
                    displayColors: false,
                    callbacks: {
                        label: (ctx) => `${valueLabel}: ${ctx.parsed[horizontal ? 'x' : 'y']}`,
                    },
                },
            },
        },
    });
}

document.querySelectorAll('canvas[data-chart]').forEach(drawChart);
