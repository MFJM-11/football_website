<?php
require __DIR__.'/../includes/auth.php'; 
requireRole(['admin']); 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require __DIR__.'/../dbconnect.php'; 

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'mark_read':
                if (isset($_POST['message_ids'])) {
                    $ids = array_map('intval', $_POST['message_ids']);
                    $ids_str = implode(',', $ids);
                    mysqli_query($con, "UPDATE messages SET is_read = 1 WHERE id IN ($ids_str)");
                }
                break;
            case 'mark_unread':
                if (isset($_POST['message_ids'])) {
                    $ids = array_map('intval', $_POST['message_ids']);
                    $ids_str = implode(',', $ids);
                    mysqli_query($con, "UPDATE messages SET is_read = 0 WHERE id IN ($ids_str)");
                }
                break;
            case 'delete_bulk':
                if (isset($_POST['message_ids'])) {
                    $ids = array_map('intval', $_POST['message_ids']);
                    $ids_str = implode(',', $ids);
                    mysqli_query($con, "DELETE FROM messages WHERE id IN ($ids_str)");
                }
                break;
        }
        header('Location: messages.php' . (isset($_GET['search']) ? '?search=' . urlencode($_GET['search']) : '') . (isset($_GET['read']) ? '&read=' . urlencode($_GET['read']) : ''));
        exit;
    }
}

// Handle single message actions
if (isset($_GET['toggle_read'])) {
    $id = intval($_GET['toggle_read']);
    $current = mysqli_fetch_assoc(mysqli_query($con, "SELECT IFNULL(is_read,0) as read_status FROM messages WHERE id = $id"));
    $new_status = ($current['read_status'] ?? 0) ? 0 : 1;
    mysqli_query($con, "UPDATE messages SET is_read = $new_status WHERE id = $id");
    header('Location: messages.php' . (isset($_GET['search']) ? '?search=' . urlencode($_GET['search']) : '') . (isset($_GET['read']) ? '&read=' . urlencode($_GET['read']) : ''));
    exit;
}

// CSV Export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="messages_' . date('Y-m-d') . '.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Name', 'Email', 'Phone', 'Subject', 'Message', 'Date Sent', 'Read']);
    $sql = "SELECT id, full_name, email, phone, subject, text_message, date_sent, IFNULL(is_read,0) as is_read FROM messages ORDER BY date_sent DESC";
    $result = mysqli_query($con, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, [
            $row['id'],
            $row['full_name'],
            $row['email'],
            $row['phone'],
            $row['subject'],
            $row['text_message'],
            $row['date_sent'],
            $row['is_read'] ? 'Yes' : 'No'
        ]);
    }
    fclose($output);
    exit;
}

// Get filter/search params
$search = trim($_GET['search'] ?? '');
$read_filter = isset($_GET['read']) ? intval($_GET['read']) : null;

// Build query
$where = [];
if ($search) {
    $s = mysqli_real_escape_string($con, $search);
    $where[] = "(full_name LIKE '%$s%' OR email LIKE '%$s%' OR subject LIKE '%$s%' OR text_message LIKE '%$s%')";
}
if ($read_filter !== null) {
    $where[] = "IFNULL(is_read,0) = $read_filter";
}
$where_clause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$sql = "SELECT id, full_name, email, phone, subject, text_message, date_sent, IFNULL(is_read,0) as is_read FROM messages $where_clause ORDER BY date_sent DESC";
$result = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Football Agent Sierra Leone</title>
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
            <h2 class="section-title">Messages Inbox</h2>
            <p class="section-subtitle">Incoming messages from the contact form</p>
        </div>
        <a href="messages.php?export=csv" class="btn btn-primary">Export CSV</a>
    </div>

    <!-- Filters and Search -->
    <div class="card" style="padding:1rem; margin-bottom:1.5rem;">
        <form method="get" style="display:grid; grid-template-columns:2fr 1fr auto; gap:1rem; align-items:end;">
            <div>
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-input" placeholder="Name, email, subject, or message..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div>
                <label class="form-label">Filter by Status</label>
                <select name="read" class="form-select">
                    <option value="">All Messages</option>
                    <option value="0" <?php echo $read_filter === 0 ? 'selected' : ''; ?>>Unread</option>
                    <option value="1" <?php echo $read_filter === 1 ? 'selected' : ''; ?>>Read</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Filter</button>
                <?php if ($search || $read_filter !== null): ?>
                    <a href="messages.php" class="btn btn-outline" style="margin-top:0.5rem; display:block;">Clear</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Bulk Actions -->
    <form method="post" id="bulkForm" style="margin-bottom:1rem;">
        <div style="display:flex; gap:0.5rem; align-items:center;">
            <input type="checkbox" id="selectAll" onchange="document.querySelectorAll('.msg-checkbox').forEach(c => c.checked = this.checked);">
            <label for="selectAll" style="margin:0; color:var(--color-text-muted);">Select All</label>
            <input type="hidden" name="action" id="bulkAction" value="">
            <button type="button" onclick="document.getElementById('bulkAction').value='mark_read'; document.getElementById('bulkForm').submit();" class="btn btn-outline" style="padding:0.5rem 1rem;">Mark Read</button>
            <button type="button" onclick="document.getElementById('bulkAction').value='mark_unread'; document.getElementById('bulkForm').submit();" class="btn btn-outline" style="padding:0.5rem 1rem;">Mark Unread</button>
            <button type="button" onclick="if(confirm('Delete selected messages?')) { document.getElementById('bulkAction').value='delete_bulk'; document.getElementById('bulkForm').submit(); }" class="btn btn-outline" style="padding:0.5rem 1rem; color:#ef4444;">Delete Selected</button>
        </div>
    </form>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:40px;"></th>
    <th>ID</th>
    <th>Sender</th>
    <th>Email</th>
                    <th>Telephone</th>
    <th>Subject</th>
    <th>Message</th>
    <th>Date</th>
                    <th>Status</th>
    <th>Actions</th>
  </tr>
            </thead>
            <tbody>
  <?php
                if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $id = htmlspecialchars($row['id']);
                        $name = htmlspecialchars($row['full_name']);
                        $email = htmlspecialchars($row['email']);
                        $phone = htmlspecialchars($row['phone'] ?? '');
                        $subject = htmlspecialchars($row['subject']);
                        $text_message_full = htmlspecialchars($row['text_message']);
                        $msg_preview = htmlspecialchars(substr($row['text_message'], 0, 50)) . (strlen($row['text_message']) > 50 ? '...' : '');
                        $date = htmlspecialchars($row['date_sent']);
                        $is_read = (int)$row['is_read'];
                        $read_class = $is_read ? '' : 'style="font-weight:bold; background:rgba(29,126,216,0.1);"';
                        $read_text = $is_read ? 'Read' : 'Unread';
                        $search_param = $search ? '&search=' . urlencode($search) : '';
                        $read_param = $read_filter !== null ? '&read=' . $read_filter : '';
                        echo "<tr {$read_class}>
                                <td><input type='checkbox' name='message_ids[]' value='{$id}' class='msg-checkbox' form='bulkForm'></td>
                                <td>{$id}</td>
                                <td>{$name}</td>
                                <td>{$email}</td>
                                <td>{$phone}</td>
                                <td>{$subject}</td>
                                <td>{$msg_preview}</td>
                                <td>{$date}</td>
                                <td>{$read_text}</td>
                                <td style='white-space:nowrap;'>
                                    <a class='action-link' href='messages.php?toggle_read={$id}{$search_param}{$read_param}'>" . ($is_read ? 'Mark Unread' : 'Mark Read') . "</a> |
                                    <a class='action-link' href='delete_message.php?id={$id}' onclick='return confirm(\"Delete this message?\")'>Delete</a>
                                </td>
                            </tr>";
                    }
  }
  ?>
            </tbody>
</table>
    </div>
</div></main>
<?php require __DIR__.'/../includes/footer.php'; ?>
</body>
</html>
