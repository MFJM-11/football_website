<?php 
require __DIR__.'/../includes/auth.php'; 
requireRole(['admin']); 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require __DIR__.'/../dbconnect.php'; 

// Handle approve/deny actions
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    mysqli_query($con, "UPDATE users SET is_approved = 1 WHERE userID = $id");
    header('Location: approvals.php?approved=1'); exit;
}
if (isset($_GET['deny'])) {
    $id = intval($_GET['deny']);
    mysqli_query($con, "DELETE FROM users WHERE userID = $id");
    header('Location: approvals.php?denied=1'); exit;
}
if (isset($_GET['approve_bulk']) && isset($_POST['user_ids'])) {
    $ids = array_map('intval', $_POST['user_ids']);
    $ids_str = implode(',', $ids);
    mysqli_query($con, "UPDATE users SET is_approved = 1 WHERE userID IN ($ids_str)");
    header('Location: approvals.php?approved_bulk=1'); exit;
}

// Get filter/search params
$search = trim($_GET['search'] ?? '');
$role_filter = trim($_GET['role'] ?? '');

// Build query for pending approvals
$where = ["role IN ('agent','player')", "IFNULL(is_approved,0) = 0"];
if ($search) {
    $s = mysqli_real_escape_string($con, $search);
    $where[] = "(userName LIKE '%$s%' OR email LIKE '%$s%' OR telephone LIKE '%$s%')";
}
if ($role_filter) {
    $r = mysqli_real_escape_string($con, $role_filter);
    $where[] = "role = '$r'";
}
$where_clause = 'WHERE ' . implode(' AND ', $where);

$pending = mysqli_query($con, "SELECT userID, userName, email, role, telephone, created_at FROM users $where_clause ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approvals - Football Agent Sierra Leone</title>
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
<main class="section"><div class="container">
    <div class="section-header">
        <div>
            <h2 class="section-title">Pending Approvals</h2>
            <p class="section-subtitle">Review and approve or deny user registrations</p>
        </div>
    </div>

    <?php if (isset($_GET['approved'])): ?>
        <div class="card" style="padding:1rem; margin-bottom:1.5rem; border-left:4px solid var(--color-accent);">
            <p>User approved successfully!</p>
        </div>
    <?php elseif (isset($_GET['denied'])): ?>
        <div class="card" style="padding:1rem; margin-bottom:1.5rem; border-left:4px solid #ef4444;">
            <p>User registration denied and removed.</p>
        </div>
    <?php elseif (isset($_GET['approved_bulk'])): ?>
        <div class="card" style="padding:1rem; margin-bottom:1.5rem; border-left:4px solid var(--color-accent);">
            <p>Selected users approved successfully!</p>
        </div>
    <?php endif; ?>

    <!-- Filters and Search -->
    <div class="card" style="padding:1rem; margin-bottom:1.5rem;">
        <form method="get" style="display:grid; grid-template-columns:2fr 1fr auto; gap:1rem; align-items:end;">
            <div>
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-input" placeholder="Name, email, or phone..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div>
                <label class="form-label">Filter by Role</label>
                <select name="role" class="form-select">
                    <option value="">All Roles</option>
                    <option value="agent" <?php echo $role_filter === 'agent' ? 'selected' : ''; ?>>Agent</option>
                    <option value="player" <?php echo $role_filter === 'player' ? 'selected' : ''; ?>>Player</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Filter</button>
                <?php if ($search || $role_filter): ?>
                    <a href="approvals.php" class="btn btn-outline" style="margin-top:0.5rem; display:block;">Clear</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Bulk Actions -->
    <form method="post" id="bulkForm" action="approvals.php?approve_bulk=1" style="margin-bottom:1rem;">
        <div style="display:flex; gap:0.5rem; align-items:center;">
            <input type="checkbox" id="selectAll" onchange="document.querySelectorAll('.approval-checkbox').forEach(c => c.checked = this.checked);">
            <label for="selectAll" style="margin:0; color:var(--color-text-muted);">Select All</label>
            <button type="submit" class="btn btn-outline" style="padding:0.5rem 1rem;">Approve Selected</button>
        </div>
    </form>

    <div class="card">
        <?php if ($pending && mysqli_num_rows($pending) > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:40px;"></th>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($pending)): ?>
                        <tr>
                            <td>
                                <input type="checkbox" name="user_ids[]" value="<?php echo (int)$row['userID']; ?>" class="approval-checkbox" form="bulkForm">
                            </td>
                            <td><?php echo (int)$row['userID']; ?></td>
                            <td><?php echo htmlspecialchars($row['userName']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['telephone'] ?? '-'); ?></td>
                            <td>
                                <span style="padding:0.25rem 0.75rem; background:rgba(29,126,216,0.2); color:var(--color-primary); border-radius:var(--radius-full); font-size:0.875rem;">
                                    <?php echo htmlspecialchars(ucfirst($row['role'])); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                            <td style="white-space:nowrap;">
                                <a class="action-link" href="approvals.php?approve=<?php echo (int)$row['userID']; ?>" onclick="return confirm('Approve this user?')">Approve</a> |
                                <a class="action-link" href="approvals.php?deny=<?php echo (int)$row['userID']; ?>" style="color:#ef4444;" onclick="return confirm('Deny and remove this user registration?')">Deny</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align:center; padding:3rem; color:var(--color-text-muted);">
                <p style="margin-bottom:1rem; font-size:1.125rem;">No pending approvals</p>
                <p>All user registrations have been reviewed.</p>
            </div>
        <?php endif; ?>
    </div>
</div></main>
<?php require __DIR__.'/../includes/footer.php'; ?>
</body>
</html>
