<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

function requireRole($allowedRoles) {
    if (!isset($_SESSION['role'])) {
        header('Location: /football_website/login.php');
        exit;
    }
    $role = strtolower($_SESSION['role']);
    $allowed = array_map('strtolower', (array)$allowedRoles);
    if (!in_array($role, $allowed, true)) {
        header('Location: /football_website/index.php');
        exit;
    }
    
    // Check if user is approved and active (for agents and players)
    if (in_array($role, ['agent', 'player'])) {
        require_once __DIR__ . '/../dbconnect.php';
        $user_id = $_SESSION['userID'] ?? 0;
        $check = mysqli_query($con, "SELECT IFNULL(is_approved,1) as is_approved, IFNULL(is_active,1) as is_active FROM users WHERE userID = $user_id");
        if ($check && $row = mysqli_fetch_assoc($check)) {
            if (!$row['is_active']) {
                session_destroy();
                header('Location: /football_website/login.php?error=inactive');
                exit;
            }
            if (!$row['is_approved']) {
                session_destroy();
                header('Location: /football_website/login.php?error=pending');
                exit;
            }
        }
    }
}
?>

