<?php
/**
 * User Dashboard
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

// Get flash message
$flash_message = get_flash_message();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo get_asset_path('assets/css/style.css'); ?>">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <a href="dashboard.php"><?php echo APP_NAME; ?></a>
            </div>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link active">Dashboard</a>
                <a href="availability.php" class="nav-link">My Availability</a>
                <a href="profile.php" class="nav-link">Profile</a>
                <a href="index.php" class="nav-link" target="_blank">Public View</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard">
            <div class="dashboard-header">
                <a href="index.php" class="btn btn-outline btn-small">← Back to Home</a>
                <h1>Welcome, <?php echo htmlspecialchars($user_data['full_name']); ?>!</h1>
                <p>Manage your availability and connect with clients</p>
            </div>

            <?php if ($flash_message): ?>
                <div class="alert alert-<?php echo $flash_message['type']; ?>">
                    <?php echo htmlspecialchars($flash_message['message']); ?>
                </div>
            <?php endif; ?>

            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <h3>Quick Actions</h3>
                    <div class="card-actions">
                        <a href="availability.php" class="btn btn-primary">Manage Availability</a>
                        <a href="profile.php" class="btn btn-secondary">Edit Profile</a>
                        <a href="index.php?user=<?php echo $user_data['id']; ?>" class="btn btn-outline" target="_blank">View Public Profile</a>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3>Profile Summary</h3>
                    <div class="profile-summary">
                        <p><strong>Username:</strong> <?php echo htmlspecialchars($user_data['username']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($user_data['email']); ?></p>
                        <p><strong>Member since:</strong> <?php echo format_date($user_data['created_at'], 'F j, Y'); ?></p>
                        <?php if (!empty($user_data['bio'])): ?>
                            <p><strong>Bio:</strong> <?php echo htmlspecialchars($user_data['bio']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3>Recent Activity</h3>
                    <div class="activity-list">
                        <p>No recent activity to display.</p>
                        <small>Your availability updates and profile changes will appear here.</small>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3>System Information</h3>
                    <div class="system-info">
                        <p><strong>Application:</strong> <?php echo APP_NAME; ?> v<?php echo APP_VERSION; ?></p>
                        <p><strong>Current Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
                        <p><strong>Session:</strong> Active</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="text-center my-2">
                <div>
                    <span>© <?php echo date('Y'); ?> .  </span>
                    <span class="text- ">Developed by </span>
                    <a href="https://rivertheme.com" class="fw-bold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="<?php echo get_asset_path('assets/js/main.js'); ?>"></script>
</body>
</html>

