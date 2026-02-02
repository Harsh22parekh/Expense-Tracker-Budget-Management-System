document.addEventListener("DOMContentLoaded", () => {

    const dataEl = document.getElementById("dashboard-data");
    if (!dataEl) return;

    // Safely get PHP data from global JS variables
    const categoryLabels = JSON.parse(dataEl.dataset.categoryLabels || '[]');
    const categoryTotals = JSON.parse(dataEl.dataset.categoryTotals || '[]');
    const trendLabels = JSON.parse(dataEl.dataset.trendLabels || '[]');
    const trendValues = JSON.parse(dataEl.dataset.trendValues || '[]');

    // CATEGORY PIE CHART
if (document.getElementById("categoryChart")) {
    new Chart(document.getElementById("categoryChart"), {
        type: 'pie',
        data: {
            labels: categoryLabels,
            datasets: [{
                data: categoryTotals,
                backgroundColor: ['#ff6384','#36a2eb','#ffce56','#4bc0c0','#9966ff']
            }]
        },
            options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top'
                }
            }
        }
    });
}


    // MONTHLY TREND BAR CHART
    if (document.getElementById("trendChart")) {
        new Chart(document.getElementById("trendChart"), {
            type: 'bar',
            data: {
                labels: trendLabels,
                datasets: [{
                    label: "Monthly Expense",
                    data: trendValues,
                    backgroundColor: '#36a2eb'
                }]
            },
            options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top'
                }
            }
        }
        });
    }

});
