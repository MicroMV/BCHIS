<?php
session_start();
require_once 'config.php';
require_once 'immunization.php';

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
$immunization = new Immunization();
$records = $immunization->getChildImmunizations($childId);

if (empty($records)) {
    echo '<tr><td colspan="7" style="text-align: center;">No immunization records found</td></tr>';
} else {
    foreach ($records as $imm) {
        $status = $imm['status'] ?? 'pending';
        $formattedName = getFormattedName(
            $imm['administered_by_name'] ?? 'N/A',
            $imm['administered_by_role'] ?? 'admin'
        );
        
        echo '<tr>';
        echo '<td>' . htmlspecialchars($imm['vaccine_name'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars('Dose ' . ($imm['dose_number'] ?? '')) . '</td>';
        echo '<td>' . (isset($imm['date_administered']) ? htmlspecialchars(date('M d, Y', strtotime($imm['date_administered']))) : 'Pending') . '</td>';
        echo '<td>' . htmlspecialchars($formattedName) . '</td>';
        echo '<td>' . (isset($imm['next_dose_date']) && $imm['next_dose_date'] ? htmlspecialchars(date('M d, Y', strtotime($imm['next_dose_date']))) : '-') . '</td>';
        
        // Status with styling
        $statusClass = strtolower(str_replace(' ', '-', $status));
        echo '<td><span class="status-badge status-' . $statusClass . '">' . htmlspecialchars(ucfirst($status)) . '</span></td>';
        
        echo '<td>' . htmlspecialchars($imm['remarks'] ?? '') . '</td>';
        echo '</tr>';
    }
}
?>
