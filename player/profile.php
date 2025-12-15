<?php 
require __DIR__.'/../includes/auth.php'; 
requireRole(['player']); 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require __DIR__.'/../dbconnect.php';

$user_id = $_SESSION['userID'] ?? 0;
$message = '';
$message_type = '';

// Handle file upload
function handleImageUpload($file, $user_id, $existing_image = null) {
    $upload_dir = __DIR__ . '/../uploads/profiles/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return $existing_image; // Return existing image if no new upload
    }
    
    // Validate file type
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $file_type = mime_content_type($file['tmp_name']);
    if (!in_array($file_type, $allowed_types)) {
        return $existing_image; // Invalid type, return existing
    }
    
    // Validate file size (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        return $existing_image; // Too large, return existing
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'player_' . $user_id . '_' . time() . '.' . $extension;
    $filepath = $upload_dir . $filename;
    
    // Delete old image if exists
    if ($existing_image && file_exists(__DIR__ . '/../' . $existing_image)) {
        @unlink(__DIR__ . '/../' . $existing_image);
    }
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return 'uploads/profiles/' . $filename;
    }
    
    return $existing_image; // Return existing if upload failed
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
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
    $contact_email = trim($_POST['contact_email'] ?? '');
    $contact_phone = trim($_POST['contact_phone'] ?? '');
    $is_public = isset($_POST['is_public']) ? 1 : 0;
    
    // Handle profile image upload
    $existing_image = $profile['profile_image'] ?? null;
    $profile_image = handleImageUpload($_FILES['profile_image'] ?? null, $user_id, $existing_image);

    if ($full_name) {
        // Check if player profile exists
        $check = mysqli_query($con, "SELECT id FROM players WHERE user_id = $user_id");
        
        if (mysqli_num_rows($check) > 0) {
            // Update existing profile
            $stmt = mysqli_prepare($con, "UPDATE players SET full_name=?, date_of_birth=?, position=?, nationality=?, city=?, height_cm=?, weight_kg=?, preferred_foot=?, bio=?, experience_years=?, previous_clubs=?, achievements=?, contact_email=?, contact_phone=?, is_public=?, profile_image=? WHERE user_id=?");
            mysqli_stmt_bind_param($stmt, 'sssssiisssisssisi', $full_name, $date_of_birth, $position, $nationality, $city, $height_cm, $weight_kg, $preferred_foot, $bio, $experience_years, $previous_clubs, $achievements, $contact_email, $contact_phone, $is_public, $profile_image, $user_id);
        } else {
            // Create new profile
            $stmt = mysqli_prepare($con, "INSERT INTO players (user_id, full_name, date_of_birth, position, nationality, city, height_cm, weight_kg, preferred_foot, bio, experience_years, previous_clubs, achievements, contact_email, contact_phone, is_public, profile_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'issssiisssisssiss', $user_id, $full_name, $date_of_birth, $position, $nationality, $city, $height_cm, $weight_kg, $preferred_foot, $bio, $experience_years, $previous_clubs, $achievements, $contact_email, $contact_phone, $is_public, $profile_image);
        }
        
        if (mysqli_stmt_execute($stmt)) {
            $message = 'Profile updated successfully!';
            $message_type = 'success';
            // Reload profile to get updated image
            $result = mysqli_query($con, "SELECT * FROM players WHERE user_id = $user_id");
            if ($result && mysqli_num_rows($result) > 0) {
                $profile = mysqli_fetch_assoc($result);
            }
        } else {
            $message = 'Error updating profile. Please try again.';
            $message_type = 'error';
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = 'Full name is required.';
        $message_type = 'error';
    }
}

// Get player profile
$profile = null;
$result = mysqli_query($con, "SELECT * FROM players WHERE user_id = $user_id");
if ($result && mysqli_num_rows($result) > 0) {
    $profile = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Football Agent Sierra Leone</title>
    <link rel="stylesheet" href="/football_website/styles.css">
</head>
<body>
<header class="header">
    <nav class="nav-container">
        <div class="nav-content">
            <div class="logo-section">
                <a href="/football_website/player/dashboard.php" class="logo-link">
                    <img src="/football_website/images/logo.png" alt="Football Agent Sierra Leone" class="logo-image">
                    <span class="logo-text">Football Agent Sierra Leone</span>
                </a>
            </div>
            <div class="nav-menu">
                <a href="/football_website/player/dashboard.php" class="nav-link">Dashboard</a>
                <a href="/football_website/player/profile.php" class="nav-link">Profile</a>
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
            <h2 class="section-title">My Profile</h2>
            <p class="section-subtitle">Manage your player profile and visibility</p>
        </div>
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
                    <?php if ($profile && $profile['profile_image']): ?>
                        <div style="flex-shrink:0;">
                            <img src="/football_website/<?php echo htmlspecialchars($profile['profile_image']); ?>" alt="Profile Picture" style="width:150px; height:150px; object-fit:cover; border-radius:var(--radius-lg); border:2px solid var(--color-border);">
                        </div>
                    <?php else: ?>
                        <div style="flex-shrink:0; width:150px; height:150px; background:var(--color-card); border:2px dashed var(--color-border); border-radius:var(--radius-lg); display:flex; align-items:center; justify-content:center; color:var(--color-text-muted);">
                            No Image
                        </div>
                    <?php endif; ?>
                    <div style="flex:1;">
                        <input type="file" id="profile_image" name="profile_image" accept="image/jpeg,image/png,image/gif,image/webp" class="form-input" style="padding:0.5rem;">
                        <small style="color:var(--color-text-muted); font-size:0.875rem; display:block; margin-top:0.5rem;">Upload a profile picture (JPEG, PNG, GIF, or WebP). Max size: 5MB</small>
                    </div>
                </div>
            </div>
            
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
                <div class="form-group">
                    <label for="full_name" class="form-label">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" class="form-input" required value="<?php echo htmlspecialchars($profile['full_name'] ?? $_SESSION['userName'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="date_of_birth" class="form-label">Date of Birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" class="form-input" value="<?php echo htmlspecialchars($profile['date_of_birth'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="position" class="form-label">Position</label>
                    <select id="position" name="position" class="form-select">
                        <option value="">Select position</option>
                        <option value="Goalkeeper" <?php echo ($profile['position'] ?? '') === 'Goalkeeper' ? 'selected' : ''; ?>>Goalkeeper</option>
                        <option value="Defender" <?php echo ($profile['position'] ?? '') === 'Defender' ? 'selected' : ''; ?>>Defender</option>
                        <option value="Midfielder" <?php echo ($profile['position'] ?? '') === 'Midfielder' ? 'selected' : ''; ?>>Midfielder</option>
                        <option value="Forward" <?php echo ($profile['position'] ?? '') === 'Forward' ? 'selected' : ''; ?>>Forward</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="nationality" class="form-label">Nationality</label>
                    <input type="text" id="nationality" name="nationality" class="form-input" value="<?php echo htmlspecialchars($profile['nationality'] ?? 'Sierra Leone'); ?>">
                </div>
                <div class="form-group">
                    <label for="city" class="form-label">City</label>
                    <input type="text" id="city" name="city" class="form-input" value="<?php echo htmlspecialchars($profile['city'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="preferred_foot" class="form-label">Preferred Foot</label>
                    <select id="preferred_foot" name="preferred_foot" class="form-select">
                        <option value="">Select foot</option>
                        <option value="Left" <?php echo ($profile['preferred_foot'] ?? '') === 'Left' ? 'selected' : ''; ?>>Left</option>
                        <option value="Right" <?php echo ($profile['preferred_foot'] ?? '') === 'Right' ? 'selected' : ''; ?>>Right</option>
                        <option value="Both" <?php echo ($profile['preferred_foot'] ?? '') === 'Both' ? 'selected' : ''; ?>>Both</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="height_cm" class="form-label">Height (cm)</label>
                    <input type="number" id="height_cm" name="height_cm" class="form-input" min="100" max="250" value="<?php echo htmlspecialchars($profile['height_cm'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="weight_kg" class="form-label">Weight (kg)</label>
                    <input type="number" id="weight_kg" name="weight_kg" class="form-input" min="30" max="200" value="<?php echo htmlspecialchars($profile['weight_kg'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="experience_years" class="form-label">Years of Experience</label>
                    <input type="number" id="experience_years" name="experience_years" class="form-input" min="0" max="50" value="<?php echo htmlspecialchars($profile['experience_years'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="contact_email" class="form-label">Contact Email</label>
                    <input type="email" id="contact_email" name="contact_email" class="form-input" value="<?php echo htmlspecialchars($profile['contact_email'] ?? $_SESSION['email'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="contact_phone" class="form-label">Contact Phone</label>
                    <input type="text" id="contact_phone" name="contact_phone" class="form-input" value="<?php echo htmlspecialchars($profile['contact_phone'] ?? ''); ?>">
                </div>
            </div>
            <div class="form-group">
                <label for="bio" class="form-label">Biography</label>
                <textarea id="bio" name="bio" class="form-textarea" rows="4"><?php echo htmlspecialchars($profile['bio'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label for="previous_clubs" class="form-label">Previous Clubs</label>
                <textarea id="previous_clubs" name="previous_clubs" class="form-textarea" rows="3" placeholder="List your previous clubs, one per line"><?php echo htmlspecialchars($profile['previous_clubs'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label for="achievements" class="form-label">Achievements</label>
                <textarea id="achievements" name="achievements" class="form-textarea" rows="3" placeholder="List your achievements, awards, and notable accomplishments"><?php echo htmlspecialchars($profile['achievements'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="is_public" class="form-checkbox" value="1" <?php echo ($profile['is_public'] ?? 0) ? 'checked' : ''; ?>>
                    <span class="checkbox-text">Make my profile visible to club managers and agents</span>
                </label>
            </div>
            <button type="submit" class="btn btn-primary btn-large">Save Profile</button>
        </form>
    </div>
</div></main>
<?php require __DIR__.'/../includes/footer.php'; ?>
</body>
</html>
