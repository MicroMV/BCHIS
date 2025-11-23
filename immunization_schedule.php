<?php
session_start();
require_once 'auth.php';
require_once 'immunization.php';

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit();
}
$userRole = $_SESSION['role'] ?? null;
$immunizationManager = new Immunization();
$upcoming = $immunizationManager->getUpcomingImmunizations();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Immunization Schedule - BCHIS</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <div class="page-header">
            <h1>Immunization Schedule</h1>
            <button class="btn btn-primary" onclick="printSchedule()">Print Schedule</button>
        </div>

        <div class="schedule-container">
            <h2>Upcoming Immunizations (Next 30 Days)</h2>

            <?php if (count($upcoming) > 0): ?>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Child Name</th>
                                <th>Vaccine</th>
                                <th>Dose</th>
                                <th>Next Dose Date</th>
                                <th>Guardian Contact</th>
                                <th>Days Remaining</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($upcoming as $imm):
                                // Use DateTime for accurate day calculation
                                $today = new DateTime();
                                $today->setTime(0, 0, 0); // Set to midnight for accurate day count
                                $next_dose = new DateTime($imm['next_dose_date']);
                                $next_dose->setTime(0, 0, 0); // Set to midnight

                                $interval = $today->diff($next_dose);
                                $days_remaining = $interval->days;

                                // Check if it's in the past (invert flag)
                                if ($interval->invert) {
                                    $days_remaining = -$days_remaining;
                                }

                                $status_class = $days_remaining <= 3 ? 'urgent' : 'normal';
                            ?>
                                <tr class="<?php echo $status_class; ?>">
                                    <td><?php echo $imm['first_name'] . ' ' . $imm['last_name']; ?></td>
                                    <td><?php echo $imm['vaccine_name']; ?></td>
                                    <td>Dose <?php echo $imm['dose_number']; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($imm['next_dose_date'])); ?></td>
                                    <td><?php echo $imm['guardian_contact']; ?></td>
                                    <td>
                                        <?php if ($days_remaining < 0): ?>
                                            <span style="color: #D32F2F; font-weight: bold;">MISSED</span>
                                        <?php else: ?>
                                            <?php echo $days_remaining; ?> days
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($userRole !== 'health_worker'): ?>
                                            <button class="btn btn-sm btn-success" onclick="markAsAdministered(<?php echo $imm['child_id']; ?>, <?php echo $imm['immunization_id']; ?>)">Mark Done</button>
                                        <?php endif; ?>
                                        <button class="btn btn-sm btn-info" onclick="sendReminder('<?php echo $imm['guardian_contact']; ?>')">Send Reminder</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>


                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>No upcoming immunizations scheduled for the next 30 days.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="vaccine-info">
            <h2>Standard Immunization Schedule (Philippines)</h2>
            <div class="vaccine-schedule-grid">
                <div class="vaccine-card">
                    <h3>Birth</h3>
                    <ul>
                        <li>BCG</li>
                        <li>Hepatitis B (1st dose)</li>
                    </ul>
                </div>

                <div class="vaccine-card">
                    <h3>6 Weeks</h3>
                    <ul>
                        <li>DPT (1st dose)</li>
                        <li>OPV (1st dose)</li>
                        <li>Hepatitis B (2nd dose)</li>
                        <li>Hib (1st dose)</li>
                    </ul>
                </div>

                <div class="vaccine-card">
                    <h3>10 Weeks</h3>
                    <ul>
                        <li>DPT (2nd dose)</li>
                        <li>OPV (2nd dose)</li>
                        <li>Hib (2nd dose)</li>
                    </ul>
                </div>

                <div class="vaccine-card">
                    <h3>14 Weeks</h3>
                    <ul>
                        <li>DPT (3rd dose)</li>
                        <li>OPV (3rd dose)</li>
                        <li>Hepatitis B (3rd dose)</li>
                        <li>Hib (3rd dose)</li>
                    </ul>
                </div>

                <div class="vaccine-card">
                    <h3>9 Months</h3>
                    <ul>
                        <li>Measles (1st dose)</li>
                    </ul>
                </div>

                <div class="vaccine-card">
                    <h3>12 Months</h3>
                    <ul>
                        <li>MMR (1st dose)</li>
                    </ul>
                </div>

                <div class="vaccine-card">
                    <h3>18 Months</h3>
                    <ul>
                        <li>DPT Booster (1st dose)</li>
                        <li>OPV Booster (1st dose)</li>
                    </ul>
                </div>

                <div class="vaccine-card">
                    <h3>2 years</h3>
                    <ul>
                        <li>DPT Booster (2nd dose)</li>
                        <li>OPV Booster (2nd dose)</li>
                    </ul>
                </div>

                <div class="vaccine-card">
                    <h3>4-5 years</h3>
                    <ul>
                        <li>DPT Booster (3rd dose)</li>
                        <li>OPV Booster (3rd dose)</li>
                    </ul>
                </div>

            </div>
        </div>
    </main>

    <script src="js/immunization_schedule.js"></script>
    <script src="js/mobile-menu.js"></script>

</body>

</html>