<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Football Agent Sierra Leone</title>
    <meta name="description" content="Contact Football Agent Sierra Leone for scouting, player representation, trials, and partnerships.">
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
        <section class="hero-section contact-hero">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <div class="hero-text">
                    <div class="hero-badge">
                        <span class="badge-dot"></span>
                        <span class="badge-text">Get In Touch</span>
                    </div>
                    <h1 class="hero-title">Contact Us</h1>
                    <p class="hero-description">
                        We'd love to hear from you. Contact us for scouting, player representation, trials, and partnerships across Sierra Leone.
                    </p>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="section-header-center">
                    <h2 class="section-title">Get In Touch</h2>
                    <p class="section-subtitle">Multiple ways to connect with our agency</p>
                </div>
                <?php if (isset($_GET['sent'])): ?>
                    <div class="card" style="padding:1rem; margin-bottom:1.5rem; border-left:4px solid var(--color-accent);">
                        <p>Thank you! Your message has been sent successfully.</p>
                    </div>
                <?php elseif (isset($_GET['error'])): ?>
                    <div class="card" style="padding:1rem; margin-bottom:1.5rem; border-left:4px solid #ef4444;">
                        <p>Oops! Please fill in all required fields and try again.</p>
                    </div>
                <?php endif; ?>

                <div class="contact-grid">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                        </div>
                        <h3 class="contact-title">Visit Us</h3>
                        <p class="contact-description">
                            Freetown National Stadium<br>
                            Syke Street<br>
                            Freetown<br>
                            Sierra Leone
                        </p>
                        <button class="btn btn-outline">Get Directions</button>
                    </div>

                    <div class="contact-card">
                        <div class="contact-icon">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                        </div>
                        <h3 class="contact-title">Call Us</h3>
                        <p class="contact-description">
                            General Enquiries<br>
                            +232 76 000000<br><br>
                            Partnerships<br>
                            +232 78 000000
                        </p>
                        <button class="btn btn-outline">Call Now</button>
                    </div>

                    <div class="contact-card">
                        <div class="contact-icon">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </div>
                        <h3 class="contact-title">Email Us</h3>
                        <p class="contact-description">
                            General: info@footballagentsl.com<br>
                            Scouting: scouting@footballagentsl.com<br>
                            Media: media@footballagentsl.com
                        </p>
                        <button class="btn btn-outline">Send Email</button>
                    </div>

                    <div class="contact-card">
                        <div class="contact-icon">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                            </svg>
                        </div>
                        <h3 class="contact-title">Social Media</h3>
                        <p class="contact-description">
                            Follow us on social media for the latest updates, behind-the-scenes content, and fan engagement.
                        </p>
                        <div class="social-links">
                            <a href="#" class="social-link" aria-label="Facebook">
                                <svg class="icon" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                                </svg>
                            </a>
                            <a href="#" class="social-link" aria-label="Twitter">
                                <svg class="icon" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
                                </svg>
                            </a>
                            <a href="#" class="social-link" aria-label="Instagram">
                                <svg class="icon" viewBox="0 0 24 24" fill="currentColor">
                                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section section-alt">
            <div class="container">
                <div class="contact-form-section">
                    <div class="form-info">
                        <h2 class="section-title">Send Us a Message</h2>
                        <p class="section-subtitle">We'll get back to you as soon as possible</p>
                        <p class="form-description">
                            Whether you have questions about tickets, want to share feedback, or just want to connect with the club, 
                            we'd love to hear from you. Fill out the form and we'll respond within 24 hours.
                        </p>
                        <div class="form-benefits">
                            <div class="benefit-item">
                                <svg class="icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22,4 12,14.01 9,11.01"></polyline>
                                </svg>
                                <span>Quick response time</span>
                            </div>
                            <div class="benefit-item">
                                <svg class="icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22,4 12,14.01 9,11.01"></polyline>
                                </svg>
                                <span>Personal attention</span>
                            </div>
                            <div class="benefit-item">
                                <svg class="icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22,4 12,14.01 9,11.01"></polyline>
                                </svg>
                                <span>Expert assistance</span>
                            </div>
                        </div>
                    </div>

                    <form class="contact-form" action="/football_website/send.php" method="post">
                        <div class="form-group">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" id="full_name" name="full_name" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" id="email" name="email" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" id="phone" name="phone" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label for="subject" class="form-label">Subject</label>
                            <select id="subject" name="subject" class="form-select" required>
                                <option value="">Select a subject</option>
                                <option value="Ticket Information">Ticket Information</option>
                                <option value="Membership">Membership</option>
                                <option value="Media Inquiry">Media Inquiry</option>
                                <option value="Partnership">Partnership</option>
                                <option value="General Inquiry">General Inquiry</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="text_message" class="form-label">Message</label>
                            <textarea id="text_message" name="text_message" class="form-textarea" rows="5" required></textarea>
                        </div>
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="newsletter" class="form-checkbox">
                                <span class="checkbox-text">Subscribe to our newsletter for the latest news and updates</span>
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-large">Send Message</button>
                    </form>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="section-header-center">
                    <h2 class="section-title">Opening Hours</h2>
                    <p class="section-subtitle">When you can reach us</p>
                </div>
                <div class="hours-grid">
                    <div class="hours-card">
                        <h3 class="hours-title">Ticket Office</h3>
                        <div class="hours-schedule">
                            <div class="hours-item"><span class="hours-day">Monday - Friday</span><span class="hours-time">9:00 AM - 5:00 PM</span></div>
                            <div class="hours-item"><span class="hours-day">Saturday</span><span class="hours-time">9:00 AM - 3:00 PM</span></div>
                            <div class="hours-item"><span class="hours-day">Sunday</span><span class="hours-time">Closed</span></div>
                        </div>
                    </div>
                    <div class="hours-card">
                        <h3 class="hours-title">Stadium Tours</h3>
                        <div class="hours-schedule">
                            <div class="hours-item"><span class="hours-day">Monday - Sunday</span><span class="hours-time">10:00 AM - 4:00 PM</span></div>
                            <div class="hours-item"><span class="hours-day">Match Days</span><span class="hours-time">Limited Tours</span></div>
                        </div>
                    </div>
                    <div class="hours-card">
                        <h3 class="hours-title">Customer Service</h3>
                        <div class="hours-schedule">
                            <div class="hours-item"><span class="hours-day">Monday - Friday</span><span class="hours-time">8:00 AM - 6:00 PM</span></div>
                            <div class="hours-item"><span class="hours-day">Saturday</span><span class="hours-time">9:00 AM - 4:00 PM</span></div>
                            <div class="hours-item"><span class="hours-day">Sunday</span><span class="hours-time">10:00 AM - 2:00 PM</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

<?php require __DIR__.'/includes/footer.php'; ?>
</body>
</html>

