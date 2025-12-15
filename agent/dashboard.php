<?php 
require __DIR__.'/../includes/auth.php'; 
requireRole(['agent']); 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require __DIR__.'/../dbconnect.php';

$agent_id = $_SESSION['userID'] ?? 0;

// Get statistics
$stats = [
    'total_players' => 0,
    'public_players' => 0,
    'available_players' => 0,
    'under_contract' => 0
];

$result = mysqli_query($con, "SELECT COUNT(*) as total FROM players WHERE agent_id = $agent_id");
if ($row = mysqli_fetch_assoc($result)) {
    $stats['total_players'] = $row['total'];
}

$result = mysqli_query($con, "SELECT COUNT(*) as total FROM players WHERE agent_id = $agent_id AND is_public = 1");
if ($row = mysqli_fetch_assoc($result)) {
    $stats['public_players'] = $row['total'];
}

$result = mysqli_query($con, "SELECT COUNT(*) as total FROM players WHERE agent_id = $agent_id AND contract_status = 'Available'");
if ($row = mysqli_fetch_assoc($result)) {
    $stats['available_players'] = $row['total'];
}

$result = mysqli_query($con, "SELECT COUNT(*) as total FROM players WHERE agent_id = $agent_id AND contract_status = 'Under Contract'");
if ($row = mysqli_fetch_assoc($result)) {
    $stats['under_contract'] = $row['total'];
}

// Get recent players
$recent_players = [];
$result = mysqli_query($con, "SELECT id, full_name, position, contract_status, created_at FROM players WHERE agent_id = $agent_id ORDER BY created_at DESC LIMIT 5");
while ($row = mysqli_fetch_assoc($result)) {
    $recent_players[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Dashboard - Football Agent Sierra Leone</title>
    <link rel="stylesheet" href="/football_website/styles.css">
</head>
<body>
<header class="header">
    <nav class="nav-container">
        <div class="nav-content">
            <div class="logo-section">
                <a href="/football_website/agent/dashboard.php" class="logo-link">
                    <img src="/football_website/images/logo.png" alt="Football Agent Sierra Leone" class="logo-image">
                    <span class="logo-text">Football Agent Sierra Leone</span>
                </a>
            </div>
            <div class="nav-menu">
                <a href="/football_website/agent/dashboard.php" class="nav-link">Dashboard</a>
                <a href="/football_website/agent/my_players.php" class="nav-link">My Players</a>
                <a href="/football_website/agent/add_player.php" class="nav-link">Add Player</a>
                <a href="/football_website/index.php" class="nav-link">Public Site</a>
            </div>
            <div class="header-actions">
                <a class="cta-auth-btn" href="/football_website/logout.php">Logout</a>
            </div>
        </div>
    </nav>
</header>
<main class="section"><div class="container">
    <div class="section-header">
        <div>
            <h2 class="section-title">Agent Dashboard</h2>
            <p class="section-subtitle">Welcome back, <?php echo htmlspecialchars($_SESSION['userName'] ?? 'Agent'); ?></p>
        </div>
        <a href="/football_website/agent/add_player.php" class="btn btn-primary">Add Player</a>
    </div>

    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-label">Total Players</div>
            <div class="kpi-value"><?php echo $stats['total_players']; ?></div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Public Profiles</div>
            <div class="kpi-value"><?php echo $stats['public_players']; ?></div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Available</div>
            <div class="kpi-value"><?php echo $stats['available_players']; ?></div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Under Contract</div>
            <div class="kpi-value"><?php echo $stats['under_contract']; ?></div>
        </div>
    </div>

    <?php if (!empty($recent_players)): ?>
        <div class="card" style="padding:1.5rem; margin-top:1.5rem;">
            <h3 class="section-title" style="font-size:1.25rem; margin-bottom:1rem;">Recent Players</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Status</th>
                        <th>Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_players as $player): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($player['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($player['position'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($player['contract_status']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($player['created_at'])); ?></td>
                            <td>
                                <a href="/football_website/agent/edit_player.php?id=<?php echo $player['id']; ?>" class="action-link">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="section-action" style="margin-top:1.5rem;">
        <a class="btn btn-primary" href="/football_website/agent/add_player.php">Add New Player</a>
        <a class="btn btn-outline" href="/football_website/agent/my_players.php">View All Players</a>
    </div>

</div></main>
<?php require __DIR__.'/../includes/footer.php'; ?>
</body>
</html>
