<?php
/**
 * Requester Dashboard
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require requester role
Auth::requireRole('Requester');

// Get current user
$currentUser = Auth::getCurrentUser();

// Get requester's blood requests
$requestsQuery = "SELECT * FROM blood_requests WHERE requester_id = ? ORDER BY created_at DESC LIMIT 5";
$recentRequests = $database->fetchAll($requestsQuery, [$currentUser['user_id']]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Requester Dashboard - BloodNet</title>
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
                            <i class="bi bi-list-ul me-1"></i>My Requests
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
                        <span>Requester Menu</span>
                    </h6>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../blood_request_create.php">
                                <i class="bi bi-plus-circle me-2"></i>New Request
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../blood_request_history.php">
                                <i class="bi bi-list-ul me-2"></i>My Requests
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../donor_search.php">
                                <i class="bi bi-search me-2"></i>Find Donors
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../profile.php">
                                <i class="bi bi-person-badge me-2"></i>My Profile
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
                    <h1 class="h2">Requester Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <a href="../blood_request_create.php" class="btn btn-sm btn-danger">
                                <i class="bi bi-plus-circle me-1"></i>New Blood Request
                            </a>
                        </div>
                    </div>
                </div>

                <?php displayMessage(); ?>

                <!-- Welcome Card -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card bg-gradient-info text-white">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h4 class="mb-1">Welcome, <?php echo htmlspecialchars($currentUser['name']); ?>!</h4>
                                        <p class="mb-0">Find blood donors quickly and efficiently. Your requests help save lives.</p>
                                    </div>
                                    <div class="col-auto">
                                        <div class="text-center">
                                            <i class="bi bi-heart-pulse-fill" style="font-size: 3rem;"></i>
                                            <div class="mt-2">
                                                <span class="badge bg-light text-dark fs-6"><?php echo htmlspecialchars($currentUser['blood_group']); ?></span>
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

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            My Requests
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo count($recentRequests); ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-list-ul fa-2x text-gray-300"></i>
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
                                            Emergency
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <a href="../blood_request_history.php" class="btn btn-sm btn-warning">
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
                </div>

                <!-- Recent Requests -->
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
                                                    <th>Blood Group</th>
                                                    <th>Units</th>
                                                    <th>Status</th>
                                                    <th>Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($recentRequests as $request): ?>
                                                    <tr>
                                                        <td>#<?php echo htmlspecialchars($request['request_id']); ?></td>
                                                        <td>
                                                            <span class="badge bg-danger"><?php echo htmlspecialchars($request['blood_group']); ?></span>
                                                        </td>
                                                        <td><?php echo htmlspecialchars($request['units_needed']); ?></td>
                                                        <td>
                                                            <?php
                                                            $status = $request['status'] ?? 'Pending';
                                                            $badgeClass = $status === 'Fulfilled' ? 'bg-success' : ($status === 'In Progress' ? 'bg-warning' : 'bg-info');
                                                            ?>
                                                            <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($status); ?></span>
                                                        </td>
                                                        <td><?php echo formatDate($request['created_at'], 'M d, Y'); ?></td>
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

                    <!-- Profile Summary -->
                    <div class="col-lg-4 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Profile Summary</h6>
                            </div>
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <div class="rounded-circle bg-info text-white d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                        <i class="bi bi-person-fill" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                                <h6 class="text-center"><?php echo htmlspecialchars($currentUser['name']); ?></h6>
                                <p class="text-muted text-center mb-2">
                                    <i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($currentUser['location']); ?>
                                </p>
                                <p class="text-muted text-center mb-0">
                                    <i class="bi bi-telephone me-1"></i><?php echo formatPhoneNumber($currentUser['phone']); ?>
                                </p>
                                <?php if (!empty($currentUser['email'])): ?>
                                    <p class="text-muted text-center mb-0">
                                        <i class="bi bi-envelope me-1"></i><?php echo htmlspecialchars($currentUser['email']); ?>
                                    </p>
                                <?php endif; ?>
                                <hr>
                                <div class="d-grid">
                                    <a href="../profile.php" class="btn btn-outline-primary">
                                        <i class="bi bi-person-badge me-2"></i>Edit Profile
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Help Section -->
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">How It Works</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 text-center mb-3">
                                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-2" style="width: 60px; height: 60px;">
                                            <span style="font-size: 1.5rem; font-weight: bold;">1</span>
                                        </div>
                                        <h6>Create Request</h6>
                                        <p class="text-muted small">Fill out the blood request form with required details</p>
                                    </div>
                                    <div class="col-md-3 text-center mb-3">
                                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-2" style="width: 60px; height: 60px;">
                                            <span style="font-size: 1.5rem; font-weight: bold;">2</span>
                                        </div>
                                        <h6>Find Donors</h6>
                                        <p class="text-muted small">System matches your request with available donors</p>
                                    </div>
                                    <div class="col-md-3 text-center mb-3">
                                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-2" style="width: 60px; height: 60px;">
                                            <span style="font-size: 1.5rem; font-weight: bold;">3</span>
                                        </div>
                                        <h6>Contact Donors</h6>
                                        <p class="text-muted small">Reach out to matched donors directly</p>
                                    </div>
                                    <div class="col-md-3 text-center mb-3">
                                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-2" style="width: 60px; height: 60px;">
                                            <span style="font-size: 1.5rem; font-weight: bold;">4</span>
                                        </div>
                                        <h6>Save Lives</h6>
                                        <p class="text-muted small">Complete the donation process and update status</p>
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
    <script>
        function createNewRequest() {
            window.location.href = '../blood_request_create.php';
        }
    </script>
</body>
</html>
