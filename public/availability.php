<?php
/**
 * Availability Management
 * Freelancer Availability CMS
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/User.php';
require_once __DIR__ . '/../includes/Availability.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

$user = new User();
$availability = new Availability();
$user_data = $user->getUserById(get_current_user_id());

if (!$user_data) {
    redirect('logout.php');
}

$error_message = '';
$success_message = '';

// Handle form submissions
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_slot':
                $date = sanitize_input($_POST['date']);
                $start_time = sanitize_input($_POST['start_time']);
                $end_time = sanitize_input($_POST['end_time']);
                $status = sanitize_input($_POST['status']);
                $notes = sanitize_input($_POST['notes']);
                
                $result = $availability->addAvailability(
                    get_current_user_id(),
                    $date,
                    $start_time,
                    $end_time,
                    $status,
                    $notes
                );
                
                if ($result['success']) {
                    $success_message = "Availability slot added successfully!";
                } else {
                    $error_message = $result['message'];
                }
                break;
                
            case 'update_slot':
                $slot_id = (int)$_POST['slot_id'];
                $status = sanitize_input($_POST['status']);
                $notes = sanitize_input($_POST['notes']);
                
                $result = $availability->updateAvailability(
                    $slot_id,
                    get_current_user_id(),
                    date('Y-m-d'),
                    '09:00',
                    '10:00',
                    $status,
                    $notes
                );
                
                if ($result['success']) {
                    $success_message = "Availability slot updated successfully!";
                } else {
                    $error_message = $result['message'];
                }
                break;
                
            case 'delete_slot':
                $slot_id = (int)$_POST['slot_id'];
                
                $result = $availability->deleteAvailability(
                    $slot_id,
                    get_current_user_id()
                );
                
                if ($result['success']) {
                    $success_message = "Availability slot deleted successfully!";
                } else {
                    $error_message = $result['message'];
                }
                break;
        }
    }
}

// Get user's availability
$user_availability = $availability->getUserAvailability(get_current_user_id());

// Get flash message
$flash_message = get_flash_message();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Availability - <?php echo APP_NAME; ?></title>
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
                <a href="availability.php" class="nav-link active">My Availability</a>
                <a href="profile.php" class="nav-link">Profile</a>
                <a href="index.php" class="nav-link" target="_blank">Public View</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="availability-management">
            <div class="page-header">
                <a href="dashboard.php" class="btn btn-outline btn-small">← Back to Dashboard</a>
                <h1>Manage My Availability</h1>
                <p>Set your available time slots for clients to book</p>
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

            <!-- Add New Availability Slot -->
            <div class="card">
                <h3>Add New Availability Slot</h3>
                <form method="POST" action="" class="form">
                    <input type="hidden" name="action" value="add_slot">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="date">Date *</label>
                            <input type="date" id="date" name="date" required 
                                   min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="start_time">Start Time *</label>
                            <input type="time" id="start_time" name="start_time" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="end_time">End Time *</label>
                            <input type="time" id="end_time" name="end_time" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="status">Status *</label>
                            <select id="status" name="status" required>
                                <option value="available">Available</option>
                                <option value="busy">Busy</option>
                                <option value="tentative">Tentative</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea id="notes" name="notes" rows="2" 
                                      placeholder="Optional notes about this time slot..."></textarea>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Add Slot</button>
                </form>
            </div>

            <!-- Current Availability -->
            <div class="card">
                <h3>Current Availability</h3>
                
                <?php if (empty($user_availability)): ?>
                    <div class="empty-state">
                        <p>No availability slots set yet. Add your first slot above!</p>
                    </div>
                <?php else: ?>
                    <div class="availability-list">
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
                                <h4 class="day-header"><?php echo format_date($date, 'l, F j, Y'); ?></h4>
                                
                                <?php foreach ($slots as $slot): ?>
                                    <div class="availability-slot status-<?php echo $slot['status']; ?>">
                                        <div class="slot-info">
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
                                        
                                        <div class="slot-actions">
                                            <button type="button" class="btn btn-small btn-secondary" 
                                                    onclick="editSlot(<?php echo $slot['id']; ?>, '<?php echo $slot['status']; ?>', '<?php echo htmlspecialchars($slot['notes']); ?>')">
                                                Edit
                                            </button>
                                            
                                            <form method="POST" action="" style="display: inline;" 
                                                  onsubmit="return confirm('Are you sure you want to delete this slot?')">
                                                <input type="hidden" name="action" value="delete_slot">
                                                <input type="hidden" name="slot_id" value="<?php echo $slot['id']; ?>">
                                                <button type="submit" class="btn btn-small btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Edit Slot Modal -->
    <div id="editModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h3>Edit Availability Slot</h3>
            <form method="POST" action="" id="editForm">
                <input type="hidden" name="action" value="update_slot">
                <input type="hidden" name="slot_id" id="edit_slot_id">
                
                <div class="form-group">
                    <label for="edit_status">Status</label>
                    <select id="edit_status" name="status" required>
                        <option value="available">Available</option>
                        <option value="busy">Busy</option>
                        <option value="tentative">Tentative</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="edit_notes">Notes</label>
                    <textarea id="edit_notes" name="notes" rows="3"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Update Slot</button>
            </form>
        </div>
    </div>

    <script src="<?php echo get_asset_path('assets/js/main.js'); ?>"></script>
    <script>
        function editSlot(slotId, status, notes) {
            document.getElementById('edit_slot_id').value = slotId;
            document.getElementById('edit_status').value = status;
            document.getElementById('edit_notes').value = notes;
            document.getElementById('editModal').style.display = 'block';
        }

        // Close modal when clicking on X
        document.querySelector('.close').onclick = function() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            var modal = document.getElementById('editModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>

