<?php
/**
 * Main Configuration File
 * Freelancer Availability CMS
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Application settings
define('APP_NAME', 'Freelancer Availability CMS');
define('APP_VERSION', '1.0.0');

// Detect base URL automatically
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
// Remove port number from host to ensure clean URLs (e.g., localhost:8080 -> localhost)
$host = preg_replace('/:\d+$/', '', $host);
$script_name = $_SERVER['SCRIPT_NAME'] ?? '';
$base_path = dirname($script_name);
$base_path = $base_path === '/' ? '' : $base_path;

define('APP_URL', $protocol . '://' . $host . $base_path);
define('BASE_PATH', $base_path);

// Security settings
define('HASH_ALGO', PASSWORD_DEFAULT);
define('SESSION_LIFETIME', 3600); // 1 hour in seconds
define('CSRF_TOKEN_NAME', 'csrf_token');

// Timezone setting
date_default_timezone_set('UTC');

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database configuration
require_once __DIR__ . '/database.php';

/**
 * Utility functions
 */

/**
 * Sanitize input data
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Generate CSRF token
 */
function generate_csrf_token() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Verify CSRF token
 */
function verify_csrf_token($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user ID
 */
function get_current_user_id() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}

/**
 * Redirect to a specific page
 */
function redirect($url) {
    // If URL doesn't start with http, make it relative to base path
    if (!preg_match('/^https?:\/\//', $url)) {
        $url = BASE_PATH . '/' . ltrim($url, '/');
    }
    header("Location: " . $url);
    exit();
}

/**
 * Display flash messages
 */
function set_flash_message($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

function get_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

/**
 * Get correct asset path
 * This function determines the correct path to assets based on the current URL
 */
function get_asset_path($asset_path) {
    // Remove any leading slashes from asset path
    $asset_path = ltrim($asset_path, '/');
    
    // If we're in the public directory, go up one level
    if (strpos($_SERVER['REQUEST_URI'], '/public/') !== false) {
        return '../' . $asset_path;
    }
    
    // If accessing from root, use direct path
    return $asset_path;
}

/**
 * Get URL for a specific page
 */
function get_url($path = '') {
    $path = ltrim($path, '/');
    return BASE_PATH . '/' . $path;
}

/**
 * Format date for display
 */
function format_date($date, $format = 'Y-m-d') {
    if (empty($date) || $date === null) {
        return 'Not set';
    }
    return date($format, strtotime($date));
}

/**
 * Format time for display
 */
function format_time($time, $format = 'H:i') {
    return date($format, strtotime($time));
}
?>

