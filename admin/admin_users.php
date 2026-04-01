<?php
/**
 * Admin Users Management
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require admin role
Auth::requireRole('Admin');

// Get current user
$currentUser = Auth::getCurrentUser();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        redirect('admin_users.php', 'Invalid request', 'error');
    }
    
    $action = $_POST['action'] ?? '';
    $userId = (int)($_POST['user_id'] ?? 0);
    
    if ($action === 'toggle_status') {
        $activate = isset($_POST['activate']) && $_POST['activate'] === '1';
        $result = toggleUserStatus($database, $userId, $currentUser['user_id'], $activate);
        
        if ($result['success']) {
            $message = $activate ? 'User activated successfully' : 'User deactivated successfully';
            redirect('admin_users.php', $message, 'success');
        } else {
            redirect('admin_users.php', $result['error'] ?? 'Failed to update user status', 'error');
        }
    } elseif ($action === 'verify_donor') {
        $verify = isset($_POST['verify']) && $_POST['verify'] === '1';
        $result = verifyDonor($database, $userId, $currentUser['user_id'], $verify);
        
        if ($result['success']) {
            $message = $verify ? 'Donor verified successfully' : 'Donor verification removed';
            redirect('admin_users.php', $message, 'success');
        } else {
            redirect('admin_users.php', $result['error'] ?? 'Failed to update donor verification', 'error');
        }
    }
}

// Get pagination and filter parameters
$page = max(1, (int)($_GET['page'] ?? 1));
$search = cleanInput($_GET['search'] ?? '');
$filters = [
    'role' => cleanInput($_GET['role'] ?? ''),
    'blood_group' => cleanInput($_GET['blood_group'] ?? ''),
    'is_active' => $_GET['is_active'] !== '' ? (int)$_GET['is_active'] : null,
    'verification_status' => cleanInput($_GET['verification_status'] ?? '')
];

// Remove empty filters
$filters = array_filter($filters, function($value) {
    return $value !== '' && $value !== null;
});

// Get users data
$usersData = getAllUsers($database, $page, $filters, $search, 15);
$users = $usersData['users'];
$pagination = [
    'current_page' => $usersData['page'],
    'total_pages' => $usersData['total_pages'],
    'total_items' => $usersData['total'],
    'has_prev' => $usersData['page'] > 1,
    'has_next' => $usersData['page'] < $usersData['total_pages'],
    'prev_page' => $usersData['page'] - 1,
    'next_page' => $usersData['page'] + 1
];

// Get filter options
$roles = array_merge(['' => 'All Roles'], getRoles());
$bloodGroups = array_merge(['' => 'All Blood Groups'], getBloodGroups());
$verificationStatuses = array_merge(['' => 'All Statuses'], getVerificationStatuses());
$activeStatuses = ['' => 'All Status', '1' => 'Active', '0' => 'Inactive'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - BloodNet Admin</title>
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
                        <a class="nav-link" href="dashboard.php">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="admin_users.php">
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
                            <a class="nav-link" href="dashboard.php">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="admin_users.php">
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
                    <h1 class="h2">Manage Users</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportUsers()">
                                <i class="bi bi-download me-1"></i>Export
                            </button>
                        </div>
                    </div>
                </div>

                <?php displayMessage(); ?>

                <!-- Filters -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="admin_users.php" class="row g-3">
                            <div class="col-md-3">
                                <label for="search" class="form-label">Search</label>
                                <input type="text" class="form-control" id="search" name="search" 
                                       value="<?php echo htmlspecialchars($search); ?>" 
                                       placeholder="Name, Phone, Email">
                            </div>
                            <div class="col-md-2">
                                <label for="role" class="form-label">Role</label>
                                <select class="form-select" id="role" name="role">
                                    <?php foreach ($roles as $value => $label): ?>
                                        <option value="<?php echo $value; ?>" 
                                                <?php echo ($filters['role'] ?? '') === $value ? 'selected' : ''; ?>>
                                            <?php echo $label; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="blood_group" class="form-label">Blood Group</label>
                                <select class="form-select" id="blood_group" name="blood_group">
                                    <?php foreach ($bloodGroups as $value => $label): ?>
                                        <option value="<?php echo $value; ?>" 
                                                <?php echo ($filters['blood_group'] ?? '') === $value ? 'selected' : ''; ?>>
                                            <?php echo $label; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="verification_status" class="form-label">Verification</label>
                                <select class="form-select" id="verification_status" name="verification_status">
                                    <?php foreach ($verificationStatuses as $value => $label): ?>
                                        <option value="<?php echo $value; ?>" 
                                                <?php echo ($filters['verification_status'] ?? '') === $value ? 'selected' : ''; ?>>
                                            <?php echo $label; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="is_active" class="form-label">Status</label>
                                <select class="form-select" id="is_active" name="is_active">
                                    <?php foreach ($activeStatuses as $value => $label): ?>
                                        <option value="<?php echo $value; ?>" 
                                                <?php echo ($filters['is_active'] ?? '') === $value ? 'selected' : ''; ?>>
                                            <?php echo $label; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-1">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-search me-1"></i>Filter
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="card">
                    <div class="card-body">
                        <?php if (empty($users)): ?>
                            <div class="text-center py-4">
                                <i class="bi bi-people text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">No users found matching your criteria.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Name</th>
                                            <th>Role</th>
                                            <th>Contact</th>
                                            <th>Blood Group</th>
                                            <th>Location</th>
                                            <th>Verification</th>
                                            <th>Status</th>
                                            <th>Joined</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($users as $user): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                                            <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                                                        </div>
                                                        <div>
                                                            <div class="fw-medium"><?php echo htmlspecialchars($user['name']); ?></div>
                                                            <small class="text-muted">ID: <?php echo $user['user_id']; ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info"><?php echo htmlspecialchars($user['role_name']); ?></span>
                                                </td>
                                                <td>
                                                    <div><?php echo formatPhoneNumber($user['phone']); ?></div>
                                                    <?php if (!empty($user['email'])): ?>
                                                        <small class="text-muted"><?php echo htmlspecialchars($user['email']); ?></small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if (!empty($user['blood_group'])): ?>
                                                        <span class="badge bg-danger"><?php echo htmlspecialchars($user['blood_group']); ?></span>
                                                    <?php else: ?>
                                                        <span class="text-muted">N/A</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($user['location']); ?></td>
                                                <td>
                                                    <?php if ($user['role_name'] === 'Donor'): ?>
                                                        <?php echo formatVerificationBadge($user['verification_status']); ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">N/A</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo formatActiveStatusBadge($user['is_active']); ?></td>
                                                <td><?php echo formatDate($user['created_at'], 'M d, Y'); ?></td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <?php if ($user['role_name'] === 'Donor'): ?>
                                                            <?php if ($user['verification_status'] === 'Pending'): ?>
                                                                <form method="POST" style="display: inline;">
                                                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                                    <input type="hidden" name="action" value="verify_donor">
                                                                    <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                                                    <input type="hidden" name="verify" value="1">
                                                                    <button type="submit" class="btn btn-success" title="Verify Donor">
                                                                        <i class="bi bi-check-circle"></i>
                                                                    </button>
                                                                </form>
                                                            <?php elseif ($user['verification_status'] === 'Verified'): ?>
                                                                <form method="POST" style="display: inline;">
                                                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                                    <input type="hidden" name="action" value="verify_donor">
                                                                    <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                                                    <input type="hidden" name="verify" value="0">
                                                                    <button type="submit" class="btn btn-warning" title="Unverify Donor">
                                                                        <i class="bi bi-x-circle"></i>
                                                                    </button>
                                                                </form>
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                        
                                                        <?php if ($user['is_active']): ?>
                                                            <form method="POST" style="display: inline;">
                                                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                                <input type="hidden" name="action" value="toggle_status">
                                                                <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                                                <input type="hidden" name="activate" value="0">
                                                                <button type="submit" class="btn btn-danger" title="Deactivate User" 
                                                                        onclick="return confirm('Are you sure you want to deactivate this user?')">
                                                                    <i class="bi bi-person-x"></i>
                                                                </button>
                                                            </form>
                                                        <?php else: ?>
                                                            <form method="POST" style="display: inline;">
                                                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                                <input type="hidden" name="action" value="toggle_status">
                                                                <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                                                <input type="hidden" name="activate" value="1">
                                                                <button type="submit" class="btn btn-success" title="Activate User">
                                                                    <i class="bi bi-person-check"></i>
                                                                </button>
                                                            </form>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <?php if ($pagination['total_pages'] > 1): ?>
                                <nav aria-label="Users pagination">
                                    <ul class="pagination justify-content-center">
                                        <?php if ($pagination['has_prev']): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?php echo $pagination['prev_page']; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php foreach ($filters as $key => $value): echo "&$key=" . urlencode($value); endforeach; ?>">
                                                    <i class="bi bi-chevron-left"></i> Previous
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <?php
                                        $startPage = max(1, $pagination['current_page'] - 2);
                                        $endPage = min($pagination['total_pages'], $pagination['current_page'] + 2);
                                        
                                        for ($i = $startPage; $i <= $endPage; $i++):
                                        ?>
                                            <li class="page-item <?php echo $i === $pagination['current_page'] ? 'active' : ''; ?>">
                                                <a class="page-link" href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php foreach ($filters as $key => $value): echo "&$key=" . urlencode($value); endforeach; ?>">
                                                    <?php echo $i; ?>
                                                </a>
                                            </li>
                                        <?php endfor; ?>

                                        <?php if ($pagination['has_next']): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?php echo $pagination['next_page']; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php foreach ($filters as $key => $value): echo "&$key=" . urlencode($value); endforeach; ?>">
                                                    Next <i class="bi bi-chevron-right"></i>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            <?php endif; ?>

                            <div class="text-muted mt-3">
                                Showing <?php echo count($users); ?> of <?php echo $pagination['total_items']; ?> users
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div class="modal fade" id="confirmModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p id="confirmMessage">Are you sure you want to proceed?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmBtn">Confirm</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script>
        function exportUsers() {
            // Simple CSV export functionality
            const table = document.querySelector('table');
            const rows = Array.from(table.querySelectorAll('tr'));
            
            const csv = rows.map(row => {
                const cells = Array.from(row.querySelectorAll('td, th'));
                return cells.map(cell => cell.textContent.trim()).join(',');
            }).join('\n');
            
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'users_export.csv';
            a.click();
            window.URL.revokeObjectURL(url);
        }
    </script>
</body>
</html>
