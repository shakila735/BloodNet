<?php
/**
 * User Login Page
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (Auth::isLoggedIn()) {
    redirect('dashboard.php');
}

$errors = [];
$loginIdentifier = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginIdentifier = $_POST['login_identifier'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors['general'] = 'Invalid request. Please try again.';
    } else {
        // Attempt login
        $result = $auth->login($loginIdentifier, $password);
        
        if ($result['success']) {
            $user = $result['user'];
            $dashboardUrl = getDashboardUrl($user['role_name']);
            redirect($dashboardUrl, 'Welcome back, ' . htmlspecialchars($user['name']) . '!', 'success');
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
    <title>Login - BloodNet</title>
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
                        <a class="nav-link" href="register.php">
                            <i class="bi bi-person-plus me-1"></i>Register
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Modern Login Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card card-elevated border-0">
                        <div class="card-body p-5">
                            <div class="text-center mb-5">
                                <div class="auth-logo">
                                    <i class="bi bi-droplet-fill text-blood-red"></i>
                                </div>
                                <h2 class="auth-title">Welcome Back</h2>
                                <p class="auth-subtitle">Sign in to your BloodNet account</p>
                            </div>

                            <?php displayMessage(); ?>

                            <?php if (!empty($errors['general'])): ?>
                                <div class="alert alert-danger alert-blood" role="alert">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <?php echo htmlspecialchars($errors['general']); ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="" id="loginForm" class="auth-form">
                                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                
                                <div class="mb-4">
                                    <label for="login_identifier" class="form-label">
                                        <i class="bi bi-person me-1"></i>Phone Number or Email
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-gray-100 border-0">
                                            <i class="bi bi-envelope-or-phone text-gray-600"></i>
                                        </span>
                                        <input type="text" class="form-control <?php echo !empty($errors['login_identifier']) ? 'is-invalid' : ''; ?>" 
                                               id="login_identifier" name="login_identifier" 
                                               value="<?php echo htmlspecialchars($loginIdentifier); ?>" 
                                               placeholder="Enter phone number or email" required>
                                    </div>
                                    <?php if (!empty($errors['login_identifier'])): ?>
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle me-1"></i><?php echo htmlspecialchars($errors['login_identifier']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-4">
                                    <label for="password" class="form-label">
                                        <i class="bi bi-lock me-1"></i>Password
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-gray-100 border-0">
                                            <i class="bi bi-lock text-gray-600"></i>
                                        </span>
                                        <input type="password" class="form-control <?php echo !empty($errors['password']) ? 'is-invalid' : ''; ?>" 
                                               id="password" name="password" placeholder="Enter your password" required>
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                    <?php if (!empty($errors['password'])): ?>
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle me-1"></i><?php echo htmlspecialchars($errors['password']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-4 d-flex justify-content-between align-items-center">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="remember_me">
                                        <label class="form-check-label" for="remember_me">
                                            Remember me
                                        </label>
                                    </div>
                                    <a href="#" class="text-blood-red text-decoration-none">Forgot password?</a>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-blood btn-lg auth-btn">
                                        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                                    </button>
                                </div>
                            </form>

                            <hr class="my-4 border-gray-300">
                            
                            <div class="text-center">
                                <p class="mb-3 text-gray-600">
                                    Don't have an account? 
                                    <a href="register.php" class="text-blood-red text-decoration-none fw-semibold">
                                        <i class="bi bi-person-plus me-1"></i>Create New Account
                                    </a>
                                </p>
                                <p class="mb-0">
                                    <a href="index.php" class="text-gray-500 text-decoration-none">
                                        <i class="bi bi-house me-1"></i>Back to Home
                                    </a>
                                </p>
                            </div>

                            <!-- Demo Account Info -->
                            <div class="demo-account mt-4">
                                <h6 class="text-center mb-3"><i class="bi bi-info-circle me-1"></i>Demo Account</h6>
                                <div class="row text-center">
                                    <div class="col-md-6 mb-2">
                                        <small class="d-block text-gray-600 mb-1">Admin Login</small>
                                        <code class="bg-gray-100 px-2 py-1 rounded">9800000000 / admin123</code>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <small class="d-block text-gray-600 mb-1">Donor Login</small>
                                        <code class="bg-gray-100 px-2 py-1 rounded">9800000001 / donor123</code>
                                    </div>
                                </div>
                            </div>

                            <!-- Quick Access -->
                            <div class="mt-4 p-3 bg-gray-50 rounded-xl">
                                <h6 class="text-center text-gray-800 mb-3 fw-bold">Quick Access</h6>
                                <div class="row text-center">
                                    <div class="col-4">
                                        <a href="donor_search.php" class="text-gray-600 text-decoration-none">
                                            <i class="bi bi-search fs-4 mb-2 d-block"></i>
                                            <p class="small mb-0">Search</p>
                                        </a>
                                    </div>
                                    <div class="col-4">
                                        <a href="blood_request_create.php" class="text-gray-600 text-decoration-none">
                                            <i class="bi bi-heart-pulse fs-4 mb-2 d-block"></i>
                                            <p class="small mb-0">Request</p>
                                        </a>
                                    </div>
                                    <div class="col-4">
                                        <a href="register.php" class="text-gray-600 text-decoration-none">
                                            <i class="bi bi-person-plus fs-4 mb-2 d-block"></i>
                                            <p class="small mb-0">Register</p>
                                        </a>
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
    <script>
        // Toggle password visibility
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

        // Auto-focus on first input
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('login_identifier').focus();
        });

        // Add enter key support for form submission
        document.getElementById('password').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('loginForm').submit();
            }
        });
    </script>
</body>
</html>
