-- BloodNet Seed Data
-- Initial data for the BloodNet system

USE bloodnet;

-- Insert default admin user
-- Password: admin123 (hashed with password_hash)
INSERT INTO users (role_id, name, phone, email, password_hash, blood_group, location, availability_status, verification_status, is_active) VALUES
(1, 'System Administrator', '01700000000', 'admin@bloodnet.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'O+', 'Dhaka, Bangladesh', 'Available', 'Verified', TRUE);

-- Insert sample donors
INSERT INTO users (role_id, name, phone, email, password_hash, blood_group, location, availability_status, verification_status, is_active) VALUES
(2, 'Rahman Khan', '01810000001', 'rahman@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'A+', 'Dhaka', 'Available', 'Verified', TRUE),
(2, 'Fatema Begum', '01910000002', 'fatema@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'B+', 'Chittagong', 'Available', 'Verified', TRUE),
(2, 'Karim Ahmed', '01510000003', 'karim@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'O+', 'Rajshahi', 'Unavailable', 'Verified', TRUE),
(2, 'Shanti Rani', '01310000004', 'shanti@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'AB+', 'Sylhet', 'Available', 'Pending', TRUE);

-- Insert sample requesters
INSERT INTO users (role_id, name, phone, email, password_hash, blood_group, location, availability_status, verification_status, is_active) VALUES
(3, 'Mohammad Ali', '01620000001', 'mohammad@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'A+', 'Khulna', 'Available', 'Verified', TRUE),
(3, 'Salma Akter', '01420000002', 'salma@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'O+', 'Barisal', 'Available', 'Verified', TRUE);

-- Insert sample hospitals
INSERT INTO users (role_id, name, phone, email, password_hash, blood_group, location, availability_status, verification_status, is_active) VALUES
(4, 'Dr. Abdul Karim', '01130000001', 'info@dhakamedical.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'O+', 'Dhaka', 'Available', 'Verified', TRUE),
(4, 'Dr. Farzana Rahman', '04130000002', 'info@chittagonghospital.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'A+', 'Chittagong', 'Available', 'Verified', TRUE);

-- Insert donor profiles for sample donors
INSERT INTO donor_profiles (user_id, date_of_birth, gender, weight_kg, height_cm, last_donation_date, total_donations, medical_conditions) VALUES
(2, '1990-05-15', 'Male', 70.5, 175.0, '2024-01-15', 5, NULL),
(3, '1992-08-22', 'Female', 58.0, 162.0, '2024-02-20', 3, 'No major conditions'),
(4, '1985-12-10', 'Male', 75.0, 180.0, '2023-12-10', 8, 'Hypertension (controlled)'),
(5, '1995-03-18', 'Female', 55.0, 158.0, NULL, 0, NULL);

-- Insert hospital profiles for sample hospitals
INSERT INTO hospital_profiles (user_id, hospital_name, license_number, address, contact_person, emergency_contact, website) VALUES
(8, 'Dhaka Medical College Hospital', 'HL-001', 'Shahbagh, Dhaka', 'Dr. Abdul Karim', '01130000001', 'www.dhakamedical.com'),
(9, 'Chittagong Medical Hospital', 'HL-002', 'Agrabad, Chittagong', 'Dr. Farzana Rahman', '04130000002', 'www.chittagonghospital.com');

-- Insert sample audit logs for admin activities
INSERT INTO admin_audit_logs (admin_id, action, target_user_id, description, ip_address, user_agent) VALUES
(1, 'USER_CREATED', 2, 'Created new donor user: Rahman Khan', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'),
(1, 'USER_CREATED', 3, 'Created new donor user: Fatema Begum', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'),
(1, 'USER_VERIFIED', 4, 'Verified donor user: Karim Ahmed', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'),
(1, 'HOSPITAL_CREATED', 8, 'Created new hospital: Dhaka Medical College Hospital', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');

-- Insert sample blood requests for testing notifications
INSERT INTO blood_requests (requester_id, blood_group, units_needed, needed_date, location, contact_person, contact_phone, hospital_name, urgency_level, medical_notes, request_status) VALUES
(6, 'A+', 2, '2026-04-15', 'Dhaka', 'Mohammad Ali', '01620000001', 'Dhaka Medical College', 'High', 'Emergency surgery requires A+ blood', 'Pending'),
(7, 'O+', 1, '2026-04-10', 'Chittagong', 'Salma Akter', '01420000002', 'Chittagong Medical Hospital', 'Critical', 'Patient in ICU needs urgent blood transfusion', 'Pending');

-- Insert sample notifications for testing
INSERT INTO notifications (user_id, notification_type, title, message, related_id, is_read, created_at) VALUES
(2, 'blood_request', 'Urgent Blood Donation Request - A+', 'There is an urgent blood donation request in your area: Blood Group: A+, Location: Dhaka, Units Needed: 2, Urgency Level: High. Your donation could save a life!', 1, FALSE, NOW()),
(3, 'blood_request', 'Urgent Blood Donation Request - O+', 'There is an urgent blood donation request in your area: Blood Group: O+, Location: Chittagong, Units Needed: 1, Urgency Level: Critical. Your donation could save a life!', 2, FALSE, NOW()),
(2, 'system', 'Welcome to BloodNet', 'Thank you for registering as a blood donor with BloodNet. Your profile has been verified and you are now available to receive donation requests.', NULL, TRUE, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(3, 'system', 'Donation Reminder', 'It has been 3 months since your last donation. You are eligible to donate again. Please update your availability if you wish to donate.', NULL, FALSE, DATE_SUB(NOW(), INTERVAL 2 DAY));

-- Insert sample email notifications for testing
INSERT INTO email_notifications (user_id, notification_id, email_type, recipient_email, subject, message_text, send_status, attempts, created_at) VALUES
(2, 1, 'blood_request', 'rahman@email.com', 'Urgent Blood Donation Request - A+', 'Dear Rahman Khan,\n\nThere is an urgent blood donation request in your area:\n\nBlood Group: A+\nLocation: Dhaka\nUnits Needed: 2\nUrgency Level: High\nNeeded By: 2026-04-15\nContact Person: Mohammad Ali\nContact Phone: 01620000001\n\nYour donation could save a life! Please consider donating if you are available.\n\nThank you for being a life-saving donor.\n\nBest regards,\nBloodNet Team\nhttp://localhost/bloodnet', 'pending', 0, NOW()),
(3, 2, 'blood_request', 'fatema@email.com', 'Urgent Blood Donation Request - O+', 'Dear Fatema Begum,\n\nThere is an urgent blood donation request in your area:\n\nBlood Group: O+\nLocation: Chittagong\nUnits Needed: 1\nUrgency Level: Critical\nNeeded By: 2026-04-10\nContact Person: Salma Akter\nContact Phone: 01420000002\n\nYour donation could save a life! Please consider donating if you are available.\n\nThank you for being a life-saving donor.\n\nBest regards,\nBloodNet Team\nhttp://localhost/bloodnet', 'pending', 0, NOW());

-- Note: All passwords are set to 'password123' hashed with PHP's password_hash()
-- You should change these passwords in a production environment
