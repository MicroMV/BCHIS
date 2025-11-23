<?php
session_start();
require_once 'auth.php';
require_once 'child.php';

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$childManager = new Child();
$children = $childManager->getAllChildren();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Children Records - BCHIS</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="main-content">
        <div class="page-header">
            <h1>Children Records</h1>
            <button class="btn btn-primary" onclick="openAddModal()">+ Add Child</button>
        </div>
        
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="Search by name or guardian..." onkeyup="searchChildren()">
        </div>
        
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Guardian</th>
                        <th>Contact</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="childrenTable">
                    <?php if (empty($children)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">No children records found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($children as $child): ?>
                        <tr>
                            <td><?php echo $child['child_id']; ?></td>
                            <td><?php echo $child['first_name'] . ' ' . $child['middle_name'].' '. $child['last_name']; ?></td>
                            <td><?php echo $child['age_years'] . 'y ' . $child['age_months'] . 'm'; ?></td>
                            <td><?php echo $child['gender']; ?></td>
                            <td><?php echo $child['guardian_name']; ?></td>
                            <td><?php echo $child['guardian_contact']; ?></td>
                            <td>
                                <button class="btn btn-sm btn-info" onclick="viewChild(<?php echo $child['child_id']; ?>)">View</button>
                                <button class="btn btn-sm btn-warning" onclick="editChild(<?php echo $child['child_id']; ?>)">Edit</button>
                                <button class="btn btn-sm btn-danger" onclick="deleteChild(<?php echo $child['child_id']; ?>)">Delete</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
    
    <!-- Add/Edit Modal -->
    <div id="childModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle">Add Child</h2>
            <form id="childForm">
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Middle Name</label>
                        <input type="text" name="middle_name">
                    </div>
                    <div class="form-group">
                        <label>Birth Date</label>
                        <input type="date" name="birth_date" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender" required>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Guardian Name</label>
                        <input type="text" name="guardian_name" required>
                    </div>
                    <div class="form-group">
                        <label>Guardian Contact</label>
                        <input type="text" name="guardian_contact" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Guardian Relation</label>
                    <input type="text" name="guardian_relation">
                </div>
                
                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </div>
    </div>
    
    <script src="js/children.js"></script>
    <script src="js/mobile-menu.js"></script>

</body>
</html>
