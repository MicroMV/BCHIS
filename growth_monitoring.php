<?php
session_start();
require_once 'config.php';
require_once 'auth.php';
require_once 'growth.php';


function getRoleExtension($role)
{
    $extensions = [
        'doctor'       => 'Dr.',
        'nurse'        => 'RN.',
        'health_worker' => 'BHW',
        'midwife'      => 'R.M',
        'admin'        => 'Admin'
    ];
    return $extensions[strtolower($role)] ?? '';
}


function getFormattedName($fullName, $role)
{
    $extension = getRoleExtension($role);
    if ($extension && $role !== 'admin') {
        return $extension . ' ' . $fullName;
    }
    return $fullName;
}

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}


$growth = new Growth();

// Get all growth records
$allRecords = $growth->getAllGrowthRecords();

// Count nutritional status
$nutritionalStats = [
    'Underweight' => 0,
    'Normal' => 0,
    'Overweight' => 0,
    'Obese' => 0
];

foreach ($allRecords as $record) {
    $status = $record['nutritional_status'] ?? 'Normal';
    if (isset($nutritionalStats[$status])) {
        $nutritionalStats[$status]++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Growth Monitoring - BCHIS</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <?php include 'includes/header.php'; ?>
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <div class="page-header">
            <h1>Growth Monitoring</h1>
        </div>

        <!-- Dashboard Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-info">
                    <h3><?php echo count($allRecords); ?></h3>
                    <p>Total Records</p>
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
                <div class="stat-icon">😟</div>
                <div class="stat-info">
                    <h3><?php echo $nutritionalStats['Underweight']; ?></h3>
                    <p>Underweight</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⚠️</div>
                <div class="stat-info">
                    <h3><?php echo $nutritionalStats['Overweight'] + $nutritionalStats['Obese']; ?></h3>
                    <p>Overweight/Obese</p>
                </div>
            </div>
        </div>

        <!-- Charts and Status List Grid -->
        <div class="dashboard-grid">
            <!-- Nutritional Status Chart -->
            <div class="dashboard-card">
                <h2>Nutritional Status Distribution</h2>
                <canvas id="nutritionalChart" style="max-height: 300px;"></canvas>
            </div>

            <!-- Status Breakdown List -->
            <div class="dashboard-card">
                <h2>Status Breakdown</h2>
                <div style="padding: 20px 0;">
                    <!-- Underweight -->
                    <div style="margin-bottom: 20px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <span style="font-weight: 600; color: #f39c12;">Underweight</span>
                            <span style="background-color: #fff3cd; color: #856404; padding: 4px 12px; border-radius: 20px; font-weight: 600;">
                                <?php echo $nutritionalStats['Underweight']; ?>
                            </span>
                        </div>
                        <div style="width: 100%; background-color: #e9ecef; border-radius: 8px; height: 24px; overflow: hidden;">
                            <div style="width: <?php echo count($allRecords) > 0 ? ($nutritionalStats['Underweight'] / count($allRecords)) * 100 : 0; ?>%; background-color: #f39c12; height: 100%; display: flex; align-items: center; justify-content: center; color: white; font-size: 12px; font-weight: 600;">
                                <?php echo count($allRecords) > 0 ? round(($nutritionalStats['Underweight'] / count($allRecords)) * 100) : 0; ?>%
                            </div>
                        </div>
                    </div>

                    <!-- Normal -->
                    <div style="margin-bottom: 20px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <span style="font-weight: 600; color: #27ae60;">Normal</span>
                            <span style="background-color: #d4edda; color: #155724; padding: 4px 12px; border-radius: 20px; font-weight: 600;">
                                <?php echo $nutritionalStats['Normal']; ?>
                            </span>
                        </div>
                        <div style="width: 100%; background-color: #e9ecef; border-radius: 8px; height: 24px; overflow: hidden;">
                            <div style="width: <?php echo count($allRecords) > 0 ? ($nutritionalStats['Normal'] / count($allRecords)) * 100 : 0; ?>%; background-color: #27ae60; height: 100%; display: flex; align-items: center; justify-content: center; color: white; font-size: 12px; font-weight: 600;">
                                <?php echo count($allRecords) > 0 ? round(($nutritionalStats['Normal'] / count($allRecords)) * 100) : 0; ?>%
                            </div>
                        </div>
                    </div>

                    <!-- Overweight -->
                    <div style="margin-bottom: 20px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <span style="font-weight: 600; color: #3498db;">Overweight</span>
                            <span style="background-color: #d1ecf1; color: #0c5460; padding: 4px 12px; border-radius: 20px; font-weight: 600;">
                                <?php echo $nutritionalStats['Overweight']; ?>
                            </span>
                        </div>
                        <div style="width: 100%; background-color: #e9ecef; border-radius: 8px; height: 24px; overflow: hidden;">
                            <div style="width: <?php echo count($allRecords) > 0 ? ($nutritionalStats['Overweight'] / count($allRecords)) * 100 : 0; ?>%; background-color: #3498db; height: 100%; display: flex; align-items: center; justify-content: center; color: white; font-size: 12px; font-weight: 600;">
                                <?php echo count($allRecords) > 0 ? round(($nutritionalStats['Overweight'] / count($allRecords)) * 100) : 0; ?>%
                            </div>
                        </div>
                    </div>

                    <!-- Obese -->
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <span style="font-weight: 600; color: #e74c3c;">Obese</span>
                            <span style="background-color: #f8d7da; color: #721c24; padding: 4px 12px; border-radius: 20px; font-weight: 600;">
                                <?php echo $nutritionalStats['Obese']; ?>
                            </span>
                        </div>
                        <div style="width: 100%; background-color: #e9ecef; border-radius: 8px; height: 24px; overflow: hidden;">
                            <div style="width: <?php echo count($allRecords) > 0 ? ($nutritionalStats['Obese'] / count($allRecords)) * 100 : 0; ?>%; background-color: #e74c3c; height: 100%; display: flex; align-items: center; justify-content: center; color: white; font-size: 12px; font-weight: 600;">
                                <?php echo count($allRecords) > 0 ? round(($nutritionalStats['Obese'] / count($allRecords)) * 100) : 0; ?>%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Records Table -->
        <div class="table-container" style="margin-top: 30px;">
            <h2 style="margin-bottom: 20px; color: var(--primary-color); font-size: 20px;">All Growth Records</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Child Name</th>
                        <th>Date</th>
                        <th>Weight (kg)</th>
                        <th>Height (cm)</th>
                        <th>BMI</th>
                        <th>Nutritional Status</th>
                        <th>Recorded By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($allRecords)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">No growth records found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($allRecords as $record): ?>
                            <tr>
                                <td><?php echo $record['childname']; ?></td>
                                <td><?php echo date('M d, Y', strtotime($record['record_date'])); ?></td>
                                <td><?php echo $record['weight_kg']; ?></td>
                                <td><?php echo $record['height_cm']; ?></td>
                                <td><?php echo round($record['bmi'], 2); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $record['nutritional_status'])); ?>">
                                        <?php echo $record['nutritional_status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    if (isset($record['recorded_by_name']) && !empty($record['recorded_by_name'])) {
                                        $role = $record['recorded_by_role'] ?? 'admin';
                                        $formattedName = getFormattedName($record['recorded_by_name'], $role);
                                        echo htmlspecialchars($formattedName);
                                    } else {
                                        echo 'N/A';
                                    }
                                    ?>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script>
        // Nutritional Status Bar Chart
        const ctx = document.getElementById('nutritionalChart').getContext('2d');
        new Chart(ctx, {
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
                    backgroundColor: [
                        '#f39c12', // Orange - Underweight
                        '#27ae60', // Green - Normal
                        '#3498db', // Blue - Overweight
                        '#e74c3c' // Red - Obese
                    ],
                    borderColor: [
                        '#e67e22',
                        '#229954',
                        '#2980b9',
                        '#c0392b'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        },
                        grid: {
                            display: false 
                        }
                    },
                    x: {
                        grid: {
                            display: false 
                        }
                    }
                }
            }
        });
    </script>

    <script src="js/mobile-menu.js"></script>
</body>

</html>