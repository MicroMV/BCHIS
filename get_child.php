<?php
session_start();
require_once 'child.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$child_id = $_GET['id'] ?? 0;

$childManager = new Child();
$child = $childManager->getChildById($child_id);

if ($child) {
    echo json_encode($child);
} else {
    echo json_encode(['error' => 'Child not found']);
}
?>
