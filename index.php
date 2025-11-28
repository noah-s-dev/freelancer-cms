<?php
/**
 * Main Entry Point
 * Freelancer Availability CMS
 */

// Check if mod_rewrite is available and working
if (function_exists('apache_get_modules') && in_array('mod_rewrite', apache_get_modules())) {
    // If mod_rewrite is working, redirect to public
    header("Location: public/index.php");
    exit();
} else {
    // Fallback: include the public index directly
    include_once 'public/index.php';
}
?>
