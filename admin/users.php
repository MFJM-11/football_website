<?php 
require __DIR__.'/../includes/auth.php'; 
requireRole(['admin']); 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require __DIR__.'/../dbconnect.php'; 

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add_user') {
            // Handle new user creation
            $userName = trim($_POST['userName'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telephone = trim($_POST['telephone'] ?? '');
            $role = trim($_POST['role'] ?? '');
            $password = $_POST['userPassword'] ?? '';
            
            if ($userName && $email && $role && $password) {
                // Check if email already exists
                $check = mysqli_query($con, "SELECT userID FROM users WHERE email = '" . mysqli_real_escape_string($con, $email) . "'");
                if (mysqli_num_rows($check) === 0) {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = mysqli_prepare($con, "INSERT INTO users (userName, email, userPassword, role, telephone, is_active, is_approved) VALUES (?, ?, ?, ?, ?, 1, 1)");
                    mysqli_stmt_bind_param($stmt, 'sssss', $userName, $email, $hash, $role, $telephone);
                    if (mysqli_stmt_execute($stmt)) {
                        header('Location: users.php?added=1' . (isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '') . (isset($_GET['role']) ? '&role=' . urlencode($_GET['role']) : ''));
                        exit;
                    }
                    mysqli_stmt_close($stmt);
                }
            }
            header('Location: users.php?error=1' . (isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '') . (isset($_GET['role']) ? '&role=' . urlencode($_GET['role']) : ''));
            exit;
        } else {
            $id = intval($_POST['user_id'] ?? 0);
            if ($id) {
                switch ($_POST['action']) {
                    case 'change_role':
                        $new_role = mysqli_real_escape_string($con, $_POST['new_role'] ?? '');
                        if (in_array($new_role, ['admin', 'agent', 'player', 'club manager'])) {
                            mysqli_query($con, "UPDATE users SET role = '$new_role' WHERE userID = $id");
                        }
                        break;
                    case 'reset_password':
                        $new_pass = password_hash('password123', PASSWORD_DEFAULT);
                        mysqli_query($con, "UPDATE users SET userPassword = '$new_pass' WHERE userID = $id");
                        break;
                    case 'toggle_active':
                        $current = mysqli_fetch_assoc(mysqli_query($con, "SELECT IFNULL(is_active,1) as active FROM users WHERE userID = $id"));
                        $new_status = ($current['active'] ?? 1) ? 0 : 1;
                        mysqli_query($con, "UPDATE users SET is_active = $new_status WHERE userID = $id");
                        break;
                }
            }
        }
        header('Location: users.php' . (isset($_GET['search']) ? '?search=' . urlencode($_GET['search']) : '') . (isset($_GET['role']) ? '&role=' . urlencode($_GET['role']) : '') . (isset($_GET['sort']) ? '&sort=' . urlencode($_GET['sort']) : ''));
        exit;
    }
}

// Get filter/search params
$search = trim($_GET['search'] ?? '');
$role_filter = trim($_GET['role'] ?? '');
$sort = trim($_GET['sort'] ?? 'userID DESC');

// Build query
$where = [];
if ($search) {
    $s = mysqli_real_escape_string($con, $search);
    $where[] = "(userName LIKE '%$s%' OR email LIKE '%$s%' OR telephone LIKE '%$s%')";
}
if ($role_filter) {
    $r = mysqli_real_escape_string($con, $role_filter);
    $where[] = "role = '$r'";
}
$where_clause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$order_by = in_array($sort, ['userID DESC', 'userID ASC', 'userName ASC', 'userName DESC', 'email ASC', 'email DESC', 'role ASC', 'role DESC']) ? $sort : 'userID DESC';

$sql = "SELECT userID, userName, email, role, telephone, IFNULL(is_active,1) as is_active FROM users $where_clause ORDER BY $order_by";
$result = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Football Agent Sierra Leone</title>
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
            <h2 class="section-title">Manage Users</h2>
            <p class="section-subtitle">Add, edit, filter, and manage all users</p>
        </div>
        <button type="button" onclick="document.getElementById('addUserModal').style.display='flex'" class="btn btn-primary">Add User</button>
    </div>

    <?php if (isset($_GET['added'])): ?>
        <div class="card" style="padding:1rem; margin-bottom:1.5rem; border-left:4px solid var(--color-accent);">
            <p>User added successfully!</p>
        </div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="card" style="padding:1rem; margin-bottom:1.5rem; border-left:4px solid #ef4444;">
            <p>Error adding user. Please check all fields and ensure email is unique.</p>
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
                    <option value="admin" <?php echo $role_filter === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    <option value="agent" <?php echo $role_filter === 'agent' ? 'selected' : ''; ?>>Agent</option>
                    <option value="player" <?php echo $role_filter === 'player' ? 'selected' : ''; ?>>Player</option>
                    <option value="club manager" <?php echo $role_filter === 'club manager' ? 'selected' : ''; ?>>Club Manager</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Filter</button>
                <?php if ($search || $role_filter): ?>
                    <a href="users.php" class="btn btn-outline" style="margin-top:0.5rem; display:block;">Clear</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th><a href="?<?php echo http_build_query(array_merge($_GET, ['sort' => $sort === 'userID ASC' ? 'userID DESC' : 'userID ASC'])); ?>" class="action-link">ID</a></th>
                    <th><a href="?<?php echo http_build_query(array_merge($_GET, ['sort' => $sort === 'userName ASC' ? 'userName DESC' : 'userName ASC'])); ?>" class="action-link">Name</a></th>
                    <th><a href="?<?php echo http_build_query(array_merge($_GET, ['sort' => $sort === 'email ASC' ? 'email DESC' : 'email ASC'])); ?>" class="action-link">Email</a></th>
                    <th><a href="?<?php echo http_build_query(array_merge($_GET, ['sort' => $sort === 'role ASC' ? 'role DESC' : 'role ASC'])); ?>" class="action-link">Role</a></th>
                    <th>Telephone</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result) {
                    while($row = mysqli_fetch_assoc($result)) {
                        $id = htmlspecialchars($row['userID']);
                        $name = htmlspecialchars($row['userName']);
                        $email = htmlspecialchars($row['email']);
                        $role = htmlspecialchars($row['role']);
                        $tel = htmlspecialchars($row['telephone']);
                        $active = (int)$row['is_active'];
                        $status_text = $active ? 'Active' : 'Inactive';
                        $status_class = $active ? '' : 'style="color:#ef4444;"';
                        echo "<tr>
                                <td>{$id}</td>
                                <td>{$name}</td>
                                <td>{$email}</td>
                                <td>
                                    <form method='post' style='display:inline;'>
                                        <input type='hidden' name='user_id' value='{$id}'>
                                        <input type='hidden' name='action' value='change_role'>
                                        <select name='new_role' onchange='this.form.submit()' class='form-select' style='padding:0.25rem; font-size:0.875rem;'>
                                            <option value='admin'" . ($role === 'admin' ? ' selected' : '') . ">Admin</option>
                                            <option value='agent'" . ($role === 'agent' ? ' selected' : '') . ">Agent</option>
                                            <option value='player'" . ($role === 'player' ? ' selected' : '') . ">Player</option>
                                            <option value='club manager'" . ($role === 'club manager' ? ' selected' : '') . ">Club Manager</option>
                                        </select>
                                    </form>
                                </td>
                                <td>{$tel}</td>
                                <td {$status_class}>{$status_text}</td>
                                <td style='white-space:nowrap;'>
                                    <form method='post' style='display:inline;'>
                                        <input type='hidden' name='user_id' value='{$id}'>
                                        <input type='hidden' name='action' value='toggle_active'>
                                        <button type='submit' class='action-link' style='background:none;border:none;cursor:pointer;padding:0;'>" . ($active ? 'Deactivate' : 'Activate') . "</button>
                                    </form> |
                                    <form method='post' style='display:inline;' onsubmit='return confirm(\"Reset password to \\\"password123\\\"?\")'>
                                        <input type='hidden' name='user_id' value='{$id}'>
                                        <input type='hidden' name='action' value='reset_password'>
                                        <button type='submit' class='action-link' style='background:none;border:none;cursor:pointer;padding:0;'>Reset Password</button>
                                    </form> |
                                    <a class='action-link' href='delete_user.php?id={$id}' onclick='return confirm(\"Delete this user?\")'>Delete</a>
                                </td>
                              </tr>";
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div></main>

<!-- Add User Modal -->
<div id="addUserModal" class="modal-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:2000; align-items:center; justify-content:center; backdrop-filter:blur(10px);">
    <div class="card" style="max-width:500px; width:90%; max-height:90vh; overflow-y:auto; position:relative;">
        <button onclick="document.getElementById('addUserModal').style.display='none'" style="position:absolute; top:1rem; right:1rem; background:none; border:none; color:var(--color-text); font-size:1.5rem; cursor:pointer; padding:0.5rem; line-height:1;">&times;</button>
        <h2 class="section-title" style="margin-bottom:1.5rem;">Add New User</h2>
        <form method="post" class="contact-form">
            <input type="hidden" name="action" value="add_user">
            <div class="form-group">
                <label for="add_userName" class="form-label">Full Name</label>
                <input type="text" id="add_userName" name="userName" class="form-input" required>
            </div>
            <div class="form-group">
                <label for="add_email" class="form-label">Email</label>
                <input type="email" id="add_email" name="email" class="form-input" required>
            </div>
            <div class="form-group">
                <label for="add_telephone" class="form-label">Telephone</label>
                <input type="tel" id="add_telephone" name="telephone" class="form-input">
            </div>
            <div class="form-group">
                <label for="add_role" class="form-label">Role</label>
                <select id="add_role" name="role" class="form-select" required>
                    <option value="">Select role</option>
                    <option value="admin">Admin</option>
                    <option value="player">Player</option>
                    <option value="agent">Agent</option>
                    <option value="club manager">Club Manager</option>
                </select>
            </div>
            <div class="form-group">
                <label for="add_userPassword" class="form-label">Password</label>
                <input type="password" id="add_userPassword" name="userPassword" class="form-input" required minlength="6">
            </div>
            <div style="display:flex; gap:1rem; margin-top:1.5rem;">
                <button type="submit" class="btn btn-primary btn-large" style="flex:1;">Add User</button>
                <button type="button" onclick="document.getElementById('addUserModal').style.display='none'" class="btn btn-outline btn-large" style="flex:1;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__.'/../includes/footer.php'; ?>
</body>
</html>
