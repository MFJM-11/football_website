<?php 
require __DIR__.'/../includes/auth.php'; 
requireRole(['club manager']); 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require __DIR__.'/../dbconnect.php';

// Get search/filter params
$search = trim($_GET['search'] ?? '');
$position_filter = trim($_GET['position'] ?? '');
$status_filter = trim($_GET['status'] ?? '');
$min_age = intval($_GET['min_age'] ?? 0);
$max_age = intval($_GET['max_age'] ?? 0);

// Build query - only show public profiles
$where = ["is_public = 1"];
if ($search) {
    $s = mysqli_real_escape_string($con, $search);
    $where[] = "(full_name LIKE '%$s%' OR nationality LIKE '%$s%' OR city LIKE '%$s%' OR bio LIKE '%$s%')";
}
if ($position_filter) {
    $where[] = "position = '" . mysqli_real_escape_string($con, $position_filter) . "'";
}
if ($status_filter) {
    $where[] = "contract_status = '" . mysqli_real_escape_string($con, $status_filter) . "'";
}
if ($min_age > 0 || $max_age > 0) {
    $where[] = "date_of_birth IS NOT NULL";
}

$where_clause = 'WHERE ' . implode(' AND ', $where);
$sql = "SELECT p.*, u.userName as agent_name, u.email as agent_email FROM players p LEFT JOIN users u ON p.agent_id = u.userID $where_clause ORDER BY p.created_at DESC";
$result = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Player Database - Football Agent Sierra Leone</title>
    <link rel="stylesheet" href="/football_website/styles.css">
</head>
<body>
<header class="header">
    <nav class="nav-container">
        <div class="nav-content">
            <div class="logo-section">
                <a href="/football_website/manager/dashboard.php" class="logo-link">
                    <img src="/football_website/images/logo.png" alt="Football Agent Sierra Leone" class="logo-image">
                    <span class="logo-text">Football Agent Sierra Leone</span>
                </a>
            </div>
            <div class="nav-menu">
                <a href="/football_website/manager/dashboard.php" class="nav-link">Dashboard</a>
                <a href="/football_website/manager/players.php" class="nav-link">Player Database</a>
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
            <h2 class="section-title">Player Database</h2>
            <p class="section-subtitle">Search and browse available players</p>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="card" style="padding:1rem; margin-bottom:1.5rem;">
        <form method="get" style="display:grid; grid-template-columns:2fr 1fr 1fr 1fr 1fr auto; gap:1rem; align-items:end;">
            <div>
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-input" placeholder="Name, nationality, city, or bio..." value="<?php echo htmlspecialchars($search); ?>">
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
                <label class="form-label">Min Age</label>
                <input type="number" name="min_age" class="form-input" min="0" max="100" value="<?php echo htmlspecialchars($min_age); ?>">
            </div>
            <div>
                <label class="form-label">Max Age</label>
                <input type="number" name="max_age" class="form-input" min="0" max="100" value="<?php echo htmlspecialchars($max_age); ?>">
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if ($search || $position_filter || $status_filter || $min_age || $max_age): ?>
                    <a href="players.php" class="btn btn-outline" style="margin-top:0.5rem; display:block;">Clear</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card">
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(350px, 1fr)); gap:1.5rem;">
                <?php while ($player = mysqli_fetch_assoc($result)): ?>
                    <?php
                    $age = $player['date_of_birth'] ? (date('Y') - date('Y', strtotime($player['date_of_birth']))) : null;
                    if ($min_age > 0 && (!$age || $age < $min_age)) continue;
                    if ($max_age > 0 && (!$age || $age > $max_age)) continue;
                    ?>
                    <div class="player-card scroll-animate" style="background:var(--color-card); border:1px solid var(--color-border); border-radius:var(--radius-lg); padding:1.5rem; transition:var(--transition);">
                        <?php if ($player['profile_image']): ?>
                            <div style="margin-bottom:1rem;">
                                <img src="/football_website/<?php echo htmlspecialchars($player['profile_image']); ?>" alt="<?php echo htmlspecialchars($player['full_name']); ?>" style="width:100%; height:200px; object-fit:cover; border-radius:var(--radius-lg);">
                            </div>
                        <?php endif; ?>
                        <div style="margin-bottom:1rem;">
                            <h3 style="font-size:1.25rem; margin-bottom:0.25rem;"><?php echo htmlspecialchars($player['full_name']); ?></h3>
                            <div style="display:flex; gap:1rem; flex-wrap:wrap; font-size:0.875rem; color:var(--color-text-muted);">
                                <?php if ($player['position']): ?>
                                    <span style="color:var(--color-primary);"><?php echo htmlspecialchars($player['position']); ?></span>
                                <?php endif; ?>
                                <?php if ($age): ?>
                                    <span>Age: <?php echo $age; ?></span>
                                <?php endif; ?>
                                <?php if ($player['nationality']): ?>
                                    <span><?php echo htmlspecialchars($player['nationality']); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.75rem; margin-bottom:1rem; font-size:0.875rem; color:var(--color-text-muted);">
                            <?php if ($player['height_cm']): ?>
                                <div>Height: <?php echo $player['height_cm']; ?> cm</div>
                            <?php endif; ?>
                            <?php if ($player['weight_kg']): ?>
                                <div>Weight: <?php echo $player['weight_kg']; ?> kg</div>
                            <?php endif; ?>
                            <?php if ($player['preferred_foot']): ?>
                                <div>Foot: <?php echo htmlspecialchars($player['preferred_foot']); ?></div>
                            <?php endif; ?>
                            <?php if ($player['experience_years']): ?>
                                <div>Experience: <?php echo $player['experience_years']; ?> years</div>
                            <?php endif; ?>
                        </div>
                        <?php if ($player['bio']): ?>
                            <p style="font-size:0.875rem; color:var(--color-text-muted); margin-bottom:1rem; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;">
                                <?php echo htmlspecialchars(substr($player['bio'], 0, 150)); ?><?php echo strlen($player['bio']) > 150 ? '...' : ''; ?>
                            </p>
                        <?php endif; ?>
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:1rem; padding-top:1rem; border-top:1px solid var(--color-border);">
                            <div>
                                <span style="display:inline-block; padding:0.25rem 0.75rem; background:rgba(29,126,216,0.2); color:var(--color-primary); border-radius:var(--radius-full); font-size:0.75rem;">
                                    <?php echo htmlspecialchars($player['contract_status']); ?>
                                </span>
                                <?php if ($player['asking_price'] && $player['asking_price'] > 0): ?>
                                    <span style="display:block; margin-top:0.5rem; font-size:0.875rem; color:var(--color-accent);">
                                        Price: Le <?php echo number_format($player['asking_price'], 2); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <?php if ($player['contact_email'] || $player['contact_phone']): ?>
                                <div style="font-size:0.875rem; color:var(--color-text-muted);">
                                    <?php if ($player['contact_email']): ?>
                                        <div><a href="mailto:<?php echo htmlspecialchars($player['contact_email']); ?>" style="color:var(--color-primary);">Contact</a></div>
                                    <?php endif; ?>
                                    <?php if ($player['agent_name']): ?>
                                        <div style="margin-top:0.25rem;">Agent: <?php echo htmlspecialchars($player['agent_name']); ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="text-align:center; padding:3rem; color:var(--color-text-muted);">
                <p>No players found matching your criteria.</p>
            </div>
        <?php endif; ?>
    </div>
</div></main>
<?php require __DIR__.'/../includes/footer.php'; ?>
<script src="/football_website/script.js"></script>
</body>
</html>
