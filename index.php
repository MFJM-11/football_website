<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Football Agent Sierra Leone - Home</title>
    <meta name="description" content="Football Agent Sierra Leone – representing Sierra Leonean talent. Agency news, trials, scouting, player management, and transfers.">
    <meta name="keywords" content="Football Agent Sierra Leone, football agent, Sierra Leone, scouting, trials, player management, transfers">
    <link rel="stylesheet" href="/football_website/styles.css">
</head>
<body>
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
                <a href="/football_website/fixtures.php" class="nav-link">Fixtures</a>
                <?php if (!empty($_SESSION['role']) && strtolower($_SESSION['role']) === 'admin'): ?>
                    <a href="/football_website/admin/users.php" class="nav-link">Users</a>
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


    <!-- Main Content -->
    <main>
        <!-- Hero Section -->
        <section id="home" class="hero-section">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <div class="hero-text">
                    <div class="hero-badge">
                        <span class="badge-dot"></span>
                        <span class="badge-text">Agency Update</span>
                    </div>
                    <h1 class="hero-title">Empowering Sierra Leonean Talent</h1>
                    <p class="hero-description">
                        We scout, mentor, and represent footballers across Sierra Leone—connecting talent to trials, scholarships, and professional contracts.
                    </p>
                    <div class="hero-buttons">
                        <button class="btn btn-primary">Read Full Report</button>
                        <button class="btn btn-outline">Watch Highlights</button>
                    </div>
                </div>
            </div>
        </section>
        <!-- <hr> -->

        <!-- Latest News Section -->
        <section id="news" class="section">
            <div class="container">
                <div class="section-header">
                    <div>
                        <h2 class="section-title">Latest News</h2>
                        <p class="section-subtitle">Stay updated with agency news, trials, and signings</p>
                    </div>
                </div>

                <div class="news-grid">
                    <article class="news-card news-card-featured">
                        <div class="news-image-wrapper">
                            <div>
                                <img src="/football_website/images/trials.jpg" alt="Agency scouting camp in Freetown">
                            </div>
                            <span class="news-category">Agency News</span>
                        </div>
                        <div class="news-content">
                            <h3 class="news-title">Successful Elite Trials in Freetown</h3>
                            <p class="news-excerpt">
                                Over 200 players attended our elite trials; 15 shortlisted for international academy assessments.
                            </p>
                            <div class="news-meta">
                                <span class="news-date">2 hours ago</span>
                            </div>
                        </div>
                    </article>

                    <article class="news-card">
                        <div class="news-image-wrapper">
                                <img src="/football_website/images/partnership.jpg" alt="Player training session" class="news-image">
                            <span class="news-category">Team News</span>
                        </div>
                        <div class="news-content">
                            <h3 class="news-title">New Partnership: Regional Academies</h3>
                            <p class="news-excerpt">
                                We’ve partnered with three academies to expand scouting coverage in Bo, Kenema, and Makeni.
                            </p>
                            <div class="news-meta">
                                <span class="news-date">5 hours ago</span>
                            </div>
                        </div>
                    </article>

                    <article class="news-card">
                        <div class="news-image-wrapper">
                                <img src="/football_website/images/workshop.jpg" alt="Press conference" class="news-image">
                            <span class="news-category">Interview</span>
                        </div>
                        <div class="news-content">
                            <h3 class="news-title">Player Representation Workshop</h3>
                            <p class="news-excerpt">
                                Our legal and compliance team hosted a workshop on contracts and player welfare in Sierra Leone.
                            </p>
                            <div class="news-meta">
                                <span class="news-date">1 day ago</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Match Schedule Section -->
        <section id="fixtures" class="section section-alt">
            <div class="container">
                <div class="section-header">
                    <div>
                        <h2 class="section-title">Match Schedule</h2>
                        <p class="section-subtitle">Sierra Leone Premier League fixtures</p>
                    </div>
                    <a href="/football_website/fixtures.php" class="btn btn-outline">View All</a>
                </div>

                <?php
                // Function to get team logo path (same as fixtures.php)
                function getTeamLogoPath($teamName) {
                    $logosPath = '/football_website/logos/';
                    $teamLogos = [
                        'East End Lions' => 'East End Lions FC (Sierra Leone).jpeg',
                        'Mighty Blackpool' => 'Mighty Blackpool FC (Sierra Leone).jpeg',
                        'FC Kallon' => 'FC Kallon (Sierra Leone).jpeg',
                        'East End Tigers' => 'East End Tigers FC (Sierra Leone).jpeg',
                        'Kamboi Eagles' => 'Kamboi Eagles FC (Sierra Leone).jpeg',
                        'Bo Rangers' => 'Bo Rangers.jpeg',
                        'Wusum Stars' => 'Wusum Stars FC (Sierra Leone).jpeg',
                        'Wilberforce Strikers' => 'Wilberforce Strikers FC (Sierra Leone).jpeg',
                        'Bai Bureh Warriors' => 'Bai Bureh Warriors FC (Sierra Leone).jpeg',
                        'Bhantal FC' => 'Bhantal FC (Sierra Leone).jpeg',
                        'Bhantal' => 'Bhantal FC (Sierra Leone).jpeg',
                        'Central Parade' => 'Cental Parade FC.jpeg',
                        'Central Parade FC' => 'Cental Parade FC.jpeg',
                        'Cental Parade' => 'Cental Parade FC.jpeg',
                        'Lamboi FC' => 'Lamboi FC (Sierra Leone).jpeg',
                        'Luawa FC' => 'Luawa FC (Sierra Leone).jpeg',
                    ];
                    
                    foreach ($teamLogos as $team => $logo) {
                        if (stripos($teamName, $team) !== false || stripos($team, $teamName) !== false) {
                            return $logosPath . $logo;
                        }
                    }
                    return null;
                }
                ?>

                <div class="match-grid">
                    <div class="match-card">
                        <div class="match-header">
                            <span class="competition-badge">Sierra Leone Premier League</span>
                            <span class="venue-label">Home</span>
                        </div>
                        <div class="match-teams">
                            <div class="team">
                                <?php 
                                $homeLogo = getTeamLogoPath('East End Lions');
                                if ($homeLogo): ?>
                                    <img src="<?php echo htmlspecialchars($homeLogo); ?>" alt="East End Lions" class="team-logo-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="team-logo" style="display:none;">EEL</div>
                                <?php else: ?>
                                    <div class="team-logo">EEL</div>
                                <?php endif; ?>
                                <span class="team-name">East End Lions</span>
                            </div>
                            <div class="match-vs">VS</div>
                            <div class="team">
                                <?php 
                                $awayLogo = getTeamLogoPath('Mighty Blackpool');
                                if ($awayLogo): ?>
                                    <img src="<?php echo htmlspecialchars($awayLogo); ?>" alt="Mighty Blackpool" class="team-logo-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="team-logo team-logo-opponent" style="display:none;">MBP</div>
                                <?php else: ?>
                                    <div class="team-logo team-logo-opponent">MBP</div>
                                <?php endif; ?>
                                <span class="team-name">Mighty Blackpool</span>
                            </div>
                        </div>
                        <div class="match-info">
                            <div class="match-detail">
                                <svg class="icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                November 28, 2025
                            </div>
                            <div class="match-detail">
                                <svg class="icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                16:00 GMT
                            </div>
                        </div>
                        <button class="btn btn-primary btn-full buy-ticket-btn" data-fixture-id="1" data-home-team="East End Lions" data-away-team="Mighty Blackpool" data-match-date="November 28, 2025" data-match-time="16:00">Buy Tickets</button>
                    </div>

                    <div class="match-card">
                        <div class="match-header">
                            <span class="competition-badge">Sierra Leone Premier League</span>
                            <span class="venue-label">Away</span>
                        </div>
                        <div class="match-teams">
                            <div class="team">
                                <?php 
                                $homeLogo2 = getTeamLogoPath('FC Kallon');
                                if ($homeLogo2): ?>
                                    <img src="<?php echo htmlspecialchars($homeLogo2); ?>" alt="FC Kallon" class="team-logo-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="team-logo" style="display:none;">FCK</div>
                                <?php else: ?>
                                    <div class="team-logo">FCK</div>
                                <?php endif; ?>
                                <span class="team-name">FC Kallon</span>
                            </div>
                            <div class="match-vs">VS</div>
                            <div class="team">
                                <?php 
                                $awayLogo2 = getTeamLogoPath('East End Tigers');
                                if ($awayLogo2): ?>
                                    <img src="<?php echo htmlspecialchars($awayLogo2); ?>" alt="East End Tigers" class="team-logo-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="team-logo team-logo-opponent" style="display:none;">EET</div>
                                <?php else: ?>
                                    <div class="team-logo team-logo-opponent">EET</div>
                                <?php endif; ?>
                                <span class="team-name">East End Tigers</span>
                            </div>
                        </div>
                        <div class="match-info">
                            <div class="match-detail">
                                <svg class="icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                December 05, 2025
                            </div>
                            <div class="match-detail">
                                <svg class="icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                16:00 GMT
                            </div>
                        </div>
                        <button class="btn btn-primary btn-full buy-ticket-btn" data-fixture-id="1" data-home-team="East End Lions" data-away-team="Mighty Blackpool" data-match-date="November 28, 2025" data-match-time="16:00">Buy Tickets</button>
                    </div>

                    <div class="match-card">
                        <div class="match-header">
                            <span class="competition-badge">Sierra Leone Premier League</span>
                            <span class="venue-label">Home</span>
                        </div>
                        <div class="match-teams">
                            <div class="team">
                                <?php 
                                $homeLogo3 = getTeamLogoPath('Kamboi Eagles');
                                if ($homeLogo3): ?>
                                    <img src="<?php echo htmlspecialchars($homeLogo3); ?>" alt="Kamboi Eagles" class="team-logo-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="team-logo" style="display:none;">KE</div>
                                <?php else: ?>
                                    <div class="team-logo">KE</div>
                                <?php endif; ?>
                                <span class="team-name">Kamboi Eagles</span>
                            </div>
                            <div class="match-vs">VS</div>
                            <div class="team">
                                <?php 
                                $awayLogo3 = getTeamLogoPath('Bo Rangers');
                                if ($awayLogo3): ?>
                                    <img src="<?php echo htmlspecialchars($awayLogo3); ?>" alt="Bo Rangers" class="team-logo-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="team-logo team-logo-opponent" style="display:none;">BOR</div>
                                <?php else: ?>
                                    <div class="team-logo team-logo-opponent">BOR</div>
                                <?php endif; ?>
                                <span class="team-name">Bo Rangers</span>
                            </div>
                        </div>
                        <div class="match-info">
                            <div class="match-detail">
                                <svg class="icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                December 12, 2025
                            </div>
                            <div class="match-detail">
                                <svg class="icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                16:00 GMT
                            </div>
                        </div>
                        <button class="btn btn-primary btn-full buy-ticket-btn" data-fixture-id="1" data-home-team="East End Lions" data-away-team="Mighty Blackpool" data-match-date="November 28, 2025" data-match-time="16:00">Buy Tickets</button>
                    </div>

                    <div class="match-card">
                        <div class="match-header">
                            <span class="competition-badge">Sierra Leone Premier League</span>
                            <span class="venue-label">Home</span>
                        </div>
                        <div class="match-teams">
                            <div class="team">
                                <?php 
                                $homeLogo4 = getTeamLogoPath('Wusum Stars');
                                if ($homeLogo4): ?>
                                    <img src="<?php echo htmlspecialchars($homeLogo4); ?>" alt="Wusum Stars" class="team-logo-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="team-logo" style="display:none;">WUS</div>
                                <?php else: ?>
                                    <div class="team-logo">WUS</div>
                                <?php endif; ?>
                                <span class="team-name">Wusum Stars</span>
                            </div>
                            <div class="match-vs">VS</div>
                            <div class="team">
                                <?php 
                                $awayLogo4 = getTeamLogoPath('Wilberforce Strikers');
                                if ($awayLogo4): ?>
                                    <img src="<?php echo htmlspecialchars($awayLogo4); ?>" alt="Wilberforce Strikers" class="team-logo-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="team-logo team-logo-opponent" style="display:none;">WIL</div>
                                <?php else: ?>
                                    <div class="team-logo team-logo-opponent">WIL</div>
                                <?php endif; ?>
                                <span class="team-name">Wilberforce Strikers</span>
                            </div>
                        </div>
                        <div class="match-info">
                            <div class="match-detail">
                                <svg class="icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                December 19, 2025
                            </div>
                            <div class="match-detail">
                                <svg class="icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                16:00 GMT
                            </div>
                        </div>
                        <button class="btn btn-primary btn-full buy-ticket-btn" data-fixture-id="1" data-home-team="East End Lions" data-away-team="Mighty Blackpool" data-match-date="November 28, 2025" data-match-time="16:00">Buy Tickets</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Players Section -->
        <section id="players" class="section">
            <div class="container">
                <div class="section-header-center">
                    <h2 class="section-title">Top Goalscorers and Assists</h2>
                    <p class="section-subtitle">Sierra Leone Premier League leaders</p>
                </div>

                <div class="player-grid">
                    <div class="player-card">
                        <div class="player-header">
                            <div class="player-avatar">
                                <div class="player-number">9</div>
                            </div>
                        </div>
                        <div class="player-info">
                            <h3 class="player-name">Musa Noah Kamara</h3>
                            <p class="player-position">Bo Rangers</p>
                        </div>
                        <div class="player-stats">
                            <div class="stat-row">
                                <span class="stat-label">Goals</span>
                                <span class="stat-value">15</span>
                            </div>
                        </div>
                        <button class="btn btn-outline btn-full">View Profile</button>
                    </div>

                    <div class="player-card">
                        <div class="player-header">
                            <div class="player-avatar">
                                <div class="player-number">11</div>
                            </div>
                        </div>
                        <div class="player-info">
                            <h3 class="player-name">Sulaiman Conteh</h3>
                            <p class="player-position">Mighty Blackpool</p>
                        </div>
                        <div class="player-stats">
                            <div class="stat-row">
                                <span class="stat-label">Goals</span>
                                <span class="stat-value">9</span>
                            </div>
                        </div>
                        <button class="btn btn-outline btn-full">View Profile</button>
                    </div>

                    <div class="player-card">
                        <div class="player-header">
                            <div class="player-avatar">
                                <div class="player-number">10</div>
                            </div>
                        </div>
                        <div class="player-info">
                            <h3 class="player-name">Yamoussa Camara</h3>
                            <p class="player-position">FC Kallon</p>
                        </div>
                        <div class="player-stats">
                            <div class="stat-row">
                                <span class="stat-label">Goals</span>
                                <span class="stat-value">9</span>
                            </div>
                        </div>
                        <button class="btn btn-outline btn-full">View Profile</button>
                    </div>

                    <div class="player-card">
                        <div class="player-header">
                            <div class="player-avatar">
                                <div class="player-number">7</div>
                            </div>
                        </div>
                        <div class="player-info">
                            <h3 class="player-name">Santigie Fornah</h3>
                            <p class="player-position">SLIFA FC</p>
                        </div>
                        <div class="player-stats">
                            <div class="stat-row">
                                <span class="stat-label">Goals</span>
                                <span class="stat-value">9</span>
                            </div>
                        </div>
                        <button class="btn btn-outline btn-full">View Profile</button>
                    </div>

                    <div class="player-card">
                        <div class="player-header">
                            <div class="player-avatar">
                                <div class="player-number">19</div>
                            </div>
                        </div>
                        <div class="player-info">
                            <h3 class="player-name">Musa Kamara</h3>
                            <p class="player-position">Ports Authority</p>
                        </div>
                        <div class="player-stats">
                            <div class="stat-row">
                                <span class="stat-label">Goals</span>
                                <span class="stat-value">6</span>
                            </div>
                        </div>
                        <button class="btn btn-outline btn-full">View Profile</button>
                    </div>

                    <div class="player-card">
                        <div class="player-header">
                            <div class="player-avatar">
                                <div class="player-number">20</div>
                            </div>
                        </div>
                        <div class="player-info">
                            <h3 class="player-name">M. Kabba</h3>
                            <p class="player-position">Bo Rangers</p>
                        </div>
                        <div class="player-stats">
                            <div class="stat-row">
                                <span class="stat-label">Goals</span>
                                <span class="stat-value">6</span>
                            </div>
                        </div>
                        <button class="btn btn-outline btn-full">View Profile</button>
                    </div>

                    <div class="player-card">
                        <div class="player-header">
                            <div class="player-avatar">
                                <div class="player-number">8</div>
                            </div>
                        </div>
                        <div class="player-info">
                            <h3 class="player-name">Joseph Cleveland</h3>
                            <p class="player-position">Ports Authority</p>
                        </div>
                        <div class="player-stats">
                            <div class="stat-row">
                                <span class="stat-label">Assists</span>
                                <span class="stat-value">13</span>
                            </div>
                            <div class="stat-row">
                                <span class="stat-label">Goals</span>
                                <span class="stat-value">3</span>
                            </div>
                        </div>
                        <button class="btn btn-outline btn-full">View Profile</button>
                    </div>
                </div>

                <div class="section-action">
                    <button class="btn btn-primary btn-large">View Full Squad</button>
                </div>
            </div>
        </section>
    </main>

<!-- Ticket Purchase Modal -->
<div id="ticketModal" class="modal-backdrop">
    <div class="ticket-modal">
        <button class="modal-close" id="closeTicketModal">&times;</button>
        <div class="ticket-modal-content">
            <h2>Purchase Tickets</h2>
            <div id="matchInfo" class="match-info-display"></div>
            <form id="ticketForm" class="ticket-form">
                <input type="hidden" id="fixtureId" name="fixture_id">
                
                <div class="form-group">
                    <label class="form-label" for="customerName">Full Name *</label>
                    <input type="text" class="form-input" id="customerName" name="customer_name" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="customerEmail">Email Address *</label>
                    <input type="email" class="form-input" id="customerEmail" name="customer_email" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="customerPhone">Phone Number *</label>
                    <input type="tel" class="form-input" id="customerPhone" name="customer_phone" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="paymentMethod">Payment Method *</label>
                    <select class="form-select" id="paymentMethod" name="payment_method" required>
                        <option value="">Select payment method</option>
                        <option value="afrimoney">Afrimoney</option>
                        <option value="orange money">Orange Money</option>
                        <option value="qmoney">QMoney</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Stand Selection *</label>
                    <div class="stand-options">
                        <label class="stand-option">
                            <input type="radio" name="stand_type" value="open" required>
                            <div class="stand-card">
                                <h3>Open Stand</h3>
                                <p class="stand-price">Le 50,000</p>
                            </div>
                        </label>
                        <label class="stand-option">
                            <input type="radio" name="stand_type" value="covered" required>
                            <div class="stand-card">
                                <h3>Covered Stand</h3>
                                <p class="stand-price">Le 75,000</p>
                            </div>
                        </label>
                        <label class="stand-option">
                            <input type="radio" name="stand_type" value="presidential" required>
                            <div class="stand-card">
                                <h3>Presidential Stand</h3>
                                <p class="stand-price">Le 150,000</p>
                            </div>
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary btn-full">Purchase Ticket</button>
            </form>
        </div>
    </div>
</div>

<!-- Receipt Modal -->
<div id="receiptModal" class="modal-backdrop">
    <div class="receipt-modal">
        <button class="modal-close" id="closeReceiptModal">&times;</button>
        <div class="receipt-content" id="receiptContent">
            <!-- Receipt will be generated here -->
        </div>
        <div class="receipt-actions">
            <button class="btn btn-outline" id="downloadReceipt">Download Receipt</button>
            <button class="btn btn-primary" id="closeReceipt">Close</button>
        </div>
    </div>
</div>

<?php require __DIR__.'/includes/footer.php'; ?>

<script>
/**
 * Ticket Purchase Functionality
 * Handles ticket purchase modal, form submission, and receipt generation
 * Shared functionality between index.php and fixtures.php
 */
document.addEventListener('DOMContentLoaded', function() {
    // Get DOM elements for modals and forms
    const ticketModal = document.getElementById('ticketModal');
    const receiptModal = document.getElementById('receiptModal');
    const buyTicketBtns = document.querySelectorAll('.buy-ticket-btn');
    const closeTicketModal = document.getElementById('closeTicketModal');
    const closeReceiptModal = document.getElementById('closeReceiptModal');
    const closeReceipt = document.getElementById('closeReceipt');
    const ticketForm = document.getElementById('ticketForm');
    const downloadReceipt = document.getElementById('downloadReceipt');
    
    // Stand pricing configuration (in Leones)
    const standPrices = {
        'open': 50000,           // Open Stand: Le 50,000
        'covered': 75000,        // Covered Stand: Le 75,000
        'presidential': 150000   // Presidential Stand: Le 150,000
    };
    
    // ============================================
    // MODAL OPEN/CLOSE HANDLERS
    // ============================================
    
    // Open ticket purchase modal when "Buy Tickets" button is clicked
    if (buyTicketBtns.length > 0) {
        buyTicketBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const fixtureId = this.getAttribute('data-fixture-id') || '1';
                const homeTeam = this.getAttribute('data-home-team') || 'Home Team';
                const awayTeam = this.getAttribute('data-away-team') || 'Away Team';
                const matchDate = this.getAttribute('data-match-date') || new Date().toLocaleDateString();
                const matchTime = this.getAttribute('data-match-time') || '16:00';
                
                document.getElementById('fixtureId').value = fixtureId;
                document.getElementById('matchInfo').innerHTML = `
                    <div class="match-preview">
                        <h3>${homeTeam} vs ${awayTeam}</h3>
                        <p>${matchDate} at ${matchTime}</p>
                    </div>
                `;
                
                ticketModal.classList.add('open');
            });
        });
    }
    
    // Close modal handlers with null checks
    if (closeTicketModal) {
        closeTicketModal.addEventListener('click', () => {
            ticketModal.classList.remove('open');
            if (ticketForm) ticketForm.reset();
        });
    }
    
    if (closeReceiptModal) {
        closeReceiptModal.addEventListener('click', () => {
            receiptModal.classList.remove('open');
        });
    }
    
    if (closeReceipt) {
        closeReceipt.addEventListener('click', () => {
            receiptModal.classList.remove('open');
        });
    }
    
    // Close on backdrop click
    if (ticketModal) {
        ticketModal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('open');
                if (ticketForm) ticketForm.reset();
            }
        });
    }
    
    if (receiptModal) {
        receiptModal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('open');
            }
        });
    }
    
    // ============================================
    // FORM SUBMISSION HANDLER
    // ============================================
    
    // Handle ticket purchase form submission
    if (ticketForm) {
        ticketForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Get form data and calculate price based on stand selection
            const formData = new FormData(this);
            const standType = formData.get('stand_type');
            const price = standPrices[standType];
            formData.append('ticket_price', price);
            
            try {
                // Submit form data to purchase_ticket.php API endpoint
                const response = await fetch('/football_website/purchase_ticket.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    // Success: Generate receipt and show receipt modal
                    generateReceipt(result.ticket);
                    ticketModal.classList.remove('open');
                    receiptModal.classList.add('open');
                    this.reset();
                } else {
                    alert(result.message || 'Failed to purchase ticket. Please try again.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            }
        });
    }
    
    // ============================================
    // RECEIPT GENERATION
    // ============================================
    
    /**
     * Generate receipt HTML from ticket data
     * @param {Object} ticket - Ticket data from server response
     */
    function generateReceipt(ticket) {
        const receiptContent = document.getElementById('receiptContent');
        if (!receiptContent) return;
        
        // Stand type to display name mapping
        const standNames = {
            'open': 'Open Stand',
            'covered': 'Covered Stand',
            'presidential': 'Presidential Stand'
        };
        
        // Generate receipt HTML with all ticket details
        receiptContent.innerHTML = `
            <div class="receipt-header">
                <h2>Ticket Purchase Receipt</h2>
                <p class="receipt-ref">Reference: ${ticket.reference}</p>
            </div>
            <div class="receipt-body">
                <div class="receipt-section">
                    <h3>Match Details</h3>
                    <p><strong>Match:</strong> ${ticket.home_team} vs ${ticket.away_team}</p>
                    <p><strong>Date:</strong> ${ticket.match_date}</p>
                    <p><strong>Time:</strong> ${ticket.match_time}</p>
                </div>
                <div class="receipt-section">
                    <h3>Customer Information</h3>
                    <p><strong>Name:</strong> ${ticket.customer_name}</p>
                    <p><strong>Email:</strong> ${ticket.customer_email}</p>
                    <p><strong>Phone:</strong> ${ticket.customer_phone}</p>
                </div>
                <div class="receipt-section">
                    <h3>Ticket Details</h3>
                    <p><strong>Stand:</strong> ${standNames[ticket.stand_type]}</p>
                    <p><strong>Payment Method:</strong> ${ticket.payment_method.toUpperCase()}</p>
                    <p class="receipt-total"><strong>Total Amount:</strong> Le ${parseFloat(ticket.ticket_price).toLocaleString()}</p>
                </div>
                <div class="receipt-footer">
                    <p>Thank you for your purchase!</p>
                    <p class="receipt-note">Please present this receipt at the stadium entrance.</p>
                </div>
            </div>
        `;
    }
    
    // ============================================
    // RECEIPT DOWNLOAD/PRINT
    // ============================================
    
    // Handle receipt download/print functionality
    if (downloadReceipt) {
        downloadReceipt.addEventListener('click', function() {
            const receiptContent = document.getElementById('receiptContent');
            if (!receiptContent) return;
            
            // Open print window with receipt content
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                    <head>
                        <title>Ticket Receipt</title>
                        <style>
                            body { font-family: Arial, sans-serif; padding: 20px; }
                            .receipt-header { text-align: center; margin-bottom: 30px; }
                            .receipt-section { margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #ddd; }
                            .receipt-total { font-size: 1.2em; color: #1D7ED8; margin-top: 10px; }
                            .receipt-footer { margin-top: 30px; text-align: center; }
                        </style>
                    </head>
                    <body>
                        ${receiptContent.innerHTML}
                    </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
        });
    }
});
</script>
</body>
</html>


