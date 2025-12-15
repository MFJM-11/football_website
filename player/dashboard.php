<?php 
require __DIR__.'/../includes/auth.php'; 
requireRole(['player']); 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require __DIR__.'/../dbconnect.php';

$user_id = $_SESSION['userID'] ?? 0;

// Get player profile
$profile = null;
$result = mysqli_query($con, "SELECT * FROM players WHERE user_id = $user_id");
if ($result && mysqli_num_rows($result) > 0) {
    $profile = mysqli_fetch_assoc($result);
}

$has_profile = $profile !== null;
$is_public = $profile && $profile['is_public'] ? true : false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Player Dashboard - Football Agent Sierra Leone</title>
    <link rel="stylesheet" href="/football_website/styles.css">
</head>
<body>
<header class="header">
    <nav class="nav-container">
        <div class="nav-content">
            <div class="logo-section">
                <a href="/football_website/player/dashboard.php" class="logo-link">
                    <img src="/football_website/images/logo.png" alt="Football Agent Sierra Leone" class="logo-image">
                    <span class="logo-text">Football Agent Sierra Leone</span>
                </a>
            </div>
            <div class="nav-menu">
                <a href="/football_website/player/dashboard.php" class="nav-link">Dashboard</a>
                <a href="/football_website/player/profile.php" class="nav-link">Profile</a>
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
            <h2 class="section-title">Player Dashboard</h2>
            <p class="section-subtitle">Welcome back, <?php echo htmlspecialchars($_SESSION['userName'] ?? 'Player'); ?></p>
        </div>
    </div>

    <?php if (!$has_profile): ?>
        <div class="card" style="padding:2rem; text-align:center; margin-bottom:1.5rem; border-left:4px solid var(--color-primary);">
            <h3 style="margin-bottom:0.5rem;">Create Your Profile</h3>
            <p style="color:var(--color-text-muted); margin-bottom:1.5rem;">Get started by creating your player profile. This will help agents and club managers find you.</p>
            <a href="/football_website/player/profile.php" class="btn btn-primary">Create Profile</a>
        </div>
    <?php else: ?>
        <div class="kpi-grid" style="grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));">
            <div class="kpi-card">
                <div class="kpi-label">Profile Status</div>
                <div class="kpi-value" style="font-size:1rem;">
                    <?php if ($is_public): ?>
                        <span style="color:var(--color-accent);">Public</span>
                    <?php else: ?>
                        <span style="color:var(--color-text-muted);">Private</span>
                    <?php endif; ?>
                </div>
            </div>
            <?php if ($profile['position']): ?>
                <div class="kpi-card">
                    <div class="kpi-label">Position</div>
                    <div class="kpi-value" style="font-size:1rem;"><?php echo htmlspecialchars($profile['position']); ?></div>
                </div>
            <?php endif; ?>
            <?php if ($profile['experience_years']): ?>
                <div class="kpi-card">
                    <div class="kpi-label">Experience</div>
                    <div class="kpi-value" style="font-size:1rem;"><?php echo $profile['experience_years']; ?> years</div>
                </div>
            <?php endif; ?>
            <?php if ($profile['contract_status']): ?>
                <div class="kpi-card">
                    <div class="kpi-label">Contract Status</div>
                    <div class="kpi-value" style="font-size:1rem;"><?php echo htmlspecialchars($profile['contract_status']); ?></div>
                </div>
            <?php endif; ?>
        </div>

        <div class="card" style="padding:1.5rem; margin-top:1.5rem;">
            <div style="display:flex; justify-content:space-between; align-items:start; margin-bottom:1rem;">
                <div>
                    <h3 style="font-size:1.25rem; margin-bottom:0.5rem;">Profile Overview</h3>
                    <p style="color:var(--color-text-muted);">Your current profile information</p>
                </div>
                <a href="/football_website/player/profile.php" class="btn btn-outline">Edit Profile</a>
            </div>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:1.5rem;">
                <div>
                    <strong style="color:var(--color-text-muted); font-size:0.875rem;">Full Name</strong>
                    <p style="margin-top:0.25rem;"><?php echo htmlspecialchars($profile['full_name']); ?></p>
                </div>
                <?php if ($profile['date_of_birth']): ?>
                    <div>
                        <strong style="color:var(--color-text-muted); font-size:0.875rem;">Date of Birth</strong>
                        <p style="margin-top:0.25rem;"><?php echo date('F j, Y', strtotime($profile['date_of_birth'])); ?></p>
                    </div>
                <?php endif; ?>
                <?php if ($profile['nationality']): ?>
                    <div>
                        <strong style="color:var(--color-text-muted); font-size:0.875rem;">Nationality</strong>
                        <p style="margin-top:0.25rem;"><?php echo htmlspecialchars($profile['nationality']); ?></p>
                    </div>
                <?php endif; ?>
                <?php if ($profile['city']): ?>
                    <div>
                        <strong style="color:var(--color-text-muted); font-size:0.875rem;">City</strong>
                        <p style="margin-top:0.25rem;"><?php echo htmlspecialchars($profile['city']); ?></p>
                    </div>
                <?php endif; ?>
                <?php if ($profile['height_cm']): ?>
                    <div>
                        <strong style="color:var(--color-text-muted); font-size:0.875rem;">Height</strong>
                        <p style="margin-top:0.25rem;"><?php echo $profile['height_cm']; ?> cm</p>
                    </div>
                <?php endif; ?>
                <?php if ($profile['weight_kg']): ?>
                    <div>
                        <strong style="color:var(--color-text-muted); font-size:0.875rem;">Weight</strong>
                        <p style="margin-top:0.25rem;"><?php echo $profile['weight_kg']; ?> kg</p>
                    </div>
                <?php endif; ?>
            </div>
            <?php if ($profile['bio']): ?>
                <div style="margin-top:1.5rem; padding-top:1.5rem; border-top:1px solid var(--color-border);">
                    <strong style="color:var(--color-text-muted); font-size:0.875rem;">Biography</strong>
                    <p style="margin-top:0.5rem; line-height:1.6;"><?php echo nl2br(htmlspecialchars($profile['bio'])); ?></p>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="section-action" style="margin-top:1.5rem;">
        <a class="btn btn-primary" href="/football_website/player/profile.php"><?php echo $has_profile ? 'Edit Profile' : 'Create Profile'; ?></a>
    </div>

</div></main>
<?php require __DIR__.'/../includes/footer.php'; ?>
</body>
</html>
