<?php
/**
 * Logout Page
 * Freelancer Availability CMS
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/User.php';

// Logout user if logged in
if (is_logged_in()) {
    $user = new User();
    $user->logout();
}

// Redirect to home page
redirect('index.php');
?>

