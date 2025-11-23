<?php
session_start();
require_once 'config.php';
require_once 'auth.php';
require_once 'child.php';
require_once 'immunization.php';
require_once 'growth.php';

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Get user data
$childObj = new Child();
$children = $childObj->getAllChildren();
$totalChildren = count($children);

// Get immunization data
$immunization = new Immunization();
$upcomingVaccines = $immunization->getUpcomingImmunizations();
$upcomingCount = count($upcomingVaccines);

// Get growth/nutritional data
$growth = new Growth();
$allRecords = $growth->getAllGrowthRecords();

// Initialize nutritional stats
$nutritionalStats = [
    'Underweight' => 0,
    'Normal' => 0,
    'Overweight' => 0,
    'Obese' => 0
];

// Count nutritional status from records
foreach ($allRecords as $record) {
    $status = $record['nutritional_status'] ?? 'Normal';
    if (isset($nutritionalStats[$status])) {
        $nutritionalStats[$status]++;
    }
}

// Calculate at-risk total (Underweight + Overweight + Obese)
$atRiskTotal = $nutritionalStats['Underweight'] + $nutritionalStats['Overweight'] + $nutritionalStats['Obese'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BCHIS</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <?php include 'includes/header.php'; ?>
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <div class="dashboard-header">
            <h1>Dashboard</h1>
            <p>Welcome, <?php echo $_SESSION['full_name']; ?>!</p>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👶</div>
                <div class="stat-info">
                    <h3><?php echo $totalChildren; ?></h3>
                    <p>Total Children</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">💉</div>
                <div class="stat-info">
                    <h3><?php echo $upcomingCount; ?></h3>
                    <p>Upcoming Vaccines</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-info">
                    <h3><?php echo $nutritionalStats['Normal']; ?></h3>
                    <p>Normal Status</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">⚠️</div>
                <div class="stat-info">
                    <h3><?php echo $atRiskTotal; ?></h3>
                    <p>At-Risk Children</p>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="dashboard-grid">
            <!-- Age Distribution Chart -->
            <div class="dashboard-card">
                <h2>Age Distribution</h2>
                <canvas id="ageChart" style="max-height: 300px;"></canvas>
            </div>

            <!-- Nutritional Status Chart -->
            <div class="dashboard-card">
                <h2>Nutritional Status</h2>
                <canvas id="nutritionalChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </main>

    <script>
        // Age Distribution Chart
        const ageCtx = document.getElementById('ageChart').getContext('2d');
        new Chart(ageCtx, {
            type: 'doughnut',
            data: {
                labels: ['Infant (0-1)', 'Toddler (1-3)', 'Preschool (3-5)', 'School Age (5+)'],
                datasets: [{
                    data: [
                        <?php
                        // Count children by age group
                        $infantCount = 0;
                        $toddlerCount = 0;
                        $preschoolCount = 0;
                        $schoolCount = 0;

                        if (!empty($children)) {
                            foreach ($children as $child) {
                                // Using birth_date
                                $birthDate = strtotime($child['birth_date']);
                                $today = time();
                                $ageInSeconds = $today - $birthDate;
                                $ageInYears = $ageInSeconds / (365.25 * 24 * 60 * 60);

                                if ($ageInYears < 1) {
                                    $infantCount++;
                                } else if ($ageInYears < 3) {
                                    $toddlerCount++;
                                } else if ($ageInYears < 5) {
                                    $preschoolCount++;
                                } else {
                                    $schoolCount++;
                                }
                            }
                        }

                        echo $infantCount . ', ' . $toddlerCount . ', ' . $preschoolCount . ', ' . $schoolCount;
                        ?>
                    ],
                    backgroundColor: ['#3498db', '#2ecc71', '#f39c12', '#9b59b6']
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


        // Nutritional Status Chart
        const nutritionalCtx = document.getElementById('nutritionalChart').getContext('2d');
        new Chart(nutritionalCtx, {
            type: 'bar',
            data: {
                labels: ['Underweight', 'Normal', 'Overweight', 'Obese'],
                datasets: [{
                    label: 'Number of Children',
                    data: [
                        <?php echo $nutritionalStats['Underweight']; ?>,
                        <?php echo $nutritionalStats['Normal']; ?>,
                        <?php echo $nutritionalStats['Overweight']; ?>,
                        <?php echo $nutritionalStats['Obese']; ?>
                    ],
                    backgroundColor: ['#f39c12', '#27ae60', '#3498db', '#e74c3c'],
                    borderColor: ['#e67e22', '#229954', '#2980b9', '#c0392b'],
                    borderWidth: 1,
                    fill: true,
                    tension: 0,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: true
                    },
                    filler: {
                        propagate: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        },
                        grid: {
                            display: false,
                            drawBorder: false
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        }
                    }
                }
            }
        });
    </script>

    <script src="js/mobile-menu.js"></script>
</body>

</html>