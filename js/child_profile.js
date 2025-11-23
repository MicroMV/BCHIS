
function openTab(tabName) {
    // Hide all tab contents
    const contents = document.getElementsByClassName('tab-content');
    for (let content of contents) {
        content.classList.remove('active');
    }

    // Remove active from all buttons
    const buttons = document.getElementsByClassName('tab-btn');
    for (let button of buttons) {
        button.classList.remove('active');
    }

    // Show selected tab
    const selectedTab = document.getElementById(tabName);
    if (selectedTab) {
        selectedTab.classList.add('active');
    }

    // Highlight the button with data-tab matching
    const selectedBtn = document.querySelector(`[data-tab="${tabName}"]`);
    if (selectedBtn) {
        selectedBtn.classList.add('active');
    }
}

// Refresh growth table
function refreshGrowthTable() {
    const params = new URLSearchParams(window.location.search);
    const childId = params.get('id');
    if (!childId) return;

    fetch(`get_growth_records.php?childid=${childId}`)
        .then(response => response.text())
        .then(html => {
            const tbody = document.querySelector('#growthTableBody');
            if (tbody) tbody.innerHTML = html;
        })
        .catch(error => console.error('Growth refresh error:', error));
}

// Refresh health table
function refreshHealthTable() {
    const params = new URLSearchParams(window.location.search);
    const childId = params.get('id');
    if (!childId) return;

    fetch(`get_health_records.php?childid=${childId}`)
        .then(response => response.text())
        .then(html => {
            const tbody = document.querySelector('#healthTableBody');
            if (tbody) tbody.innerHTML = html;
        })
        .catch(error => console.error('Health refresh error:', error));
}

// Refresh immunization table
function refreshImmunizationTable() {
    const params = new URLSearchParams(window.location.search);
    const childId = params.get('id');
    if (!childId) return;

    fetch(`get_immunization_records.php?childid=${childId}`)
        .then(response => response.text())
        .then(html => {
            const tbody = document.querySelector('#immunizationTableBody');
            if (tbody) tbody.innerHTML = html;
        })
        .catch(error => console.error('Immunization refresh error:', error));
}

// Create growth chart
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('growthChart');
    if (ctx) {
        createGrowthChart();
    }

    // Load all tables on page load
    refreshGrowthTable();
    refreshHealthTable();
    refreshImmunizationTable();
});

// Fetch growth data and create chart
async function createGrowthChart() {
    const urlParams = new URLSearchParams(window.location.search);
    const childId = urlParams.get('id');

    try {
        const response = await fetch(`getgrowthdata.php?child_id=${childId}`);
        const data = await response.json();

        const ctx = document.getElementById('growthChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.dates,
                datasets: [
                    {
                        label: 'Weight (kg)',
                        data: data.weights,
                        borderColor: '#3498db',
                        fill: false,
                    },
                    {
                        label: 'Height (cm)',
                        data: data.heights,
                        borderColor: '#2ecc71',
                        fill: false,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    } catch (error) {
        console.error('Error loading growth data:', error);
    }
}
// Modal Functions
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'block';
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'none';
    }
}

// Close modal when clicking outside
window.onclick = function (event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
}

// Initialize Growth Modal on page load
document.addEventListener('DOMContentLoaded', function () {
    const growthForm = document.getElementById('growthForm');
    const weightInput = document.getElementById('weight');
    const heightInput = document.getElementById('height');

    // BMI calculation event listeners
    if (weightInput) weightInput.addEventListener('input', calculateBMI);
    if (heightInput) heightInput.addEventListener('input', calculateBMI);

    // Form submission
    if (growthForm) {
        growthForm.addEventListener('submit', handleGrowthFormSubmit);
    }
});

// Calculate BMI
function calculateBMI() {
    const weight = parseFloat(document.getElementById('weight').value);
    const height = parseFloat(document.getElementById('height').value);

    if (weight > 0 && height > 0) {
        const heightM = height / 100;
        const bmi = (weight / (heightM * heightM)).toFixed(2);

        let status = '-';
        if (bmi < 18.5) {
            status = 'Underweight';
        } else if (bmi >= 18.5 && bmi < 25) {
            status = 'Normal';
        } else if (bmi >= 25 && bmi < 30) {
            status = 'Overweight';
        } else {
            status = 'Obese';
        }

        document.getElementById('bmiDisplay').value = bmi;
        document.getElementById('statusDisplay').value = status;
    } else {
        document.getElementById('bmiDisplay').value = '';
        document.getElementById('statusDisplay').value = '';
    }
}

// Handle Growth Form Submit
function handleGrowthFormSubmit(e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch('process_growth.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Growth record added successfully!');
                document.getElementById('growthForm').reset();
                document.getElementById('bmiDisplay').value = '';
                document.getElementById('statusDisplay').value = '';
                closeModal('growthModal');
                refreshGrowthTable();
                openTab('growth');
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

// Immunization Form Submit
document.addEventListener('DOMContentLoaded', function () {
    const immunizationForm = document.getElementById('immunizationForm');
    if (immunizationForm) {
        immunizationForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            try {
                const response = await fetch('add_immunization_dose.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    alert(result.message);
                    document.getElementById('immunizationForm').reset();
                    document.getElementById('dose_number').innerHTML = '<option value="">Select vaccine first</option>';
                    closeModal('immunizationModal');
                    refreshImmunizationTable();
                    openTab('immunization');
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
            }
        });
    }
});

// Health Form Submit
document.addEventListener('DOMContentLoaded', function () {
    const healthForm = document.getElementById('healthForm');
    if (healthForm) {
        healthForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('process_health.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Health record added successfully!');
                        healthForm.reset();
                        closeModal('healthModal');
                        refreshHealthTable();
                        openTab('illness');
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        });
    }
});


// Vaccine dose loading
function loadDoses() {
    const vaccineName = document.getElementById('vaccine_name').value;
    const doseSelect = document.getElementById('dose_number');

    const vaccineSchedule = {
        'BCG': [1],
        'Hepatitis B': [1, 2, 3],
        'DPT': [1, 2, 3],
        'DPT Booster': [1, 2, 3],
        'OPV': [1, 2, 3],
        'IPV': [1, 2],
        'PCV': [1, 2, 3],
        'PCV Booster': [1],
        'Measles': [1],
        'MMR': [1, 2]
    };

    doseSelect.innerHTML = '<option value="">Select Dose</option>';

    if (vaccineSchedule[vaccineName]) {
        vaccineSchedule[vaccineName].forEach(dose => {
            const option = document.createElement('option');
            option.value = dose;
            option.textContent = `Dose ${dose}`;
            doseSelect.appendChild(option);
        });
    }
}
// Initialize first tab on page load
document.addEventListener('DOMContentLoaded', function () {
    // Only set the first tab active if it's not already active
    const firstTab = document.querySelector('[data-tab="overview"]');
    const firstContent = document.getElementById('overview');

    if (firstTab && !firstTab.classList.contains('active')) {
        firstTab.classList.add('active');
    }
    if (firstContent && !firstContent.classList.contains('active')) {
        firstContent.classList.add('active');
    }
});

// Toggle date field based on status
function toggleDateField() {
    const status = document.getElementById('status').value;
    const dateAdminGroup = document.getElementById('dateAdministeredGroup');
    const scheduledDateGroup = document.getElementById('scheduledDateGroup');
    const dateAdminInput = document.getElementById('date_administered');
    const scheduledDateInput = document.getElementById('scheduled_date');

    if (status === 'pending') {
        // Show scheduled date, hide date administered
        dateAdminGroup.style.display = 'none';
        scheduledDateGroup.style.display = 'block';
        dateAdminInput.removeAttribute('required');
        scheduledDateInput.setAttribute('required', 'required');
    } else {
        // Show date administered, hide scheduled date
        dateAdminGroup.style.display = 'block';
        scheduledDateGroup.style.display = 'none';
        dateAdminInput.setAttribute('required', 'required');
        scheduledDateInput.removeAttribute('required');
    }
}

// Call on page load to set initial state
document.addEventListener('DOMContentLoaded', function () {
    toggleDateField();
});
