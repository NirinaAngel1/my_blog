import Chart from 'chart.js/auto';

export function initArticlesChart(data) {
    if (!data || data.length === 0) return;

    const labels = data.map(i => `Mois ${i.month}`);
    const values = data.map(i => i.total);

    new Chart(document.getElementById('articlesChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Articles publiés',
                data: values,
                borderWidth: 1,
                backgroundColor: 'rgba(59, 130, 246, 0.5)',
                borderColor: 'rgba(59, 130, 246, 1)'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    precision: 0
                }
            }
        }
    });
}
