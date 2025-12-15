<?php
/**
 * Registration Page
 * Handles new user registration with role-based approval workflow
 * 
 * Features:
 * - Email uniqueness validation
 * - Password hashing
 * - Automatic approval for admin/club manager
 * - Pending approval for agent/player roles
 */
session_start();

// If user is already logged in, redirect to their dashboard
if (!empty($_SESSION['role'])) {
    $role = strtolower($_SESSION['role']);
    if ($role === 'admin') { header('Location: admin/dashboard.php'); exit; }
    elseif ($role === 'agent') { header('Location: agent/dashboard.php'); exit; }
    elseif ($role === 'player') { header('Location: player/dashboard.php'); exit; }
    elseif ($role === 'club manager') { header('Location: manager/dashboard.php'); exit; }
    else { header('Location: index.php'); exit; }
}

// Process registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/dbconnect.php';
    
    // Sanitize input
    $userName = trim($_POST['userName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $role = trim($_POST['role'] ?? '');
    $password = $_POST['userPassword'] ?? '';
    
    // Validate required fields
    if ($userName && $email && $role && $password) {
        // Check if email already exists (prevent duplicate accounts)
        $check = mysqli_prepare($con, "SELECT userID FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, 's', $email);
        mysqli_stmt_execute($check);
        $result = mysqli_stmt_get_result($check);
        if (mysqli_num_rows($result) > 0) {
            header('Location: register.php?error=email_exists'); exit;
        }
        
        // Hash password for secure storage
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        // Set approval status: agents and players need admin approval, others are auto-approved
        $needs_approval = in_array(strtolower($role), ['agent', 'player']) ? 0 : 1;
        
        // Insert new user into database
        $stmt = mysqli_prepare($con, "INSERT INTO users (userName,email,userPassword,role,telephone,is_approved,is_active) VALUES (?,?,?,?,?,?,1)");
        mysqli_stmt_bind_param($stmt, 'sssssi', $userName, $email, $hash, $role, $telephone, $needs_approval);
        
        if (mysqli_stmt_execute($stmt)) {
            // Redirect based on approval status
            if ($needs_approval == 0) {
                // Needs approval: redirect with pending message
                header('Location: login.php?pending_approval=1'); exit;
            } else {
                // Auto-approved: redirect with success message
                header('Location: login.php?registered=1'); exit;
            }
        } else {
            // Database error
            header('Location: register.php?error=1'); exit;
        }
    } else {
        // Missing required fields
        header('Location: register.php?error=1'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Football Agent Sierra Leone</title>
    <link rel="stylesheet" href="styles.css">
    <script src="script.js" defer></script>
</head>
<body>
    <?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
    <header class="header">
        <nav class="nav-container">
            <div class="nav-content">
                <div class="logo-section">
                    <a href="/football_website/index.php" class="logo-link">
                        <img src="/football_website/images/logo.png" alt="Football Agent Sierra Leone" class="logo-image">
                        <span class="logo-text">Football Agent Sierra Leone</span>
                    </a>
                </div>
                <div class="nav-menu">
                    <a href="/football_website/index.php" class="nav-link">Home</a>
                    <a href="/football_website/about.php" class="nav-link">About</a>
                    <a href="/football_website/contact.php" class="nav-link">Contact</a>
                </div>
                <div class="header-actions">
                    <?php if (isset($_SESSION['role'])): ?>
                        <a class="cta-auth-btn" href="/football_website/logout.php">Logout</a>
                    <?php else: ?>
                        <a class="cta-auth-btn" href="/football_website/login.php">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>

    <main class="auth-container" style="max-width: 1000px; margin: 3rem auto; padding: 0 1.5rem;">
        <div class="card" style="padding:0; overflow:hidden;">
            <div style="display:grid; grid-template-columns:1fr 1fr;">
                <div class="modal-left">
                    <h2>Create your Account</h2>
                    <p>Register to access trials, player management and more.</p>
                </div>
                <div class="modal-right">
                    <h2 class="section-title" style="margin-bottom:1rem;">Sign Up</h2>
                    <form id="register-form" class="contact-form">
                        <div class="form-group">
                            <label for="reg_name" class="form-label">Full Name</label>
                            <input type="text" id="reg_name" name="userName" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="reg_email" class="form-label">Email</label>
                            <input type="email" id="reg_email" name="email" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="reg_phone" class="form-label">Telephone</label>
                            <input type="tel" id="reg_phone" name="telephone" class="form-input">
                        </div>
                        <div class="form-group">
                            <label for="reg_role" class="form-label">Role</label>
                            <select id="reg_role" name="role" class="form-select" required>
                                <option value="">Select role</option>
                                <option value="player">Player</option>
                                <option value="agent">Agent</option>
                                <option value="club manager">Club Manager</option>
                            </select>
                            <small style="color:var(--color-text-muted); font-size:0.875rem; display:block; margin-top:0.5rem;">Note: Player and Agent accounts require admin approval before login.</small>
                        </div>
                        <div class="form-group">
                            <label for="reg_password" class="form-label">Password</label>
                            <input type="password" id="reg_password" name="userPassword" class="form-input" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-large">Join us →</button>
                        <p class="section-subtitle" style="margin-top:0.75rem;">Already have an account? <a href="login.php">Login</a></p>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <?php require __DIR__.'/includes/footer.php'; ?>
    </body>
    </html>


