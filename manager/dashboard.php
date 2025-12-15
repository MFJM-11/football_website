<?php 
require __DIR__.'/../includes/auth.php'; 
requireRole(['club manager']); 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Club Manager Dashboard - Football Agent Sierra Leone</title>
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
    <h2 class="section-title">Club Manager Dashboard</h2>
    <div class="section-action">
        <a class="btn btn-primary" href="/football_website/manager/players.php">Player Database</a>
    </div>
</div></main>
<?php require __DIR__.'/../includes/footer.php'; ?>
</body>
</html>

