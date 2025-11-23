<?php
session_start();
require_once 'config.php';
require_once 'auth.php';

header('Content-Type: application/json');

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

try {
    $immunization_id = intval($_POST['immunization_id']);
    
    if (!$immunization_id) {
        echo json_encode(['success' => false, 'message' => 'Invalid immunization ID']);
        exit;
    }

    $database = new Database();
    $pdo = $database->connect();
    
    // Get the current user's ID and username
    $user_id = $_SESSION['user_id'];
    
    // Get user information
    $stmt = $pdo->prepare("SELECT full_name FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'User not found']);
        exit;
    }
    
    // Update the immunization record
    $stmt = $pdo->prepare("UPDATE immunizations 
                          SET date_administered = NOW(), 
                              administered_by = ?,
                              status = 'completed'
                          WHERE immunization_id = ?");
    
    $stmt->execute([$user_id, $immunization_id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Immunization marked as done by ' . $user['full_name'],
        'administered_by' => $user['full_name'],
        'date_administered' => date('M d, Y')
    ]);

} catch (Exception $e) {
    error_log("Error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
