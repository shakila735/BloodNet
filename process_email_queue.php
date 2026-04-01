<?php
/**
 * Email Queue Processor
 * BloodNet - Email Notification System
 * 
 * This script processes pending email notifications from the queue
 * Can be run via cron job or manually
 */

// Prevent direct browser access for security
if (php_sapi_name() !== 'cli') {
    die("This script can only be run from the command line.");
}

// Include required files
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/notifications.php';

// Initialize database connection
$database = new Database();
$database->connect();

// Initialize notification system
$notificationSystem = new NotificationSystem($database);

echo "BloodNet Email Queue Processor\n";
echo "==============================\n\n";

try {
    // Process pending emails
    $result = $notificationSystem->sendPendingEmails();
    
    echo "Processed {$result['total']} pending emails:\n";
    echo "- Sent successfully: {$result['sent']}\n";
    echo "- Failed: {$result['failed']}\n";
    
    if ($result['sent'] > 0) {
        echo "\nEmails sent successfully!\n";
    }
    
    if ($result['failed'] > 0) {
        echo "\nSome emails failed to send. Check the email_notifications table for details.\n";
    }
    
    // Get queue statistics
    $stats = $notificationSystem->getNotificationStats();
    
    echo "\nQueue Statistics:\n";
    echo "- Pending emails: {$stats['pending_emails']}\n";
    echo "- Total notifications: {$stats['total_notifications']}\n";
    echo "- Unread notifications: {$stats['unread_notifications']}\n";
    
} catch (Exception $e) {
    echo "Error processing email queue: " . $e->getMessage() . "\n";
    logError("Email queue processor error: " . $e->getMessage());
}

echo "\nProcess completed.\n";
