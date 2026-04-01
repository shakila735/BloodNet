<?php
/**
 * Admin Audit Logs
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require admin role
Auth::requireRole('Admin');

// Get current user
$currentUser = Auth::getCurrentUser();

// Get pagination and filter parameters
$page = max(1, (int)($_GET['page'] ?? 1));
$filters = [
    'action' => cleanInput($_GET['action'] ?? ''),
    'admin_id' => cleanInput($_GET['admin_id'] ?? ''),
    'date_from' => cleanInput($_GET['date_from'] ?? ''),
    'date_to' => cleanInput($_GET['date_to'] ?? '')
];

// Remove empty filters
$filters = array_filter($filters, function($value) {
    return $value !== '';
});

// Get audit logs data
$logsData = getAdminAuditLogs($database, $page, 20, $filters);
$logs = $logsData['logs'];
$pagination = [
    'current_page' => $logsData['page'],
    'total_pages' => $logsData['total_pages'],
    'total_items' => $logsData['total'],
    'has_prev' => $logsData['page'] > 1,
    'has_next' => $logsData['page'] < $logsData['total_pages'],
    'prev_page' => $logsData['page'] - 1,
    'next_page' => $logsData['page'] + 1
];

// Get filter options
$actions = array_merge(['' => 'All Actions'], [
    'LOGIN' => 'User Login',
    'LOGOUT' => 'User Logout',
    'VERIFY_DONOR' => 'Verify Donor',
    'UNVERIFY_DONOR' => 'Unverify Donor',
    'ACTIVATE_USER' => 'Activate User',
    'DEACTIVATE_USER' => 'Deactivate User',
    'UPDATE_REQUEST_STATUS' => 'Update Request Status'
]);

// Get admin users for filter
$adminUsers = $database->fetchAll(
    "SELECT u.user_id, u.name 
     FROM users u 
     JOIN roles r ON u.role_id = r.role_id 
     WHERE r.role_name = 'Admin' AND u.is_active = 1 
     ORDER BY u.name"
);
$adminOptions = array_merge(['' => 'All Admins'], array_column($adminUsers, 'name', 'user_id'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Logs - BloodNet Admin</title>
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
                        <a class="nav-link active" href="admin_audit.php">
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
                            <a class="nav-link active" href="admin_audit.php">
                                <i class="bi bi-journal-text me-2"></i>Audit Logs
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Audit Logs</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportLogs()">
                                <i class="bi bi-download me-1"></i>Export
                            </button>
                        </div>
                    </div>
                </div>

                <?php displayMessage(); ?>

                <!-- Filters -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="admin_audit.php" class="row g-3">
                            <div class="col-md-3">
                                <label for="action" class="form-label">Action</label>
                                <select class="form-select" id="action" name="action">
                                    <?php foreach ($actions as $value => $label): ?>
                                        <option value="<?php echo $value; ?>" 
                                                <?php echo ($filters['action'] ?? '') === $value ? 'selected' : ''; ?>>
                                            <?php echo $label; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="admin_id" class="form-label">Admin</label>
                                <select class="form-select" id="admin_id" name="admin_id">
                                    <?php foreach ($adminOptions as $value => $label): ?>
                                        <option value="<?php echo $value; ?>" 
                                                <?php echo ($filters['admin_id'] ?? '') === $value ? 'selected' : ''; ?>>
                                            <?php echo $label; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="date_from" class="form-label">From Date</label>
                                <input type="date" class="form-control" id="date_from" name="date_from" 
                                       value="<?php echo htmlspecialchars($filters['date_from'] ?? ''); ?>">
                            </div>
                            <div class="col-md-2">
                                <label for="date_to" class="form-label">To Date</label>
                                <input type="date" class="form-control" id="date_to" name="date_to" 
                                       value="<?php echo htmlspecialchars($filters['date_to'] ?? ''); ?>">
                            </div>
                            <div class="col-md-2">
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

                <!-- Audit Logs Table -->
                <div class="card">
                    <div class="card-body">
                        <?php if (empty($logs)): ?>
                            <div class="text-center py-4">
                                <i class="bi bi-journal-text text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">No audit logs found matching your criteria.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Date/Time</th>
                                            <th>Admin</th>
                                            <th>Action</th>
                                            <th>Target User</th>
                                            <th>Description</th>
                                            <th>IP Address</th>
                                            <th>Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($logs as $log): ?>
                                            <tr>
                                                <td>
                                                    <div><?php echo formatDate($log['created_at'], 'M d, Y'); ?></div>
                                                    <small class="text-muted"><?php echo date('H:i:s', strtotime($log['created_at'])); ?></small>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px; font-size: 12px;">
                                                            <?php echo strtoupper(substr($log['admin_name'], 0, 1)); ?>
                                                        </div>
                                                        <div>
                                                            <div class="fw-medium"><?php echo htmlspecialchars($log['admin_name']); ?></div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info"><?php echo htmlspecialchars($log['action']); ?></span>
                                                </td>
                                                <td>
                                                    <?php if (!empty($log['target_user_name'])): ?>
                                                        <?php echo htmlspecialchars($log['target_user_name']); ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">N/A</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div><?php echo htmlspecialchars($log['description']); ?></div>
                                                </td>
                                                <td>
                                                    <code><?php echo htmlspecialchars($log['ip_address'] ?? 'Unknown'); ?></code>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-outline-info" 
                                                            onclick="viewLogDetails(<?php echo $log['log_id']; ?>)"
                                                            title="View Details">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <?php if ($pagination['total_pages'] > 1): ?>
                                <nav aria-label="Audit logs pagination">
                                    <ul class="pagination justify-content-center">
                                        <?php if ($pagination['has_prev']): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?php echo $pagination['prev_page']; ?><?php foreach ($filters as $key => $value): echo "&$key=" . urlencode($value); endforeach; ?>">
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
                                                <a class="page-link" href="?page=<?php echo $i; ?><?php foreach ($filters as $key => $value): echo "&$key=" . urlencode($value); endforeach; ?>">
                                                    <?php echo $i; ?>
                                                </a>
                                            </li>
                                        <?php endfor; ?>

                                        <?php if ($pagination['has_next']): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?php echo $pagination['next_page']; ?><?php foreach ($filters as $key => $value): echo "&$key=" . urlencode($value); endforeach; ?>">
                                                    Next <i class="bi bi-chevron-right"></i>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            <?php endif; ?>

                            <div class="text-muted mt-3">
                                Showing <?php echo count($logs); ?> of <?php echo $pagination['total_items']; ?> audit logs
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Log Details Modal -->
    <div class="modal fade" id="logDetailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Audit Log Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="logDetailsContent">
                    <div class="text-center">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script>
        function exportLogs() {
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
            a.download = 'audit_logs_export.csv';
            a.click();
            window.URL.revokeObjectURL(url);
        }

        function viewLogDetails(logId) {
            const modal = new bootstrap.Modal(document.getElementById('logDetailsModal'));
            const content = document.getElementById('logDetailsContent');
            
            // Show loading
            content.innerHTML = `
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            `;
            
            modal.show();
            
            // Find the log data from the table
            const logData = <?php echo json_encode($logs); ?>.find(log => log.log_id == logId);
            
            if (logData) {
                content.innerHTML = formatLogDetails(logData);
            } else {
                content.innerHTML = `<div class="alert alert-danger">Log details not found</div>`;
            }
        }

        function formatLogDetails(log) {
            return `
                <div class="row">
                    <div class="col-md-6">
                        <h6>Basic Information</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Log ID:</strong></td><td>#${log.log_id}</td></tr>
                            <tr><td><strong>Date/Time:</strong></td><td>${new Date(log.created_at).toLocaleString()}</td></tr>
                            <tr><td><strong>Action:</strong></td><td><span class="badge bg-info">${log.action}</span></td></tr>
                            <tr><td><strong>Description:</strong></td><td>${log.description}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>User Information</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Admin:</strong></td><td>${log.admin_name}</td></tr>
                            <tr><td><strong>Target User:</strong></td><td>${log.target_user_name || 'N/A'}</td></tr>
                            <tr><td><strong>IP Address:</strong></td><td><code>${log.ip_address || 'Unknown'}</code></td></tr>
                            <tr><td><strong>User Agent:</strong></td><td><small>${log.user_agent || 'Unknown'}</small></td></tr>
                        </table>
                    </div>
                </div>
            `;
        }

        // Set today's date as default for date_to filter
        document.addEventListener('DOMContentLoaded', function() {
            const dateToInput = document.getElementById('date_to');
            if (!dateToInput.value) {
                const today = new Date().toISOString().split('T')[0];
                dateToInput.value = today;
            }
        });
    </script>
</body>
</html>
