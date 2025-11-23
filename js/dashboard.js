document.addEventListener('DOMContentLoaded', function() {
    loadDashboardData();
});

async function loadDashboardData() {
    try {
        const response = await fetch('dashboard_api.php');
        const data = await response.json();

        // Update stat cards
        document.getElementById('totalChildren').textContent = data.total_children || 0;
        document.getElementById('upcomingVaccines').textContent = data.upcoming_immunizations || 0;
        document.getElementById('recentConsultations').textContent = data.recent_consultations || 0;

        // Calculate underweight children
        let underweightCount = 0;
        if (data.nutritional_status && Array.isArray(data.nutritional_status)) {
            data.nutritional_status.forEach(status => {
                if (status.nutritional_status === 'Underweight' || status.nutritional_status === 'Severely Underweight') {
                    underweightCount += parseInt(status.count);
                }
            });
        }
        document.getElementById('atRiskChildren').textContent = underweightCount;

        // Create charts
        if (typeof Chart !== 'undefined') {
            if (data.age_groups) {
                createAgeChart(data.age_groups);
            }
            if (data.nutritional_status) {
                createNutritionChart(data.nutritional_status);
            }
        }

    } catch (error) {
        console.error('Error loading dashboard data:', error);
        document.getElementById('totalChildren').textContent = '0';
        document.getElementById('upcomingVaccines').textContent = '0';
        document.getElementById('recentConsultations').textContent = '0';
        document.getElementById('atRiskChildren').textContent = '0';
    }
}

function createAgeChart(ageData) {
    const ctx = document.getElementById('ageChart');
    if (!ctx) {
        console.error('Age chart canvas not found');
        return;
    }

    try {
        if (window.ageChartInstance) {
            window.ageChartInstance.destroy();
        }

        window.ageChartInstance = new Chart(ctx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Infants (0-1)', 'Preschool (1-5)', 'School Age (6-12)'],
                datasets: [{
                    data: [
                        ageData.infants || 0,
                        ageData.preschool || 0,
                        ageData.school_age || 0
                    ],
                    backgroundColor: ['#3498db', '#2ecc71', '#f39c12']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    } catch (error) {
        console.error('Error creating age chart:', error);
    }
}

function createNutritionChart(nutritionData) {
    const ctx = document.getElementById('nutritionChart');
    if (!ctx) {
        console.error('Nutrition chart canvas not found');
        return;
    }

    if (!nutritionData || nutritionData.length === 0) {
        return;
    }

    try {
        if (window.nutritionChartInstance) {
            window.nutritionChartInstance.destroy();
        }

        const labels = nutritionData.map(item => item.nutritional_status);
        const counts = nutritionData.map(item => parseInt(item.count) || 0);

        // Define colors for each status
        const colorMap = {
            'Severely Underweight': '#e74c3c',
            'Underweight': '#f39c12',
            'Normal': '#2ecc71',
            'Overweight': '#3498db',
            'Obese': '#e74c3c'
        };

        const backgroundColor = labels.map(label => colorMap[label] || '#95a5a6');

        window.nutritionChartInstance = new Chart(ctx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Number of Children',
                    data: counts,
                    backgroundColor: backgroundColor
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    } catch (error) {
        console.error('Error creating nutrition chart:', error);
    }
}

