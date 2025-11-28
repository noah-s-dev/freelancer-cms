<?php
/**
 * User Profile Management
 * Freelancer Availability CMS
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/User.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

$user = new User();
$user_data = $user->getUserById(get_current_user_id());

if (!$user_data) {
    redirect('logout.php');
}

$error_message = '';
$success_message = '';

// Handle profile update
if ($_POST) {
    $full_name = sanitize_input($_POST['full_name']);
    $email = sanitize_input($_POST['email']);
    $bio = sanitize_input($_POST['bio']);
    
    if (empty($full_name) || empty($email)) {
        $error_message = "Full name and email are required";
    } else {
        $result = $user->updateProfile(get_current_user_id(), $full_name, $bio, $email);
        
        if ($result['success']) {
            $success_message = "Profile updated successfully!";
            // Refresh user data
            $user_data = $user->getUserById(get_current_user_id());
        } else {
            $error_message = $result['message'];
        }
    }
}

// Get flash message
$flash_message = get_flash_message();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo get_asset_path('assets/css/style.css'); ?>">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <a href="dashboard.php"><?php echo APP_NAME; ?></a>
            </div>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="availability.php" class="nav-link">My Availability</a>
                <a href="profile.php" class="nav-link active">Profile</a>
                <a href="index.php" class="nav-link" target="_blank">Public View</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="profile-management">
            <div class="page-header">
                <a href="dashboard.php" class="btn btn-outline btn-small">← Back to Dashboard</a>
                <h1>Edit Profile</h1>
                <p>Update your profile information and bio</p>
            </div>

            <?php if ($flash_message): ?>
                <div class="alert alert-<?php echo $flash_message['type']; ?>">
                    <?php echo htmlspecialchars($flash_message['message']); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success_message); ?>
                </div>
            <?php endif; ?>

            <div class="profile-grid">
                <!-- Profile Form -->
                <div class="card">
                    <h3>Profile Information</h3>
                    <form method="POST" action="" class="form">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" value="<?php echo htmlspecialchars($user_data['username']); ?>" disabled>
                            <small>Username cannot be changed</small>
                        </div>

                        <div class="form-group">
                            <label for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" required 
                                   value="<?php echo htmlspecialchars($user_data['full_name']); ?>">
                        </div>

                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required 
                                   value="<?php echo htmlspecialchars($user_data['email']); ?>">
                        </div>

                        <div class="form-group">
                            <label for="bio">Bio</label>
                            <textarea id="bio" name="bio" rows="4" 
                                      placeholder="Tell clients about yourself, your skills, and experience..."><?php echo htmlspecialchars($user_data['bio'] ?? ''); ?></textarea>
                            <small>This will be visible to potential clients</small>
                        </div>

                        <button type="submit" class="btn btn-primary">Update Profile</button>
                    </form>
                </div>

                <!-- Profile Preview -->
                <div class="card">
                    <h3>Profile Preview</h3>
                    <div class="profile-preview">
                        <div class="profile-avatar">
                            <?php echo strtoupper(substr($user_data['full_name'], 0, 1)); ?>
                        </div>
                        <div class="profile-info">
                            <h4><?php echo htmlspecialchars($user_data['full_name']); ?></h4>
                            <p class="profile-username">@<?php echo htmlspecialchars($user_data['username']); ?></p>
                            <?php if (!empty($user_data['bio'])): ?>
                                <div class="profile-bio">
                                    <p><?php echo nl2br(htmlspecialchars($user_data['bio'])); ?></p>
                                </div>
                            <?php else: ?>
                                <p class="text-muted">No bio added yet</p>
                            <?php endif; ?>
                        </div>
                        
                        <div class="profile-actions">
                            <a href="index.php?user=<?php echo $user_data['id']; ?>" 
                               class="btn btn-outline" target="_blank">View Public Profile</a>
                        </div>
                    </div>
                </div>

                <!-- Account Information -->
                <div class="card">
                    <h3>Account Information</h3>
                    <div class="account-info">
                        <p><strong>Member since:</strong> <?php echo format_date($user_data['created_at'], 'F j, Y'); ?></p>
                        <p><strong>Last updated:</strong> <?php echo isset($user_data['updated_at']) ? format_date($user_data['updated_at'], 'F j, Y') : 'Not set'; ?></p>
                        <p><strong>Account status:</strong> <span class="status-badge status-active">Active</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="<?php echo get_asset_path('assets/js/main.js'); ?>"></script>
</body>
</html>

