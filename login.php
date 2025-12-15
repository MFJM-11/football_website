<?php
/**
 * Login Page
 * Handles user authentication and role-based redirection
 * 
 * Features:
 * - Session management
 * - Password verification
 * - Account status checks (active/approved)
 * - Role-based dashboard redirection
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

// Process login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/dbconnect.php';
    
    // Sanitize input
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['userPassword'] ?? '';
    
    // Validate input
    if ($email && $password) {
        // Query user by email (using prepared statement for security)
        $stmt = mysqli_prepare($con, "SELECT userID,userName,email,userPassword,role,IFNULL(is_approved,1) as is_approved,IFNULL(is_active,1) as is_active FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        
        // Verify password
        if ($user && password_verify($password, $user['userPassword'])) {
            // Check if account is active
            if (!$user['is_active']) {
                header('Location: login.php?error=inactive'); exit;
            }
            
            // Check if account is approved (for agents and players)
            $role = strtolower($user['role']);
            if (in_array($role, ['agent', 'player']) && !$user['is_approved']) {
                header('Location: login.php?error=pending'); exit;
            }
            
            // Set session variables
            $_SESSION['userID'] = $user['userID'];
            $_SESSION['userName'] = $user['userName'];
            $_SESSION['role'] = $user['role'];
            
            // Role-based redirect to appropriate dashboard
            if ($role === 'admin') { header('Location: admin/dashboard.php'); exit; }
            elseif ($role === 'agent') { header('Location: agent/dashboard.php'); exit; }
            elseif ($role === 'player') { header('Location: player/dashboard.php'); exit; }
            elseif ($role === 'club manager') { header('Location: manager/dashboard.php'); exit; }
            else { header('Location: index.php'); exit; }
        } else {
            // Invalid credentials
            header('Location: login.php?error=1'); exit;
        }
    } else {
        // Missing required fields
        header('Location: login.php?error=1'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Football Agent Sierra Leone</title>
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
                    <h2>Welcome back</h2>
                    <p>Sign in to continue to your dashboard.</p>
                </div>
                <div class="modal-right">
                    <h2 class="section-title" style="margin-bottom:1rem;">Login</h2>
                    <form id="login-form" class="contact-form">
                        <div class="form-group">
                            <label class="form-label" for="login_email">Email</label>
                            <input type="email" id="login_email" name="email" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="login_password">Password</label>
                            <input type="password" id="login_password" name="userPassword" class="form-input" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-large">Login →</button>
                        <?php if (isset($_GET['error'])): ?>
                            <?php if ($_GET['error'] === 'pending'): ?>
                                <p class="section-subtitle" style="margin-top:0.75rem; color:#f59e0b;">Your account is pending admin approval. Please wait for approval before logging in.</p>
                            <?php elseif ($_GET['error'] === 'inactive'): ?>
                                <p class="section-subtitle" style="margin-top:0.75rem; color:#ef4444;">Your account has been deactivated. Please contact an administrator.</p>
                            <?php else: ?>
                                <p class="section-subtitle" style="margin-top:0.75rem; color:#ef4444;">Invalid email or password. Please try again.</p>
                            <?php endif; ?>
                        <?php elseif (isset($_GET['pending_approval'])): ?>
                            <p class="section-subtitle" style="margin-top:0.75rem; color:#f59e0b;">Registration successful! Your account is pending admin approval. You'll be able to login once approved.</p>
                        <?php elseif (isset($_GET['registered'])): ?>
                            <p class="section-subtitle" style="margin-top:0.75rem; color:var(--color-accent);">Registration successful! You can now login.</p>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <?php require __DIR__.'/includes/footer.php'; ?>
    </body>
    </html>


