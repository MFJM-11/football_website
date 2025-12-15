<?php 
require __DIR__.'/../includes/auth.php'; 
requireRole(['agent']); 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require __DIR__.'/../dbconnect.php';

$agent_id = $_SESSION['userID'] ?? 0;

// Handle delete action
if (isset($_GET['delete'])) {
    $player_id = intval($_GET['delete']);
    mysqli_query($con, "DELETE FROM players WHERE id = $player_id AND agent_id = $agent_id");
    header('Location: my_players.php?deleted=1');
    exit;
}

// Get search/filter params
$search = trim($_GET['search'] ?? '');
$position_filter = trim($_GET['position'] ?? '');
$status_filter = trim($_GET['status'] ?? '');

// Build query
$where = ["agent_id = $agent_id"];
if ($search) {
    $s = mysqli_real_escape_string($con, $search);
    $where[] = "(full_name LIKE '%$s%' OR nationality LIKE '%$s%' OR city LIKE '%$s%')";
}
if ($position_filter) {
    $where[] = "position = '" . mysqli_real_escape_string($con, $position_filter) . "'";
}
if ($status_filter) {
    $where[] = "contract_status = '" . mysqli_real_escape_string($con, $status_filter) . "'";
}
$where_clause = 'WHERE ' . implode(' AND ', $where);

$sql = "SELECT * FROM players $where_clause ORDER BY created_at DESC";
$result = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Players - Football Agent Sierra Leone</title>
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
            <h2 class="section-title">My Players</h2>
            <p class="section-subtitle">Manage your player profiles</p>
        </div>
        <a href="/football_website/agent/add_player.php" class="btn btn-primary">Add Player</a>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="card" style="padding:1rem; margin-bottom:1.5rem; border-left:4px solid var(--color-accent);">
            <p>Player profile deleted successfully.</p>
        </div>
    <?php endif; ?>

    <!-- Filters and Search -->
    <div class="card" style="padding:1rem; margin-bottom:1.5rem;">
        <form method="get" style="display:grid; grid-template-columns:2fr 1fr 1fr auto; gap:1rem; align-items:end;">
            <div>
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-input" placeholder="Name, nationality, or city..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div>
                <label class="form-label">Position</label>
                <select name="position" class="form-select">
                    <option value="">All Positions</option>
                    <option value="Goalkeeper" <?php echo $position_filter === 'Goalkeeper' ? 'selected' : ''; ?>>Goalkeeper</option>
                    <option value="Defender" <?php echo $position_filter === 'Defender' ? 'selected' : ''; ?>>Defender</option>
                    <option value="Midfielder" <?php echo $position_filter === 'Midfielder' ? 'selected' : ''; ?>>Midfielder</option>
                    <option value="Forward" <?php echo $position_filter === 'Forward' ? 'selected' : ''; ?>>Forward</option>
                </select>
            </div>
            <div>
                <label class="form-label">Contract Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="Available" <?php echo $status_filter === 'Available' ? 'selected' : ''; ?>>Available</option>
                    <option value="Under Contract" <?php echo $status_filter === 'Under Contract' ? 'selected' : ''; ?>>Under Contract</option>
                    <option value="Trial" <?php echo $status_filter === 'Trial' ? 'selected' : ''; ?>>Trial</option>
                    <option value="Free Agent" <?php echo $status_filter === 'Free Agent' ? 'selected' : ''; ?>>Free Agent</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Filter</button>
                <?php if ($search || $position_filter || $status_filter): ?>
                    <a href="my_players.php" class="btn btn-outline" style="margin-top:0.5rem; display:block;">Clear</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card">
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(300px, 1fr)); gap:1.5rem;">
                <?php while ($player = mysqli_fetch_assoc($result)): ?>
                    <div class="player-card" style="background:var(--color-card); border:1px solid var(--color-border); border-radius:var(--radius-lg); padding:1.5rem; transition:var(--transition);">
                        <?php if ($player['profile_image']): ?>
                            <div style="margin-bottom:1rem;">
                                <img src="/football_website/<?php echo htmlspecialchars($player['profile_image']); ?>" alt="<?php echo htmlspecialchars($player['full_name']); ?>" style="width:100%; height:200px; object-fit:cover; border-radius:var(--radius-lg);">
                            </div>
                        <?php endif; ?>
                        <div style="display:flex; justify-content:space-between; align-items:start; margin-bottom:1rem;">
                            <div>
                                <h3 style="font-size:1.25rem; margin-bottom:0.25rem;"><?php echo htmlspecialchars($player['full_name']); ?></h3>
                                <?php if ($player['position']): ?>
                                    <span style="color:var(--color-primary); font-size:0.875rem;"><?php echo htmlspecialchars($player['position']); ?></span>
                                <?php endif; ?>
                            </div>
                            <div style="display:flex; gap:0.5rem;">
                                <a href="/football_website/agent/edit_player.php?id=<?php echo $player['id']; ?>" class="action-link" style="font-size:0.875rem;">Edit</a>
                                <a href="my_players.php?delete=<?php echo $player['id']; ?>" class="action-link" style="font-size:0.875rem; color:#ef4444;" onclick="return confirm('Delete this player profile?')">Delete</a>
                            </div>
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.75rem; margin-bottom:1rem; font-size:0.875rem; color:var(--color-text-muted);">
                            <?php 
                            $age = null;
                            if ($player['date_of_birth']) {
                                $age = date('Y') - date('Y', strtotime($player['date_of_birth']));
                            }
                            if ($age): ?>
                                <div>Age: <?php echo $age; ?></div>
                            <?php endif; ?>
                            <?php if ($player['nationality']): ?>
                                <div>Nationality: <?php echo htmlspecialchars($player['nationality']); ?></div>
                            <?php endif; ?>
                            <?php if ($player['height_cm']): ?>
                                <div>Height: <?php echo $player['height_cm']; ?> cm</div>
                            <?php endif; ?>
                            <?php if ($player['contract_status']): ?>
                                <div>Status: <?php echo htmlspecialchars($player['contract_status']); ?></div>
                            <?php endif; ?>
                        </div>
                        <?php if ($player['bio']): ?>
                            <p style="font-size:0.875rem; color:var(--color-text-muted); margin-bottom:1rem; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                <?php echo htmlspecialchars(substr($player['bio'], 0, 100)); ?><?php echo strlen($player['bio']) > 100 ? '...' : ''; ?>
                            </p>
                        <?php endif; ?>
                        <?php if ($player['is_public']): ?>
                            <span style="display:inline-block; padding:0.25rem 0.75rem; background:rgba(46,187,78,0.2); color:var(--color-accent); border-radius:var(--radius-full); font-size:0.75rem;">Public</span>
                        <?php else: ?>
                            <span style="display:inline-block; padding:0.25rem 0.75rem; background:rgba(220,15,20,0.2); color:#ef4444; border-radius:var(--radius-full); font-size:0.75rem;">Private</span>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="text-align:center; padding:3rem; color:var(--color-text-muted);">
                <p style="margin-bottom:1rem;">No players found.</p>
                <a href="/football_website/agent/add_player.php" class="btn btn-primary">Add Your First Player</a>
            </div>
        <?php endif; ?>
    </div>
</div></main>
<?php require __DIR__.'/../includes/footer.php'; ?>
</body>
</html>
