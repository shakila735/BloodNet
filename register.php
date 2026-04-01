<?php
/**
 * User Registration Page
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (Auth::isLoggedIn()) {
    redirect('dashboard.php');
}

$errors = [];
$formData = [
    'name' => '',
    'phone' => '',
    'email' => '',
    'role' => '',
    'blood_group' => '',
    'location' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $formData = [
        'name' => $_POST['name'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'email' => $_POST['email'] ?? '',
        'password' => $_POST['password'] ?? '',
        'confirm_password' => $_POST['confirm_password'] ?? '',
        'role' => $_POST['role'] ?? '',
        'blood_group' => $_POST['blood_group'] ?? '',
        'location' => $_POST['location'] ?? ''
    ];
    
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors['general'] = 'Invalid request. Please try again.';
    } else {
        // Attempt registration
        $result = $auth->register($formData);
        
        if ($result['success']) {
            redirect('login.php', 'Registration successful! Please login to continue.', 'success');
        } else {
            $errors = $result['errors'];
        }
    }
}

// Generate CSRF token
$csrfToken = generateCSRFToken();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - BloodNet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/auth.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Modern Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-gradient-blood">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-droplet-fill me-2 blood-drop"></i>BloodNet
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-house me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Modern Registration Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card card-elevated border-0">
                        <div class="card-body p-5">
                            <div class="text-center mb-5">
                                <div class="auth-logo">
                                    <i class="bi bi-droplet-fill text-blood-red"></i>
                                </div>
                                <h2 class="auth-title">Join BloodNet</h2>
                                <p class="auth-subtitle">Create your account and start saving lives</p>
                            </div>

                            <?php if (!empty($errors['general'])): ?>
                                <div class="alert alert-danger alert-blood" role="alert">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <?php echo htmlspecialchars($errors['general']); ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="" id="registrationForm" class="auth-form">
                                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                
                                <!-- Personal Information -->
                                <div class="mb-4">
                                    <h6 class="text-uppercase text-gray-600 mb-3 letter-spacing-md">Personal Information</h6>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="name" class="form-label">
                                                <i class="bi bi-person me-1"></i>Full Name *
                                            </label>
                                            <input type="text" class="form-control <?php echo !empty($errors['name']) ? 'is-invalid' : ''; ?>" 
                                                   id="name" name="name" value="<?php echo htmlspecialchars($formData['name']); ?>" 
                                                   placeholder="Enter your full name" required>
                                            <?php if (!empty($errors['name'])): ?>
                                                <div class="invalid-feedback">
                                                    <i class="bi bi-exclamation-circle me-1"></i><?php echo htmlspecialchars($errors['name']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="phone" class="form-label">
                                                <i class="bi bi-telephone me-1"></i>Phone Number *
                                            </label>
                                            <input type="tel" class="form-control <?php echo !empty($errors['phone']) ? 'is-invalid' : ''; ?>" 
                                                   id="phone" name="phone" value="<?php echo htmlspecialchars($formData['phone']); ?>" 
                                                   placeholder="Enter your phone number" required>
                                            <?php if (!empty($errors['phone'])): ?>
                                                <div class="invalid-feedback">
                                                    <i class="bi bi-exclamation-circle me-1"></i><?php echo htmlspecialchars($errors['phone']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">
                                                <i class="bi bi-envelope me-1"></i>Email Address
                                            </label>
                                            <input type="email" class="form-control <?php echo !empty($errors['email']) ? 'is-invalid' : ''; ?>" 
                                                   id="email" name="email" value="<?php echo htmlspecialchars($formData['email']); ?>" 
                                                   placeholder="Enter your email address">
                                            <?php if (!empty($errors['email'])): ?>
                                                <div class="invalid-feedback">
                                                    <i class="bi bi-exclamation-circle me-1"></i><?php echo htmlspecialchars($errors['email']); ?>
                                                </div>
                                            <?php endif; ?>
                                            <div class="form-text">Optional - for notifications</div>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="location" class="form-label">
                                                <i class="bi bi-geo-alt me-1"></i>Location *
                                            </label>
                                            <input type="text" class="form-control <?php echo !empty($errors['location']) ? 'is-invalid' : ''; ?>" 
                                                   id="location" name="location" value="<?php echo htmlspecialchars($formData['location']); ?>" 
                                                   placeholder="Enter your city/location" required>
                                            <?php if (!empty($errors['location'])): ?>
                                                <div class="invalid-feedback">
                                                    <i class="bi bi-exclamation-circle me-1"></i><?php echo htmlspecialchars($errors['location']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Account Information -->
                                <div class="mb-4">
                                    <h6 class="text-uppercase text-gray-600 mb-3 letter-spacing-md">Account Information</h6>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="role" class="form-label">
                                                <i class="bi bi-person-badge me-1"></i>Register As *
                                            </label>
                                            <select class="form-select <?php echo !empty($errors['role']) ? 'is-invalid' : ''; ?>" 
                                                    id="role" name="role" required>
                                                <option value="">Select your role</option>
                                                <?php foreach (getRoles() as $role): ?>
                                                    <option value="<?php echo $role; ?>" <?php echo $formData['role'] === $role ? 'selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($role); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <?php if (!empty($errors['role'])): ?>
                                                <div class="invalid-feedback">
                                                    <i class="bi bi-exclamation-circle me-1"></i><?php echo htmlspecialchars($errors['role']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="blood_group" class="form-label">
                                                <i class="bi bi-droplet me-1"></i>Blood Group *
                                            </label>
                                            <select class="form-select <?php echo !empty($errors['blood_group']) ? 'is-invalid' : ''; ?>" 
                                                    id="blood_group" name="blood_group" required>
                                                <option value="">Select your blood group</option>
                                                <?php foreach (getBloodGroups() as $group): ?>
                                                    <option value="<?php echo $group; ?>" <?php echo $formData['blood_group'] === $group ? 'selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($group); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <?php if (!empty($errors['blood_group'])): ?>
                                                <div class="invalid-feedback">
                                                    <i class="bi bi-exclamation-circle me-1"></i><?php echo htmlspecialchars($errors['blood_group']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="password" class="form-label">
                                                <i class="bi bi-lock me-1"></i>Password *
                                            </label>
                                            <div class="input-group">
                                                <input type="password" class="form-control <?php echo !empty($errors['password']) ? 'is-invalid' : ''; ?>" 
                                                       id="password" name="password" placeholder="Create a password" required>
                                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            </div>
                                            <?php if (!empty($errors['password'])): ?>
                                                <div class="invalid-feedback">
                                                    <i class="bi bi-exclamation-circle me-1"></i><?php echo htmlspecialchars($errors['password']); ?>
                                                </div>
                                            <?php endif; ?>
                                            <div class="form-text">Minimum 6 characters</div>
                                            <div class="password-strength mt-2" id="passwordStrength"></div>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="confirm_password" class="form-label">
                                                <i class="bi bi-lock-fill me-1"></i>Confirm Password *
                                            </label>
                                            <div class="input-group">
                                                <input type="password" class="form-control <?php echo !empty($errors['confirm_password']) ? 'is-invalid' : ''; ?>" 
                                                       id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                                                <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            </div>
                                            <?php if (!empty($errors['confirm_password'])): ?>
                                                <div class="invalid-feedback">
                                                    <i class="bi bi-exclamation-circle me-1"></i><?php echo htmlspecialchars($errors['confirm_password']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Terms and Submit -->
                                <div class="mb-4">
                                    <div class="form-check mb-3">
                                        <input type="checkbox" class="form-check-input" id="terms" required>
                                        <label class="form-check-label" for="terms">
                                            I agree to the <a href="#" class="text-blood-red">Terms of Service</a> and <a href="#" class="text-blood-red">Privacy Policy</a>
                                        </label>
                                    </div>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-blood btn-lg auth-btn">
                                        <i class="bi bi-person-plus me-2"></i>Create Account
                                    </button>
                                </div>
                            </form>

                            <hr class="my-4 border-gray-300">
                            
                            <div class="text-center">
                                <p class="mb-3 text-gray-600">
                                    Already have an account? 
                                    <a href="login.php" class="text-blood-red text-decoration-none fw-semibold">
                                        <i class="bi bi-box-arrow-in-right me-1"></i>Sign In
                                    </a>
                                </p>
                                <p class="mb-0">
                                    <a href="index.php" class="text-gray-500 text-decoration-none">
                                        <i class="bi bi-house me-1"></i>Back to Home
                                    </a>
                                </p>
                            </div>

                            <!-- Benefits Section -->
                            <div class="mt-5 p-4 bg-gray-50 rounded-xl">
                                <h6 class="text-center text-gray-800 mb-3 fw-bold">Why Join BloodNet?</h6>
                                <div class="row text-center">
                                    <div class="col-4">
                                        <i class="bi bi-shield-check text-success fs-4 mb-2"></i>
                                        <p class="small text-gray-600 mb-0">Secure Platform</p>
                                    </div>
                                    <div class="col-4">
                                        <i class="bi bi-clock-history text-info fs-4 mb-2"></i>
                                        <p class="small text-gray-600 mb-0">24/7 Access</p>
                                    </div>
                                    <div class="col-4">
                                        <i class="bi bi-people-fill text-blood-red fs-4 mb-2"></i>
                                        <p class="small text-gray-600 mb-0">Save Lives</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/validation.js"></script>
    <script>
        // Password visibility toggle
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });

        document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('confirm_password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });

        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const passwordStrength = document.getElementById('passwordStrength');
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            if (password.length >= 6) strength++;
            if (password.length >= 10) strength++;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^a-zA-Z0-9]/.test(password)) strength++;
            
            passwordStrength.className = 'password-strength mt-2';
            
            if (strength <= 2) {
                passwordStrength.classList.add('password-strength-weak');
                passwordStrength.textContent = 'Weak password';
            } else if (strength <= 3) {
                passwordStrength.classList.add('password-strength-medium');
                passwordStrength.textContent = 'Medium strength';
            } else {
                passwordStrength.classList.add('password-strength-strong');
                passwordStrength.textContent = 'Strong password';
            }
        });

        // Auto-focus on first input
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('name').focus();
        });
    </script>
</body>
</html>
