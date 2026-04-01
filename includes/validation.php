<?php
/**
 * Input Validation Functions
 * BloodNet - Role-Based Blood Donor Finder System
 */

class Validator {
    
    /**
     * Validate name field
     */
    public static function validateName($name) {
        $name = trim($name);
        
        if (empty($name)) {
            return "Name is required";
        }
        
        if (strlen($name) < 2 || strlen($name) > 100) {
            return "Name must be between 2 and 100 characters";
        }
        
        if (!preg_match("/^[a-zA-Z\s\-\.]+$/", $name)) {
            return "Name can only contain letters, spaces, hyphens, and dots";
        }
        
        return true;
    }
    
    /**
     * Validate phone number
     */
    public static function validatePhone($phone) {
        $phone = trim($phone);
        
        if (empty($phone)) {
            return "Phone number is required";
        }
        
        // Remove any non-digit characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Bangladeshi phone number validation
        // Must start with 01 and have total 11 digits (mobile) or be 10 digits (landline)
        if (strlen($phone) === 11 && preg_match('/^01[3-9]\d{8}$/', $phone)) {
            return true; // Valid Bangladeshi mobile number
        }
        
        if (strlen($phone) === 10 && preg_match('/^0[2-9]\d{8}$/', $phone)) {
            return true; // Valid Bangladeshi landline number
        }
        
        return "Invalid Bangladeshi phone number format (e.g., 01700000000)";
    }
    
    /**
     * Validate email address
     */
    public static function validateEmail($email) {
        $email = trim($email);
        
        if (empty($email)) {
            return true; // Email is optional
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Invalid email format";
        }
        
        if (strlen($email) > 100) {
            return "Email must be less than 100 characters";
        }
        
        return true;
    }
    
    /**
     * Validate password
     */
    public static function validatePassword($password) {
        if (empty($password)) {
            return "Password is required";
        }
        
        if (strlen($password) < 6) {
            return "Password must be at least 6 characters long";
        }
        
        if (strlen($password) > 255) {
            return "Password must be less than 255 characters";
        }
        
        // Optional: Add more complex password requirements
        // if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/", $password)) {
        //     return "Password must contain at least one uppercase letter, one lowercase letter, and one digit";
        // }
        
        return true;
    }
    
    /**
     * Validate confirm password
     */
    public static function validateConfirmPassword($password, $confirmPassword) {
        if ($password !== $confirmPassword) {
            return "Passwords do not match";
        }
        return true;
    }
    
    /**
     * Validate role
     */
    public static function validateRole($role) {
        $validRoles = ['Donor', 'Requester', 'Hospital'];
        
        if (!in_array($role, $validRoles)) {
            return "Invalid role selected";
        }
        
        return true;
    }
    
    /**
     * Validate blood group
     */
    public static function validateBloodGroup($bloodGroup) {
        $validGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        
        if (!in_array($bloodGroup, $validGroups)) {
            return "Invalid blood group selected";
        }
        
        return true;
    }
    
    /**
     * Validate location
     */
    public static function validateLocation($location) {
        $location = trim($location);
        
        if (empty($location)) {
            return "Location is required";
        }
        
        if (strlen($location) < 3 || strlen($location) > 255) {
            return "Location must be between 3 and 255 characters";
        }
        
        return true;
    }
    
    /**
     * Validate availability status
     */
    public static function validateAvailabilityStatus($status) {
        $validStatuses = ['Available', 'Unavailable'];
        
        if (!in_array($status, $validStatuses)) {
            return "Invalid availability status";
        }
        
        return true;
    }
    
    /**
     * Sanitize input string
     */
    public static function sanitize($input) {
        $input = trim($input);
        $input = stripslashes($input);
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        return $input;
    }
    
    /**
     * Validate complete registration form
     */
    public static function validateRegistration($data) {
        $errors = [];
        
        // Validate name
        $nameResult = self::validateName($data['name']);
        if ($nameResult !== true) {
            $errors['name'] = $nameResult;
        }
        
        // Validate phone
        $phoneResult = self::validatePhone($data['phone']);
        if ($phoneResult !== true) {
            $errors['phone'] = $phoneResult;
        }
        
        // Validate email
        $emailResult = self::validateEmail($data['email']);
        if ($emailResult !== true) {
            $errors['email'] = $emailResult;
        }
        
        // Validate password
        $passwordResult = self::validatePassword($data['password']);
        if ($passwordResult !== true) {
            $errors['password'] = $passwordResult;
        }
        
        // Validate confirm password
        if (isset($data['confirm_password'])) {
            $confirmResult = self::validateConfirmPassword($data['password'], $data['confirm_password']);
            if ($confirmResult !== true) {
                $errors['confirm_password'] = $confirmResult;
            }
        }
        
        // Validate role
        $roleResult = self::validateRole($data['role']);
        if ($roleResult !== true) {
            $errors['role'] = $roleResult;
        }
        
        // Validate blood group
        $bloodGroupResult = self::validateBloodGroup($data['blood_group']);
        if ($bloodGroupResult !== true) {
            $errors['blood_group'] = $bloodGroupResult;
        }
        
        // Validate location
        $locationResult = self::validateLocation($data['location']);
        if ($locationResult !== true) {
            $errors['location'] = $locationResult;
        }
        
        return $errors;
    }
    
    /**
     * Validate login form
     */
    public static function validateLogin($data) {
        $errors = [];
        
        if (empty($data['login_identifier'])) {
            $errors['login_identifier'] = "Phone number or email is required";
        }
        
        $passwordResult = self::validatePassword($data['password']);
        if ($passwordResult !== true) {
            $errors['password'] = $passwordResult;
        }
        
        return $errors;
    }
    
    /**
     * Validate profile update form
     */
    public static function validateProfileUpdate($data) {
        $errors = [];
        
        // Validate name
        $nameResult = self::validateName($data['name']);
        if ($nameResult !== true) {
            $errors['name'] = $nameResult;
        }
        
        // Validate email
        $emailResult = self::validateEmail($data['email']);
        if ($emailResult !== true) {
            $errors['email'] = $emailResult;
        }
        
        // Validate blood group if provided
        if (isset($data['blood_group'])) {
            $bloodGroupResult = self::validateBloodGroup($data['blood_group']);
            if ($bloodGroupResult !== true) {
                $errors['blood_group'] = $bloodGroupResult;
            }
        }
        
        // Validate location
        $locationResult = self::validateLocation($data['location']);
        if ($locationResult !== true) {
            $errors['location'] = $locationResult;
        }
        
        // Validate availability status if provided
        if (isset($data['availability_status'])) {
            $statusResult = self::validateAvailabilityStatus($data['availability_status']);
            if ($statusResult !== true) {
                $errors['availability_status'] = $statusResult;
            }
        }
        
        return $errors;
    }
    
    /**
     * Validate blood request form
     */
    public static function validateBloodRequest($data) {
        $errors = [];
        
        // Validate blood group
        if (empty($data['blood_group'])) {
            $errors['blood_group'] = "Blood group is required";
        } else {
            $bloodGroupResult = self::validateBloodGroup($data['blood_group']);
            if ($bloodGroupResult !== true) {
                $errors['blood_group'] = $bloodGroupResult;
            }
        }
        
        // Validate units needed
        if (empty($data['units_needed'])) {
            $errors['units_needed'] = "Units needed is required";
        } else {
            $units = (int)$data['units_needed'];
            if ($units < 1 || $units > 50) {
                $errors['units_needed'] = "Units needed must be between 1 and 50";
            }
        }
        
        // Validate needed date
        if (empty($data['needed_date'])) {
            $errors['needed_date'] = "Needed date is required";
        } else {
            $neededDate = $data['needed_date'];
            $today = date('Y-m-d');
            
            if (!DateTime::createFromFormat('Y-m-d', $neededDate)) {
                $errors['needed_date'] = "Invalid date format";
            } elseif ($neededDate < $today) {
                $errors['needed_date'] = "Needed date cannot be in the past";
            }
        }
        
        // Validate location
        $locationResult = self::validateLocation($data['location']);
        if ($locationResult !== true) {
            $errors['location'] = $locationResult;
        }
        
        // Validate contact person
        if (empty($data['contact_person'])) {
            $errors['contact_person'] = "Contact person is required";
        } else {
            $nameResult = self::validateName($data['contact_person']);
            if ($nameResult !== true) {
                $errors['contact_person'] = $nameResult;
            }
        }
        
        // Validate contact phone
        if (empty($data['contact_phone'])) {
            $errors['contact_phone'] = "Contact phone is required";
        } else {
            $phoneResult = self::validatePhone($data['contact_phone']);
            if ($phoneResult !== true) {
                $errors['contact_phone'] = $phoneResult;
            }
        }
        
        // Validate hospital name (optional)
        if (!empty($data['hospital_name'])) {
            if (strlen($data['hospital_name']) > 255) {
                $errors['hospital_name'] = "Hospital name must be less than 255 characters";
            }
        }
        
        // Validate urgency level
        $validUrgencyLevels = ['Low', 'Medium', 'High', 'Critical'];
        if (!empty($data['urgency_level']) && !in_array($data['urgency_level'], $validUrgencyLevels)) {
            $errors['urgency_level'] = "Invalid urgency level selected";
        }
        
        // Validate medical notes (optional)
        if (!empty($data['medical_notes']) && strlen($data['medical_notes']) > 1000) {
            $errors['medical_notes'] = "Medical notes must be less than 1000 characters";
        }
        
        return $errors;
    }
}
