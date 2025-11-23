<?php
session_start();

// Error handling
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        'error' => "[$errno] $errstr",
        'total_children' => 0,
        'age_groups' => null,
        'nutritional_status' => [],
        'upcoming_immunizations' => 0,
        'recent_consultations' => 0
    ]);
    exit;
});

set_exception_handler(function($exception) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        'error' => $exception->getMessage(),
        'total_children' => 0,
        'age_groups' => null,
        'nutritional_status' => [],
        'upcoming_immunizations' => 0,
        'recent_consultations' => 0
    ]);
    exit;
});

require_once 'config.php';

// Check authentication
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$database = new Database();
$db = $database->connect();

if (!$db) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

$stats = [];

try {
    // Total children
    $query = "SELECT COUNT(*) as total FROM children";
    $stmt = $db->query($query);
    $result = $stmt->fetch();
    $stats['total_children'] = $result ? (int)$result['total'] : 0;

    // Children by age group
    $query = "SELECT
        SUM(CASE WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) < 1 THEN 1 ELSE 0 END) as infants,
        SUM(CASE WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 1 AND 5 THEN 1 ELSE 0 END) as preschool,
        SUM(CASE WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 6 AND 12 THEN 1 ELSE 0 END) as school_age
    FROM children";
    $stmt = $db->query($query);
    $stats['age_groups'] = $stmt->fetch();

    // Nutritional status
    $query = "SELECT nutritional_status, COUNT(*) as count
    FROM (
        SELECT gr.child_id, gr.nutritional_status
        FROM growth_records gr
        INNER JOIN (
            SELECT child_id, MAX(record_date) as max_date
            FROM growth_records
            GROUP BY child_id
        ) latest ON gr.child_id = latest.child_id AND gr.record_date = latest.max_date
    ) as latest_records
    GROUP BY nutritional_status";
    $stmt = $db->query($query);
    $stats['nutritional_status'] = $stmt->fetchAll();

    // Upcoming immunizations
    $query = "SELECT COUNT(*) as count
    FROM immunizations
    WHERE next_dose_date IS NOT NULL
    AND next_dose_date >= CURDATE()
    AND next_dose_date <= DATE_ADD(CURDATE(), INTERVAL 90 DAY)";
    $stmt = $db->query($query);
    $result = $stmt->fetch();
    $stats['upcoming_immunizations'] = $result ? (int)$result['count'] : 0;

    // Recent consultations
    $query = "SELECT COUNT(*) as count
    FROM health_records
    WHERE visit_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
    $stmt = $db->query($query);
    $result = $stmt->fetch();
    $stats['recent_consultations'] = $result ? (int)$result['count'] : 0;

    header('Content-Type: application/json');
    echo json_encode($stats);

} catch (Exception $e) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        'error' => $e->getMessage(),
        'total_children' => 0,
        'age_groups' => null,
        'nutritional_status' => [],
        'upcoming_immunizations' => 0,
        'recent_consultations' => 0
    ]);
}
?>
