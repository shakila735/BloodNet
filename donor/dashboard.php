<?php
/**
 * Donor Dashboard
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../includes/notifications.php';

// Require donor role
Auth::requireRole('Donor');

// Get current user
$currentUser = Auth::getCurrentUser();

// Get donor profile information
$donorProfile = null;
$profileQuery = "SELECT dp.*, u.availability_status, u.verification_status 
                 FROM donor_profiles dp 
                 JOIN users u ON dp.user_id = u.user_id 
                 WHERE dp.user_id = ?";
$donorProfile = $database->fetch($profileQuery, [$currentUser['user_id']]);

// Get notification data
$unreadCount = getUnreadNotificationCount($currentUser['user_id']);
$recentNotifications = getUserNotifications($currentUser['user_id'], 5);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard - BloodNet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/dashboard.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Modern Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-gradient-blood fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">
                <i class="bi bi-droplet-fill me-2 blood-drop"></i>BloodNet
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-clipboard-pulse me-1"></i>Blood Requests
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-graph-up me-1"></i>Donation History
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-bell me-1"></i>Notifications
                            <?php if ($unreadCount > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?php echo $unreadCount; ?>
                                </span>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" style="min-width: 300px; max-height: 400px; overflow-y: auto;">
                            <li class="dropdown-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>Notifications</span>
                                    <?php if ($unreadCount > 0): ?>
                                        <a href="notifications.php" class="btn btn-sm btn-outline-primary">View All</a>
                                    <?php endif; ?>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <?php if (empty($recentNotifications)): ?>
                                <li><span class="dropdown-item text-muted">No notifications</span></li>
                            <?php else: ?>
                                <?php foreach ($recentNotifications as $notification): ?>
                                    <li>
                                        <a href="<?php echo htmlspecialchars($notification['action_url'] ?? '#'); ?>" class="dropdown-item <?php echo $notification['is_read'] ? 'text-muted' : ''; ?>">
                                            <div class="d-flex justify-content-between">
                                                <small class="text-muted"><?php echo formatDate($notification['created_at'], 'M d, H:i'); ?></small>
                                                <?php if (!$notification['is_read']): ?>
                                                    <span class="badge bg-primary">New</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="fw-bold"><?php echo htmlspecialchars($notification['title']); ?></div>
                                            <div class="small"><?php echo htmlspecialchars(substr($notification['message'], 0, 80)) . '...'; ?></div>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a href="notifications.php" class="dropdown-item text-center">View All Notifications</a></li>
                            <?php endif; ?>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($currentUser['name']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="../profile.php">
                                <i class="bi bi-person me-2"></i>Profile
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="../logout.php">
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
            <!-- Modern Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1">
                        <span>Donor Menu</span>
                    </h6>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">
                                <i class="bi bi-speedometer2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="bi bi-person-badge"></i>My Profile
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="bi bi-clipboard-pulse"></i>Blood Requests
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="bi bi-calendar-check"></i>Donation History
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="notifications.php">
                                <i class="bi bi-bell"></i>Notifications
                                <?php if ($unreadCount > 0): ?>
                                    <span class="badge bg-danger ms-1"><?php echo $unreadCount; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="bi bi-award"></i>Achievements
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="bi bi-gear"></i>Settings
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
                    <h1 class="h2 fw-bold text-gray-800">Donor Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-blood" onclick="updateAvailability()">
                                <i class="bi bi-toggle-on me-1"></i>Update Availability
                            </button>
                        </div>
                    </div>
                </div>

                <?php displayMessage(); ?>

                <!-- Modern Welcome Card -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card welcome-card">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h4 class="mb-1 fade-in-up">Welcome back, <?php echo htmlspecialchars($currentUser['name']); ?>!</h4>
                                        <p class="mb-0 fade-in-up">Thank you for being a life-saving donor. Your contribution makes a difference.</p>
                                    </div>
                                    <div class="col-auto">
                                        <div class="text-center">
                                            <i class="bi bi-droplet-fill pulse" style="font-size: 4rem;"></i>
                                            <div class="mt-2">
                                                <span class="badge blood-group-badge"><?php echo htmlspecialchars($currentUser['blood_group']); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modern Status Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card border-left-success">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs text-uppercase text-success mb-1">
                                            Availability Status
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold">
                                            <?php 
                                            $status = $currentUser['availability_status'] ?? 'Available';
                                            $badgeClass = $status === 'Available' ? 'bg-success' : 'bg-warning';
                                            ?>
                                            <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($status); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-check-circle" style="font-size: 2.5rem; opacity: 0.2;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card border-left-info">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs text-uppercase text-info mb-1">
                                            Verification Status
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold">
                                            <?php 
                                            $verification = $currentUser['verification_status'] ?? 'Pending';
                                            $badgeClass = $verification === 'Verified' ? 'bg-success' : ($verification === 'Pending' ? 'bg-warning' : 'bg-danger');
                                            ?>
                                            <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($verification); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-shield-check" style="font-size: 2.5rem; opacity: 0.2;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card border-left-warning">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs text-uppercase text-warning mb-1">
                                            Total Donations
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo number_format($donorProfile['total_donations'] ?? 0); ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-heart" style="font-size: 2.5rem; opacity: 0.2;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card border-left-primary">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs text-uppercase text-primary mb-1">
                                            Last Donation
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php 
                                            $lastDonation = $donorProfile['last_donation_date'] ?? null;
                                            echo $lastDonation ? formatDate($lastDonation, 'M d, Y') : 'Never';
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-calendar" style="font-size: 2.5rem; opacity: 0.2;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modern Quick Actions -->
                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="card card-elevated">
                            <div class="card-header py-3 bg-white border-0">
                                <h6 class="m-0 font-weight-bold text-gray-800">Quick Actions</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="action-card">
                                            <i class="bi bi-toggle-on"></i>
                                            <h6 class="mt-3">Update Availability</h6>
                                            <p class="small text-gray-600">Set your current donation availability status</p>
                                            <button class="btn btn-blood btn-sm mt-2" onclick="updateAvailability()">
                                                Update Now
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="action-card">
                                            <i class="bi bi-person-badge"></i>
                                            <h6 class="mt-3">Edit Profile</h6>
                                            <p class="small text-gray-600">Update your personal information and preferences</p>
                                            <a href="../profile.php" class="btn btn-outline-blood btn-sm mt-2">
                                                Edit Profile
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="action-card">
                                            <i class="bi bi-clipboard-pulse"></i>
                                            <h6 class="mt-3">View Requests</h6>
                                            <p class="small text-gray-600">Browse blood donation requests in your area</p>
                                            <button class="btn btn-outline-info btn-sm mt-2">
                                                Browse Requests
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="action-card">
                                            <i class="bi bi-calendar-check"></i>
                                            <h6 class="mt-3">Donation History</h6>
                                            <p class="small text-gray-600">View your past donation records and impact</p>
                                            <button class="btn btn-outline-success btn-sm mt-2">
                                                View History
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modern Recent Notifications -->
                    <div class="col-lg-4 mb-4">
                        <div class="card card-elevated">
                            <div class="card-header py-3 bg-white border-0 d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold text-gray-800">Recent Notifications</h6>
                                <?php if ($unreadCount > 0): ?>
                                    <a href="notifications.php" class="btn btn-sm btn-blood">View All</a>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <?php if (empty($recentNotifications)): ?>
                                    <div class="empty-state">
                                        <i class="bi bi-bell"></i>
                                        <h5>No notifications</h5>
                                        <p>You're all caught up! Check back later for updates.</p>
                                    </div>
                                <?php else: ?>
                                    <div class="notification-list">
                                        <?php foreach ($recentNotifications as $notification): ?>
                                            <div class="notification-item <?php echo $notification['is_read'] ? 'read' : 'unread'; ?> mb-3 p-3 border rounded-lg <?php echo $notification['is_read'] ? 'bg-gray-50 border-gray-200' : 'bg-white border-blood-red'; ?>">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div class="flex-grow-1">
                                                        <div class="fw-bold small text-gray-800"><?php echo htmlspecialchars($notification['title']); ?></div>
                                                        <div class="small text-gray-600"><?php echo htmlspecialchars(substr($notification['message'], 0, 80)) . '...'; ?></div>
                                                        <div class="text-gray-500 tiny mt-1">
                                                            <i class="bi bi-clock me-1"></i><?php echo formatDate($notification['created_at'], 'M d, H:i'); ?>
                                                        </div>
                                                    </div>
                                                    <?php if (!$notification['is_read']): ?>
                                                        <span class="badge bg-blood-red">New</span>
                                                    <?php endif; ?>
                                                </div>
                                                <?php if (!$notification['is_read'] && $notification['action_url'] !== '#'): ?>
                                                    <div class="mt-2">
                                                        <a href="<?php echo htmlspecialchars($notification['action_url']); ?>" class="btn btn-sm btn-outline-blood">
                                                            View Details
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="text-center mt-3">
                                        <a href="notifications.php" class="btn btn-sm btn-outline-secondary">View All Notifications</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Impact Stats -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card card-elevated">
                            <div class="card-header py-3 bg-white border-0">
                                <h6 class="m-0 font-weight-bold text-gray-800">Your Impact</h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-3 mb-3">
                                        <div class="impact-stat">
                                            <i class="bi bi-heart-fill text-blood-red" style="font-size: 2rem;"></i>
                                            <h3 class="text-blood-red mt-2"><?php echo number_format($donorProfile['total_donations'] ?? 0); ?></h3>
                                            <p class="text-gray-600">Lives Impacted</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="impact-stat">
                                            <i class="bi bi-award-fill text-warning" style="font-size: 2rem;"></i>
                                            <h3 class="text-warning mt-2"><?php echo number_format($donorProfile['total_donations'] * 450); ?>ml</h3>
                                            <p class="text-gray-600">Blood Donated</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="impact-stat">
                                            <i class="bi bi-clock-history text-info" style="font-size: 2rem;"></i>
                                            <h3 class="text-info mt-2"><?php echo number_format($donorProfile['total_donations'] * 8); ?>hrs</h3>
                                            <p class="text-gray-600">Time Saved</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="impact-stat">
                                            <i class="bi bi-star-fill text-success" style="font-size: 2rem;"></i>
                                            <h3 class="text-success mt-2"><?php echo number_format($donorProfile['total_donations'] * 3); ?></h3>
                                            <p class="text-gray-600">Lives Saved</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Availability Modal -->
    <div class="modal fade" id="availabilityModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Availability Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="../profile.php" id="availabilityForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="availability_status" class="form-label">Availability Status</label>
                            <select class="form-select" name="availability_status" id="availability_status" required>
                                <option value="Available" <?php echo ($currentUser['availability_status'] ?? 'Available') === 'Available' ? 'selected' : ''; ?>>
                                    Available for Donation
                                </option>
                                <option value="Unavailable" <?php echo ($currentUser['availability_status'] ?? 'Available') === 'Unavailable' ? 'selected' : ''; ?>>
                                    Temporarily Unavailable
                                </option>
                            </select>
                        </div>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            Updating your availability helps blood banks and hospitals know when you're ready to donate.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script>
        function updateAvailability() {
            const modal = new bootstrap.Modal(document.getElementById('availabilityModal'));
            modal.show();
        }
    </script>
</body>
</html>
