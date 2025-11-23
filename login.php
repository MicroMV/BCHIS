<?php
session_start();
require_once 'config.php';
require_once 'auth.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $auth = new Auth();
    if ($auth->login($username, $password)) {
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid username or password';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BCHIS - Child Health Management System</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="login-container">
        <!-- Left Side - Branding & Graphics -->
        <div class="login-left">
            <div class="branding-section">
                <div class="logo-icon">
                    <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                        <!-- Health/Medical Icon -->
                        <circle cx="50" cy="50" r="45" fill="#E8F5E9" stroke="#4CAF50" stroke-width="2"/>
                        <rect x="45" y="30" width="10" height="40" fill="#4CAF50"/>
                        <rect x="30" y="45" width="40" height="10" fill="#4CAF50"/>
                        <circle cx="50" cy="50" r="5" fill="#4CAF50"/>
                    </svg>
                </div>
                <h1>BCHIS</h1>
                <p>Barangay Child Health Information System</p>
            </div>

            <!-- Features Section -->
            <div class="features-section">
                <div class="feature-item">
                    <div class="feature-icon">📊</div>
                    <div class="feature-text">
                        <h4>Track Growth</h4>
                        <p>Monitor child development with accurate records</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">💉</div>
                    <div class="feature-text">
                        <h4>Immunization Schedule</h4>
                        <p>Keep track of vaccination appointments</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">🏥</div>
                    <div class="feature-text">
                        <h4>Health Records</h4>
                        <p>Comprehensive health documentation system</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">📈</div>
                    <div class="feature-text">
                        <h4>Analytics & Reports</h4>
                        <p>Generate insights from health data</p>
                    </div>
                </div>
            </div>

            <!-- Decorative Elements -->
            <div class="decoration">
                <div class="circle circle-1"></div>
                <div class="circle circle-2"></div>
                <div class="circle circle-3"></div>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="login-right">
            <div class="form-wrapper">
                <div class="form-header">
                    <h2>Sign In</h2>
                    <p>Access your child health records</p>
                </div>

                <?php if ($error): ?>
                    <div class="error-message">
                        <span>⚠️</span>
                        <p><?php echo htmlspecialchars($error); ?></p>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" class="login-form">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <div class="input-wrapper">
                            <span class="input-icon">👤</span>
                            <input 
                                type="text" 
                                id="username" 
                                name="username" 
                                placeholder="Enter your username" 
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrapper password-wrapper">
                            <span class="input-icon">🔒</span>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                placeholder="Enter your password" 
                                required
                            >
                            <button type="button" class="password-toggle" id="togglePassword">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox" name="remember" id="remember">
                            <span>Keep me logged in</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-signin">
                        <span>Sign In</span>
                        <span class="arrow">→</span>
                    </button>
                </form>

                <div class="form-footer">
                    <p>Need help? <a href="#">Contact Support</a></p>
                </div>
            </div>
        </div>
    </div>

    <script src="js/login.js"></script>
</body>
</html>
