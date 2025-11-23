<?php
session_start();
require_once 'config.php';
require_once 'health.php';

function getRoleExtension($role) {
    $extensions = [
        'doctor'       => 'Dr.',
        'nurse'        => 'RN.',
        'health_worker'=> 'BHW',
        'midwife'      => 'R.M',
        'admin'        => 'Admin'
    ];
    return $extensions[strtolower($role)] ?? '';
}

function getFormattedName($fullName, $role) {
    $extension = getRoleExtension($role);
    if ($extension && $role !== 'admin') {
        return $extension . ' ' . $fullName;
    }
    return $fullName;
}

$childId = $_GET['childid'] ?? 0;
$health = new Health();
$records = $health->getChildHealthRecords($childId);

if (empty($records)) {
    echo '<tr><td colspan="10" style="text-align: center;">No health records found</td></tr>';
} else {
    foreach ($records as $record) {
        $formattedName = getFormattedName(
            $record['provider_name'] ?? 'N/A',
            $record['provider_role'] ?? 'admin'
        );
        
        echo '<tr>';
        echo '<td>' . htmlspecialchars(date('M d, Y', strtotime($record['visit_date']))) . '</td>';
        echo '<td>' . htmlspecialchars($record['visit_type'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($record['chief_complaint'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($record['findings'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($record['temperature'] ?? 'N/A') . '</td>';
        echo '<td>' . htmlspecialchars($record['blood_pressure'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($record['allergies'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($record['medications'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($formattedName) . '</td>';
        echo '<td>' . htmlspecialchars($record['remarks'] ?? '') . '</td>';
        echo '</tr>';
    }
}
?>
