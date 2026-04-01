# BloodNet Notification System Documentation

## Overview

The BloodNet notification system provides comprehensive in-app and email notifications for blood donation requests and system updates. This system ensures that matching donors are promptly notified when their blood type and location match a posted request.

## Features

### FR-06 In-App Notification ✅
- Real-time notification display in donor dashboard
- Unread notification count badges
- Dedicated notifications page with filtering
- Mark-as-read functionality
- Notification history with timestamps
- Actionable notifications with direct links

### FR-07 Email Notification ✅
- Automatic email queue for matching donors
- Fallback to PHP mail when SMTP unavailable
- Email status tracking and retry mechanism
- Template-based email system
- Development logging for XAMPP testing

## Database Schema

### Notifications Table
```sql
CREATE TABLE notifications (
    notification_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    notification_type ENUM('blood_request', 'request_update', 'system', 'reminder') NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    related_id INT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    read_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);
```

### Email Notifications Table
```sql
CREATE TABLE email_notifications (
    email_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    notification_id INT NULL,
    email_type VARCHAR(50) NOT NULL,
    recipient_email VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message_text TEXT NOT NULL,
    message_html TEXT NULL,
    send_status ENUM('pending', 'sent', 'failed', 'cancelled') DEFAULT 'pending',
    attempts INT DEFAULT 0,
    max_attempts INT DEFAULT 3,
    last_attempt_at TIMESTAMP NULL,
    sent_at TIMESTAMP NULL,
    error_message TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (notification_id) REFERENCES notifications(notification_id) ON DELETE SET NULL
);
```

## File Structure

```
BloodNet/
├── includes/
│   ├── notifications.php          # Core notification system
│   └── email_config.php           # Email configuration
├── donor/
│   ├── dashboard.php              # Updated with notifications
│   └── notifications.php         # Dedicated notifications page
├── blood_request_view.php         # Request details page
├── actions/
│   └── respond_request.php        # Response handler
├── process_email_queue.php         # CLI email processor
└── database/
    ├── bloodnet.sql              # Updated schema
    └── seed_data.sql             # Sample data
```

## Notification Types

### 1. Blood Request Notifications
- **Trigger**: When a requester/hospital posts a blood request
- **Recipients**: Matching donors (blood group + location)
- **Content**: Request details, urgency level, contact info

### 2. Request Update Notifications
- **Trigger**: When a donor responds or status changes
- **Recipients**: Requester/Hospital
- **Content**: Response information, status updates

### 3. System Notifications
- **Trigger**: System events, maintenance, etc.
- **Recipients**: Relevant users
- **Content**: System messages

### 4. Reminder Notifications
- **Trigger**: Scheduled reminders
- **Recipients**: Donors
- **Content**: Donation eligibility reminders

## Matching Algorithm

The system finds matching donors based on:
1. **Blood Group**: Exact match
2. **Location**: Location contains request location OR exact match
3. **Availability**: Donor must be 'Available'
4. **Verification**: Donor must be 'Verified'
5. **Status**: User must be active

```php
WHERE u.role_id = (SELECT role_id FROM roles WHERE role_name = 'Donor')
AND u.is_active = 1 
AND u.verification_status = 'Verified'
AND u.availability_status = 'Available'
AND u.blood_group = ?
AND (u.location LIKE ? OR u.location = ?)
```

## Email System

### Configuration
Located in `includes/email_config.php`:
- SMTP settings (disabled by default for XAMPP)
- PHP mail fallback (enabled)
- Email templates
- Queue processing settings

### Email Queue Processing
Run via command line:
```bash
php process_email_queue.php
```

### Cron Job Setup
For production, set up cron job:
```bash
*/5 * * * * /usr/bin/php /path/to/BloodNet/process_email_queue.php
```

## Testing in XAMPP

### 1. Database Setup
```sql
-- Import updated schema
SOURCE database/bloodnet.sql;

-- Import sample data
SOURCE database/seed_data.sql;
```

### 2. Test User Accounts
- **Admin**: admin@bloodnet.com / admin123
- **Donor**: rahman@email.com / password123 (A+, Dhaka)
- **Requester**: mohammad@email.com / password123 (A+, Khulna)

### 3. Testing Workflow

#### Step 1: Post Blood Request
1. Login as requester (mohammad@email.com)
2. Navigate to blood request creation
3. Fill form with blood group A+, location Dhaka
4. Submit request

#### Step 2: Check Notifications
1. Login as donor (rahman@email.com)
2. Check dashboard for notification badge
3. View notifications dropdown
4. Navigate to notifications page

#### Step 3: Test Email Queue
1. Check email_notifications table for pending emails
2. Run: `php process_email_queue.php`
3. Check email status in database

#### Step 4: Test Response
1. Click notification link to view request
2. Accept donation as donor
3. Check requester notifications

## API Functions

### Core Functions
```php
// Create notification
createNotification($userId, $type, $title, $message, $relatedId);

// Get user notifications
getUserNotifications($userId, $limit, $unreadOnly);

// Get unread count
getUnreadNotificationCount($userId);

// Notify matching donors
notifyMatchingDonors($requestId, $bloodGroup, $location, $urgencyLevel, $unitsNeeded);

// Mark as read
markNotificationAsRead($notificationId, $userId);
```

### Email Functions
```php
// Queue email notification
queueEmailNotification($userId, $notificationId, $email, $subject, $message);

// Send pending emails
sendPendingEmails();
```

## Security Features

1. **CSRF Protection**: All forms use CSRF tokens
2. **Input Validation**: Sanitized input throughout
3. **SQL Injection Prevention**: Parameterized queries
4. **Access Control**: Role-based notification access
5. **XSS Prevention**: Output escaping

## Performance Considerations

1. **Database Indexes**: Optimized queries with proper indexes
2. **Pagination**: Large notification lists are paginated
3. **Batch Processing**: Email queue processes in batches
4. **Caching**: Static notification system instance

## Troubleshooting

### Emails Not Sending
1. Check email_notifications table for errors
2. Verify PHP mail configuration in XAMPP
3. Run email queue processor manually
4. Check error logs

### Notifications Not Showing
1. Verify user role and permissions
2. Check database connection
3. Verify notification creation in logs
4. Clear browser cache

### Performance Issues
1. Check database indexes
2. Monitor email queue size
3. Optimize notification queries
4. Consider cleanup of old notifications

## Future Enhancements

1. **Push Notifications**: Mobile app integration
2. **SMS Notifications**: Text message alerts
3. **Advanced Filtering**: More notification filters
4. **Notification Preferences**: User notification settings
5. **Real-time Updates**: WebSocket integration
6. **Email Templates**: HTML email templates
7. **Analytics**: Notification engagement tracking

## Support

For issues or questions about the notification system:
1. Check error logs in the application
2. Review email_notifications table for failed emails
3. Verify database schema is up to date
4. Test with sample data provided

This notification system provides a robust foundation for blood donation matching and communication in the BloodNet platform.
