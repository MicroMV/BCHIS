<?php
session_start();
require_once 'config.php';
require_once 'auth.php';
require_once 'health.php';

function getRoleExtension($role)
{
    $extensions = [
        'doctor'       => 'Dr.',
        'nurse'        => 'RN.',
        'health_worker' => 'BHW',
        'midwife'      => 'R.M',
        'admin'        => 'Admin'
    ];
    return $extensions[strtolower($role)] ?? '';
}

function getFormattedName($fullName, $role)
{
    $extension = getRoleExtension($role);
    if ($extension && $role !== 'admin') {
        return $extension . ' ' . $fullName;
    }
    return $fullName;
}


// Display page
$health = new Health();
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($searchTerm) {
    $consultations = $health->searchConsultations($searchTerm);
} else {
    $consultations = $health->getAllConsultations();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultations - BCHIS</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <div class="page-header">
            <h1>Consultations</h1>
        </div>

        <!-- Search Section -->
        <div class="search-section" style="margin-bottom: 30px;">
            <form method="GET" action="consultations.php" style="display: flex; gap: 10px;">
                <input type="text"
                    name="search"
                    placeholder="Search by child name, chief complaint, or findings..."
                    value="<?php echo htmlspecialchars($searchTerm); ?>"
                    style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px;">
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if ($searchTerm): ?>
                    <a href="consultations.php" class="btn btn-secondary">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Results Info -->
        <?php if ($searchTerm): ?>
            <div style="margin-bottom: 15px; padding: 10px; background-color: #e3f2fd; border-radius: 5px;">
                <p>Found <strong><?php echo count($consultations); ?></strong> consultation(s) matching "<strong><?php echo htmlspecialchars($searchTerm); ?></strong>"</p>
            </div>
        <?php endif; ?>

        <!-- Consultations Table -->
        <div class="table-container">
            <?php if (empty($consultations)): ?>
                <div style="text-align: center; padding: 40px; color: #999;">
                    <p>No consultations found.</p>
                </div>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Child Name</th>
                            <th>Date</th>
                            <th>Visit Type</th>
                            <th>Chief Complaint</th>
                            <th>Temperature</th>
                            <th>Blood Pressure</th>
                            <th>Recorded By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($consultations as $consultation): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($consultation['first_name'] . ' ' . $consultation['last_name']); ?></strong>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($consultation['visit_date'])); ?></td>
                                <td><?php echo htmlspecialchars($consultation['visit_type']); ?></td>
                                <td><?php echo htmlspecialchars(substr($consultation['chief_complaint'], 0, 40)); ?><?php echo strlen($consultation['chief_complaint']) > 40 ? '...' : ''; ?></td>
                                <td><?php echo $consultation['temperature'] ? htmlspecialchars($consultation['temperature']) . '°C' : 'N/A'; ?></td>
                                <td><?php echo $consultation['blood_pressure'] ? htmlspecialchars($consultation['blood_pressure']) : 'N/A'; ?></td>
                                <td>
                                    <?php
                                    if (isset($consultation['recorded_by_name']) && !empty($consultation['recorded_by_name'])) {
                                        $role = $consultation['recorded_by_role'] ?? 'admin';
                                        $formattedName = getFormattedName($consultation['recorded_by_name'], $role);
                                        echo htmlspecialchars($formattedName);
                                    } else {
                                        echo 'N/A';
                                    }
                                    ?>
                                </td>

                                <td>
                                    <a href="child_profile.php?id=<?php echo $consultation['child_id']; ?>" class="btn btn-sm btn-info">View Child</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>

    <script src="js/mobile-menu.js"></script>
</body>

</html>