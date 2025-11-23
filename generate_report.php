<?php
session_start();
require_once 'config.php';
require_once 'auth.php';
require_once 'child.php';
require_once 'immunization.php';
require_once 'growth.php';
require_once 'health.php';

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$reportType = $_GET['type'] ?? 'childrensummary';

// Start HTML for report
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BCHIS - <?php echo ucfirst($reportType); ?> Report</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            padding: 20px;
        }

        .report-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .report-table th {
            background-color: #2c3e50;
            color: white;
            padding: 12px;
            text-align: left;
        }

        .report-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .report-table tr:hover {
            background-color: #f5f5f5;
        }

        .no-print {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="no-print">
        <button class="btn btn-primary" onclick="window.print()">Print Report</button>
        <button class="btn btn-secondary" onclick="window.close()">Close</button>
    </div>

    <div class="report-header">
        <h1>Barangay Child Health Information System</h1>
        <p>Report Generated: <?php echo date('F d, Y H:i A'); ?></p>
    </div>

    <?php
    if ($reportType === 'childrensummary') {
        // Children Summary Report
        $childObj = new Child();
        $allChildren = $childObj->getAllChildren();
    ?>
        <h2>Children Summary Report</h2>
        <p>Total Children Registered: <?php echo count($allChildren); ?></p>
        <table class="report-table">
            <thead>
                <tr>
                    <th>Child ID</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Guardian</th>
                    <th>Contact</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($allChildren as $child): ?>
                    <tr>
                        <td><?php echo $child['child_id']; ?></td>
                        <td><?php echo $child['first_name'] . ' ' . $child['last_name']; ?></td>
                        <td><?php echo $child['age_years'] . 'y ' . $child['age_months'] . 'm'; ?></td>
                        <td><?php echo $child['gender']; ?></td>
                        <td><?php echo $child['guardian_name']; ?></td>
                        <td><?php echo $child['guardian_contact']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php
    } elseif ($reportType === 'immunizationcoverage') {
        // Immunization Coverage Report
        $immunizationObj = new Immunization();
        $stats = $immunizationObj->getImmunizationStatistics();
    ?>
        <h2>Immunization Coverage Report</h2>
        <table class="report-table">
            <thead>
                <tr>
                    <th>Vaccine</th>
                    <th>Total Records</th>
                    <th>Completed</th>
                    <th>Pending</th>
                    <th>Coverage %</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stats as $stat): ?>
                    <tr>
                        <td><?php echo $stat['vaccine_name'] ?? 'N/A'; ?></td>
                        <td><?php echo $stat['total']; ?></td>
                        <td><?php echo $stat['completed']; ?></td>
                        <td><?php echo $stat['pending']; ?></td>
                        <td><?php echo $stat['total'] > 0 ? round(($stat['completed'] / $stat['total']) * 100, 2) : 0; ?>%</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php
    } elseif ($reportType === 'nutritionalstatus') {
        // Nutritional Status Report
        $growthObj = new Growth();
        $allGrowth = $growthObj->getAllGrowthRecords();

        $statuses = ['Underweight' => 0, 'Normal' => 0, 'Overweight' => 0, 'Obese' => 0];

        foreach ($allGrowth as $record) {
            $status = $record['nutritional_status'];
            if (isset($statuses[$status])) {
                $statuses[$status]++;
            }
        }
    ?>
        <h2>Nutritional Status Report</h2>
        <table class="report-table">
            <thead>
                <tr>
                    <th>Nutritional Status</th>
                    <th>Count</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = array_sum($statuses);
                foreach ($statuses as $status => $count):
                ?>
                    <tr>
                        <td><?php echo $status; ?></td>
                        <td><?php echo $count; ?></td>
                        <td><?php echo $total > 0 ? round(($count / $total) * 100, 2) : 0; ?>%</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php
    } elseif ($reportType === 'monthlyactivity') {
    // Monthly Activity Report - Current Month
    $database = new Database();
    $db = $database->connect();
    
    // Get counts for this month
    $newChildrenQuery = "SELECT COUNT(*) as count FROM children";
    $stmt = $db->prepare($newChildrenQuery);
    $stmt->execute();
    $totalChildren = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    $immunizationsQuery = "SELECT COUNT(*) as count FROM immunizations WHERE MONTH(date_administered) = MONTH(NOW()) AND YEAR(date_administered) = YEAR(NOW())";
    $stmt = $db->prepare($immunizationsQuery);
    $stmt->execute();
    $totalImmunizations = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    
    $growthQuery = "SELECT COUNT(*) as count FROM growth_records WHERE MONTH(record_date) = MONTH(NOW()) AND YEAR(record_date) = YEAR(NOW())";
    $stmt = $db->prepare($growthQuery);
    $stmt->execute();
    $totalGrowth = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    
    $healthQuery = "SELECT COUNT(*) as count FROM health_records WHERE MONTH(visit_date) = MONTH(NOW()) AND YEAR(visit_date) = YEAR(NOW())";
    $stmt = $db->prepare($healthQuery);
    $stmt->execute();
    $totalHealth = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    ?>
    <h2>Monthly Activity Report - <?php echo date('F Y'); ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin: 30px 0;">
        <div style="border: 1px solid #ddd; padding: 20px; border-radius: 8px; background-color: #f9f9f9;">
            <h3 style="margin: 0 0 10px 0;">Total Children Registered</h3>
            <p style="font-size: 32px; font-weight: bold; color: #2c3e50; margin: 0;"><?php echo $totalChildren ?? 0; ?></p>
        </div>
        
        <div style="border: 1px solid #ddd; padding: 20px; border-radius: 8px; background-color: #f9f9f9;">
            <h3 style="margin: 0 0 10px 0;">Immunizations This Month</h3>
            <p style="font-size: 32px; font-weight: bold; color: #27ae60; margin: 0;"><?php echo $totalImmunizations; ?></p>
        </div>
        
        <div style="border: 1px solid #ddd; padding: 20px; border-radius: 8px; background-color: #f9f9f9;">
            <h3 style="margin: 0 0 10px 0;">Growth Records This Month</h3>
            <p style="font-size: 32px; font-weight: bold; color: #3498db; margin: 0;"><?php echo $totalGrowth; ?></p>
        </div>
        
        <div style="border: 1px solid #ddd; padding: 20px; border-radius: 8px; background-color: #f9f9f9;">
            <h3 style="margin: 0 0 10px 0;">Consultations This Month</h3>
            <p style="font-size: 32px; font-weight: bold; color: #e74c3c; margin: 0;"><?php echo $totalHealth; ?></p>
        </div>
    </div>
    
    <h3>Monthly Summary</h3>
    <table class="report-table">
        <thead>
            <tr>
                <th>Activity Type</th>
                <th>Count</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Total Children in System</td>
                <td><?php echo $totalChildren ?? 0; ?></td>
                <td>Database</td>
            </tr>
            <tr>
                <td>Immunization Sessions This Month</td>
                <td><?php echo $totalImmunizations; ?></td>
                <td><?php echo $totalImmunizations > 0 ? '✓ Active' : 'No Activity'; ?></td>
            </tr>
            <tr>
                <td>Growth Monitoring This Month</td>
                <td><?php echo $totalGrowth; ?></td>
                <td><?php echo $totalGrowth > 0 ? '✓ Active' : 'No Activity'; ?></td>
            </tr>
            <tr>
                <td>Health Consultations This Month</td>
                <td><?php echo $totalHealth; ?></td>
                <td><?php echo $totalHealth > 0 ? '✓ Active' : 'No Activity'; ?></td>
            </tr>
            <tr style="background-color: #f0f0f0; font-weight: bold;">
                <td>Total Monthly Activities</td>
                <td><?php echo $totalImmunizations + $totalGrowth + $totalHealth; ?></td>
                <td>This Month</td>
            </tr>
        </tbody>
    </table>
    <?php
}
elseif ($reportType === 'consultations') {
        // Consultation History Report
        $healthObj = new Health();
        $allHealth = $healthObj->getAllHealthRecords();
    ?>
        <h2>Consultation History Report</h2>
        <table class="report-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Child</th>
                    <th>Visit Type</th>
                    <th>Chief Complaint</th>
                    <th>Provider</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($allHealth as $record): ?>
                    <tr>
                        <td><?php echo date('M d, Y', strtotime($record['visit_date'])); ?></td>
                        <td><?php echo ($record['first_name'] ?? '') . ' ' . ($record['last_name'] ?? ''); ?></td>
                        <td><?php echo $record['visit_type']; ?></td>
                        <td><?php echo $record['chief_complaint']; ?></td>
                        <td><?php echo $record['provider_name'] ?? 'N/A'; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php
    } elseif ($reportType === 'atrisk') {
        // At-Risk Children Report
        $childObj = new Child();
        $growthObj = new Growth();
        $immunizationObj = new Immunization();

        $allChildren = $childObj->getAllChildren();
        $atRiskChildren = [];

        foreach ($allChildren as $child) {
            $childId = $child['child_id'];
            $latestGrowth = $growthObj->getLatestGrowthRecord($childId);
            $immunizations = $immunizationObj->getChildImmunizations($childId);

            $isAtRisk = false;
            $reasons = [];

            // Check nutritional status
            if ($latestGrowth && in_array($latestGrowth['nutritional_status'], ['Underweight', 'Overweight', 'Obese'])) {
                $isAtRisk = true;
                $reasons[] = 'Nutritional Issue: ' . $latestGrowth['nutritional_status'];
            }

            // Check immunization compliance
            $pendingVaccines = array_filter($immunizations, fn($imm) => $imm['status'] === 'pending');
            if (count($pendingVaccines) > 2) {
                $isAtRisk = true;
                $reasons[] = 'Pending Vaccines: ' . count($pendingVaccines);
            }

            if ($isAtRisk) {
                $child['reasons'] = implode(', ', $reasons);
                $atRiskChildren[] = $child;
            }
        }
    ?>
        <h2>At-Risk Children Report</h2>
        <table class="report-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Guardian</th>
                    <th>Risk Factors</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($atRiskChildren as $child): ?>
                    <tr>
                        <td><?php echo $child['first_name'] . ' ' . $child['last_name']; ?></td>
                        <td><?php echo $child['age_years'] . 'y ' . $child['age_months'] . 'm'; ?></td>
                        <td><?php echo $child['guardian_name']; ?></td>
                        <td><?php echo $child['reasons']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php
    }
    ?>

</body>

</html>