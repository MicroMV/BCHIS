<?php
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
    
    $childManager = new Child();
    
    if ($childManager->deleteChild($child_id)) {
        echo json_encode(['success' => true, 'message' => 'Child deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete child']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
