<?php
/**
 * Admin Blood Requests Management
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
        redirect('admin_requests.php', 'Invalid request', 'error');
    }
    
    $action = $_POST['action'] ?? '';
    $requestId = (int)($_POST['request_id'] ?? 0);
    
    if ($action === 'update_status') {
        $newStatus = cleanInput($_POST['new_status'] ?? '');
        
        if (in_array($newStatus, getRequestStatuses())) {
            try {
                // Get current status for logging
                $currentRequest = $database->fetch("SELECT request_status FROM blood_requests WHERE request_id = ?", [$requestId]);
                
                if ($currentRequest) {
                    // Update request status
                    $query = "UPDATE blood_requests SET request_status = ?, updated_at = CURRENT_TIMESTAMP WHERE request_id = ?";
                    $database->query($query, [$newStatus, $requestId]);
                    
                    // Log status change
                    $historyQuery = "INSERT INTO request_status_history (request_id, old_status, new_status, changed_by, change_notes) 
                                    VALUES (?, ?, ?, ?, ?)";
                    $database->query($historyQuery, [
                        $requestId,
                        $currentRequest['request_status'],
                        $newStatus,
                        $currentUser['user_id'],
                        'Status updated by admin'
                    ]);
                    
                    // Log admin action
                    $logQuery = "INSERT INTO admin_audit_logs (admin_id, action, description, ip_address, user_agent) 
                                VALUES (?, ?, ?, ?, ?)";
                    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
                    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;
                    
                    $database->query($logQuery, [
                        $currentUser['user_id'],
                        'UPDATE_REQUEST_STATUS',
                        "Request #$requestId status updated to $newStatus",
                        $ipAddress,
                        $userAgent
                    ]);
                    
                    redirect('admin_requests.php', 'Request status updated successfully', 'success');
                } else {
                    redirect('admin_requests.php', 'Request not found', 'error');
                }
            } catch (Exception $e) {
                error_log("Update request status error: " . $e->getMessage());
                redirect('admin_requests.php', 'Failed to update request status', 'error');
            }
        } else {
            redirect('admin_requests.php', 'Invalid status', 'error');
        }
    }
}

// Get pagination and filter parameters
$page = max(1, (int)($_GET['page'] ?? 1));
$filters = [
    'status' => cleanInput($_GET['status'] ?? ''),
    'blood_group' => cleanInput($_GET['blood_group'] ?? ''),
    'urgency_level' => cleanInput($_GET['urgency_level'] ?? '')
];

// Remove empty filters
$filters = array_filter($filters, function($value) {
    return $value !== '';
});

// Get requests data
$requestsData = getAllBloodRequests($database, $page, $filters, 15);
$requests = $requestsData['requests'];
$pagination = [
    'current_page' => $requestsData['page'],
    'total_pages' => $requestsData['total_pages'],
    'total_items' => $requestsData['total'],
    'has_prev' => $requestsData['page'] > 1,
    'has_next' => $requestsData['page'] < $requestsData['total_pages'],
    'prev_page' => $requestsData['page'] - 1,
    'next_page' => $requestsData['page'] + 1
];

// Get filter options
$statuses = array_merge(['' => 'All Statuses'], array_combine(getRequestStatuses(), getRequestStatuses()));
$bloodGroups = array_merge(['' => 'All Blood Groups'], getBloodGroups());
$urgencyLevels = array_merge(['' => 'All Urgencies'], getUrgencyLevels());
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Requests - BloodNet Admin</title>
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
                        <a class="nav-link active" href="admin_requests.php">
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
                            <a class="nav-link" href="admin_users.php">
                                <i class="bi bi-people me-2"></i>Manage Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="admin_requests.php">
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
                    <h1 class="h2">Blood Requests</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportRequests()">
                                <i class="bi bi-download me-1"></i>Export
                            </button>
                        </div>
                    </div>
                </div>

                <?php displayMessage(); ?>

                <!-- Filters -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="admin_requests.php" class="row g-3">
                            <div class="col-md-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <?php foreach ($statuses as $value => $label): ?>
                                        <option value="<?php echo $value; ?>" 
                                                <?php echo ($filters['status'] ?? '') === $value ? 'selected' : ''; ?>>
                                            <?php echo $label; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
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
                            <div class="col-md-3">
                                <label for="urgency_level" class="form-label">Urgency Level</label>
                                <select class="form-select" id="urgency_level" name="urgency_level">
                                    <?php foreach ($urgencyLevels as $value => $label): ?>
                                        <option value="<?php echo $value; ?>" 
                                                <?php echo ($filters['urgency_level'] ?? '') === $value ? 'selected' : ''; ?>>
                                            <?php echo $label; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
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

                <!-- Requests Table -->
                <div class="card">
                    <div class="card-body">
                        <?php if (empty($requests)): ?>
                            <div class="text-center py-4">
                                <i class="bi bi-clipboard2-pulse text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">No blood requests found matching your criteria.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Request ID</th>
                                            <th>Requester</th>
                                            <th>Blood Group</th>
                                            <th>Units</th>
                                            <th>Needed Date</th>
                                            <th>Location</th>
                                            <th>Urgency</th>
                                            <th>Status</th>
                                            <th>Responses</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($requests as $request): ?>
                                            <tr>
                                                <td>
                                                    <span class="badge bg-primary">#<?php echo $request['request_id']; ?></span>
                                                </td>
                                                <td>
                                                    <div>
                                                        <div class="fw-medium"><?php echo htmlspecialchars($request['requester_name']); ?></div>
                                                        <small class="text-muted">
                                                            <?php echo htmlspecialchars($request['requester_role']); ?> • 
                                                            <?php echo formatPhoneNumber($request['requester_phone']); ?>
                                                        </small>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-danger"><?php echo htmlspecialchars($request['blood_group']); ?></span>
                                                </td>
                                                <td><?php echo $request['units_needed']; ?></td>
                                                <td>
                                                    <div><?php echo formatDate($request['needed_date'], 'M d, Y'); ?></div>
                                                    <?php 
                                                    $daysUntil = (new DateTime($request['needed_date']))->diff(new DateTime())->days;
                                                    if ($daysUntil < 0) {
                                                        echo '<small class="text-danger">Overdue</small>';
                                                    } elseif ($daysUntil === 0) {
                                                        echo '<small class="text-warning">Today</small>';
                                                    } elseif ($daysUntil <= 3) {
                                                        echo "<small class='text-warning'>$daysUntil days</small>";
                                                    } else {
                                                        echo "<small class='text-muted'>$daysUntil days</small>";
                                                    }
                                                    ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($request['location']); ?></td>
                                                <td><?php echo formatUrgencyBadge($request['urgency_level']); ?></td>
                                                <td><?php echo formatRequestStatusBadge($request['request_status']); ?></td>
                                                <td>
                                                    <div class="text-center">
                                                        <div class="fw-medium"><?php echo $request['response_count']; ?></div>
                                                        <?php if ($request['response_count'] > 0): ?>
                                                            <small class="text-success">
                                                                <?php echo $request['accepted_count']; ?> accepted
                                                            </small>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <button type="button" class="btn btn-info" title="View Details" 
                                                                onclick="viewRequestDetails(<?php echo $request['request_id']; ?>)">
                                                            <i class="bi bi-eye"></i>
                                                        </button>
                                                        
                                                        <?php if ($request['request_status'] !== 'Completed' && $request['request_status'] !== 'Cancelled'): ?>
                                                            <button type="button" class="btn btn-warning dropdown-toggle" data-bs-toggle="dropdown" title="Update Status">
                                                                <i class="bi bi-pencil"></i>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <?php foreach (getRequestStatuses() as $status): ?>
                                                                    <?php if ($status !== $request['request_status']): ?>
                                                                        <li>
                                                                            <form method="POST" style="margin: 0;">
                                                                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                                                <input type="hidden" name="action" value="update_status">
                                                                                <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                                                                                <input type="hidden" name="new_status" value="<?php echo $status; ?>">
                                                                                <button type="submit" class="dropdown-item">
                                                                                    <i class="bi bi-circle me-2"></i><?php echo $status; ?>
                                                                                </button>
                                                                            </form>
                                                                        </li>
                                                                    <?php endif; ?>
                                                                <?php endforeach; ?>
                                                            </ul>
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
                                <nav aria-label="Requests pagination">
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
                                Showing <?php echo count($requests); ?> of <?php echo $pagination['total_items']; ?> requests
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Request Details Modal -->
    <div class="modal fade" id="requestDetailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Request Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="requestDetailsContent">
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
        function exportRequests() {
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
            a.download = 'blood_requests_export.csv';
            a.click();
            window.URL.revokeObjectURL(url);
        }

        function viewRequestDetails(requestId) {
            const modal = new bootstrap.Modal(document.getElementById('requestDetailsModal'));
            const content = document.getElementById('requestDetailsContent');
            
            // Show loading
            content.innerHTML = `
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            `;
            
            modal.show();
            
            // Fetch request details
            fetch(`get_request_details.php?id=${requestId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        content.innerHTML = formatRequestDetails(data.request);
                    } else {
                        content.innerHTML = `<div class="alert alert-danger">${data.error}</div>`;
                    }
                })
                .catch(error => {
                    content.innerHTML = `<div class="alert alert-danger">Failed to load request details</div>`;
                });
        }

        function formatRequestDetails(request) {
            return `
                <div class="row">
                    <div class="col-md-6">
                        <h6>Request Information</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Request ID:</strong></td><td>#${request.request_id}</td></tr>
                            <tr><td><strong>Blood Group:</strong></td><td><span class="badge bg-danger">${request.blood_group}</span></td></tr>
                            <tr><td><strong>Units Needed:</strong></td><td>${request.units_needed}</td></tr>
                            <tr><td><strong>Needed Date:</strong></td><td>${new Date(request.needed_date).toLocaleDateString()}</td></tr>
                            <tr><td><strong>Urgency:</strong></td><td>${request.urgency_level}</td></tr>
                            <tr><td><strong>Status:</strong></td><td><span class="badge bg-warning">${request.request_status}</span></td></tr>
                            <tr><td><strong>Created:</strong></td><td>${new Date(request.created_at).toLocaleDateString()}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Requester Information</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Name:</strong></td><td>${request.requester_name}</td></tr>
                            <tr><td><strong>Role:</strong></td><td>${request.requester_role}</td></tr>
                            <tr><td><strong>Phone:</strong></td><td>${request.requester_phone}</td></tr>
                            <tr><td><strong>Location:</strong></td><td>${request.location}</td></tr>
                            <tr><td><strong>Contact Person:</strong></td><td>${request.contact_person}</td></tr>
                            ${request.hospital_name ? `<tr><td><strong>Hospital:</strong></td><td>${request.hospital_name}</td></tr>` : ''}
                        </table>
                    </div>
                </div>
                ${request.medical_notes ? `
                    <div class="mt-3">
                        <h6>Medical Notes</h6>
                        <p class="text-muted">${request.medical_notes}</p>
                    </div>
                ` : ''}
            `;
        }
    </script>
</body>
</html>
