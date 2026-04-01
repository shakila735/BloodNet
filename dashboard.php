<?php
/**
 * Dashboard Router
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Require login
Auth::requireLogin();

// Get current user
$currentUser = Auth::getCurrentUser();

if (!$currentUser) {
    // Session expired or invalid, redirect to login
    redirect('login.php', 'Your session has expired. Please login again.', 'warning');
}

// Redirect to appropriate dashboard based on role
$dashboardUrl = getDashboardUrl($currentUser['role']);
redirect($dashboardUrl);
?>
