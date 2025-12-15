<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Football Agent Sierra Leone - Home</title>
    <meta name="description" content="Football Agent Sierra Leone – representing Sierra Leonean talent. Agency news, trials, scouting, player management, and transfers.">
    <meta name="keywords" content="Football Agent Sierra Leone, football agent, Sierra Leone, scouting, trials, player management, transfers">
    <link rel="stylesheet" href="/football_website/styles.css">
</head>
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
                <a href="/football_website/index.php#news" class="nav-link">News</a>
                <a href="/football_website/index.php#fixtures" class="nav-link">Fixtures</a>
                <a href="/football_website/index.php#players" class="nav-link">Players</a>
                <?php if (!empty($_SESSION['role']) && strtolower($_SESSION['role']) === 'admin'): ?>
                    <a href="/football_website/users.php" class="nav-link">Users</a>
                <?php endif; ?>
                <a href="/football_website/about.php" class="nav-link">About</a>
                <a href="/football_website/contact.php" class="nav-link">Contact</a>
            </div>
            <div class="header-actions">
                <button class="search-btn" aria-label="Search">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                </button>
                <?php if (isset($_SESSION['role'])): ?>
                    <a class="cta-auth-btn" href="/football_website/logout.php">Logout</a>
                <?php else: ?>
                    <a class="cta-auth-btn" href="/football_website/login.php">Login/Signup</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>

