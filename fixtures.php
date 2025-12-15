<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<?php require __DIR__.'/dbconnect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fixtures - Football Agent Sierra Leone</title>
    <meta name="description" content="View all Sierra Leone Premier League fixtures and buy tickets">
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
                <a href="/football_website/fixtures.php" class="nav-link nav-link-active">Fixtures</a>
                <?php if (!empty($_SESSION['role']) && strtolower($_SESSION['role']) === 'admin'): ?>
                    <a href="/football_website/admin/users.php" class="nav-link">Users</a>
                <?php endif; ?>
                <a href="/football_website/about.php" class="nav-link">About</a>
                <a href="/football_website/contact.php" class="nav-link">Contact</a>
            </div>
            <div class="header-actions">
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
    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">Match Fixtures</h1>
                <p class="hero-description">
                    View all upcoming Sierra Leone Premier League fixtures and secure your tickets
                </p>
            </div>
        </div>
    </section>

    <!-- Fixtures Section -->
    <section class="section">
        <div class="container">
            <div class="section-header-center">
                <h2 class="section-title">All Fixtures</h2>
                <p class="section-subtitle">Sierra Leone Premier League - Season 2025</p>
            </div>

            <?php
            /**
             * Get Team Logo Path
             * Maps team names to their logo files and returns web-accessible path
             * 
             * @param string $teamName The name of the team
             * @return string|null Web path to logo file, or null if not found
             */
            function getTeamLogo($teamName) {
                // Local file system path for file existence check
                $logosPath = __DIR__ . '/logos/';
                // Web-accessible path for HTML img src
                $webLogosPath = '/football_website/logos/';
                
                // Team name to logo filename mapping (supports multiple name variations)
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
                    'Diamond Stars' => 'Diamond Stars FC (Sierra Leone).jpeg',
                    'Kholifa Stars' => 'Kholifa Stars FC (Sierra Leone).jpeg',
                    'Lamboi FC' => 'Lamboi FC (Sierra Leone).jpeg',
                    'Luawa FC' => 'Luawa FC (Sierra Leone).jpeg',
                    'Old Edwardians' => 'Old Edwardians FC (Sierra Leone).jpeg',
                    'Sierra Leone Police' => 'Sierra Leone Police FC (Sierra Leone).jpeg',
                ];
                
                // Search for matching team name (case-insensitive partial match)
                foreach ($teamLogos as $team => $logo) {
                    if (stripos($teamName, $team) !== false || stripos($team, $teamName) !== false) {
                        $filePath = $logosPath . $logo;
                        // Verify logo file exists before returning path
                        if (file_exists($filePath)) {
                            return $webLogosPath . $logo;
                        }
                    }
                }
                // No matching logo found
                return null;
            }

            // Fetch all fixtures from database, ordered by date and time
            $query = "SELECT * FROM fixtures ORDER BY match_date ASC, match_time ASC";
            $result = mysqli_query($con, $query);
            
            if (mysqli_num_rows($result) > 0):
            ?>
            <div class="match-grid">
                <?php 
                // Loop through each fixture and display match card
                while ($fixture = mysqli_fetch_assoc($result)): 
                    // Get logo paths for both teams
                    $homeLogo = getTeamLogo($fixture['home_team']);
                    $awayLogo = getTeamLogo($fixture['away_team']);
                    // Format date and time for display
                    $matchDate = date('F d, Y', strtotime($fixture['match_date']));
                    $matchTime = date('H:i', strtotime($fixture['match_time']));
                ?>
                <div class="match-card">
                    <div class="match-header">
                        <span class="competition-badge"><?php echo htmlspecialchars($fixture['competition']); ?></span>
                        <span class="venue-label"><?php echo htmlspecialchars($fixture['venue_type']); ?></span>
                    </div>
                    <div class="match-teams">
                        <div class="team">
                            <?php if ($homeLogo): ?>
                                <img src="<?php echo htmlspecialchars($homeLogo); ?>" alt="<?php echo htmlspecialchars($fixture['home_team']); ?>" class="team-logo-img">
                            <?php else: ?>
                                <div class="team-logo"><?php echo strtoupper(substr($fixture['home_team'], 0, 3)); ?></div>
                            <?php endif; ?>
                            <span class="team-name"><?php echo htmlspecialchars($fixture['home_team']); ?></span>
                        </div>
                        <div class="match-vs">VS</div>
                        <div class="team">
                            <?php if ($awayLogo): ?>
                                <img src="<?php echo htmlspecialchars($awayLogo); ?>" alt="<?php echo htmlspecialchars($fixture['away_team']); ?>" class="team-logo-img">
                            <?php else: ?>
                                <div class="team-logo team-logo-opponent"><?php echo strtoupper(substr($fixture['away_team'], 0, 3)); ?></div>
                            <?php endif; ?>
                            <span class="team-name"><?php echo htmlspecialchars($fixture['away_team']); ?></span>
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
                            <?php echo $matchDate; ?>
                        </div>
                        <div class="match-detail">
                            <svg class="icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            <?php echo $matchTime; ?> GMT
                        </div>
                        <?php if ($fixture['venue']): ?>
                        <div class="match-detail">
                            <svg class="icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            <?php echo htmlspecialchars($fixture['venue']); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <button class="btn btn-primary btn-full buy-ticket-btn" data-fixture-id="<?php echo $fixture['id']; ?>" data-home-team="<?php echo htmlspecialchars($fixture['home_team']); ?>" data-away-team="<?php echo htmlspecialchars($fixture['away_team']); ?>" data-match-date="<?php echo $matchDate; ?>" data-match-time="<?php echo $matchTime; ?>">Buy Tickets</button>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div style="text-align: center; padding: 4rem 2rem; color: var(--color-text-muted);">
                <svg class="icon-large" viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 64px; height: 64px; margin: 0 auto 1.5rem; opacity: 0.5;">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                <h3 style="color: var(--color-text); margin-bottom: 0.5rem;">No Fixtures Available</h3>
                <p style="font-size: 1rem;">Please check back later or contact us for upcoming match schedules.</p>
                <a href="/football_website/contact.php" class="btn btn-primary" style="margin-top: 1.5rem; display: inline-block;">Contact Us</a>
            </div>
            <?php endif; ?>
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
 */
document.addEventListener('DOMContentLoaded', function() {
    // Get DOM elements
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
    buyTicketBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const fixtureId = this.getAttribute('data-fixture-id');
            const homeTeam = this.getAttribute('data-home-team');
            const awayTeam = this.getAttribute('data-away-team');
            const matchDate = this.getAttribute('data-match-date');
            const matchTime = this.getAttribute('data-match-time');
            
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
    
    // Close ticket modal handlers
    closeTicketModal.addEventListener('click', () => {
        ticketModal.classList.remove('open');
        ticketForm.reset();
    });
    
    closeReceiptModal.addEventListener('click', () => {
        receiptModal.classList.remove('open');
    });
    
    closeReceipt.addEventListener('click', () => {
        receiptModal.classList.remove('open');
    });
    
    // Close modals when clicking on backdrop (outside modal content)
    ticketModal.addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.remove('open');
            ticketForm.reset();
        }
    });
    
    receiptModal.addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.remove('open');
        }
    });
    
    // ============================================
    // FORM SUBMISSION HANDLER
    // ============================================
    
    // Handle ticket purchase form submission
    ticketForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const standType = formData.get('stand_type');
        const price = standPrices[standType];
        formData.append('ticket_price', price);
        
        try {
            const response = await fetch('/football_website/purchase_ticket.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                // Generate receipt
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
    
    // ============================================
    // RECEIPT GENERATION
    // ============================================
    
    /**
     * Generate receipt HTML from ticket data
     * @param {Object} ticket - Ticket data from server response
     */
    function generateReceipt(ticket) {
        const receiptContent = document.getElementById('receiptContent');
        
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
    
    // Handle receipt download/print
    downloadReceipt.addEventListener('click', function() {
        const receiptContent = document.getElementById('receiptContent');
        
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
});
</script>
</body>
</html>

