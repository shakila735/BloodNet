-- BloodNet Notification System Database Schema
-- Role-Based Blood Donor Finder System

USE bloodnet;

-- Notifications table
CREATE TABLE IF NOT EXISTS notifications (
    notification_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    notification_type ENUM('blood_request', 'request_update', 'system', 'admin') DEFAULT 'blood_request',
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    related_id INT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    read_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_notification_type (notification_type),
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at),
    INDEX idx_related_id (related_id)
);

-- Email notifications table for queueing emails
CREATE TABLE IF NOT EXISTS email_notifications (
    email_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    notification_id INT NULL,
    email_type ENUM('blood_request', 'request_update', 'system', 'admin') DEFAULT 'blood_request',
    recipient_email VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message_text TEXT NULL,
    message_html TEXT NULL,
    send_status ENUM('pending', 'sent', 'failed') DEFAULT 'pending',
    attempts INT DEFAULT 0,
    max_attempts INT DEFAULT 3,
    last_attempt_at TIMESTAMP NULL,
    sent_at TIMESTAMP NULL,
    error_message TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (notification_id) REFERENCES notifications(notification_id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_notification_id (notification_id),
    INDEX idx_send_status (send_status),
    INDEX idx_created_at (created_at)
);

-- Add getAffectedRows method to Database class if it doesn't exist
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS check_notification_tables()
BEGIN
    -- Check if notifications table exists
    SELECT COUNT(*) as table_exists 
    FROM information_schema.tables 
    WHERE table_schema = 'bloodnet' 
    AND table_name = 'notifications';
END //
DELIMITER ;
