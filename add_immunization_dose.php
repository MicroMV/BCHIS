<?php
session_start();
require_once 'config.php';
require_once 'auth.php';

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

try {
    $child_id = intval($_POST['child_id']);
    $vaccine_name = $_POST['vaccine_name'];
    $dose_number = intval($_POST['dose_number']);
    $status = $_POST['status'];
    $remarks = $_POST['remarks'] ?? '';

    $database = new Database();
    $pdo = $database->connect();

    // PENDING STATUS
    if ($status === 'pending') {
        $scheduled_date = $_POST['scheduled_date'] ?? null;
        
        if (!$scheduled_date) {
            echo json_encode(['success' => false, 'message' => 'Scheduled date is required for pending status']);
            exit;
        }

        // Add pending dose with NULL date_administered
        $stmt = $pdo->prepare("INSERT INTO immunizations
            (child_id, vaccine_name, dose_number, date_administered, next_dose_date, status, remarks, created_at)
            VALUES (?, ?, ?, NULL, ?, 'pending', ?, NOW())");
        
        $stmt->execute([
            $child_id,
            $vaccine_name,
            $dose_number,
            $scheduled_date,
            $remarks
        ]);

        $message = "Scheduled: $vaccine_name Dose $dose_number on " . date('M d, Y', strtotime($scheduled_date));
        
        // Auto-schedule remaining doses
        $auto_doses = [];
        $current_date = $scheduled_date;

        for ($i = $dose_number + 1; $i <= 10; $i++) {
            $stmt = $pdo->prepare("SELECT minimum_interval_weeks FROM vaccine_schedule
                WHERE vaccine_name = ? AND dose_number = ?");
            $stmt->execute([$vaccine_name, $i]);
            $nextDose = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$nextDose || !$nextDose['minimum_interval_weeks']) {
                break;
            }

            $weeks = intval($nextDose['minimum_interval_weeks']);
            $nextDate = new DateTime($current_date);
            $nextDate->add(new DateInterval('P' . $weeks . 'W'));
            $next_dose_date = $nextDate->format('Y-m-d');

            $stmt = $pdo->prepare("INSERT INTO immunizations
                (child_id, vaccine_name, dose_number, date_administered, next_dose_date, status, remarks, created_at)
                VALUES (?, ?, ?, NULL, ?, 'pending', 'Auto-scheduled', NOW())");
            
            $stmt->execute([
                $child_id,
                $vaccine_name,
                $i,
                $next_dose_date
            ]);

            $auto_doses[] = $i . " (" . date('M d', strtotime($next_dose_date)) . ")";
            $current_date = $next_dose_date;
        }

        if (!empty($auto_doses)) {
            $message .= " | Auto-scheduled: Dose " . implode(", Dose ", $auto_doses);
        }

        echo json_encode([
            'success' => true,
            'message' => $message
        ]);

    } else {
        // COMPLETED STATUS
        $date_administered = $_POST['date_administered'] ?? date('Y-m-d');

        // Add completed dose
        $stmt = $pdo->prepare("INSERT INTO immunizations
            (child_id, vaccine_name, dose_number, date_administered, administered_by, status, remarks, created_at)
            VALUES (?, ?, ?, ?, ?, 'completed', ?, NOW())");
        
        $stmt->execute([
            $child_id,
            $vaccine_name,
            $dose_number,
            $date_administered,
            $_SESSION['user_id'],
            $remarks
        ]);

        $message = "Added: $vaccine_name Dose $dose_number on " . date('M d, Y', strtotime($date_administered));
        
        // Auto-schedule remaining doses
        $auto_doses = [];
        $current_date = $date_administered;

        for ($i = $dose_number + 1; $i <= 10; $i++) {
            $stmt = $pdo->prepare("SELECT minimum_interval_weeks FROM vaccine_schedule
                WHERE vaccine_name = ? AND dose_number = ?");
            $stmt->execute([$vaccine_name, $i]);
            $nextDose = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$nextDose || !$nextDose['minimum_interval_weeks']) {
                break;
            }

            $weeks = intval($nextDose['minimum_interval_weeks']);
            $nextDate = new DateTime($current_date);
            $nextDate->add(new DateInterval('P' . $weeks . 'W'));
            $next_dose_date = $nextDate->format('Y-m-d');

            $stmt = $pdo->prepare("INSERT INTO immunizations
                (child_id, vaccine_name, dose_number, date_administered, next_dose_date, status, remarks, created_at)
                VALUES (?, ?, ?, NULL, ?, 'pending', 'Auto-scheduled', NOW())");
            
            $stmt->execute([
                $child_id,
                $vaccine_name,
                $i,
                $next_dose_date
            ]);

            $auto_doses[] = $i . " (" . date('M d', strtotime($next_dose_date)) . ")";
            $current_date = $next_dose_date;
        }

        if (!empty($auto_doses)) {
            $message .= " | Auto-scheduled: Dose " . implode(", Dose ", $auto_doses);
        }

        echo json_encode([
            'success' => true,
            'message' => $message
        ]);
    }

} catch (Exception $e) {
    error_log("Error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
