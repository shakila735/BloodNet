<?php
/**
 * Test Authentication
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once 'includes/auth.php';
require_once 'includes/functions.php';

echo "Testing authentication system...\n\n";

// Check if user is logged in
if (Auth::isLoggedIn()) {
    echo "✓ User is logged in\n";
    
    $user = Auth::getCurrentUser();
    echo "✓ User ID: " . $user['user_id'] . "\n";
    echo "✓ User Name: " . $user['name'] . "\n";
    echo "✓ User Role: " . $user['role'] . "\n";
    echo "✓ User Phone: " . $user['phone'] . "\n";
    
    // Test role checking functions
    echo "\nRole checks:\n";
    echo "✓ isRequester(): " . (Auth::isRequester() ? 'YES' : 'NO') . "\n";
    echo "✓ isHospital(): " . (Auth::isHospital() ? 'YES' : 'NO') . "\n";
    echo "✓ isDonor(): " . (Auth::isDonor() ? 'YES' : 'NO') . "\n";
    echo "✓ isAdmin(): " . (Auth::isAdmin() ? 'YES' : 'NO') . "\n";
    
    // Test access logic
    echo "\nAccess logic:\n";
    $canAccess = Auth::isRequester() || Auth::isHospital();
    echo "✓ Can access blood request features: " . ($canAccess ? 'YES' : 'NO') . "\n";
    
} else {
    echo "✗ User is NOT logged in\n";
    echo "Please login first at: http://localhost/BloodNet/login.php\n";
}

echo "\nAuthentication test completed!\n";
?>
