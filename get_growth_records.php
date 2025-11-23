<?php
session_start();
require_once 'config.php';
require_once 'growth.php';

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
$growth = new Growth();
$records = $growth->getChildGrowthRecords($childId);

if (empty($records)) {
    echo '<tr><td colspan="7" style="text-align: center;">No growth records found</td></tr>';
} else {
    foreach ($records as $record) {
        $statusClass = strtolower(str_replace(' ', '-', $record['nutritional_status'] ?? 'unknown'));
        $formattedName = getFormattedName(
            $record['recorded_by_name'] ?? 'N/A',
            $record['recorded_by_role'] ?? 'admin'
        );
        
        echo '<tr>';
        echo '<td>' . htmlspecialchars(date('M d, Y', strtotime($record['record_date']))) . '</td>';
        echo '<td>' . htmlspecialchars($record['weight_kg']) . '</td>';
        echo '<td>' . htmlspecialchars($record['height_cm']) . '</td>';
        echo '<td>' . htmlspecialchars(isset($record['bmi']) ? round($record['bmi'], 2) : 'N/A') . '</td>';
        echo '<td><span class="status-badge status-' . $statusClass . '">' . htmlspecialchars($record['nutritional_status'] ?? 'N/A') . '</span></td>';
        echo '<td>' . htmlspecialchars($formattedName) . '</td>';
        echo '<td>' . htmlspecialchars($record['remarks'] ?? '') . '</td>';
        echo '</tr>';
    }
}
?>
