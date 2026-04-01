<?php
/**
 * Notification System
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once 'db.php';
require_once 'functions.php';

class NotificationSystem {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    /**
     * Create notification for user
     */
    public function createNotification($userId, $type, $title, $message, $relatedId = null) {
        try {
            $query = "INSERT INTO notifications 
                     (user_id, notification_type, title, message, related_id) 
                     VALUES (?, ?, ?, ?, ?)";
            
            $this->db->query($query, [$userId, $type, $title, $message, $relatedId]);
            
            return $this->db->getLastInsertId();
        } catch (Exception $e) {
            logError("Failed to create notification: " . $e->getMessage(), [
                'user_id' => $userId,
                'type' => $type,
                'title' => $title
            ]);
            return false;
        }
    }
    
    /**
     * Get notifications for user
     */
    public function getUserNotifications($userId, $limit = 10, $unreadOnly = false) {
        $whereClause = "n.user_id = ?";
        $params = [$userId];
        
        if ($unreadOnly) {
            $whereClause .= " AND n.is_read = FALSE";
        }
        
        $query = "SELECT n.*, 
                        CASE 
                            WHEN n.related_id IS NOT NULL AND n.notification_type = 'blood_request' 
                            THEN CONCAT('/blood_request_view.php?id=', n.related_id)
                            ELSE '#'
                        END as action_url
                 FROM notifications n 
                 WHERE $whereClause 
                 ORDER BY n.created_at DESC 
                 LIMIT ?";
        
        $params[] = $limit;
        
        return $this->db->fetchAll($query, $params);
    }
    
    /**
     * Get unread notification count for user
     */
    public function getUnreadCount($userId) {
        $result = $this->db->fetch(
            "SELECT COUNT(*) as count FROM notifications 
             WHERE user_id = ? AND is_read = FALSE", 
            [$userId]
        );
        
        return $result['count'] ?? 0;
    }
    
    /**
     * Mark notification as read
     */
    public function markAsRead($notificationId, $userId) {
        try {
            $query = "UPDATE notifications 
                     SET is_read = TRUE, read_at = CURRENT_TIMESTAMP 
                     WHERE notification_id = ? AND user_id = ?";
            
            $this->db->query($query, [$notificationId, $userId]);
            
            return $this->db->getAffectedRows() > 0;
        } catch (Exception $e) {
            logError("Failed to mark notification as read: " . $e->getMessage(), [
                'notification_id' => $notificationId,
                'user_id' => $userId
            ]);
            return false;
        }
    }
    
    /**
     * Mark all notifications as read for user
     */
    public function markAllAsRead($userId) {
        try {
            $query = "UPDATE notifications 
                     SET is_read = TRUE, read_at = CURRENT_TIMESTAMP 
                     WHERE user_id = ? AND is_read = FALSE";
            
            $this->db->query($query, [$userId]);
            
            return $this->db->getAffectedRows();
        } catch (Exception $e) {
            logError("Failed to mark all notifications as read: " . $e->getMessage(), [
                'user_id' => $userId
            ]);
            return false;
        }
    }
    
    /**
     * Delete notification
     */
    public function deleteNotification($notificationId, $userId) {
        try {
            $query = "DELETE FROM notifications 
                     WHERE notification_id = ? AND user_id = ?";
            
            $this->db->query($query, [$notificationId, $userId]);
            
            return $this->db->getAffectedRows() > 0;
        } catch (Exception $e) {
            logError("Failed to delete notification: " . $e->getMessage(), [
                'notification_id' => $notificationId,
                'user_id' => $userId
            ]);
            return false;
        }
    }
    
    /**
     * Find matching donors for blood request
     */
    public function findMatchingDonors($bloodGroup, $location, $limit = 50) {
        $query = "SELECT u.user_id, u.name, u.email, u.phone, u.blood_group, u.location
                 FROM users u 
                 WHERE u.role_id = (SELECT role_id FROM roles WHERE role_name = 'Donor')
                 AND u.is_active = 1 
                 AND u.verification_status = 'Verified'
                 AND u.availability_status = 'Available'
                 AND u.blood_group = ?
                 AND (u.location LIKE ? OR u.location = ?)
                 ORDER BY u.location ASC, u.name ASC
                 LIMIT ?";
        
        $locationPattern = "%$location%";
        
        return $this->db->fetchAll($query, [$bloodGroup, $locationPattern, $location, $limit]);
    }
    
    /**
     * Notify matching donors about new blood request
     */
    public function notifyMatchingDonors($requestId, $bloodGroup, $location, $urgencyLevel, $unitsNeeded) {
        $matchingDonors = $this->findMatchingDonors($bloodGroup, $location);
        $notificationsCreated = 0;
        
        foreach ($matchingDonors as $donor) {
            $title = "Blood Donation Request - {$bloodGroup}";
            $message = "Urgent blood donation request for {$bloodGroup} blood group in {$location}. ";
            $message .= "Units needed: {$unitsNeeded}. Urgency: {$urgencyLevel}. ";
            $message .= "Your donation could save a life!";
            
            $notificationId = $this->createNotification(
                $donor['user_id'], 
                'blood_request', 
                $title, 
                $message, 
                $requestId
            );
            
            if ($notificationId) {
                $notificationsCreated++;
                
                // Queue email notification
                $this->queueEmailNotification($donor['user_id'], $notificationId, $donor['email'], $title, $message);
            }
        }
        
        logError("Blood request notifications created", [
            'request_id' => $requestId,
            'blood_group' => $bloodGroup,
            'location' => $location,
            'matching_donors' => count($matchingDonors),
            'notifications_created' => $notificationsCreated
        ]);
        
        return $notificationsCreated;
    }
    
    /**
     * Queue email notification
     */
    public function queueEmailNotification($userId, $notificationId, $email, $subject, $message, $messageHtml = null) {
        try {
            $query = "INSERT INTO email_notifications 
                     (user_id, notification_id, email_type, recipient_email, subject, message_text, message_html) 
                     VALUES (?, ?, 'blood_request', ?, ?, ?, ?)";
            
            $this->db->query($query, [$userId, $notificationId, $email, $subject, $message, $messageHtml]);
            
            return $this->db->getLastInsertId();
        } catch (Exception $e) {
            logError("Failed to queue email notification: " . $e->getMessage(), [
                'user_id' => $userId,
                'notification_id' => $notificationId,
                'email' => $email
            ]);
            return false;
        }
    }
    
    /**
     * Send pending email notifications
     */
    public function sendPendingEmails() {
        $pendingEmails = $this->db->fetchAll(
            "SELECT * FROM email_notifications 
             WHERE send_status = 'pending' 
             AND attempts < max_attempts 
             ORDER BY created_at ASC 
             LIMIT 10"
        );
        
        $sentCount = 0;
        $failedCount = 0;
        
        foreach ($pendingEmails as $email) {
            $result = $this->sendEmail($email);
            
            if ($result) {
                $sentCount++;
            } else {
                $failedCount++;
            }
        }
        
        return [
            'sent' => $sentCount,
            'failed' => $failedCount,
            'total' => count($pendingEmails)
        ];
    }
    
    /**
     * Send individual email
     */
    private function sendEmail($emailData) {
        try {
            // Update attempt count
            $this->db->query(
                "UPDATE email_notifications 
                 SET attempts = attempts + 1, 
                     last_attempt_at = CURRENT_TIMESTAMP 
                 WHERE email_id = ?",
                [$emailData['email_id']]
            );
            
            // Try to send email using PHP mail
            $headers = "MIME-Version: 1.0\r\n";
            $headers .= "Content-type:text/plain;charset=UTF-8\r\n";
            $headers .= "From: BloodNet <noreply@bloodnet.com>\r\n";
            
            $success = mail($emailData['recipient_email'], $emailData['subject'], $emailData['message_text'], $headers);
            
            if ($success) {
                // Mark as sent
                $this->db->query(
                    "UPDATE email_notifications 
                     SET send_status = 'sent', 
                         sent_at = CURRENT_TIMESTAMP 
                     WHERE email_id = ?",
                    [$emailData['email_id']]
                );
                
                logError("Email sent successfully", [
                    'email_id' => $emailData['email_id'],
                    'recipient' => $emailData['recipient_email']
                ]);
                
                return true;
            } else {
                // Mark as failed if max attempts reached
                if ($emailData['attempts'] + 1 >= $emailData['max_attempts']) {
                    $this->db->query(
                        "UPDATE email_notifications 
                         SET send_status = 'failed', 
                             error_message = 'Max attempts reached' 
                         WHERE email_id = ?",
                        [$emailData['email_id']]
                    );
                }
                
                logError("Email sending failed", [
                    'email_id' => $emailData['email_id'],
                    'recipient' => $emailData['recipient_email'],
                    'attempts' => $emailData['attempts'] + 1
                ]);
                
                return false;
            }
            
        } catch (Exception $e) {
            // Mark as failed
            $this->db->query(
                "UPDATE email_notifications 
                 SET send_status = 'failed', 
                     error_message = ? 
                 WHERE email_id = ?",
                [$e->getMessage(), $emailData['email_id']]
            );
            
            logError("Email sending exception: " . $e->getMessage(), [
                'email_id' => $emailData['email_id'],
                'recipient' => $emailData['recipient_email']
            ]);
            
            return false;
        }
    }
    
    /**
     * Get notification statistics
     */
    public function getNotificationStats($userId = null) {
        $stats = [];
        
        if ($userId) {
            // User-specific stats
            $result = $this->db->fetch(
                "SELECT COUNT(*) as total, 
                        SUM(CASE WHEN is_read = FALSE THEN 1 ELSE 0 END) as unread 
                 FROM notifications 
                 WHERE user_id = ?",
                [$userId]
            );
            
            $stats['total'] = $result['total'] ?? 0;
            $stats['unread'] = $result['unread'] ?? 0;
            
        } else {
            // Global stats
            $result = $this->db->fetch("SELECT COUNT(*) as total FROM notifications");
            $stats['total_notifications'] = $result['total'] ?? 0;
            
            $result = $this->db->fetch(
                "SELECT COUNT(*) as total FROM notifications WHERE is_read = FALSE"
            );
            $stats['unread_notifications'] = $result['total'] ?? 0;
            
            $result = $this->db->fetch(
                "SELECT COUNT(*) as total FROM email_notifications WHERE send_status = 'pending'"
            );
            $stats['pending_emails'] = $result['total'] ?? 0;
        }
        
        return $stats;
    }
}

/**
 * Global notification helper functions
 */

function createNotification($userId, $type, $title, $message, $relatedId = null) {
    global $database;
    static $notificationSystem = null;
    
    if ($notificationSystem === null) {
        $notificationSystem = new NotificationSystem($database);
    }
    
    return $notificationSystem->createNotification($userId, $type, $title, $message, $relatedId);
}

function getUserNotifications($userId, $limit = 10, $unreadOnly = false) {
    global $database;
    static $notificationSystem = null;
    
    if ($notificationSystem === null) {
        $notificationSystem = new NotificationSystem($database);
    }
    
    return $notificationSystem->getUserNotifications($userId, $limit, $unreadOnly);
}

function getUnreadNotificationCount($userId) {
    global $database;
    static $notificationSystem = null;
    
    if ($notificationSystem === null) {
        $notificationSystem = new NotificationSystem($database);
    }
    
    return $notificationSystem->getUnreadCount($userId);
}

function notifyMatchingDonors($requestId, $bloodGroup, $location, $urgencyLevel, $unitsNeeded) {
    global $database;
    static $notificationSystem = null;
    
    if ($notificationSystem === null) {
        $notificationSystem = new NotificationSystem($database);
    }
    
    return $notificationSystem->notifyMatchingDonors($requestId, $bloodGroup, $location, $urgencyLevel, $unitsNeeded);
}

function markNotificationAsRead($notificationId, $userId) {
    global $database;
    static $notificationSystem = null;
    
    if ($notificationSystem === null) {
        $notificationSystem = new NotificationSystem($database);
    }
    
    return $notificationSystem->markAsRead($notificationId, $userId);
}

function markAllNotificationsAsRead($userId) {
    global $database;
    static $notificationSystem = null;
    
    if ($notificationSystem === null) {
        $notificationSystem = new NotificationSystem($database);
    }
    
    return $notificationSystem->markAllAsRead($userId);
}
