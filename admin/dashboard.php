<?php 
require __DIR__.'/../includes/auth.php'; 
requireRole(['admin']); 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require __DIR__.'/../dbconnect.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Football Agent Sierra Leone</title>
    <link rel="stylesheet" href="/football_website/styles.css">
</head>
<body>
<header class="header">
    <nav class="nav-container">
        <div class="nav-content">
            <div class="logo-section">
                <a href="/football_website/admin/dashboard.php" class="logo-link">
                    <img src="/football_website/images/logo.png" alt="Football Agent Sierra Leone" class="logo-image">
                    <span class="logo-text">Football Agent Sierra Leone</span>
                </a>
            </div>
            <div class="nav-menu">
                <a href="/football_website/admin/dashboard.php" class="nav-link">Dashboard</a>
                <a href="/football_website/admin/users.php" class="nav-link">Users</a>
                <a href="/football_website/admin/approvals.php" class="nav-link">Approvals</a>
                <a href="/football_website/admin/clubs.php" class="nav-link">Clubs</a>
                <a href="/football_website/admin/messages.php" class="nav-link">Messages</a>
                <a href="/football_website/index.php" class="nav-link">Public Site</a>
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
<?php
$counts = [
    'admins' => 0,
    'agents' => 0,
    'players' => 0,
    'managers' => 0,
    'new_signups' => 0,
    'unread_messages' => 0
];
$rs = mysqli_query($con, "SELECT role, COUNT(*) c FROM users GROUP BY role");
while ($row = mysqli_fetch_assoc($rs)) {
    $r = strtolower($row['role']);
    if ($r === 'admin') $counts['admins'] = $row['c'];
    elseif ($r === 'agent') $counts['agents'] = $row['c'];
    elseif ($r === 'player') $counts['players'] = $row['c'];
    elseif ($r === 'club manager') $counts['managers'] = $row['c'];
}
$rs = mysqli_query($con, "SELECT COUNT(*) c FROM users WHERE created_at >= (NOW() - INTERVAL 7 DAY)");
$counts['new_signups'] = mysqli_fetch_assoc($rs)['c'] ?? 0;
$rs = mysqli_query($con, "SELECT COUNT(*) c FROM messages WHERE is_read = 0");
$counts['unread_messages'] = mysqli_fetch_assoc($rs)['c'] ?? 0;

$recent = [];
$rs = mysqli_query($con, "SELECT userName, role, created_at FROM users ORDER BY created_at DESC LIMIT 5");
while ($row = mysqli_fetch_assoc($rs)) { $recent[] = $row; }
?>
<main class="section"><div class="container">
    <h2 class="section-title">Admin Dashboard</h2>
    <p class="section-subtitle">Welcome, <?php echo htmlspecialchars($_SESSION['userName'] ?? 'Admin'); ?>.</p>

    <div class="kpi-grid">
        <div class="kpi-card"><div class="kpi-label">Admins</div><div class="kpi-value"><?php echo (int)$counts['admins']; ?></div></div>
        <div class="kpi-card"><div class="kpi-label">Agents</div><div class="kpi-value"><?php echo (int)$counts['agents']; ?></div></div>
        <div class="kpi-card"><div class="kpi-label">Players</div><div class="kpi-value"><?php echo (int)$counts['players']; ?></div></div>
        <div class="kpi-card"><div class="kpi-label">Club Managers</div><div class="kpi-value"><?php echo (int)$counts['managers']; ?></div></div>
        <div class="kpi-card"><div class="kpi-label">New (7d)</div><div class="kpi-value"><?php echo (int)$counts['new_signups']; ?></div></div>
        <div class="kpi-card"><div class="kpi-label">Unread Messages</div><div class="kpi-value"><?php echo (int)$counts['unread_messages']; ?></div></div>
    </div>

    <div class="card" style="padding:1rem;">
        <h3 class="section-title" style="font-size:1.25rem;">Recent Signups</h3>
        <table class="table" style="margin-top:0.5rem;">
            <thead><tr><th>Name</th><th>Role</th><th>Date</th></tr></thead>
            <tbody>
                <?php foreach ($recent as $r): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['userName']); ?></td>
                        <td><?php echo htmlspecialchars($r['role']); ?></td>
                        <td><?php echo htmlspecialchars($r['created_at']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="section-action" style="margin-top:1rem;">
        <a class="btn btn-primary" href="/football_website/admin/users.php">Manage Users</a>
        <a class="btn btn-outline" href="/football_website/admin/approvals.php">Approvals</a>
        <a class="btn btn-outline" href="/football_website/admin/clubs.php">Clubs</a>
        <a class="btn btn-outline" href="/football_website/admin/messages.php">Messages</a>
    </div>

</div></main>
<?php require __DIR__.'/../includes/footer.php'; ?>
</body>
</html>

