<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Football Agent Sierra Leone</title>
    <meta name="description" content="Learn about Football Agent Sierra Leone – our mission, history, and commitment to developing Sierra Leonean football talent.">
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

    <main>
        <!-- Hero Section -->
        <section class="hero-section about-hero">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <div class="hero-text">
                    <div class="hero-badge">
                        <span class="badge-dot"></span>
                        <span class="badge-text">Our Story</span>
                    </div>
                    <h1 class="hero-title">About Football Agent Sierra Leone</h1>
                    <p class="hero-description">
                        We are a player-first agency dedicated to scouting, developing, and representing Sierra Leonean footballers with integrity and excellence.
                    </p>
                </div>
            </div>
        </section>

        <!-- Club History Section -->
        <section class="section">
            <div class="container">
                <div class="section-header-center">
                    <h2 class="section-title">Our Journey</h2>
                    <p class="section-subtitle">From local scouting to international opportunities</p>
                </div>

                <div class="history-timeline">
                    <div class="timeline-item">
                        <div class="timeline-year">2015</div>
                        <div class="timeline-content">
                            <h3 class="timeline-title">Foundation</h3>
                            <p class="timeline-description">
                                Football Agent Sierra Leone founded to create clear pathways for young players through structured scouting and mentorship.
                            </p>
                        </div>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-year">2018</div>
                        <div class="timeline-content">
                            <h3 class="timeline-title">Regional Expansion</h3>
                            <p class="timeline-description">
                                Expanded scouting to Bo, Kenema, and Makeni; partnered with academies and schools to host development camps.
                            </p>
                        </div>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-year">2022</div>
                        <div class="timeline-content">
                            <h3 class="timeline-title">International Placements</h3>
                            <p class="timeline-description">
                                First cohort of players secured trials and scholarships with academies abroad through our partner network.
                            </p>
                        </div>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-year">2023</div>
                        <div class="timeline-content">
                            <h3 class="timeline-title">Player Welfare Program</h3>
                            <p class="timeline-description">
                                Introduced education, nutrition, and safeguarding programs to support holistic player development.
                            </p>
                        </div>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-year">2025</div>
                        <div class="timeline-content">
                            <h3 class="timeline-title">Global Network</h3>
                            <p class="timeline-description">
                                Strengthened partnerships with clubs and academies across Africa and Europe to broaden opportunities for Sierra Leonean talent.
                            </p>
                        </div>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-year">2024</div>
                        <div class="timeline-content">
                            <h3 class="timeline-title">Community Outreach</h3>
                            <p class="timeline-description">
                                Delivered nationwide community camps and coach education programs, engaging thousands of young players across Sierra Leone.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Achievements Section -->
        <section class="section section-alt">
            <div class="container">
                <div class="section-header-center">
                    <h2 class="section-title">Our Achievements</h2>
                    <p class="section-subtitle">Milestones in representation and development</p>
                </div>

                <div class="achievements-grid">
                    <div class="achievement-card">
                        <div class="achievement-icon">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                                <path d="M4 22h16"></path>
                                <path d="M10 14.66V17c0 .55-.47.98-.97 1.21l-2.5 1.5c-.5.3-1.03.3-1.53 0l-2.5-1.5C2.47 17.98 2 17.55 2 17v-2.34"></path>
                                <path d="M14 14.66V17c0 .55.47.98.97 1.21l2.5 1.5c.5.3 1.03.3 1.53 0l2.5-1.5c.5-.3.97-.66.97-1.21v-2.34"></path>
                                <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"></path>
                            </svg>
                        </div>
                        <h3 class="achievement-title">Scholarships</h3>
                        <div class="achievement-count">50+</div>
                        <p class="achievement-description">Academic and sports scholarships facilitated</p>
                    </div>

                    <div class="achievement-card">
                        <div class="achievement-icon">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M8 12l2 2 4-4"></path>
                            </svg>
                        </div>
                        <h3 class="achievement-title">Pro Contracts</h3>
                        <div class="achievement-count">20+</div>
                        <p class="achievement-description">Players signed to professional clubs</p>
                    </div>

                    <div class="achievement-card">
                        <div class="achievement-icon">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                            </svg>
                        </div>
                        <h3 class="achievement-title">International Trials</h3>
                        <div class="achievement-count">100+</div>
                        <p class="achievement-description">Players invited to trials abroad</p>
                    </div>

                    <div class="achievement-card">
                        <div class="achievement-icon">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                        </div>
                        <h3 class="achievement-title">Community Programs</h3>
                        <div class="achievement-count">30+</div>
                        <p class="achievement-description">Grassroots camps and workshops delivered</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Values Section -->
        <section class="section">
            <div class="container">
                <div class="section-header-center">
                    <h2 class="section-title">Our Values</h2>
                    <p class="section-subtitle">The principles that guide everything we do</p>
                </div>

                <div class="values-grid">
                    <div class="value-card">
                        <div class="value-icon">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                        <h3 class="value-title">Community</h3>
                        <p class="value-description">
                            We are deeply connected to our communities across Sierra Leone and committed to creating lasting opportunities.
                        </p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                            </svg>
                        </div>
                        <h3 class="value-title">Excellence</h3>
                        <p class="value-description">
                            We strive for excellence in scouting, representation, and player care, setting the highest standards.
                        </p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
                            </svg>
                        </div>
                        <h3 class="value-title">Innovation</h3>
                        <p class="value-description">
                            We embrace innovation and data-informed scouting to stay at the forefront of player development.
                        </p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                        <h3 class="value-title">Inclusivity</h3>
                        <p class="value-description">
                            Football is for everyone. We champion diversity and inclusion, ensuring access to pathways for all.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stadium Section -->
        <section class="section section-alt">
            <div class="container">
                <div class="stadium-content">
                    <div class="stadium-info">
                        <h2 class="section-title">Freetown National Stadium</h2>
                        <p class="section-subtitle">Our primary camp venue</p>
                        <p class="stadium-description">
                            The Freetown National Stadium regularly hosts our scouting camps, showcases, and workshops for aspiring players across the country.
                        </p>
                        <div class="stadium-stats">
                            <div class="stadium-stat">
                                <div class="stat-number">45,000</div>
                                <div class="stat-label">Capacity</div>
                            </div>
                            <div class="stadium-stat">
                                <div class="stat-number">1979</div>
                                <div class="stat-label">Opened</div>
                            </div>
                            <div class="stadium-stat">
                                <div class="stat-number">Freetown</div>
                                <div class="stat-label">Location</div>
                            </div>
                        </div>
                        <button class="btn btn-primary">Stadium Tours</button>
                    </div>
                    <div class="stadium-image">
                        <img src="images/stadium.jpg" alt="Stadium" class="stadium-img">
                    </div>
                </div>
            </div>
        </section>
    </main>

<?php require __DIR__.'/includes/footer.php'; ?>
</body>
</html>

