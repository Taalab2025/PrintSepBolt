<?php
/**
 * Logout functionality
 * Destroys session and redirects to homepage
 */

require_once '../config/config.php';

// Destroy session
session_destroy();

// Redirect to homepage
redirect('public/index.php');
?>

