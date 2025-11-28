<?php
/**
 * Public Availability View
 * Freelancer Availability CMS
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/User.php';
require_once __DIR__ . '/../includes/Availability.php';

$availability = new Availability();
$user = new User();

// Get selected user or show all users
$selected_user_id = isset($_GET['user']) ? (int)$_GET['user'] : null;
$selected_user_data = null;

// Get date range for filtering
$start_date = isset($_GET['start_date']) ? sanitize_input($_GET['start_date']) : date('Y-m-d');
$end_date = isset($_GET['end_date']) ? sanitize_input($_GET['end_date']) : date('Y-m-d', strtotime('+30 days'));

if ($selected_user_id) {
    // Show specific user's availability
    $selected_user_data = $user->getUserById($selected_user_id);
    if ($selected_user_data) {
        $user_availability = $availability->getPublicAvailability($selected_user_id, $start_date, $end_date);
    } else {
        $selected_user_id = null;
    }
}

if (!$selected_user_id) {
    // Show all users with availability
    $all_users = $availability->getAllUsersWithAvailability($start_date, $end_date);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $selected_user_data ? htmlspecialchars($selected_user_data['full_name']) . ' - ' : ''; ?>Freelancer Availability - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo get_asset_path('assets/css/style.css'); ?>">
    <meta name="description" content="View freelancer availability and schedule consultations">
</head>
<body class="public-view">
    <nav class="navbar public-navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <a href="index.php"><?php echo APP_NAME; ?></a>
            </div>
            <div class="nav-menu">
                <a href="index.php" class="nav-link">Browse Freelancers</a>
                <a href="login.php" class="nav-link">Freelancer Login</a>
                <a href="register.php" class="nav-link">Join as Freelancer</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if ($selected_user_data): ?>
            <!-- Individual Freelancer View -->
            <div class="freelancer-profile">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <?php echo strtoupper(substr($selected_user_data['full_name'], 0, 1)); ?>
                    </div>
                    <div class="profile-info">
                        <h1><?php echo htmlspecialchars($selected_user_data['full_name']); ?></h1>
                        <p class="profile-username">@<?php echo htmlspecialchars($selected_user_data['username']); ?></p>
                        <?php if (!empty($selected_user_data['bio'])): ?>
                            <p class="profile-bio"><?php echo nl2br(htmlspecialchars($selected_user_data['bio'])); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="availability-filters">
                    <h2>Availability Schedule</h2>
                    <form method="GET" class="filter-form">
                        <input type="hidden" name="user" value="<?php echo $selected_user_id; ?>">
                        <div class="filter-group">
                            <label for="start_date">From:</label>
                            <input type="date" id="start_date" name="start_date" 
                                   value="<?php echo $start_date; ?>" 
                                   min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="filter-group">
                            <label for="end_date">To:</label>
                            <input type="date" id="end_date" name="end_date" 
                                   value="<?php echo $end_date; ?>" 
                                   min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="index.php" class="btn btn-secondary">Back to All Freelancers</a>
                    </form>
                </div>

                <?php if (empty($user_availability)): ?>
                    <div class="empty-state">
                        <h3>No availability found</h3>
                        <p>This freelancer has no availability slots for the selected date range.</p>
                        <p>Try adjusting the date range or check back later.</p>
                    </div>
                <?php else: ?>
                    <div class="availability-calendar">
                        <?php
                        $grouped_availability = [];
                        foreach ($user_availability as $slot) {
                            $date = $slot['date'];
                            if (!isset($grouped_availability[$date])) {
                                $grouped_availability[$date] = [];
                            }
                            $grouped_availability[$date][] = $slot;
                        }
                        ?>

                        <?php foreach ($grouped_availability as $date => $slots): ?>
                            <div class="day-availability">
                                <h3 class="day-header"><?php echo format_date($date, 'l, F j, Y'); ?></h3>
                                <div class="time-slots">
                                    <?php foreach ($slots as $slot): ?>
                                        <div class="time-slot status-<?php echo $slot['status']; ?>">
                                            <div class="slot-time">
                                                <?php echo format_time($slot['start_time']) . ' - ' . format_time($slot['end_time']); ?>
                                            </div>
                                            <div class="slot-status">
                                                <span class="status-badge status-<?php echo $slot['status']; ?>">
                                                    <?php echo ucfirst($slot['status']); ?>
                                                </span>
                                            </div>
                                            <?php if (!empty($slot['notes'])): ?>
                                                <div class="slot-notes">
                                                    <?php echo htmlspecialchars($slot['notes']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <!-- All Freelancers View -->
            <div class="public-header">
                <h1>Freelancer Availability</h1>
                <p>Browse available freelancers and their schedules</p>
            </div>

            <div class="availability-filters">
                <form method="GET" class="filter-form">
                    <div class="filter-group">
                        <label for="start_date">From:</label>
                        <input type="date" id="start_date" name="start_date" 
                               value="<?php echo $start_date; ?>" 
                               min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="filter-group">
                        <label for="end_date">To:</label>
                        <input type="date" id="end_date" name="end_date" 
                               value="<?php echo $end_date; ?>" 
                               min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">Filter</button>
                </form>
            </div>

            <?php if (empty($all_users)): ?>
                <div class="empty-state">
                    <h3>No freelancers available</h3>
                    <p>No freelancers have availability for the selected date range.</p>
                    <p>Try adjusting the date range or check back later.</p>
                </div>
            <?php else: ?>
                <div class="freelancers-grid">
                    <?php foreach ($all_users as $freelancer): ?>
                        <div class="freelancer-card">
                            <div class="card-header">
                                <div class="freelancer-avatar">
                                    <?php echo strtoupper(substr($freelancer['full_name'], 0, 1)); ?>
                                </div>
                                <div class="freelancer-info">
                                    <h3><?php echo htmlspecialchars($freelancer['full_name']); ?></h3>
                                    <p class="freelancer-username">@<?php echo htmlspecialchars($freelancer['username']); ?></p>
                                </div>
                            </div>
                            
                            <?php if (!empty($freelancer['bio'])): ?>
                                <div class="freelancer-bio">
                                    <p><?php echo htmlspecialchars(substr($freelancer['bio'], 0, 150)); ?><?php echo strlen($freelancer['bio']) > 150 ? '...' : ''; ?></p>
                                </div>
                            <?php endif; ?>
                            
                            <div class="card-actions">
                                <a href="index.php?user=<?php echo $freelancer['id']; ?>&start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" 
                                   class="btn btn-primary">View Availability</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4><?php echo APP_NAME; ?></h4>
                    <p>Connect with freelancers and schedule consultations easily.</p>
                </div>
                <div class="footer-section">
                    <h4>For Freelancers</h4>
                    <ul>
                        <li><a href="register.php">Join as Freelancer</a></li>
                        <li><a href="login.php">Freelancer Login</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>For Clients</h4>
                    <ul>
                        <li><a href="index.php">Browse Freelancers</a></li>
                        <li><a href="#contact">Contact Support</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="text-center my-2">
                    <div>
                        <span>© <?php echo date('Y'); ?> .  </span>
                        <span class="text- ">Developed by </span>
                        <a href="https://rivertheme.com" class="fw-bold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="<?php echo get_asset_path('assets/js/main.js'); ?>"></script>
</body>
</html>

