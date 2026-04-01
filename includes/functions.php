<?php
/**
 * Common Functions
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once 'db.php';

/**
 * Redirect to a URL with optional message
 */
function redirect($url, $message = null, $messageType = 'success') {
    if ($message) {
        $_SESSION['message'] = $message;
        $_SESSION['message_type'] = $messageType;
    }
    header("Location: $url");
    exit();
}

/**
 * Display flash message
 */
function displayMessage() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        $messageType = $_SESSION['message_type'] ?? 'info';
        
        $alertClass = 'alert-info';
        switch ($messageType) {
            case 'success':
                $alertClass = 'alert-success';
                break;
            case 'error':
            case 'danger':
                $alertClass = 'alert-danger';
                break;
            case 'warning':
                $alertClass = 'alert-warning';
                break;
        }
        
        echo "<div class='alert $alertClass alert-dismissible fade show' role='alert'>";
        echo htmlspecialchars($message);
        echo "<button type='button' class='btn-close' data-bs-dismiss='alert'></button>";
        echo "</div>";
        
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
}

/**
 * Format date for display
 */
function formatDate($date, $format = 'M d, Y') {
    if (empty($date) || $date === '0000-00-00') {
        return 'N/A';
    }
    
    $dateObj = new DateTime($date);
    return $dateObj->format($format);
}

/**
 * Calculate age from date of birth
 */
function calculateAge($dateOfBirth) {
    if (empty($dateOfBirth) || $dateOfBirth === '0000-00-00') {
        return 'N/A';
    }
    
    $birth = new DateTime($dateOfBirth);
    $today = new DateTime();
    $age = $today->diff($birth);
    return $age->y;
}

/**
 * Get blood groups for select options
 */
function getBloodGroups() {
    return ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
}

/**
 * Get roles for select options
 */
function getRoles() {
    return ['Donor', 'Requester', 'Hospital'];
}

/**
 * Get availability statuses
 */
function getAvailabilityStatuses() {
    return ['Available', 'Unavailable'];
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Clean and sanitize input
 */
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Get user statistics
 */
function getUserStats($db) {
    $stats = [];
    
    // Total users
    $result = $db->fetch("SELECT COUNT(*) as total FROM users WHERE is_active = 1");
    $stats['total_users'] = $result['total'] ?? 0;
    
    // Users by role
    $roles = $db->fetchAll("SELECT r.role_name, COUNT(u.user_id) as count 
                           FROM roles r 
                           LEFT JOIN users u ON r.role_id = u.role_id AND u.is_active = 1 
                           GROUP BY r.role_id, r.role_name");
    
    foreach ($roles as $role) {
        $stats[strtolower($role['role_name']) . '_count'] = $role['count'];
    }
    
    // Available donors
    $result = $db->fetch("SELECT COUNT(*) as count FROM users 
                         WHERE role_id = (SELECT role_id FROM roles WHERE role_name = 'Donor') 
                         AND availability_status = 'Available' AND is_active = 1");
    $stats['available_donors'] = $result['count'] ?? 0;
    
    // Blood group distribution
    $bloodGroups = $db->fetchAll("SELECT blood_group, COUNT(*) as count 
                                 FROM users 
                                 WHERE blood_group IS NOT NULL AND is_active = 1 
                                 GROUP BY blood_group 
                                 ORDER BY count DESC");
    
    $stats['blood_groups'] = $bloodGroups;
    
    return $stats;
}

/**
 * Get recent users
 */
function getRecentUsers($db, $limit = 5) {
    return $db->fetchAll("SELECT u.user_id, u.name, u.phone, u.email, u.created_at, r.role_name 
                        FROM users u 
                        JOIN roles r ON u.role_id = r.role_id 
                        WHERE u.is_active = 1 
                        ORDER BY u.created_at DESC 
                        LIMIT ?", [$limit]);
}

/**
 * Check if user can access resource
 */
function canAccessResource($userRole, $requiredRole) {
    $roleHierarchy = [
        'Admin' => ['Admin', 'Hospital', 'Requester', 'Donor'],
        'Hospital' => ['Hospital', 'Requester', 'Donor'],
        'Requester' => ['Requester', 'Donor'],
        'Donor' => ['Donor']
    ];
    
    return in_array($requiredRole, $roleHierarchy[$userRole] ?? []);
}

/**
 * Format phone number for display
 */
function formatPhoneNumber($phone) {
    if (empty($phone)) {
        return 'N/A';
    }
    
    // Remove any non-digit characters
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    // Format based on length (Bangladeshi format)
    if (strlen($phone) === 11) {
        return preg_replace('/(\d{3})(\d{4})(\d{4})/', '$1-$2-$3', $phone);
    } elseif (strlen($phone) === 10) {
        return preg_replace('/(\d{2})(\d{4})(\d{4})/', '$1-$2-$3', $phone);
    }
    
    return $phone;
}

/**
 * Get location options for select
 */
function getLocationOptions() {
    return [
        'Dhaka', 'Chittagong', 'Khulna', 'Rajshahi', 'Sylhet',
        'Barisal', 'Rangpur', 'Mymensingh', 'Comilla', 'Narayanganj',
        'Faridpur', 'Gazipur', 'Jessore', 'Bogura', 'Pabna'
    ];
}

/**
 * Validate file upload
 */
function validateFileUpload($file, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'], $maxSize = 2097152) {
    $errors = [];
    
    // Check if file was uploaded
    if ($file['error'] !== UPLOAD_ERR_OK) {
        switch ($file['error']) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                $errors[] = "File is too large";
                break;
            case UPLOAD_ERR_PARTIAL:
                $errors[] = "File was only partially uploaded";
                break;
            case UPLOAD_ERR_NO_FILE:
                $errors[] = "No file was uploaded";
                break;
            default:
                $errors[] = "Unknown upload error";
        }
        return $errors;
    }
    
    // Check file size
    if ($file['size'] > $maxSize) {
        $errors[] = "File size exceeds maximum limit";
    }
    
    // Check file type
    $fileInfo = pathinfo($file['name']);
    $extension = strtolower($fileInfo['extension']);
    
    if (!in_array($extension, $allowedTypes)) {
        $errors[] = "File type not allowed";
    }
    
    // Check if it's actually an image
    if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
        $imageInfo = getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            $errors[] = "Uploaded file is not a valid image";
        }
    }
    
    return $errors;
}

/**
 * Generate unique filename
 */
function generateUniqueFilename($originalName) {
    $fileInfo = pathinfo($originalName);
    $extension = strtolower($fileInfo['extension']);
    return uniqid() . '_' . time() . '.' . $extension;
}

/**
 * Log error message
 */
function logError($message, $context = []) {
    $logMessage = date('Y-m-d H:i:s') . " - " . $message;
    if (!empty($context)) {
        $logMessage .= " - Context: " . json_encode($context);
    }
    error_log($logMessage);
}

/**
 * Get pagination data
 */
function getPaginationData($page, $totalItems, $itemsPerPage = 10) {
    $page = max(1, (int)$page);
    $totalPages = ceil($totalItems / $itemsPerPage);
    $offset = ($page - 1) * $itemsPerPage;
    
    return [
        'current_page' => $page,
        'total_pages' => $totalPages,
        'items_per_page' => $itemsPerPage,
        'total_items' => $totalItems,
        'offset' => $offset,
        'has_prev' => $page > 1,
        'has_next' => $page < $totalPages,
        'prev_page' => $page - 1,
        'next_page' => $page + 1
    ];
}

/**
 * Get dashboard URL based on user role
 */
function getDashboardUrl($userRole) {
    switch ($userRole) {
        case 'Admin':
            return 'admin/dashboard.php';
        case 'Donor':
            return 'donor/dashboard.php';
        case 'Requester':
            return 'requester/dashboard.php';
        case 'Hospital':
            return 'hospital/dashboard.php';
        default:
            return 'dashboard.php';
    }
}

/**
 * Get blood request statistics for requester
 */
function getBloodRequestStats($db, $requesterId) {
    $stats = [];
    
    // Total requests
    $result = $db->fetch("SELECT COUNT(*) as total FROM blood_requests WHERE requester_id = ?", [$requesterId]);
    $stats['total_requests'] = $result['total'] ?? 0;
    
    // Requests by status
    $statusQuery = "SELECT request_status, COUNT(*) as count FROM blood_requests 
                   WHERE requester_id = ? GROUP BY request_status";
    $statusResults = $db->fetchAll($statusQuery, [$requesterId]);
    
    foreach ($statusResults as $status) {
        $stats[strtolower($status['request_status']) . '_count'] = $status['count'];
    }
    
    // Pending requests
    $stats['pending_count'] = $stats['pending_count'] ?? 0;
    
    // Recent requests
    $stats['recent_requests'] = $db->fetchAll(
        "SELECT request_id, blood_group, units_needed, needed_date, request_status, created_at 
        FROM blood_requests 
        WHERE requester_id = ? 
        ORDER BY created_at DESC 
        LIMIT 5", 
        [$requesterId]
    );
    
    return $stats;
}

/**
 * Get available donors count by blood group and location
 */
function getAvailableDonorsCount($db, $bloodGroup, $location) {
    $whereConditions = [
        "u.role_id = (SELECT role_id FROM roles WHERE role_name = 'Donor')",
        "u.is_active = 1",
        "u.availability_status = 'Available'"
    ];
    
    $params = [];
    
    if (!empty($bloodGroup)) {
        $whereConditions[] = "u.blood_group = ?";
        $params[] = $bloodGroup;
    }
    
    if (!empty($location)) {
        $whereConditions[] = "u.location LIKE ?";
        $params[] = "%$location%";
    }
    
    $whereClause = implode(' AND ', $whereConditions);
    
    $result = $db->fetch("SELECT COUNT(*) as count FROM users u WHERE $whereClause", $params);
    return $result['count'] ?? 0;
}

/**
 * Get urgency levels for select options
 */
function getUrgencyLevels() {
    return ['Low', 'Medium', 'High', 'Critical'];
}

/**
 * Get request statuses for select options
 */
function getRequestStatuses() {
    return ['Pending', 'Accepted', 'Completed', 'Cancelled'];
}

/**
 * Format urgency level with badge color
 */
function formatUrgencyBadge($urgencyLevel) {
    $colors = [
        'Low' => 'success',
        'Medium' => 'warning', 
        'High' => 'danger',
        'Critical' => 'dark'
    ];
    
    $color = $colors[$urgencyLevel] ?? 'secondary';
    return "<span class='badge bg-$color'>" . htmlspecialchars($urgencyLevel) . "</span>";
}

/**
 * Format request status with badge color
 */
function formatRequestStatusBadge($status) {
    $colors = [
        'Pending' => 'warning',
        'Accepted' => 'info',
        'Completed' => 'success',
        'Cancelled' => 'danger'
    ];
    
    $color = $colors[$status] ?? 'secondary';
    return "<span class='badge bg-$color'>" . htmlspecialchars($status) . "</span>";
}

/**
 * Check if user can access blood request features
 */
function canAccessBloodRequestFeatures($userRole) {
    return in_array($userRole, ['Requester', 'Hospital']);
}

/**
 * Get blood request details with responses
 */
function getBloodRequestDetails($db, $requestId, $requesterId = null) {
    $whereClause = "br.request_id = ?";
    $params = [$requestId];
    
    if ($requesterId) {
        $whereClause .= " AND br.requester_id = ?";
        $params[] = $requesterId;
    }
    
    $query = "SELECT br.*, 
                     (SELECT COUNT(*) FROM request_responses rr WHERE rr.request_id = br.request_id) as response_count,
                     (SELECT COUNT(*) FROM request_responses rr WHERE rr.request_id = br.request_id AND rr.response_status = 'Accepted') as accepted_count
              FROM blood_requests br 
              WHERE $whereClause";
    
    return $db->fetch($query, $params);
}

/**
 * Get all users for admin with filtering and pagination
 */
function getAllUsers($db, $page = 1, $filters = [], $search = '', $limit = 10) {
    $offset = ($page - 1) * $limit;
    
    $whereConditions = [];
    $params = [];
    
    // Apply filters
    if (!empty($filters['role'])) {
        $whereConditions[] = "r.role_name = ?";
        $params[] = $filters['role'];
    }
    
    if (!empty($filters['blood_group'])) {
        $whereConditions[] = "u.blood_group = ?";
        $params[] = $filters['blood_group'];
    }
    
    if (isset($filters['is_active'])) {
        $whereConditions[] = "u.is_active = ?";
        $params[] = $filters['is_active'];
    }
    
    if (!empty($filters['verification_status'])) {
        $whereConditions[] = "u.verification_status = ?";
        $params[] = $filters['verification_status'];
    }
    
    // Apply search
    if (!empty($search)) {
        $whereConditions[] = "(u.name LIKE ? OR u.phone LIKE ? OR u.email LIKE ?)";
        $searchParam = "%$search%";
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
    }
    
    $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
    
    // Get total count
    $countQuery = "SELECT COUNT(*) as total FROM users u 
                   JOIN roles r ON u.role_id = r.role_id 
                   $whereClause";
    $countResult = $db->fetch($countQuery, $params);
    $totalUsers = $countResult['total'];
    
    // Get users with pagination
    $query = "SELECT u.user_id, u.name, u.phone, u.email, u.blood_group, u.location, 
                     u.availability_status, u.verification_status, u.is_active, u.created_at,
                     r.role_name
              FROM users u 
              JOIN roles r ON u.role_id = r.role_id 
              $whereClause
              ORDER BY u.created_at DESC 
              LIMIT ? OFFSET ?";
    
    $users = $db->fetchAll($query, array_merge($params, [$limit, $offset]));
    
    return [
        'users' => $users,
        'total' => $totalUsers,
        'page' => $page,
        'limit' => $limit,
        'total_pages' => ceil($totalUsers / $limit)
    ];
}

/**
 * Get all blood requests for admin with filtering and pagination
 */
function getAllBloodRequests($db, $page = 1, $filters = [], $limit = 10) {
    $offset = ($page - 1) * $limit;
    
    $whereConditions = [];
    $params = [];
    
    // Apply filters
    if (!empty($filters['status'])) {
        $whereConditions[] = "br.request_status = ?";
        $params[] = $filters['status'];
    }
    
    if (!empty($filters['blood_group'])) {
        $whereConditions[] = "br.blood_group = ?";
        $params[] = $filters['blood_group'];
    }
    
    if (!empty($filters['urgency_level'])) {
        $whereConditions[] = "br.urgency_level = ?";
        $params[] = $filters['urgency_level'];
    }
    
    $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
    
    // Get total count
    $countQuery = "SELECT COUNT(*) as total FROM blood_requests br $whereClause";
    $countResult = $db->fetch($countQuery, $params);
    $totalRequests = $countResult['total'];
    
    // Get requests with pagination
    $query = "SELECT br.*, 
                     u.name as requester_name, u.phone as requester_phone, u.location as requester_location,
                     r.role_name as requester_role,
                     (SELECT COUNT(*) FROM request_responses rr WHERE rr.request_id = br.request_id) as response_count
              FROM blood_requests br 
              JOIN users u ON br.requester_id = u.user_id
              JOIN roles r ON u.role_id = r.role_id
              $whereClause
              ORDER BY br.created_at DESC 
              LIMIT ? OFFSET ?";
    
    $requests = $db->fetchAll($query, array_merge($params, [$limit, $offset]));
    
    return [
        'requests' => $requests,
        'total' => $totalRequests,
        'page' => $page,
        'limit' => $limit,
        'total_pages' => ceil($totalRequests / $limit)
    ];
}

/**
 * Get admin statistics for dashboard
 */
function getAdminStats($db) {
    $stats = [];
    
    // Total users
    $result = $db->fetch("SELECT COUNT(*) as total FROM users");
    $stats['total_users'] = $result['total'] ?? 0;
    
    // Active users
    $result = $db->fetch("SELECT COUNT(*) as total FROM users WHERE is_active = 1");
    $stats['active_users'] = $result['total'] ?? 0;
    
    // Users by role
    $roles = $db->fetchAll("SELECT r.role_name, COUNT(u.user_id) as count 
                           FROM roles r 
                           LEFT JOIN users u ON r.role_id = u.role_id 
                           GROUP BY r.role_id, r.role_name");
    
    foreach ($roles as $role) {
        $stats[strtolower($role['role_name']) . '_count'] = $role['count'];
    }
    
    // Total blood requests
    $result = $db->fetch("SELECT COUNT(*) as total FROM blood_requests");
    $stats['total_requests'] = $result['total'] ?? 0;
    
    // Pending requests
    $result = $db->fetch("SELECT COUNT(*) as total FROM blood_requests WHERE request_status = 'Pending'");
    $stats['pending_requests'] = $result['total'] ?? 0;
    
    // Verified donors
    $result = $db->fetch("SELECT COUNT(*) as total FROM users u 
                         JOIN roles r ON u.role_id = r.role_id 
                         WHERE r.role_name = 'Donor' AND u.verification_status = 'Verified'");
    $stats['verified_donors'] = $result['total'] ?? 0;
    
    // Available donors
    $result = $db->fetch("SELECT COUNT(*) as total FROM users u 
                         JOIN roles r ON u.role_id = r.role_id 
                         WHERE r.role_name = 'Donor' AND u.availability_status = 'Available' AND u.is_active = 1");
    $stats['available_donors'] = $result['total'] ?? 0;
    
    return $stats;
}

/**
 * Verify donor account
 */
function verifyDonor($db, $donorId, $adminId, $verify = true) {
    try {
        $verificationStatus = $verify ? 'Verified' : 'Pending';
        
        $query = "UPDATE users u 
                 JOIN roles r ON u.role_id = r.role_id 
                 SET u.verification_status = ?, u.updated_at = CURRENT_TIMESTAMP 
                 WHERE u.user_id = ? AND r.role_name = 'Donor'";
        
        $db->query($query, [$verificationStatus, $donorId]);
        
        // Log admin action
        $action = $verify ? 'VERIFY_DONOR' : 'UNVERIFY_DONOR';
        $description = $verify ? 'Donor account verified' : 'Donor verification removed';
        
        $logQuery = "INSERT INTO admin_audit_logs (admin_id, action, target_user_id, description, ip_address, user_agent) 
                    VALUES (?, ?, ?, ?, ?, ?)";
        
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;
        
        $db->query($logQuery, [$adminId, $action, $donorId, $description, $ipAddress, $userAgent]);
        
        return ['success' => true];
        
    } catch (Exception $e) {
        error_log("Verify donor error: " . $e->getMessage());
        return ['success' => false, 'error' => 'Failed to update donor verification status'];
    }
}

/**
 * Deactivate/activate user account
 */
function toggleUserStatus($db, $userId, $adminId, $activate = true) {
    try {
        $isActive = $activate ? 1 : 0;
        
        $query = "UPDATE users SET is_active = ?, updated_at = CURRENT_TIMESTAMP WHERE user_id = ?";
        $db->query($query, [$isActive, $userId]);
        
        // Log admin action
        $action = $activate ? 'ACTIVATE_USER' : 'DEACTIVATE_USER';
        $description = $activate ? 'User account activated' : 'User account deactivated';
        
        $logQuery = "INSERT INTO admin_audit_logs (admin_id, action, target_user_id, description, ip_address, user_agent) 
                    VALUES (?, ?, ?, ?, ?, ?)";
        
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;
        
        $db->query($logQuery, [$adminId, $action, $userId, $description, $ipAddress, $userAgent]);
        
        return ['success' => true];
        
    } catch (Exception $e) {
        error_log("Toggle user status error: " . $e->getMessage());
        return ['success' => false, 'error' => 'Failed to update user status'];
    }
}

/**
 * Get admin audit logs
 */
function getAdminAuditLogs($db, $page = 1, $limit = 20, $filters = []) {
    $offset = ($page - 1) * $limit;
    
    $whereConditions = [];
    $params = [];
    
    // Apply filters
    if (!empty($filters['action'])) {
        $whereConditions[] = "aal.action = ?";
        $params[] = $filters['action'];
    }
    
    if (!empty($filters['admin_id'])) {
        $whereConditions[] = "aal.admin_id = ?";
        $params[] = $filters['admin_id'];
    }
    
    if (!empty($filters['date_from'])) {
        $whereConditions[] = "DATE(aal.created_at) >= ?";
        $params[] = $filters['date_from'];
    }
    
    if (!empty($filters['date_to'])) {
        $whereConditions[] = "DATE(aal.created_at) <= ?";
        $params[] = $filters['date_to'];
    }
    
    $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
    
    // Get total count
    $countQuery = "SELECT COUNT(*) as total FROM admin_audit_logs aal $whereClause";
    $countResult = $db->fetch($countQuery, $params);
    $totalLogs = $countResult['total'];
    
    // Get logs with pagination
    $query = "SELECT aal.*, 
                     admin.name as admin_name,
                     target.name as target_user_name
              FROM admin_audit_logs aal
              LEFT JOIN users admin ON aal.admin_id = admin.user_id
              LEFT JOIN users target ON aal.target_user_id = target.user_id
              $whereClause
              ORDER BY aal.created_at DESC 
              LIMIT ? OFFSET ?";
    
    $logs = $db->fetchAll($query, array_merge($params, [$limit, $offset]));
    
    return [
        'logs' => $logs,
        'total' => $totalLogs,
        'page' => $page,
        'limit' => $limit,
        'total_pages' => ceil($totalLogs / $limit)
    ];
}

/**
 * Get verification statuses for select options
 */
function getVerificationStatuses() {
    return ['Pending', 'Verified', 'Rejected'];
}

/**
 * Format verification status with badge color
 */
function formatVerificationBadge($status) {
    $colors = [
        'Pending' => 'warning',
        'Verified' => 'success',
        'Rejected' => 'danger'
    ];
    
    $color = $colors[$status] ?? 'secondary';
    return "<span class='badge bg-$color'>" . htmlspecialchars($status) . "</span>";
}

/**
 * Format user active status with badge color
 */
function formatActiveStatusBadge($isActive) {
    $color = $isActive ? 'success' : 'danger';
    $text = $isActive ? 'Active' : 'Inactive';
    return "<span class='badge bg-$color'>" . htmlspecialchars($text) . "</span>";
}
