<?php
/**
 * Hospital Dashboard
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require hospital role
Auth::requireRole('Hospital');

// Get current user
$currentUser = Auth::getCurrentUser();

// Get hospital profile information
$hospitalProfile = null;
$profileQuery = "SELECT hp.*, u.verification_status 
                 FROM hospital_profiles hp 
                 JOIN users u ON hp.user_id = u.user_id 
                 WHERE hp.user_id = ?";
$hospitalProfile = $database->fetch($profileQuery, [$currentUser['user_id']]);

// Get hospital's blood requests
$requestsQuery = "SELECT * FROM blood_requests WHERE requester_id = ? ORDER BY created_at DESC LIMIT 5";
$recentRequests = $database->fetchAll($requestsQuery, [$currentUser['user_id']]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Dashboard - BloodNet</title>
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
                        <a class="nav-link" href="../blood_request_create.php">
                            <i class="bi bi-plus-circle me-1"></i>New Request
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../blood_request_history.php">
                            <i class="bi bi-clipboard-pulse me-1"></i>Request History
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
                        <span>Hospital Menu</span>
                    </h6>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../profile.php">
                                <i class="bi bi-hospital me-2"></i>Hospital Profile
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../blood_request_create.php">
                                <i class="bi bi-plus-circle me-2"></i>New Request
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../blood_request_history.php">
                                <i class="bi bi-list-ul me-2"></i>Request History
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="bi bi-clipboard-pulse me-2"></i>Blood Inventory
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../donor_search.php">
                                <i class="bi bi-search me-2"></i>Find Donors
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="bi bi-gear me-2"></i>Settings
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Hospital Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <a href="../blood_request_create.php" class="btn btn-sm btn-danger">
                                <i class="bi bi-plus-circle me-1"></i>Emergency Request
                            </a>
                        </div>
                    </div>
                </div>

                <?php displayMessage(); ?>

                <!-- Hospital Welcome Card -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card bg-gradient-success text-white">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h4 class="mb-1">Welcome, <?php echo htmlspecialchars($currentUser['name']); ?>!</h4>
                                        <p class="mb-0">
                                            <i class="bi bi-hospital me-2"></i>
                                            <?php echo htmlspecialchars($hospitalProfile['hospital_name'] ?? 'Hospital'); ?>
                                        </p>
                                        <p class="mb-0">Manage blood requests and inventory efficiently to save lives.</p>
                                    </div>
                                    <div class="col-auto">
                                        <div class="text-center">
                                            <i class="bi bi-hospital-fill" style="font-size: 3rem;"></i>
                                            <div class="mt-2">
                                                <span class="badge bg-light text-dark fs-6">
                                                    <?php 
                                                    $status = $currentUser['verification_status'] ?? 'Pending';
                                                    echo htmlspecialchars($status);
                                                    ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            New Request
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <a href="../blood_request_create.php" class="btn btn-sm btn-primary">
                                                <i class="bi bi-plus-circle me-1"></i>Create
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-plus-circle fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-danger shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                            Emergency
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <a href="../blood_request_create.php" class="btn btn-sm btn-danger">
                                                <i class="bi bi-exclamation-triangle me-1"></i>Urgent
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-exclamation-triangle fa-2x text-gray-300"></i>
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
                                            Blood Inventory
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <button class="btn btn-sm btn-info">
                                                <i class="bi bi-clipboard-pulse me-1"></i>Manage
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-clipboard-pulse fa-2x text-gray-300"></i>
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
                                            Find Donors
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <a href="../donor_search.php" class="btn btn-sm btn-success">
                                                <i class="bi bi-search me-1"></i>Search
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-search fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Requests & Blood Inventory -->
                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Recent Blood Requests</h6>
                            </div>
                            <div class="card-body">
                                <?php if (empty($recentRequests)): ?>
                                    <div class="text-center py-4">
                                        <i class="bi bi-clipboard-x text-muted" style="font-size: 3rem;"></i>
                                        <p class="text-muted mt-2">No blood requests yet. Create your first request to get started.</p>
                                        <a href="../blood_request_create.php" class="btn btn-primary">
                                            <i class="bi bi-plus-circle me-2"></i>Create First Request
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Request ID</th>
                                                    <th>Patient Name</th>
                                                    <th>Blood Group</th>
                                                    <th>Units</th>
                                                    <th>Urgency</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($recentRequests as $request): ?>
                                                    <tr>
                                                        <td>#<?php echo htmlspecialchars($request['request_id']); ?></td>
                                                        <td><?php echo htmlspecialchars($request['patient_name'] ?? 'N/A'); ?></td>
                                                        <td>
                                                            <span class="badge bg-danger"><?php echo htmlspecialchars($request['blood_group']); ?></span>
                                                        </td>
                                                        <td><?php echo htmlspecialchars($request['units_needed']); ?></td>
                                                        <td>
                                                            <?php
                                                            $urgency = $request['urgency_level'] ?? 'Normal';
                                                            $badgeClass = $urgency === 'Critical' ? 'bg-danger' : ($urgency === 'Urgent' ? 'bg-warning' : 'bg-info');
                                                            ?>
                                                            <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($urgency); ?></span>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $status = $request['status'] ?? 'Pending';
                                                            $statusBadgeClass = $status === 'Fulfilled' ? 'bg-success' : ($status === 'In Progress' ? 'bg-warning' : 'bg-info');
                                                            ?>
                                                            <span class="badge <?php echo $statusBadgeClass; ?>"><?php echo htmlspecialchars($status); ?></span>
                                                        </td>
                                                        <td>
                                                            <button class="btn btn-sm btn-outline-primary">
                                                                <i class="bi bi-eye"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="text-center mt-3">
                                        <a href="../blood_request_history.php" class="btn btn-outline-primary">
                                            <i class="bi bi-list-ul me-1"></i>View All Requests
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Hospital Profile Summary -->
                    <div class="col-lg-4 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Hospital Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                        <i class="bi bi-hospital-fill" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                                <h6 class="text-center"><?php echo htmlspecialchars($hospitalProfile['hospital_name'] ?? 'Hospital Name'); ?></h6>
                                <p class="text-muted text-center mb-2">
                                    <i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($hospitalProfile['address'] ?? $currentUser['location']); ?>
                                </p>
                                <p class="text-muted text-center mb-0">
                                    <i class="bi bi-telephone me-1"></i><?php echo formatPhoneNumber($hospitalProfile['emergency_contact'] ?? $currentUser['phone']); ?>
                                </p>
                                <?php if (!empty($hospitalProfile['contact_person'])): ?>
                                    <p class="text-muted text-center mb-0">
                                        <i class="bi bi-person me-1"></i>Contact: <?php echo htmlspecialchars($hospitalProfile['contact_person']); ?>
                                    </p>
                                <?php endif; ?>
                                <?php if (!empty($hospitalProfile['license_number'])): ?>
                                    <p class="text-muted text-center mb-0">
                                        <i class="bi bi-card-text me-1"></i>License: <?php echo htmlspecialchars($hospitalProfile['license_number']); ?>
                                    </p>
                                <?php endif; ?>
                                <hr>
                                <div class="d-grid">
                                    <a href="../profile.php" class="btn btn-outline-primary">
                                        <i class="bi bi-pencil me-2"></i>Edit Hospital Info
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Blood Inventory Overview -->
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Blood Inventory Overview</h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <?php
                                    $bloodGroups = getBloodGroups();
                                    foreach ($bloodGroups as $group): ?>
                                        <div class="col-md-3 col-sm-6 mb-3">
                                            <div class="card border-primary">
                                                <div class="card-body">
                                                    <h5 class="card-title text-primary"><?php echo htmlspecialchars($group); ?></h5>
                                                    <p class="card-text">
                                                        <span class="badge bg-primary fs-6">0 Units</span>
                                                    </p>
                                                    <small class="text-muted">Low Stock</small>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="text-center mt-3">
                                    <button class="btn btn-primary">
                                        <i class="bi bi-clipboard-pulse me-2"></i>Manage Inventory
                                    </button>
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
