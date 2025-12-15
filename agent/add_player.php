<?php 
require __DIR__.'/../includes/auth.php'; 
requireRole(['agent']); 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require __DIR__.'/../dbconnect.php';

$agent_id = $_SESSION['userID'] ?? 0;
$message = '';
$message_type = '';

// Handle file upload
function handleImageUpload($file, $identifier, $existing_image = null) {
    $upload_dir = __DIR__ . '/../uploads/profiles/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return $existing_image;
    }
    
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $file_type = mime_content_type($file['tmp_name']);
    if (!in_array($file_type, $allowed_types)) {
        return $existing_image;
    }
    
    if ($file['size'] > 5 * 1024 * 1024) {
        return $existing_image;
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'player_' . $identifier . '_' . time() . '.' . $extension;
    $filepath = $upload_dir . $filename;
    
    if ($existing_image && file_exists(__DIR__ . '/../' . $existing_image)) {
        @unlink(__DIR__ . '/../' . $existing_image);
    }
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return 'uploads/profiles/' . $filename;
    }
    
    return $existing_image;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $user_id = intval($_POST['user_id'] ?? 0);
    $date_of_birth = trim($_POST['date_of_birth'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $nationality = trim($_POST['nationality'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $height_cm = intval($_POST['height_cm'] ?? 0);
    $weight_kg = intval($_POST['weight_kg'] ?? 0);
    $preferred_foot = trim($_POST['preferred_foot'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $experience_years = intval($_POST['experience_years'] ?? 0);
    $previous_clubs = trim($_POST['previous_clubs'] ?? '');
    $achievements = trim($_POST['achievements'] ?? '');
    $contract_status = trim($_POST['contract_status'] ?? 'Available');
    $asking_price = floatval($_POST['asking_price'] ?? 0);
    $contact_email = trim($_POST['contact_email'] ?? '');
    $contact_phone = trim($_POST['contact_phone'] ?? '');
    $is_public = isset($_POST['is_public']) ? 1 : 0;
    
    // Handle profile image upload
    $upload_identifier = $user_id ? $user_id : ($agent_id . '_' . time());
    $profile_image = handleImageUpload($_FILES['profile_image'] ?? null, $upload_identifier, null);

    if ($full_name) {
        $stmt = mysqli_prepare($con, "INSERT INTO players (user_id, agent_id, full_name, date_of_birth, position, nationality, city, height_cm, weight_kg, preferred_foot, bio, experience_years, previous_clubs, achievements, contract_status, asking_price, contact_email, contact_phone, is_public, profile_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'iissssiisssisssdssis', $user_id, $agent_id, $full_name, $date_of_birth, $position, $nationality, $city, $height_cm, $weight_kg, $preferred_foot, $bio, $experience_years, $previous_clubs, $achievements, $contract_status, $asking_price, $contact_email, $contact_phone, $is_public, $profile_image);
        
        if (mysqli_stmt_execute($stmt)) {
            $message = 'Player profile created successfully!';
            $message_type = 'success';
            $_POST = [];
        } else {
            $message = 'Error creating player profile. Please try again.';
            $message_type = 'error';
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = 'Full name is required.';
        $message_type = 'error';
    }
}

// Get list of players (users with player role) for dropdown
$players_list = [];
$result = mysqli_query($con, "SELECT userID, userName, email FROM users WHERE role = 'player' ORDER BY userName");
while ($row = mysqli_fetch_assoc($result)) {
    $players_list[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Player - Football Agent Sierra Leone</title>
    <link rel="stylesheet" href="/football_website/styles.css">
</head>
<body>
<header class="header">
    <nav class="nav-container">
        <div class="nav-content">
            <div class="logo-section">
                <a href="/football_website/agent/dashboard.php" class="logo-link">
                    <img src="/football_website/images/logo.png" alt="Football Agent Sierra Leone" class="logo-image">
                    <span class="logo-text">Football Agent Sierra Leone</span>
                </a>
            </div>
            <div class="nav-menu">
                <a href="/football_website/agent/dashboard.php" class="nav-link">Dashboard</a>
                <a href="/football_website/agent/my_players.php" class="nav-link">My Players</a>
                <a href="/football_website/agent/add_player.php" class="nav-link">Add Player</a>
                <a href="/football_website/index.php" class="nav-link">Public Site</a>
            </div>
            <div class="header-actions">
                <a class="cta-auth-btn" href="/football_website/logout.php">Logout</a>
            </div>
        </div>
    </nav>
</header>
<main class="section"><div class="container">
    <div class="section-header">
        <div>
            <h2 class="section-title">Add Player Profile</h2>
            <p class="section-subtitle">Create a new player profile to manage</p>
        </div>
        <a href="/football_website/agent/my_players.php" class="btn btn-outline">View All Players</a>
    </div>

    <?php if ($message): ?>
        <div class="card" style="padding:1rem; margin-bottom:1.5rem; border-left:4px solid <?php echo $message_type === 'success' ? 'var(--color-accent)' : '#ef4444'; ?>;">
            <p><?php echo htmlspecialchars($message); ?></p>
        </div>
    <?php endif; ?>

    <div class="card">
        <form method="post" enctype="multipart/form-data" class="contact-form">
            <!-- Profile Picture Upload -->
            <div class="form-group" style="margin-bottom:2rem;">
                <label class="form-label">Profile Picture</label>
                <div style="display:flex; gap:2rem; align-items:start;">
                    <div style="flex-shrink:0; width:150px; height:150px; background:var(--color-card); border:2px dashed var(--color-border); border-radius:var(--radius-lg); display:flex; align-items:center; justify-content:center; color:var(--color-text-muted);">
                        No Image
                    </div>
                    <div style="flex:1;">
                        <input type="file" id="profile_image" name="profile_image" accept="image/jpeg,image/png,image/gif,image/webp" class="form-input" style="padding:0.5rem;">
                        <small style="color:var(--color-text-muted); font-size:0.875rem; display:block; margin-top:0.5rem;">Upload a profile picture (JPEG, PNG, GIF, or WebP). Max size: 5MB</small>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="user_id" class="form-label">Link to User Account (Optional)</label>
                <select id="user_id" name="user_id" class="form-select">
                    <option value="0">None - Standalone Profile</option>
                    <?php foreach ($players_list as $player): ?>
                        <option value="<?php echo $player['userID']; ?>"><?php echo htmlspecialchars($player['userName'] . ' (' . $player['email'] . ')'); ?></option>
                    <?php endforeach; ?>
                </select>
                <small style="color:var(--color-text-muted); font-size:0.875rem;">You can link this profile to an existing player user account, or leave as standalone.</small>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
                <div class="form-group">
                    <label for="full_name" class="form-label">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" class="form-input" required value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="date_of_birth" class="form-label">Date of Birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" class="form-input" value="<?php echo htmlspecialchars($_POST['date_of_birth'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="position" class="form-label">Position</label>
                    <select id="position" name="position" class="form-select">
                        <option value="">Select position</option>
                        <option value="Goalkeeper" <?php echo ($_POST['position'] ?? '') === 'Goalkeeper' ? 'selected' : ''; ?>>Goalkeeper</option>
                        <option value="Defender" <?php echo ($_POST['position'] ?? '') === 'Defender' ? 'selected' : ''; ?>>Defender</option>
                        <option value="Midfielder" <?php echo ($_POST['position'] ?? '') === 'Midfielder' ? 'selected' : ''; ?>>Midfielder</option>
                        <option value="Forward" <?php echo ($_POST['position'] ?? '') === 'Forward' ? 'selected' : ''; ?>>Forward</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="nationality" class="form-label">Nationality</label>
                    <input type="text" id="nationality" name="nationality" class="form-input" value="<?php echo htmlspecialchars($_POST['nationality'] ?? 'Sierra Leone'); ?>">
                </div>
                <div class="form-group">
                    <label for="city" class="form-label">City</label>
                    <input type="text" id="city" name="city" class="form-input" value="<?php echo htmlspecialchars($_POST['city'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="preferred_foot" class="form-label">Preferred Foot</label>
                    <select id="preferred_foot" name="preferred_foot" class="form-select">
                        <option value="">Select foot</option>
                        <option value="Left" <?php echo ($_POST['preferred_foot'] ?? '') === 'Left' ? 'selected' : ''; ?>>Left</option>
                        <option value="Right" <?php echo ($_POST['preferred_foot'] ?? '') === 'Right' ? 'selected' : ''; ?>>Right</option>
                        <option value="Both" <?php echo ($_POST['preferred_foot'] ?? '') === 'Both' ? 'selected' : ''; ?>>Both</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="height_cm" class="form-label">Height (cm)</label>
                    <input type="number" id="height_cm" name="height_cm" class="form-input" min="100" max="250" value="<?php echo htmlspecialchars($_POST['height_cm'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="weight_kg" class="form-label">Weight (kg)</label>
                    <input type="number" id="weight_kg" name="weight_kg" class="form-input" min="30" max="200" value="<?php echo htmlspecialchars($_POST['weight_kg'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="experience_years" class="form-label">Years of Experience</label>
                    <input type="number" id="experience_years" name="experience_years" class="form-input" min="0" max="50" value="<?php echo htmlspecialchars($_POST['experience_years'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="contract_status" class="form-label">Contract Status</label>
                    <select id="contract_status" name="contract_status" class="form-select">
                        <option value="Available" <?php echo ($_POST['contract_status'] ?? 'Available') === 'Available' ? 'selected' : ''; ?>>Available</option>
                        <option value="Under Contract" <?php echo ($_POST['contract_status'] ?? '') === 'Under Contract' ? 'selected' : ''; ?>>Under Contract</option>
                        <option value="Trial" <?php echo ($_POST['contract_status'] ?? '') === 'Trial' ? 'selected' : ''; ?>>Trial</option>
                        <option value="Free Agent" <?php echo ($_POST['contract_status'] ?? '') === 'Free Agent' ? 'selected' : ''; ?>>Free Agent</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="asking_price" class="form-label">Asking Price (Le)</label>
                    <input type="number" id="asking_price" name="asking_price" class="form-input" step="0.01" min="0" value="<?php echo htmlspecialchars($_POST['asking_price'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="contact_email" class="form-label">Contact Email</label>
                    <input type="email" id="contact_email" name="contact_email" class="form-input" value="<?php echo htmlspecialchars($_POST['contact_email'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="contact_phone" class="form-label">Contact Phone</label>
                    <input type="text" id="contact_phone" name="contact_phone" class="form-input" value="<?php echo htmlspecialchars($_POST['contact_phone'] ?? ''); ?>">
                </div>
            </div>
            <div class="form-group">
                <label for="bio" class="form-label">Biography</label>
                <textarea id="bio" name="bio" class="form-textarea" rows="4"><?php echo htmlspecialchars($_POST['bio'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label for="previous_clubs" class="form-label">Previous Clubs</label>
                <textarea id="previous_clubs" name="previous_clubs" class="form-textarea" rows="3" placeholder="List previous clubs, one per line"><?php echo htmlspecialchars($_POST['previous_clubs'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label for="achievements" class="form-label">Achievements</label>
                <textarea id="achievements" name="achievements" class="form-textarea" rows="3" placeholder="List achievements, awards, and notable accomplishments"><?php echo htmlspecialchars($_POST['achievements'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="is_public" class="form-checkbox" value="1" <?php echo isset($_POST['is_public']) ? 'checked' : ''; ?>>
                    <span class="checkbox-text">Make this profile visible to club managers</span>
                </label>
            </div>
            <button type="submit" class="btn btn-primary btn-large">Create Player Profile</button>
        </form>
    </div>
</div></main>
<?php require __DIR__.'/../includes/footer.php'; ?>
</body>
</html>
