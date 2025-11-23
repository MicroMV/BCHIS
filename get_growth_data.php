<?php
session_start();
require_once 'growth.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$child_id = $_GET['child_id'] ?? 0;

$growthManager = new Growth();
$records = $growthManager->getChildGrowthRecords($child_id);

$dates = [];
$weights = [];
$heights = [];

foreach ($records as $record) {
    $dates[] = date('M Y', strtotime($record['record_date']));
    $weights[] = $record['weight_kg'];
    $heights[] = $record['height_cm'];
}

// Reverse arrays to show chronological order
$dates = array_reverse($dates);
$weights = array_reverse($weights);
$heights = array_reverse($heights);

echo json_encode([
    'dates' => $dates,
    'weights' => $weights,
    'heights' => $heights
]);
?>
