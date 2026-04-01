<?php
/**
 * Email Configuration
 * BloodNet - Email Notification System
 */

// Email settings for local XAMPP development
return [
    // SMTP Configuration (comment out for PHP mail fallback)
    'smtp' => [
        'enabled' => false, // Set to true when SMTP is configured
        'host' => 'localhost',
        'port' => 587,
        'username' => '',
        'password' => '',
        'encryption' => 'tls', // or 'ssl'
        'from_email' => 'noreply@bloodnet.com',
        'from_name' => 'BloodNet System'
    ],
    
    // PHP Mail Configuration (fallback for XAMPP)
    'php_mail' => [
        'enabled' => true,
        'from_email' => 'noreply@bloodnet.com',
        'from_name' => 'BloodNet System',
        'reply_to' => 'support@bloodnet.com'
    ],
    
    // Email templates
    'templates' => [
        'blood_request' => [
            'subject' => 'Urgent Blood Donation Request - {blood_group}',
            'message' => "Dear {donor_name},\n\n" .
                        "There is an urgent blood donation request in your area:\n\n" .
                        "Blood Group: {blood_group}\n" .
                        "Location: {location}\n" .
                        "Units Needed: {units_needed}\n" .
                        "Urgency Level: {urgency_level}\n" .
                        "Needed By: {needed_date}\n" .
                        "Contact Person: {contact_person}\n" .
                        "Contact Phone: {contact_phone}\n\n" .
                        "Your donation could save a life! Please consider donating if you are available.\n\n" .
                        "Thank you for being a life-saving donor.\n\n" .
                        "Best regards,\n" .
                        "BloodNet Team\n" .
                        "{site_url}"
        ],
        
        'request_update' => [
            'subject' => 'Blood Request Update - {request_status}',
            'message' => "Dear {user_name},\n\n" .
                        "There is an update on a blood request you are following:\n\n" .
                        "Request ID: #{request_id}\n" .
                        "Blood Group: {blood_group}\n" .
                        "Status: {request_status}\n\n" .
                        "Visit the BloodNet platform for more details.\n\n" .
                        "Best regards,\n" .
                        "BloodNet Team\n" .
                        "{site_url}"
        ],
        
        'system' => [
            'subject' => 'BloodNet System Notification',
            'message' => "Dear {user_name},\n\n" .
                        "{message}\n\n" .
                        "Best regards,\n" .
                        "BloodNet Team\n" .
                        "{site_url}"
        ]
    ],
    
    // Queue processing settings
    'queue' => [
        'max_attempts' => 3,
        'retry_delay_minutes' => 30,
        'batch_size' => 10,
        'process_interval_minutes' => 5
    ],
    
    // Development settings
    'development' => [
        'log_emails' => true, // Log all emails to file instead of sending
        'log_file' => __DIR__ . '/logs/email_log.txt',
        'admin_email' => 'admin@bloodnet.com' // Send all emails to this address in dev mode
    ]
];
