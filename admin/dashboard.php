<?php
/**
 * Admin Dashboard
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require admin role
Auth::requireRole('Admin');

// Get current user
$currentUser = Auth::getCurrentUser();

// Get statistics
$stats = getAdminStats($database);

// Get recent users
$recentUsers = getRecentUsers($database, 5);

// Get recent requests
$recentRequests = $database->fetchAll(
    "SELECT br.request_id, br.blood_group, br.units_needed, br.request_status, br.created_at,
            u.name as requester_name
     FROM blood_requests br 
     JOIN users u ON br.requester_id = u.user_id 
     ORDER BY br.created_at DESC 
     LIMIT 5"
);

// Get pending verifications
$pendingVerifications = $database->fetchAll(
    "SELECT u.user_id, u.name, u.phone, u.created_at
     FROM users u 
     JOIN roles r ON u.role_id = r.role_id 
     WHERE r.role_name = 'Donor' AND u.verification_status = 'Pending' AND u.is_active = 1
     ORDER BY u.created_at DESC 
     LIMIT 5"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BloodNet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/dashboard.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
        <div class="container-fluid">
            <a class="navbar-brand" href="../dashboard.php">
                <i class="bi bi-droplet-fill me-2"></i>BloodNet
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
                        <a class="nav-link" href="admin_users.php">
                            <i class="bi bi-people me-1"></i>Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_requests.php">
                            <i class="bi bi-clipboard-data me-1"></i>Blood Requests
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_audit.php">
                            <i class="bi bi-journal-text me-1"></i>Audit Logs
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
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
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
                <div class="position-sticky pt-3">
                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                        <span>Admin Menu</span>
                    </h6>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin_users.php">
                                <i class="bi bi-people me-2"></i>Manage Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin_requests.php">
                                <i class="bi bi-clipboard2-pulse me-2"></i>Blood Requests
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin_audit.php">
                                <i class="bi bi-journal-text me-2"></i>Audit Logs
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Admin Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-download me-1"></i>Export
                            </button>
                        </div>
                    </div>
                </div>

                <?php displayMessage(); ?>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Users
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo number_format($stats['total_users']); ?>
                                        </div>
                                        <div class="text-xs text-muted">
                                            <?php echo number_format($stats['active_users']); ?> active
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-people fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Total Donors
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo number_format($stats['donor_count']); ?>
                                        </div>
                                        <div class="text-xs text-muted">
                                            <?php echo number_format($stats['verified_donors']); ?> verified
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-droplet fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Available Donors
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo number_format($stats['available_donors']); ?>
                                        </div>
                                        <div class="text-xs text-muted">
                                            Ready to donate
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-check-circle fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Pending Requests
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo number_format($stats['pending_requests']); ?>
                                        </div>
                                        <div class="text-xs text-muted">
                                            of <?php echo number_format($stats['total_requests']); ?> total
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-clock fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dashboard Content -->
                <div class="row">
                    <!-- Recent Users -->
                    <div class="col-lg-4 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold text-primary">Recent Users</h6>
                                <a href="admin_users.php" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                            <div class="card-body">
                                <?php if (empty($recentUsers)): ?>
                                    <p class="text-muted">No recent users found.</p>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Role</th>
                                                    <th>Joined</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($recentUsers as $user): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                                                        <td>
                                                            <span class="badge bg-info"><?php echo htmlspecialchars($user['role_name']); ?></span>
                                                        </td>
                                                        <td><?php echo formatDate($user['created_at'], 'M d, Y'); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Requests -->
                    <div class="col-lg-4 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold text-primary">Recent Requests</h6>
                                <a href="admin_requests.php" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                            <div class="card-body">
                                <?php if (empty($recentRequests)): ?>
                                    <p class="text-muted">No recent requests found.</p>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Blood</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($recentRequests as $request): ?>
                                                    <tr>
                                                        <td>
                                                            <small>#<?php echo $request['request_id']; ?></small>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-danger"><?php echo htmlspecialchars($request['blood_group']); ?></span>
                                                        </td>
                                                        <td><?php echo formatRequestStatusBadge($request['request_status']); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Verifications -->
                    <div class="col-lg-4 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold text-warning">Pending Verifications</h6>
                                <a href="admin_users.php?verification_status=Pending" class="btn btn-sm btn-outline-warning">View All</a>
                            </div>
                            <div class="card-body">
                                <?php if (empty($pendingVerifications)): ?>
                                    <p class="text-muted">No pending verifications.</p>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Phone</th>
                                                    <th>Joined</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($pendingVerifications as $donor): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($donor['name']); ?></td>
                                                        <td><?php echo formatPhoneNumber($donor['phone']); ?></td>
                                                        <td><?php echo formatDate($donor['created_at'], 'M d'); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Blood Group Distribution -->
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Blood Group Distribution</h6>
                            </div>
                            <div class="card-body">
                                <?php if (empty($stats['blood_groups'])): ?>
                                    <p class="text-muted">No blood group data available.</p>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Blood Group</th>
                                                    <th>Count</th>
                                                    <th>Percentage</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($stats['blood_groups'] as $group): ?>
                                                    <tr>
                                                        <td>
                                                            <span class="badge bg-danger"><?php echo htmlspecialchars($group['blood_group']); ?></span>
                                                        </td>
                                                        <td><?php echo number_format($group['count']); ?></td>
                                                        <td>
                                                            <?php 
                                                            $percentage = ($group['count'] / $stats['total_users']) * 100;
                                                            echo number_format($percentage, 1) . '%';
                                                            ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <a href="admin_users.php?verification_status=Pending" class="btn btn-warning w-100">
                                            <i class="bi bi-person-check me-2"></i>
                                            Verify Donors
                                            <?php if (!empty($pendingVerifications)): ?>
                                                <span class="badge bg-light text-dark ms-2"><?php echo count($pendingVerifications); ?></span>
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <a href="admin_requests.php?status=Pending" class="btn btn-info w-100">
                                            <i class="bi bi-clipboard2-pulse me-2"></i>
                                            Review Requests
                                            <?php if ($stats['pending_requests'] > 0): ?>
                                                <span class="badge bg-light text-dark ms-2"><?php echo $stats['pending_requests']; ?></span>
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <a href="admin_users.php?is_active=0" class="btn btn-danger w-100">
                                            <i class="bi bi-person-x me-2"></i>
                                            Manage Inactive
                                        </a>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <a href="admin_audit.php" class="btn btn-secondary w-100">
                                            <i class="bi bi-journal-text me-2"></i>
                                            View Audit Logs
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
