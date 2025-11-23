<?php
// update_child.php
session_start();
require_once 'child.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $child_id = $input['child_id'];
    unset($input['child_id']);
    
    $childManager = new Child();
    
    if ($childManager->updateChild($child_id, $input)) {
        echo json_encode(['success' => true, 'message' => 'Child updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update child']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
