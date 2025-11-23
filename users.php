<?php
session_start();
require_once 'config.php';
require_once 'auth.php';

$auth = new Auth();
if (!$auth->isLoggedIn() || $_SESSION['role'] !== 'admin') {
    header('Location: dashboard.php');
    exit();
}

// Get database connection
$database = new Database();
$db = $database->connect();

// Handle AJAX POST for adding/editing users
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
    $input = json_decode(file_get_contents('php://input'), true);

    if ($input['action'] === 'add') {
        $hashedPassword = password_hash($input['password'], PASSWORD_DEFAULT);
        $query = "INSERT INTO users (username, password, full_name, role, contact_number) 
                  VALUES (:username, :password, :full_name, :role, :contact_number)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $input['username']);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':full_name', $input['full_name']);
        $stmt->bindParam(':role', $input['role']);
        $stmt->bindParam(':contact_number', $input['contact_number']);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'User added successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add user']);
        }
        exit;
    } elseif ($input['action'] === 'edit') {
        $query = "UPDATE users SET username = :username, full_name = :full_name, role = :role, contact_number = :contact_number WHERE user_id = :user_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $input['user_id'], PDO::PARAM_INT);
        $stmt->bindParam(':username', $input['username']);
        $stmt->bindParam(':full_name', $input['full_name']);
        $stmt->bindParam(':role', $input['role']);
        $stmt->bindParam(':contact_number', $input['contact_number']);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'User updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update user']);
        }
        exit;
    } elseif ($input['action'] === 'delete') {
        $query = "DELETE FROM users WHERE user_id = :user_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $input['user_id'], PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete user']);
        }
        exit;
    }
}

// Handle GET for getting user data
if (isset($_GET['action']) && $_GET['action'] === 'get_user' && isset($_GET['user_id'])) {
    $query = "SELECT user_id, username, full_name, role, contact_number FROM users WHERE user_id = :user_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $_GET['user_id'], PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode($user);
    exit;
}

// Fetch all users
$query = "SELECT user_id, username, full_name, role, contact_number, created_at FROM users ORDER BY created_at DESC";
$stmt = $db->query($query);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - BCHIS</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <div class="page-header">
            <h1>User Management</h1>
            <button class="btn btn-primary" onclick="openAddUserModal()">+ Add User</button>
        </div>

        <!-- Users Table -->
        <div class="table-container">
            <?php if (empty($users)): ?>
                <div style="text-align: center; padding: 40px; color: #999;">
                    <p>No users found.</p>
                </div>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Role</th>
                            <th>Contact Number</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $user['user_id']; ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                <td>
                                    <span style="background-color: <?php
                                                                    $roleColors = [
                                                                        'admin' => '#e74c3c',
                                                                        'health_worker' => '#27ae60',
                                                                        'nurse' => '#3498db',
                                                                        'midwife' => '#f39c12',
                                                                        'doctor' => '#b712f3ff'
                                                                    ];
                                                                    echo $roleColors[$user['role']] ?? '#95a5a6';
                                                                    ?>; color: white; padding: 4px 8px; border-radius: 3px; font-weight: bold;">

                                        <?php echo ucfirst($user['role']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($user['contact_number'] ?? 'N/A'); ?></td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="editUser(<?php echo $user['user_id']; ?>)">Edit</button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteUser(<?php echo $user['user_id']; ?>)">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>

    <!-- Add/Edit User Modal -->
    <div id="userModal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;">
        <div style="background: white; padding: 30px; border-radius: 10px; width: 90%; max-width: 450px;">
            <h2 id="modalTitle">Add New User</h2>
            <form id="userForm">
                <input type="hidden" id="userId">
                <input type="hidden" id="actionType" value="add">

                <div style="margin-bottom: 15px;">
                    <label>Username *</label>
                    <input type="text" id="username" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                </div>

                <div style="margin-bottom: 15px;" id="passwordField">
                    <label>Password *</label>
                    <input type="password" id="password" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label>Full Name *</label>
                    <input type="text" id="fullName" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label>Role</label>
                    <select id="role" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                        <option value="">-- Select Role --</option>
                        <option value="doctor">Doctor</option>
                        <option value="nurse">Nurse</option>
                        <option value="health_worker">Health Worker</option>
                        <option value="midwife">Midwife</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>


                <div style="margin-bottom: 20px;">
                    <label>Contact Number</label>
                    <input type="text" id="contactNumber" placeholder="e.g., 09123456789" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                </div>

                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="submit" class="btn btn-primary">Save User</button>
                    <button type="button" class="btn btn-secondary" onclick="closeUserModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script src="js/mobile-menu.js"></script>
    <script src="js/users.js"></script>
</body>

</html>