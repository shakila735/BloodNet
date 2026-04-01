/**
 * Form Validation JavaScript
 * BloodNet - Role-Based Blood Donor Finder System
 */

// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeValidation();
});

/**
 * Initialize validation system
 */
function initializeValidation() {
    // Initialize registration form validation
    initializeRegistrationForm();
    
    // Initialize login form validation
    initializeLoginForm();
    
    // Initialize profile form validation
    initializeProfileForm();
    
    // Initialize password strength indicators
    initializePasswordStrength();
    
    // Initialize phone number formatting
    initializePhoneFormatting();
    
    // Initialize real-time validation
    initializeRealTimeValidation();
}

/**
 * Initialize registration form validation
 */
function initializeRegistrationForm() {
    const registrationForm = document.getElementById('registrationForm');
    if (!registrationForm) return;
    
    const inputs = registrationForm.querySelectorAll('input, select');
    
    inputs.forEach(input => {
        // Add blur event for validation
        input.addEventListener('blur', function() {
            validateRegistrationField(this);
        });
        
        // Add input event for immediate feedback
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                validateRegistrationField(this);
            }
        });
    });
    
    // Form submission validation
    registrationForm.addEventListener('submit', function(e) {
        if (!validateRegistrationForm()) {
            e.preventDefault();
            showFirstError();
        }
    });
}

/**
 * Validate registration field
 */
function validateRegistrationField(field) {
    const fieldName = field.name;
    const value = field.value.trim();
    let isValid = true;
    let errorMessage = '';
    
    switch (fieldName) {
        case 'name':
            isValid = validateName(value);
            errorMessage = isValid ? '' : 'Name must be 2-100 characters and contain only letters, spaces, hyphens, and dots';
            break;
            
        case 'phone':
            isValid = validatePhone(value);
            errorMessage = isValid ? '' : 'Phone number must be 10-15 digits';
            break;
            
        case 'email':
            isValid = validateEmail(value);
            errorMessage = isValid ? '' : 'Invalid email format';
            break;
            
        case 'password':
            isValid = validatePassword(value);
            errorMessage = isValid ? '' : 'Password must be at least 6 characters long';
            break;
            
        case 'confirm_password':
            const password = document.getElementById('password').value;
            isValid = validateConfirmPassword(password, value);
            errorMessage = isValid ? '' : 'Passwords do not match';
            break;
            
        case 'role':
            isValid = validateRole(value);
            errorMessage = isValid ? '' : 'Please select a valid role';
            break;
            
        case 'blood_group':
            isValid = validateBloodGroup(value);
            errorMessage = isValid ? '' : 'Please select a valid blood group';
            break;
            
        case 'location':
            isValid = validateLocation(value);
            errorMessage = isValid ? '' : 'Location must be 3-255 characters';
            break;
    }
    
    updateFieldValidation(field, isValid, errorMessage);
    return isValid;
}

/**
 * Validate entire registration form
 */
function validateRegistrationForm() {
    const form = document.getElementById('registrationForm');
    if (!form) return true;
    
    const inputs = form.querySelectorAll('input, select');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!validateRegistrationField(input)) {
            isValid = false;
        }
    });
    
    return isValid;
}

/**
 * Initialize login form validation
 */
function initializeLoginForm() {
    const loginForm = document.getElementById('loginForm');
    if (!loginForm) return;
    
    const inputs = loginForm.querySelectorAll('input');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateLoginField(this);
        });
        
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                validateLoginField(this);
            }
        });
    });
    
    loginForm.addEventListener('submit', function(e) {
        if (!validateLoginForm()) {
            e.preventDefault();
            showFirstError();
        }
    });
}

/**
 * Validate login field
 */
function validateLoginField(field) {
    const fieldName = field.name;
    const value = field.value.trim();
    let isValid = true;
    let errorMessage = '';
    
    switch (fieldName) {
        case 'login_identifier':
            isValid = validateLoginIdentifier(value);
            errorMessage = isValid ? '' : 'Phone number or email is required';
            break;
            
        case 'password':
            isValid = validatePassword(value);
            errorMessage = isValid ? '' : 'Password is required';
            break;
    }
    
    updateFieldValidation(field, isValid, errorMessage);
    return isValid;
}

/**
 * Validate entire login form
 */
function validateLoginForm() {
    const form = document.getElementById('loginForm');
    if (!form) return true;
    
    const inputs = form.querySelectorAll('input');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!validateLoginField(input)) {
            isValid = false;
        }
    });
    
    return isValid;
}

/**
 * Initialize profile form validation
 */
function initializeProfileForm() {
    const profileForm = document.getElementById('profileForm');
    if (!profileForm) return;
    
    const inputs = profileForm.querySelectorAll('input, select');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateProfileField(this);
        });
        
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                validateProfileField(this);
            }
        });
    });
    
    profileForm.addEventListener('submit', function(e) {
        if (!validateProfileForm()) {
            e.preventDefault();
            showFirstError();
        }
    });
}

/**
 * Validate profile field
 */
function validateProfileField(field) {
    const fieldName = field.name;
    const value = field.value.trim();
    let isValid = true;
    let errorMessage = '';
    
    switch (fieldName) {
        case 'name':
            isValid = validateName(value);
            errorMessage = isValid ? '' : 'Name must be 2-100 characters and contain only letters, spaces, hyphens, and dots';
            break;
            
        case 'email':
            isValid = validateEmail(value);
            errorMessage = isValid ? '' : 'Invalid email format';
            break;
            
        case 'blood_group':
            isValid = validateBloodGroup(value);
            errorMessage = isValid ? '' : 'Please select a valid blood group';
            break;
            
        case 'location':
            isValid = validateLocation(value);
            errorMessage = isValid ? '' : 'Location must be 3-255 characters';
            break;
            
        case 'availability_status':
            isValid = validateAvailabilityStatus(value);
            errorMessage = isValid ? '' : 'Please select a valid availability status';
            break;
    }
    
    updateFieldValidation(field, isValid, errorMessage);
    return isValid;
}

/**
 * Validate entire profile form
 */
function validateProfileForm() {
    const form = document.getElementById('profileForm');
    if (!form) return true;
    
    const inputs = form.querySelectorAll('input, select');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!validateProfileField(input)) {
            isValid = false;
        }
    });
    
    return isValid;
}

/**
 * Validation helper functions
 */
function validateName(name) {
    if (!name || name.length < 2 || name.length > 100) {
        return false;
    }
    
    const nameRegex = /^[a-zA-Z\s\-\.]+$/;
    return nameRegex.test(name);
}

function validatePhone(phone) {
    if (!phone) return false;
    
    const cleanPhone = phone.replace(/[^0-9]/g, '');
    
    // Bangladeshi phone number validation
    // Must start with 01 and have total 11 digits (mobile) or be 10 digits (landline)
    if (cleanPhone.length === 11 && /^01[3-9]\d{8}$/.test(cleanPhone)) {
        return true; // Valid Bangladeshi mobile number
    }
    
    if (cleanPhone.length === 10 && /^0[2-9]\d{8}$/.test(cleanPhone)) {
        return true; // Valid Bangladeshi landline number
    }
    
    return false;
}

function validateEmail(email) {
    if (!email) return true; // Email is optional
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function validatePassword(password) {
    if (!password || password.length < 6) {
        return false;
    }
    
    return true;
}

function validateConfirmPassword(password, confirmPassword) {
    return password === confirmPassword;
}

function validateRole(role) {
    const validRoles = ['Donor', 'Requester', 'Hospital'];
    return validRoles.includes(role);
}

function validateBloodGroup(bloodGroup) {
    const validGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
    return validGroups.includes(bloodGroup);
}

function validateLocation(location) {
    if (!location || location.length < 3 || location.length > 255) {
        return false;
    }
    
    return true;
}

function validateAvailabilityStatus(status) {
    const validStatuses = ['Available', 'Unavailable'];
    return validStatuses.includes(status);
}

function validateLoginIdentifier(identifier) {
    if (!identifier) return false;
    
    // Check if it's a phone number or email
    const cleanPhone = identifier.replace(/[^0-9]/g, '');
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    return (cleanPhone.length >= 10 && cleanPhone.length <= 15) || emailRegex.test(identifier);
}

/**
 * Update field validation appearance
 */
function updateFieldValidation(field, isValid, errorMessage) {
    // Remove existing validation classes
    field.classList.remove('is-valid', 'is-invalid');
    
    // Remove existing feedback
    const existingFeedback = field.parentNode.querySelector('.invalid-feedback, .valid-feedback');
    if (existingFeedback) {
        existingFeedback.remove();
    }
    
    if (isValid) {
        field.classList.add('is-valid');
    } else {
        field.classList.add('is-invalid');
        
        // Add error message
        const feedback = document.createElement('div');
        feedback.className = 'invalid-feedback';
        feedback.textContent = errorMessage;
        field.parentNode.appendChild(feedback);
    }
}

/**
 * Show first error field
 */
function showFirstError() {
    const firstInvalid = document.querySelector('.is-invalid');
    if (firstInvalid) {
        firstInvalid.focus();
        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

/**
 * Initialize password strength indicators
 */
function initializePasswordStrength() {
    const passwordInputs = document.querySelectorAll('input[type="password"][data-strength]');
    
    passwordInputs.forEach(input => {
        // Create strength indicator
        const indicator = document.createElement('div');
        indicator.className = 'password-strength mt-1';
        indicator.style.height = '5px';
        indicator.style.borderRadius = '3px';
        indicator.style.transition = 'all 0.3s ease';
        
        input.parentNode.appendChild(indicator);
        
        // Add input event listener
        input.addEventListener('input', function() {
            const strength = calculatePasswordStrength(this.value);
            updatePasswordStrengthIndicator(indicator, strength);
        });
    });
}

/**
 * Calculate password strength
 */
function calculatePasswordStrength(password) {
    let strength = 0;
    
    if (password.length >= 6) strength++;
    if (password.length >= 8) strength++;
    if (password.length >= 12) strength++;
    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
    if (/\d/.test(password)) strength++;
    if (/[^a-zA-Z\d]/.test(password)) strength++;
    
    return strength;
}

/**
 * Update password strength indicator
 */
function updatePasswordStrengthIndicator(indicator, strength) {
    indicator.className = 'password-strength mt-1';
    
    if (strength <= 2) {
        indicator.style.backgroundColor = '#dc3545';
        indicator.style.width = '33%';
        indicator.title = 'Weak password';
    } else if (strength <= 4) {
        indicator.style.backgroundColor = '#ffc107';
        indicator.style.width = '66%';
        indicator.title = 'Medium password';
    } else {
        indicator.style.backgroundColor = '#28a745';
        indicator.style.width = '100%';
        indicator.title = 'Strong password';
    }
}

/**
 * Initialize phone number formatting
 */
function initializePhoneFormatting() {
    const phoneInputs = document.querySelectorAll('input[name="phone"], input[id="phone"]');
    
    phoneInputs.forEach(input => {
        input.addEventListener('input', function() {
            // Format as user types
            let value = this.value.replace(/[^0-9]/g, '');
            
            // Limit to 11 digits for Bangladeshi mobile numbers
            if (value.length > 11) {
                value = value.substring(0, 11);
            }
            
            // No formatting for Bangladeshi numbers (keep as is)
            this.value = value;
        });
        
        input.addEventListener('blur', function() {
            // Final formatting on blur
            let value = this.value.replace(/[^0-9]/g, '');
            
            // No special formatting for Bangladeshi numbers
            this.value = value;
        });
    });
}

/**
 * Initialize real-time validation
 */
function initializeRealTimeValidation() {
    // Add validation to all forms with data-validate attribute
    const forms = document.querySelectorAll('form[data-validate]');
    
    forms.forEach(form => {
        const inputs = form.querySelectorAll('input, select, textarea');
        
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateFieldRealTime(this);
            });
            
            input.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) {
                    validateFieldRealTime(this);
                }
            });
        });
    });
}

/**
 * Real-time field validation
 */
function validateFieldRealTime(field) {
    const value = field.value.trim();
    const required = field.hasAttribute('required');
    const type = field.type;
    const pattern = field.getAttribute('pattern');
    
    let isValid = true;
    let errorMessage = '';
    
    // Required validation
    if (required && !value) {
        isValid = false;
        errorMessage = 'This field is required';
    }
    
    // Pattern validation
    if (isValid && pattern && value) {
        const regex = new RegExp(pattern);
        if (!regex.test(value)) {
            isValid = false;
            errorMessage = 'Invalid format';
        }
    }
    
    // Type-specific validation
    if (isValid && value) {
        switch (type) {
            case 'email':
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(value)) {
                    isValid = false;
                    errorMessage = 'Invalid email format';
                }
                break;
                
            case 'tel':
                const cleanPhone = value.replace(/[^0-9]/g, '');
                if (cleanPhone.length < 10 || cleanPhone.length > 15) {
                    isValid = false;
                    errorMessage = 'Invalid phone number';
                }
                break;
        }
    }
    
    updateFieldValidation(field, isValid, errorMessage);
    return isValid;
}

// Export validation functions
window.Validation = {
    validateName,
    validatePhone,
    validateEmail,
    validatePassword,
    validateConfirmPassword,
    validateRole,
    validateBloodGroup,
    validateLocation,
    validateAvailabilityStatus,
    validateLoginIdentifier,
    updateFieldValidation,
    calculatePasswordStrength
};
