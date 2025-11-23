<?php
session_start();
require_once 'config.php';
require_once 'auth.php';
require_once 'child.php';
require_once 'immunization.php';
require_once 'growth.php';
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
$auth = new Auth();
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$child_id = $_GET['id'] ?? 0;
$childObj = new Child();
$childData = $childObj->getChildById($child_id);

if (!$childData) {
    echo "Child not found";
    exit;
}
$userRole = $_SESSION['role'] ?? null;
$immunization = new Immunization();
$childImmunizations = $immunization->getChildImmunizations($child_id);

$growth = new Growth();
$childGrowthRecords = $growth->getChildGrowthRecords($child_id);

$health = new Health();
$childHealthRecords = $health->getChildHealthRecords($child_id);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $childData['first_name'] . ' ' . $childData['last_name']; ?> - BCHIS</title>
    <link rel="stylesheet" href="css/style.css">

</head>

<body>
    <?php include 'includes/header.php'; ?>
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <div class="profile-header">
            <div class="profile-info">
                <h1><?php echo $childData['first_name'] . ' ' . $childData['middle_name'] . " " . $childData['last_name']; ?></h1>
                <p>Age: <?php echo $childData['age_years']; ?> years, <?php echo $childData['age_months']; ?> months</p>
                <p>Gender: <?php echo $childData['gender']; ?></p>
            </div>
            <button class="btn btn-primary" onclick="window.print()">Print Profile</button>
        </div>

        <div class="tabs">
            <button class="tab-btn active" data-tab="overview" onclick="openTab('overview')">Overview</button>
            <button class="tab-btn" data-tab="immunization" onclick="openTab('immunization')">Immunization</button>
            <button class="tab-btn" data-tab="growth" onclick="openTab('growth')">Growth Monitoring</button>
            <button class="tab-btn" data-tab="illness" onclick="openTab('illness')">Health Records</button>
        </div>



        <div id="overview" class="tab-content active">
            <div class="info-grid">
                <div class="info-card">
                    <h3>Personal Information</h3>
                    <p><strong>Birth Date:</strong> <?php echo date('F d, Y', strtotime($childData['birth_date'])); ?></p>
                    <p><strong>Address:</strong> <?php echo $childData['address']; ?></p>
                </div>

                <div class="info-card">
                    <h3>Guardian Information</h3>
                    <p><strong>Name:</strong> <?php echo $childData['guardian_name']; ?></p>
                    <p><strong>Contact:</strong> <?php echo $childData['guardian_contact']; ?></p>
                    <p><strong>Relation:</strong> <?php echo $childData['guardian_relation']; ?></p>
                </div>
            </div>
        </div>

        <div id="immunization" class="tab-content">
            <?php if ($userRole !== 'health_worker'): ?>
                <button class="btn btn-primary" onclick="openModal('immunizationModal')" style="margin-bottom: 10px;">+ Add Immunization</button>
            <?php endif; ?>
            <div class="tab-table-wrapper">
                <table class="data-table" style="background-color: white;">
                    <thead>
                        <tr>
                            <th>Vaccine</th>
                            <th>Dose</th>
                            <th>Date Administered</th>
                            <th>Administered By</th>
                            <th>Scheduled Date</th>
                            <th>Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody id="immunizationTableBody">
                        <?php if (empty($childImmunizations)): ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">No immunization records found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($childImmunizations as $imm): ?>
                                <tr>
                                    <td><?php echo $imm['vaccine_name']; ?></td>
                                    <td>Dose <?php echo $imm['dose_number']; ?></td>
                                    <td><?php echo $imm['date_administered'] ? date('M d, Y', strtotime($imm['date_administered'])) : 'N/A'; ?></td>
                                    <td><?php echo isset($imm['next_dose_date']) && $imm['next_dose_date'] ? date('M d, Y', strtotime($imm['next_dose_date'])) : '-'; ?></td>
                                    <td>
                                        <?php
                                        if (isset($imm['administered_by_name']) && !empty($imm['administered_by_name'])) {
                                            $role = $imm['administered_by_role'] ?? 'admin';
                                            $formattedName = getFormattedName($imm['administered_by_name'], $role);
                                            echo htmlspecialchars($formattedName);
                                        } else {
                                            echo 'N/A';
                                        }
                                        ?>
                                    </td>

                                    <td>
                                        <?php
                                        $status = $imm['status'] ?? 'pending';
                                        $status_style = '';
                                        switch ($status) {
                                            case 'completed':
                                                $status_style = 'background-color: #4CAF50; color: white; padding: 4px 8px; border-radius: 4px;';
                                                break;
                                            case 'pending':
                                                $status_style = 'background-color: #FFC107; color: black; padding: 4px 8px; border-radius: 4px;';
                                                break;
                                        }
                                        ?>
                                        <span style="<?php echo $status_style; ?>">
                                            <?php echo ucfirst($status); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $imm['remarks'] ?? '-'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="growth" class="tab-content">
            <div style="margin-top: -1px; margin-bottom: 10px;">
                <button class="btn btn-primary" onclick="openModal('growthModal')">+ Add Growth Record</button>
            </div>
            <div class="tab-table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Weight (kg)</th>
                            <th>Height (cm)</th>
                            <th>BMI</th>
                            <th>Nutritional Status</th>
                            <th>Recorded By</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody id="growthTableBody">
                        <?php if (empty($childGrowthRecords)): ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">No growth records found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($childGrowthRecords as $record): ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($record['record_date'])); ?></td>
                                    <td><?php echo $record['weight_kg']; ?></td>
                                    <td><?php echo $record['height_cm']; ?></td>
                                    <td><?php echo isset($record['bmi']) ? round($record['bmi'], 2) : '-'; ?></td>
                                    <td><span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $record['nutritional_status'])); ?>"><?php echo $record['nutritional_status']; ?></span></td>
                                    <td>
                                        <?php
                                        if (isset($record['recorded_by_name']) && !empty($record['recorded_by_name'])) {
                                            $role = $record['recorded_by_role'] ?? 'admin';
                                            $formattedName = getFormattedName($record['recorded_by_name'], $role);
                                            echo htmlspecialchars($formattedName);
                                        } else {
                                            echo 'N/A';
                                        }
                                        ?>
                                    </td>

                                    <td><?php echo $record['remarks'] ?? '-'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="illness" class="tab-content">
            <?php if ($userRole !== 'health_worker'): ?>
                <button class="btn btn-primary" onclick="openModal('healthModal')" style="margin-bottom: 10px;">+ Add Health Record</button>
            <?php endif; ?>
            <div class="tab-table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Visit Type</th>
                            <th>Chief Complaint</th>
                            <th>Findings</th>
                            <th>Temperature</th>
                            <th>Blood Pressure</th>
                            <th>Allergies</th>
                            <th>Medications</th>
                            <th>Remarks</th>
                            <th>Provider</th>
                        </tr>
                    </thead>
                    <tbody id="healthTableBody">
                        <?php if (empty($childHealthRecords)): ?>
                            <tr>
                                <td colspan="10" style="text-align: center;">No health records found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($childHealthRecords as $record): ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($record['visit_date'])); ?></td>
                                    <td><?php echo $record['visit_type']; ?></td>
                                    <td><?php echo $record['chief_complaint']; ?></td>
                                    <td><?php echo $record['findings'] ?: '-'; ?></td>
                                    <td><?php echo $record['temperature'] ? $record['temperature'] . '°C' : '-'; ?></td>
                                    <td><?php echo $record['blood_pressure'] ?: '-'; ?></td>
                                    <td><?php echo $record['allergies'] ?: '-'; ?></td>
                                    <td><?php echo $record['medications'] ?: '-'; ?></td>
                                    <td><?php echo $record['remarks'] ?: '-'; ?></td>
                                    <td>
                                        <?php
                                        if (isset($record['provider_name']) && !empty($record['provider_name'])) {
                                            $role = $record['provider_role'] ?? 'admin';
                                            $formattedName = getFormattedName($record['provider_name'], $role);
                                            echo htmlspecialchars($formattedName);
                                        } else {
                                            echo 'N/A';
                                        }
                                        ?>
                                    </td>

                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <!-- Immunization Modal -->
    <div id="immunizationModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('immunizationModal')">&times;</span>
            <h2>Add Immunization Record</h2>

            <form id="immunizationForm" method="POST">
                <input type="hidden" name="action" value="add_immunization">
                <input type="hidden" name="child_id" value="<?php echo $childData['child_id']; ?>">

                <div class="form-group">
                    <label for="vaccine_name">Vaccine Name *</label>
                    <select id="vaccine_name" name="vaccine_name" required onchange="loadDoses()">
                        <option value="">Select Vaccine</option>
                        <option value="BCG">BCG</option>
                        <option value="Hepatitis B">Hepatitis B</option>
                        <option value="DPT">DPT</option>
                        <option value="DPT Booster">DPT Booster</option>
                        <option value="OPV">OPV (Oral Polio)</option>
                        <option value="IPV">IPV (Inactivated Polio)</option>
                        <option value="PCV">PCV (Pneumococcal)</option>
                        <option value="Measles">Measles</option>
                        <option value="MMR">MMR</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="dose_number">Dose Number *</label>
                    <select id="dose_number" name="dose_number" required>
                        <option value="">Select vaccine first</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">Status *</label>
                    <select id="status" name="status" required onchange="toggleDateField()">
                        <option value="completed">Completed</option>
                        <option value="pending">Pending (Scheduled)</option>
                    </select>
                </div>

                <!-- Date Administered (shown when Completed) -->
                <div class="form-group" id="dateAdministeredGroup">
                    <label for="date_administered">Date Administered *</label>
                    <input type="date" id="date_administered" name="date_administered">
                </div>

                <!-- Scheduled Date (shown when Pending) -->
                <div class="form-group" id="scheduledDateGroup" style="display: none;">
                    <label for="scheduled_date">Scheduled Date *</label>
                    <input type="date" id="scheduled_date" name="scheduled_date">
                </div>

                <div class="form-group">
                    <label for="imm_remarks">Remarks</label>
                    <textarea id="imm_remarks" name="remarks" rows="3"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Add Immunization</button>
                <button type="button" class="btn-secondary" onclick="closeModal('immunizationModal')">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Growth Record Modal -->
    <div id="growthModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('growthModal')">&times;</span>
            <h2>Add Growth Record</h2>

            <form id="growthForm" method="POST">
                <input type="hidden" name="action" value="add_growth">
                <input type="hidden" id="childId" name="child_id" value="<?php echo $child_id; ?>">

                <div class="form-group">
                    <label for="recordDate">Date *</label>
                    <input type="date" id="recordDate" name="record_date" required>
                </div>

                <div class="form-group">
                    <label for="weight">Weight (kg) *</label>
                    <input type="number" id="weight" name="weight_kg" step="0.1" min="0" required>
                </div>

                <div class="form-group">
                    <label for="height">Height (cm) *</label>
                    <input type="number" id="height" name="height_cm" step="0.1" min="0" required>
                </div>

                <div class="form-group">
                    <label for="bmiDisplay">BMI</label>
                    <input type="text" id="bmiDisplay" readonly style="background-color: #f0f0f0; cursor: not-allowed;">
                </div>

                <div class="form-group">
                    <label for="statusDisplay">Nutritional Status</label>
                    <input type="text" id="statusDisplay" readonly style="background-color: #f0f0f0; cursor: not-allowed;">
                </div>

                <div class="form-group">
                    <label for="remarks">Remarks</label>
                    <textarea id="remarks" name="remarks" rows="3"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Add Growth Record</button>
                <button type="button" class="btn-secondary" onclick="closeModal('growthModal')">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Health Record Modal -->
    <div id="healthModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('healthModal')">&times;</span>
            <h2>Add Health Record</h2>

            <form id="healthForm" method="POST">
                <input type="hidden" name="action" value="add_health">
                <input type="hidden" id="healthChildId" name="child_id" value="<?php echo $child_id; ?>">

                <div class="form-group">
                    <label for="visit_date">Visit Date *</label>
                    <input type="date" id="visit_date" name="visit_date" required>
                </div>

                <div class="form-group">
                    <label for="visit_type">Visit Type *</label>
                    <select id="visit_type" name="visit_type" required>
                        <option value="">Select Type</option>
                        <option value="Checkup">Checkup</option>
                        <option value="Consultation">Consultation</option>
                        <option value="Follow-up">Follow-up</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="chief_complaint">Chief Complaint *</label>
                    <input type="text" id="chief_complaint" name="chief_complaint" required>
                </div>

                <div class="form-group">
                    <label for="findings">Findings</label>
                    <textarea id="findings" name="findings" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label for="blood_pressure">Blood Pressure</label>
                    <input type="text" id="blood_pressure" name="blood_pressure" placeholder="120/80">
                </div>

                <div class="form-group">
                    <label for="temperature">Temperature (°C)</label>
                    <input type="number" id="temperature" name="temperature" step="0.1">
                </div>

                <div class="form-group">
                    <label for="allergies">Allergies</label>
                    <textarea id="allergies" name="allergies" rows="2"></textarea>
                </div>

                <div class="form-group">
                    <label for="medications">Medications</label>
                    <input type="text" id="medications" name="medications">
                </div>

                <div class="form-group">
                    <label for="health_remarks">Remarks</label>
                    <textarea id="health_remarks" name="remarks" rows="2"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Add Health Record</button>
                <button type="button" class="btn-secondary" onclick="closeModal('healthModal')">Cancel</button>
            </form>
        </div>
    </div>


    <script src="js/child_profile.js"></script>
    <script src="js/mobile-menu.js"></script>

</body>

</html>