<?php
/**
 * Login Page
 * Freelancer Availability CMS
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/User.php';

// Redirect if already logged in
if (is_logged_in()) {
    redirect('dashboard.php');
}

$error_message = '';
$success_message = '';

// Handle login
if ($_POST) {
    $user_input = sanitize_input($_POST['username']);
    $pass_input = $_POST['password'];
    
    if (!empty($user_input) && !empty($pass_input)) {
        $user = new User();
        $result = $user->login($user_input, $pass_input);
        
        if ($result['success']) {
            $success_message = "Login successful! Redirecting...";
            echo "<script>setTimeout(function(){ window.location.href='dashboard.php'; }, 1000);</script>";
        } else {
            $error_message = $result['message'];
        }
    } else {
        $error_message = "Please fill in all fields";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo get_asset_path('assets/css/style.css'); ?>">
</head>
<body>
    <div class="container">
        <div class="auth-form">
            <div class="form-header">
                <a href="index.php" class="btn btn-outline btn-small">← Back to Home</a>
                <h1>Login</h1>
                <p>Access your freelancer dashboard</p>
            </div>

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

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username or Email</label>
                    <input type="text" id="username" name="username" required 
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary">Login</button>
            </form>

            <div class="auth-links">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
                <p><a href="index.php">View Public Availability</a></p>
                <p><a href="index.php" class="btn btn-secondary">← Back to Home</a></p>
            </div>
        </div>
    </div>

    <script src="<?php echo get_asset_path('assets/js/main.js'); ?>"></script>
</body>
</html>

