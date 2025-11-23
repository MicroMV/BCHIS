<?php
session_start();
require_once 'auth.php';
require_once 'config.php';

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$database = new Database();
$db = $database->connect();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - BCHIS</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <div class="page-header">
            <h1>Reports & Analytics</h1>
        </div>

        <div class="reports-grid">
            <!-- Children Summary Report -->
            <div class="report-card">
                <h3>📊 Children Summary Report</h3>
                <p>Generate comprehensive report of all registered children</p>
                <button class="btn btn-primary" onclick="generateReport('childrensummary')">Generate</button>
            </div>

            <!-- Immunization Coverage Report -->
            <div class="report-card">
                <h3>💉 Immunization Coverage Report</h3>
                <p>View immunization statistics and coverage rates</p>
                <button class="btn btn-primary" onclick="generateReport('immunizationcoverage')">Generate</button>
            </div>

            <!-- Nutritional Status Report -->
            <div class="report-card">
                <h3>📈 Nutritional Status Report</h3>
                <p>Analyze nutritional status distribution</p>
                <button class="btn btn-primary" onclick="generateReport('nutritionalstatus')">Generate</button>
            </div>

            <!-- Consultation History Report -->
            <div class="report-card">
                <h3>🏥 Consultation History Report</h3>
                <p>Review consultation records and common illnesses</p>
                <button class="btn btn-primary" onclick="generateReport('consultations')">Generate</button>
            </div>

            <!-- Monthly Activity Report -->
            <div class="report-card">
                <h3>📅 Monthly Activity Report</h3>
                <p>Summary of monthly health center activities</p>
                <button class="btn btn-primary" onclick="generateReport('monthlyactivity')">Generate</button>
            </div>

            <!-- At-Risk Children Report -->
            <div class="report-card">
                <h3>⚠️ At-Risk Children Report</h3>
                <p>List of children requiring special attention</p>
                <button class="btn btn-primary" onclick="generateReport('atrisk')">Generate</button>
            </div>
        </div>

    </main>

    <script src="js/reports.js"></script>
    <script src="js/mobile-menu.js"></script>

</body>

</html>
