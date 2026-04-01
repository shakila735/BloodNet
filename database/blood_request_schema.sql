-- BloodNet Additional Tables for Blood Request Module
-- Role-Based Blood Donor Finder System

USE bloodnet;

-- Blood requests table
CREATE TABLE blood_requests (
    request_id INT PRIMARY KEY AUTO_INCREMENT,
    requester_id INT NOT NULL,
    blood_group VARCHAR(10) NOT NULL,
    units_needed INT NOT NULL DEFAULT 1,
    needed_date DATE NOT NULL,
    location VARCHAR(255) NOT NULL,
    contact_person VARCHAR(100) NOT NULL,
    contact_phone VARCHAR(20) NOT NULL,
    hospital_name VARCHAR(255) NULL,
    urgency_level ENUM('Low', 'Medium', 'High', 'Critical') DEFAULT 'Medium',
    request_status ENUM('Pending', 'Accepted', 'Completed', 'Cancelled') DEFAULT 'Pending',
    medical_notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (requester_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_requester_id (requester_id),
    INDEX idx_blood_group (blood_group),
    INDEX idx_location (location),
    INDEX idx_status (request_status),
    INDEX idx_needed_date (needed_date),
    INDEX idx_created_at (created_at)
);

-- Request responses table (to track donor responses to requests)
CREATE TABLE request_responses (
    response_id INT PRIMARY KEY AUTO_INCREMENT,
    request_id INT NOT NULL,
    donor_id INT NOT NULL,
    response_status ENUM('Accepted', 'Rejected', 'Pending') DEFAULT 'Pending',
    response_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES blood_requests(request_id) ON DELETE CASCADE,
    FOREIGN KEY (donor_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_request_id (request_id),
    INDEX idx_donor_id (donor_id),
    INDEX idx_response_status (response_status),
    UNIQUE KEY unique_donor_request (request_id, donor_id)
);

-- Request status history table (for audit trail)
CREATE TABLE request_status_history (
    history_id INT PRIMARY KEY AUTO_INCREMENT,
    request_id INT NOT NULL,
    old_status VARCHAR(20) NULL,
    new_status VARCHAR(20) NOT NULL,
    changed_by INT NULL,
    change_notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES blood_requests(request_id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_request_id (request_id),
    INDEX idx_changed_by (changed_by),
    INDEX idx_created_at (created_at)
);

-- Add indexes for better performance
ALTER TABLE blood_requests ADD INDEX idx_urgency_status (urgency_level, request_status);
ALTER TABLE blood_requests ADD INDEX idx_location_blood (location, blood_group);
