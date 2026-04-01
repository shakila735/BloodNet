<?php
/**
 * Logout Handler
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Logout the user
if (Auth::isLoggedIn()) {
    $auth->logout();
}

// Redirect to login page with success message
redirect('login.php', 'You have been logged out successfully.', 'success');
?>
