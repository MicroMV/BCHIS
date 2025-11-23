<?php
session_start();
require_once 'config.php';
require_once 'auth.php';
require_once 'growth.php';

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validate input data
        $child_id = $_POST['child_id'] ?? null;
        $record_date = $_POST['record_date'] ?? null;
        $weight_kg = $_POST['weight_kg'] ?? null;
        $height_cm = $_POST['height_cm'] ?? null;
        $remarks = $_POST['remarks'] ?? '';

        // Check for required fields
        if (!$child_id || !$record_date || !$weight_kg || !$height_cm) {
            echo json_encode(['success' => false, 'message' => 'Missing required fields']);
            exit;
        }

        $data = [
            'child_id' => $child_id,
            'record_date' => $record_date,
            'weight_kg' => $weight_kg,
            'height_cm' => $height_cm,
            'remarks' => $remarks
        ];

        $growth = new Growth();
        
        if ($growth->addGrowthRecord($data)) {
            echo json_encode(['success' => true, 'message' => 'Growth record added']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add record to database']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
    exit;
}
?>
