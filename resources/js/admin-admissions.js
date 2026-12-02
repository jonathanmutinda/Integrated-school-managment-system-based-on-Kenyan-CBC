import Chart from 'chart.js/auto';

document.addEventListener('DOMContentLoaded', () => {
    const config = window.admissionDashboard;
    if (!config) return;

    const progressCanvas = document.getElementById('admissionProgressChart');
    const statusCanvas = document.getElementById('admissionStatusChart');
    const periodSelect = document.getElementById('admissionPeriod');

    let progressChart;

    async function loadProgress(period = 'monthly') {
        if (!progressCanvas) return;

        try {
            const url = new URL(config.chartUrl, window.location.origin);
            url.searchParams.set('period', period);

            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin',
            });

            if (!response.ok) throw new Error('Unable to load admission chart data.');

            const result = await response.json();

            if (progressChart) progressChart.destroy();

            progressChart = new Chart(progressCanvas, {
                type: 'line',
                data: {
                    labels: result.labels,
                    datasets: [{
                        label: 'Applications',
                        data: result.values,
                        borderColor: '#2878d0',
                        backgroundColor: 'rgba(40,120,208,.12)',
                        fill: true,
                        tension: .35,
                        pointRadius: 3,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 } },
                    },
                },
            });
        } catch (error) {
            console.error(error);
        }
    }

    if (statusCanvas) {
        const counts = config.statusCounts || {};
        new Chart(statusCanvas, {
            type: 'doughnut',
            data: {
                labels: Object.keys(counts),
                datasets: [{
                    data: Object.values(counts),
                    backgroundColor: ['#e6ad35', '#3988d5', '#d95b5b', '#8c6bd1', '#32a36b'],
                    borderWidth: 0,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true, position: 'bottom' } },
                cutout: '68%',
            },
        });
    }

    periodSelect?.addEventListener('change', event => loadProgress(event.target.value));
    loadProgress(periodSelect?.value || 'monthly');
});
