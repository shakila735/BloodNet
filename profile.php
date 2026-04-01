<?php
/**
 * Profile Management Page
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Require login
Auth::requireLogin();

// Get current user
$currentUser = Auth::getCurrentUser();

// Get extended profile information based on role
$extendedProfile = null;
if ($currentUser['role'] === 'Donor') {
    $profileQuery = "SELECT * FROM donor_profiles WHERE user_id = ?";
    $extendedProfile = $database->fetch($profileQuery, [$currentUser['user_id']]);
} elseif ($currentUser['role'] === 'Hospital') {
    $profileQuery = "SELECT * FROM hospital_profiles WHERE user_id = ?";
    $extendedProfile = $database->fetch($profileQuery, [$currentUser['user_id']]);
}

$errors = [];
$success = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors['general'] = 'Invalid request. Please try again.';
    } else {
        // Prepare update data
        $updateData = [
            'name' => $_POST['name'] ?? '',
            'email' => $_POST['email'] ?? '',
            'blood_group' => $_POST['blood_group'] ?? '',
            'location' => $_POST['location'] ?? ''
        ];
        
        // Add availability status for donors
        if ($currentUser['role'] === 'Donor') {
            $updateData['availability_status'] = $_POST['availability_status'] ?? 'Available';
        }
        
        // Update profile
        $result = $auth->updateProfile($currentUser['user_id'], $updateData);
        
        if ($result['success']) {
            $success = true;
            // Refresh current user data
            $currentUser = Auth::getCurrentUser();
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
    <title>Profile - BloodNet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/dashboard.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="bi bi-droplet-fill me-2"></i>BloodNet
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="profile.php">
                            <i class="bi bi-person me-1"></i>Profile
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($currentUser['name']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="profile.php">
                                <i class="bi bi-person me-2"></i>Profile
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
                <div class="position-sticky pt-3">
                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                        <span><?php echo htmlspecialchars($currentUser['role']); ?> Menu</span>
                    </h6>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="profile.php">
                                <i class="bi bi-person me-2"></i>Profile
                            </a>
                        </li>
                        <?php if ($currentUser['role'] === 'Admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="bi bi-people me-2"></i>Manage Users
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Profile Management</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <a href="dashboard.php" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>Profile updated successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors['general'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($errors['general']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <!-- Profile Form -->
                    <div class="col-lg-8 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Edit Profile Information</h6>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="" id="profileForm">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="name" class="form-label">Full Name</label>
                                            <input type="text" class="form-control <?php echo !empty($errors['name']) ? 'is-invalid' : ''; ?>" 
                                                   id="name" name="name" value="<?php echo htmlspecialchars($currentUser['name']); ?>" required>
                                            <?php if (!empty($errors['name'])): ?>
                                                <div class="invalid-feedback"><?php echo htmlspecialchars($errors['name']); ?></div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">Email Address</label>
                                            <input type="email" class="form-control <?php echo !empty($errors['email']) ? 'is-invalid' : ''; ?>" 
                                                   id="email" name="email" value="<?php echo htmlspecialchars($currentUser['email'] ?? ''); ?>">
                                            <?php if (!empty($errors['email'])): ?>
                                                <div class="invalid-feedback"><?php echo htmlspecialchars($errors['email']); ?></div>
                                            <?php endif; ?>
                                            <div class="form-text">Optional</div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="blood_group" class="form-label">Blood Group</label>
                                            <select class="form-select <?php echo !empty($errors['blood_group']) ? 'is-invalid' : ''; ?>" 
                                                    id="blood_group" name="blood_group" required>
                                                <?php foreach (getBloodGroups() as $group): ?>
                                                    <option value="<?php echo $group; ?>" <?php echo $currentUser['blood_group'] === $group ? 'selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($group); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <?php if (!empty($errors['blood_group'])): ?>
                                                <div class="invalid-feedback"><?php echo htmlspecialchars($errors['blood_group']); ?></div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="location" class="form-label">Location</label>
                                            <input type="text" class="form-control <?php echo !empty($errors['location']) ? 'is-invalid' : ''; ?>" 
                                                   id="location" name="location" value="<?php echo htmlspecialchars($currentUser['location']); ?>" required>
                                            <?php if (!empty($errors['location'])): ?>
                                                <div class="invalid-feedback"><?php echo htmlspecialchars($errors['location']); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <?php if ($currentUser['role'] === 'Donor'): ?>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="availability_status" class="form-label">Availability Status</label>
                                                <select class="form-select <?php echo !empty($errors['availability_status']) ? 'is-invalid' : ''; ?>" 
                                                        id="availability_status" name="availability_status" required>
                                                    <?php foreach (getAvailabilityStatuses() as $status): ?>
                                                        <option value="<?php echo $status; ?>" <?php echo ($currentUser['availability_status'] ?? 'Available') === $status ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($status); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <?php if (!empty($errors['availability_status'])): ?>
                                                    <div class="invalid-feedback"><?php echo htmlspecialchars($errors['availability_status']); ?></div>
                                                <?php endif; ?>
                                                <div class="form-text">Update your availability for blood donation</div>
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Phone Number</label>
                                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($currentUser['phone']); ?>" readonly>
                                                <div class="form-text">Contact support to change phone number</div>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Phone Number</label>
                                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($currentUser['phone']); ?>" readonly>
                                                <div class="form-text">Contact support to change phone number</div>
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">User Role</label>
                                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($currentUser['role']); ?>" readonly>
                                                <div class="form-text">Role cannot be changed</div>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-circle me-2"></i>Update Profile
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Summary -->
                    <div class="col-lg-4 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Current Profile</h6>
                            </div>
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                        <i class="bi bi-person-fill" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                                <h6 class="text-center"><?php echo htmlspecialchars($currentUser['name']); ?></h6>
                                <p class="text-muted text-center mb-2">
                                    <span class="badge bg-info"><?php echo htmlspecialchars($currentUser['role']); ?></span>
                                </p>
                                
                                <hr>
                                
                                <div class="mb-2">
                                    <strong>Phone:</strong><br>
                                    <?php echo formatPhoneNumber($currentUser['phone']); ?>
                                </div>
                                
                                <?php if (!empty($currentUser['email'])): ?>
                                    <div class="mb-2">
                                        <strong>Email:</strong><br>
                                        <?php echo htmlspecialchars($currentUser['email']); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="mb-2">
                                    <strong>Blood Group:</strong><br>
                                    <span class="badge bg-danger"><?php echo htmlspecialchars($currentUser['blood_group']); ?></span>
                                </div>
                                
                                <div class="mb-2">
                                    <strong>Location:</strong><br>
                                    <?php echo htmlspecialchars($currentUser['location']); ?>
                                </div>
                                
                                <?php if ($currentUser['role'] === 'Donor'): ?>
                                    <div class="mb-2">
                                        <strong>Availability:</strong><br>
                                        <?php 
                                        $status = $currentUser['availability_status'] ?? 'Available';
                                        $badgeClass = $status === 'Available' ? 'bg-success' : 'bg-warning';
                                        ?>
                                        <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($status); ?></span>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="mb-2">
                                    <strong>Verification:</strong><br>
                                    <?php 
                                    $verification = $currentUser['verification_status'] ?? 'Pending';
                                    $badgeClass = $verification === 'Verified' ? 'bg-success' : ($verification === 'Pending' ? 'bg-warning' : 'bg-danger');
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($verification); ?></span>
                                </div>
                                
                                <div class="mb-2">
                                    <strong>Member Since:</strong><br>
                                    <?php echo formatDate($_SESSION['login_time'], 'M d, Y'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
