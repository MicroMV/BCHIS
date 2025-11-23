<?php
session_start();
require_once 'auth.php';
require_once 'health.php';

header('Content-Type: application/json');

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'child_id' => $_POST['child_id'],
        'visit_date' => $_POST['visit_date'],
        'visit_type' => $_POST['visit_type'],
        'chief_complaint' => $_POST['chief_complaint'],
        'findings' => $_POST['findings'] ?? '',
        'blood_pressure' => $_POST['blood_pressure'] ?? '',
        'temperature' => $_POST['temperature'] ?? 0,
        'allergies' => $_POST['allergies'] ?? '',
        'medications' => $_POST['medications'] ?? '',
        'remarks' => $_POST['remarks'] ?? ''
    ];
    
    $health = new Health();
    if ($health->addHealthRecord($data)) {
        echo json_encode(['success' => true, 'message' => 'Health record added']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add']);
    }
}
?>
