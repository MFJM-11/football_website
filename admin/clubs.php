<?php 
require __DIR__.'/../includes/auth.php'; 
requireRole(['admin']); 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require __DIR__.'/../dbconnect.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clubs - Football Agent Sierra Leone</title>
    <link rel="stylesheet" href="/football_website/styles.css">
</head>
<body>
<header class="header">
    <nav class="nav-container">
        <div class="nav-content">
            <div class="logo-section">
                <a href="/football_website/admin/dashboard.php" class="logo-link">
                    <img src="/football_website/images/logo.png" alt="Football Agent Sierra Leone" class="logo-image">
                    <span class="logo-text">Football Agent Sierra Leone</span>
                </a>
            </div>
            <div class="nav-menu">
                <a href="/football_website/admin/dashboard.php" class="nav-link">Dashboard</a>
                <a href="/football_website/admin/users.php" class="nav-link">Users</a>
                <a href="/football_website/admin/approvals.php" class="nav-link">Approvals</a>
                <a href="/football_website/admin/clubs.php" class="nav-link">Clubs</a>
                <a href="/football_website/admin/messages.php" class="nav-link">Messages</a>
                <a href="/football_website/index.php" class="nav-link">Public Site</a>
            </div>
            <div class="header-actions">
                <?php if (isset($_SESSION['role'])): ?>
                    <a class="cta-auth-btn" href="/football_website/logout.php">Logout</a>
                <?php else: ?>
                    <a class="cta-auth-btn" href="/football_website/login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>
<?php
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name = trim($_POST['name'] ?? '');
    $manager = trim($_POST['manager_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    if ($name) {
        $stmt = mysqli_prepare($con, "INSERT INTO clubs (name, manager_name, email, phone, city, country, notes) VALUES (?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'sssssss', $name, $manager, $email, $phone, $city, $country, $notes);
        mysqli_stmt_execute($stmt);
        header('Location: clubs.php'); exit;
    }
}
$clubs = mysqli_query($con, "SELECT * FROM clubs ORDER BY created_at DESC");
?>
<main class="section"><div class="container">
    <div class="section-header">
        <div>
            <h2 class="section-title">Clubs</h2>
            <p class="section-subtitle">Add and manage clubs</p>
        </div>
    </div>

    <div class="card" style="padding:1rem; margin-bottom:1.5rem;">
        <form method="post" class="contact-form" style="background:transparent;border:none;padding:0;">
            <div class="form-group">
                <label class="form-label">Club Name</label>
                <input class="form-input" name="name" required>
            </div>
            <div class="form-group">
                <label class="form-label">Manager Name</label>
                <input class="form-input" name="manager_name">
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input class="form-input" type="email" name="email">
            </div>
            <div class="form-group">
                <label class="form-label">Phone</label>
                <input class="form-input" name="phone">
            </div>
            <div class="form-group">
                <label class="form-label">City</label>
                <input class="form-input" name="city">
            </div>
            <div class="form-group">
                <label class="form-label">Country</label>
                <input class="form-input" name="country">
            </div>
            <div class="form-group">
                <label class="form-label">Notes</label>
                <textarea class="form-textarea" name="notes"></textarea>
            </div>
            <button class="btn btn-primary">Add Club</button>
        </form>
    </div>

    <div class="card">
        <table class="table">
            <thead><tr><th>ID</th><th>Name</th><th>Manager</th><th>Email</th><th>Phone</th><th>City</th><th>Country</th><th>Created</th></tr></thead>
            <tbody>
                <?php while ($c = mysqli_fetch_assoc($clubs)): ?>
                    <tr>
                        <td><?php echo (int)$c['id']; ?></td>
                        <td><?php echo htmlspecialchars($c['name']); ?></td>
                        <td><?php echo htmlspecialchars($c['manager_name']); ?></td>
                        <td><?php echo htmlspecialchars($c['email']); ?></td>
                        <td><?php echo htmlspecialchars($c['phone']); ?></td>
                        <td><?php echo htmlspecialchars($c['city']); ?></td>
                        <td><?php echo htmlspecialchars($c['country']); ?></td>
                        <td><?php echo htmlspecialchars($c['created_at']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div></main>
<?php require __DIR__.'/../includes/footer.php'; ?>
</body>
</html>

