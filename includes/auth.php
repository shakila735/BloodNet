<?php
/**
 * Authentication Functions
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once 'db.php';
require_once 'validation.php';

class Auth {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    /**
     * Register a new user
     */
    public function register($userData) {
        // Validate input data
        $errors = Validator::validateRegistration($userData);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }
        
        // Check for duplicate phone
        if ($this->db->phoneExists($userData['phone'])) {
            return ['success' => false, 'errors' => ['phone' => 'Phone number already registered']];
        }
        
        // Check for duplicate email if provided
        if (!empty($userData['email']) && $this->db->emailExists($userData['email'])) {
            return ['success' => false, 'errors' => ['email' => 'Email already registered']];
        }
        
        try {
            // Get role ID
            $roleQuery = "SELECT role_id FROM roles WHERE role_name = ?";
            $roleResult = $this->db->fetch($roleQuery, [$userData['role']]);
            
            if (!$roleResult) {
                return ['success' => false, 'errors' => ['role' => 'Invalid role selected']];
            }
            
            $roleId = $roleResult['role_id'];
            
            // Hash password
            $passwordHash = password_hash($userData['password'], PASSWORD_DEFAULT);
            
            // Sanitize data
            $name = Validator::sanitize($userData['name']);
            $phone = Validator::sanitize($userData['phone']);
            $email = !empty($userData['email']) ? Validator::sanitize($userData['email']) : null;
            $bloodGroup = Validator::sanitize($userData['blood_group']);
            $location = Validator::sanitize($userData['location']);
            
            // Insert user
            $insertQuery = "INSERT INTO users (role_id, name, phone, email, password_hash, blood_group, location) 
                           VALUES (?, ?, ?, ?, ?, ?, ?)";
            
            $this->db->query($insertQuery, [
                $roleId, $name, $phone, $email, $passwordHash, $bloodGroup, $location
            ]);
            
            $userId = $this->db->getLastInsertId();
            
            // Create additional profile based on role
            if ($userData['role'] === 'Donor') {
                $this->createDonorProfile($userId);
            } elseif ($userData['role'] === 'Hospital') {
                $this->createHospitalProfile($userId, $name);
            }
            
            return ['success' => true, 'user_id' => $userId];
            
        } catch (Exception $e) {
            error_log("Registration error: " . $e->getMessage());
            return ['success' => false, 'errors' => ['general' => 'Registration failed. Please try again.']];
        }
    }
    
    /**
     * Login user
     */
    public function login($loginIdentifier, $password) {
        // Validate input
        $errors = Validator::validateLogin([
            'login_identifier' => $loginIdentifier,
            'password' => $password
        ]);
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }
        
        try {
            // Find user by phone or email
            $query = "SELECT u.*, r.role_name 
                     FROM users u 
                     JOIN roles r ON u.role_id = r.role_id 
                     WHERE (u.phone = ? OR u.email = ?) AND u.is_active = 1";
            
            $user = $this->db->fetch($query, [$loginIdentifier, $loginIdentifier]);
            
            if (!$user) {
                return ['success' => false, 'errors' => ['general' => 'Invalid credentials']];
            }
            
            // Verify password
            if (!password_verify($password, $user['password_hash'])) {
                return ['success' => false, 'errors' => ['general' => 'Invalid credentials']];
            }
            
            // Set session
            $this->createUserSession($user);
            
            // Log successful login
            $this->logUserActivity($user['user_id'], 'LOGIN', 'User logged in successfully');
            
            return ['success' => true, 'user' => $user];
            
        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            return ['success' => false, 'errors' => ['general' => 'Login failed. Please try again.']];
        }
    }
    
    /**
     * Check if user is logged in
     */
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    /**
     * Get current logged in user
     */
    public static function getCurrentUser() {
        if (!self::isLoggedIn()) {
            return null;
        }
        
        return [
            'user_id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'role' => $_SESSION['user_role'],
            'role_id' => $_SESSION['role_id'],
            'phone' => $_SESSION['user_phone'],
            'email' => $_SESSION['user_email'] ?? null,
            'blood_group' => $_SESSION['blood_group'] ?? null,
            'location' => $_SESSION['location'] ?? null
        ];
    }
    
    /**
     * Check if current user has specific role
     */
    public static function hasRole($requiredRole) {
        $currentUser = self::getCurrentUser();
        return $currentUser && $currentUser['role'] === $requiredRole;
    }
    
    /**
     * Check if current user is admin
     */
    public static function isAdmin() {
        return self::hasRole('Admin');
    }
    
    /**
     * Check if current user is donor
     */
    public static function isDonor() {
        return self::hasRole('Donor');
    }
    
    /**
     * Check if current user is requester
     */
    public static function isRequester() {
        return self::hasRole('Requester');
    }
    
    /**
     * Check if current user is hospital
     */
    public static function isHospital() {
        return self::hasRole('Hospital');
    }
    
    /**
     * Require user to be logged in
     */
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
            header('Location: login.php');
            exit();
        }
    }
    
    /**
     * Require specific role
     */
    public static function requireRole($requiredRole) {
        self::requireLogin();
        
        if (!self::hasRole($requiredRole)) {
            header('HTTP/1.0 403 Forbidden');
            include 'includes/403.php';
            exit();
        }
    }
    
    /**
     * Logout user
     */
    public function logout() {
        if (self::isLoggedIn()) {
            $this->logUserActivity($_SESSION['user_id'], 'LOGOUT', 'User logged out');
        }
        
        // Destroy session
        session_destroy();
        
        // Clear session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        return true;
    }
    
    /**
     * Create user session
     */
    private function createUserSession($user) {
        session_regenerate_id(true);
        
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role_name'];
        $_SESSION['role_id'] = $user['role_id'];
        $_SESSION['user_phone'] = $user['phone'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['blood_group'] = $user['blood_group'];
        $_SESSION['location'] = $user['location'];
        $_SESSION['login_time'] = time();
        
        // Store session in database
        $sessionId = session_id();
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;
        
        $sessionQuery = "INSERT INTO user_sessions (session_id, user_id, ip_address, user_agent) 
                        VALUES (?, ?, ?, ?)";
        
        $this->db->query($sessionQuery, [$sessionId, $user['user_id'], $ipAddress, $userAgent]);
    }
    
    /**
     * Create donor profile
     */
    private function createDonorProfile($userId) {
        $query = "INSERT INTO donor_profiles (user_id) VALUES (?)";
        $this->db->query($query, [$userId]);
    }
    
    /**
     * Create hospital profile
     */
    private function createHospitalProfile($userId, $hospitalName) {
        $query = "INSERT INTO hospital_profiles (user_id, hospital_name, address) 
                 VALUES (?, ?, ?)";
        $this->db->query($query, [$userId, $hospitalName, 'Address to be updated']);
    }
    
    /**
     * Log user activity
     */
    private function logUserActivity($userId, $action, $description) {
        try {
            $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
            $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;
            
            $query = "INSERT INTO admin_audit_logs (admin_id, action, description, ip_address, user_agent) 
                     VALUES (?, ?, ?, ?, ?)";
            
            $this->db->query($query, [$userId, $action, $description, $ipAddress, $userAgent]);
        } catch (Exception $e) {
            error_log("Failed to log user activity: " . $e->getMessage());
        }
    }
    
    /**
     * Update user profile
     */
    public function updateProfile($userId, $userData) {
        $errors = Validator::validateProfileUpdate($userData);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }
        
        try {
            // Check for duplicate email (if changing email)
            if (!empty($userData['email'])) {
                $emailCheckQuery = "SELECT user_id FROM users WHERE email = ? AND user_id != ?";
                $existingUser = $this->db->fetch($emailCheckQuery, [$userData['email'], $userId]);
                
                if ($existingUser) {
                    return ['success' => false, 'errors' => ['email' => 'Email already registered']];
                }
            }
            
            // Build update query
            $updateFields = [];
            $updateValues = [];
            
            if (isset($userData['name'])) {
                $updateFields[] = "name = ?";
                $updateValues[] = Validator::sanitize($userData['name']);
            }
            
            if (isset($userData['email'])) {
                $updateFields[] = "email = ?";
                $updateValues[] = !empty($userData['email']) ? Validator::sanitize($userData['email']) : null;
            }
            
            if (isset($userData['blood_group'])) {
                $updateFields[] = "blood_group = ?";
                $updateValues[] = Validator::sanitize($userData['blood_group']);
            }
            
            if (isset($userData['location'])) {
                $updateFields[] = "location = ?";
                $updateValues[] = Validator::sanitize($userData['location']);
            }
            
            if (isset($userData['availability_status'])) {
                $updateFields[] = "availability_status = ?";
                $updateValues[] = Validator::sanitize($userData['availability_status']);
            }
            
            if (!empty($updateFields)) {
                $updateFields[] = "updated_at = CURRENT_TIMESTAMP";
                $updateValues[] = $userId;
                
                $query = "UPDATE users SET " . implode(', ', $updateFields) . " WHERE user_id = ?";
                $this->db->query($query, $updateValues);
                
                // Update session data
                if (isset($userData['name'])) $_SESSION['user_name'] = $userData['name'];
                if (isset($userData['email'])) $_SESSION['user_email'] = $userData['email'];
                if (isset($userData['blood_group'])) $_SESSION['blood_group'] = $userData['blood_group'];
                if (isset($userData['location'])) $_SESSION['location'] = $userData['location'];
            }
            
            return ['success' => true];
            
        } catch (Exception $e) {
            error_log("Profile update error: " . $e->getMessage());
            return ['success' => false, 'errors' => ['general' => 'Profile update failed. Please try again.']];
        }
    }
}

// Initialize session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Create auth instance
$auth = new Auth($database);
