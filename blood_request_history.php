<?php
/**
 * Blood Request History Page
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Require requester or hospital role
if (!Auth::isRequester() && !Auth::isHospital()) {
    Auth::requireRole('Requester'); // This will trigger the 403 error
}

// Get current user
$currentUser = Auth::getCurrentUser();

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$itemsPerPage = 10;
$offset = ($page - 1) * $itemsPerPage;

// Status filter
$statusFilter = $_GET['status'] ?? 'all';

try {
    // Build base query
    $whereConditions = ["br.requester_id = ?"];
    $params = [$currentUser['user_id']];
    
    if ($statusFilter !== 'all') {
        $whereConditions[] = "br.request_status = ?";
        $params[] = $statusFilter;
    }
    
    $whereClause = implode(' AND ', $whereConditions);
    
    // Get total count for pagination
    $countQuery = "SELECT COUNT(*) as total FROM blood_requests br WHERE $whereClause";
    $countResult = $database->fetch($countQuery, $params);
    $totalItems = $countResult['total'];
    
    // Get pagination data
    $pagination = getPaginationData($page, $totalItems, $itemsPerPage);
    
    // Get requests with pagination
    $requestsQuery = "SELECT br.*, 
                             (SELECT COUNT(*) FROM request_responses rr WHERE rr.request_id = br.request_id) as response_count,
                             (SELECT COUNT(*) FROM request_responses rr WHERE rr.request_id = br.request_id AND rr.response_status = 'Accepted') as accepted_count
                      FROM blood_requests br 
                      WHERE $whereClause
                      ORDER BY br.created_at DESC 
                      LIMIT ? OFFSET ?";
    
    $requests = $database->fetchAll($requestsQuery, [...$params, $itemsPerPage, $pagination['offset']]);
    
} catch (Exception $e) {
    error_log("Request history error: " . $e->getMessage());
    $_SESSION['message'] = 'Failed to load request history';
    $_SESSION['message_type'] = 'error';
    $requests = [];
    $pagination = getPaginationData(1, 0, $itemsPerPage);
}

$pageTitle = "Blood Request History";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - BloodNet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="fas fa-history me-2"></i>
                                Blood Request History
                            </h4>
                            <div>
                                <a href="blood_request_create.php" class="btn btn-light btn-sm">
                                    <i class="fas fa-plus me-1"></i> New Request
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php displayMessage(); ?>
                        
                        <!-- Status Filter -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <form method="GET" action="">
                                    <div class="input-group">
                                        <label for="status" class="input-group-text">Filter by Status:</label>
                                        <select class="form-select" id="status" name="status" onchange="this.form.submit()">
                                            <option value="all" <?php echo ($statusFilter === 'all') ? 'selected' : ''; ?>>All Requests</option>
                                            <option value="Pending" <?php echo ($statusFilter === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                            <option value="Accepted" <?php echo ($statusFilter === 'Accepted') ? 'selected' : ''; ?>>Accepted</option>
                                            <option value="Completed" <?php echo ($statusFilter === 'Completed') ? 'selected' : ''; ?>>Completed</option>
                                            <option value="Cancelled" <?php echo ($statusFilter === 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                        <?php if ($statusFilter !== 'all'): ?>
                                            <a href="blood_request_history.php" class="btn btn-outline-secondary">Clear</a>
                                        <?php endif; ?>
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <div class="mt-2 mt-md-0">
                                    <span class="text-muted">
                                        Showing <?php echo count($requests); ?> of <?php echo $totalItems; ?> requests
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Requests Table -->
                        <?php if (empty($requests)): ?>
                            <div class="alert alert-info text-center">
                                <i class="fas fa-info-circle me-2"></i>
                                <?php if ($statusFilter === 'all'): ?>
                                    No blood requests found. <a href="blood_request_create.php" class="alert-link">Create your first request</a>.
                                <?php else: ?>
                                    No requests found with status "<?php echo htmlspecialchars($statusFilter); ?>".
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Request ID</th>
                                            <th>Blood Group</th>
                                            <th>Units</th>
                                            <th>Needed By</th>
                                            <th>Location</th>
                                            <th>Status</th>
                                            <th>Responses</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($requests as $request): ?>
                                            <tr>
                                                <td>
                                                    <span class="badge bg-secondary">#<?php echo $request['request_id']; ?></span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-danger"><?php echo htmlspecialchars($request['blood_group']); ?></span>
                                                </td>
                                                <td><?php echo $request['units_needed']; ?></td>
                                                <td><?php echo formatDate($request['needed_date']); ?></td>
                                                <td><?php echo htmlspecialchars($request['location']); ?></td>
                                                <td>
                                                    <?php
                                                    $statusColors = [
                                                        'Pending' => 'warning',
                                                        'Accepted' => 'info',
                                                        'Completed' => 'success',
                                                        'Cancelled' => 'danger'
                                                    ];
                                                    $color = $statusColors[$request['request_status']] ?? 'secondary';
                                                    ?>
                                                    <span class="badge bg-<?php echo $color; ?>">
                                                        <?php echo htmlspecialchars($request['request_status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="badge bg-primary me-1"><?php echo $request['response_count']; ?></span>
                                                        <?php if ($request['accepted_count'] > 0): ?>
                                                            <span class="badge bg-success"><?php echo $request['accepted_count']; ?> accepted</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <button type="button" class="btn btn-outline-primary" 
                                                                data-bs-toggle="modal" data-bs-target="#requestModal<?php echo $request['request_id']; ?>">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <?php if ($request['request_status'] === 'Pending'): ?>
                                                            <button type="button" class="btn btn-outline-danger" 
                                                                    onclick="confirmCancel(<?php echo $request['request_id']; ?>)">
                                                                <i class="fas fa-times"></i>
                                                            </button>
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
                                <nav aria-label="Request history pagination">
                                    <ul class="pagination justify-content-center">
                                        <?php if ($pagination['has_prev']): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?php echo $pagination['prev_page']; ?>&status=<?php echo $statusFilter; ?>">
                                                    <i class="fas fa-chevron-left"></i> Previous
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                        
                                        <?php
                                        $startPage = max(1, $pagination['current_page'] - 2);
                                        $endPage = min($pagination['total_pages'], $pagination['current_page'] + 2);
                                        
                                        for ($i = $startPage; $i <= $endPage; $i++):
                                        ?>
                                            <li class="page-item <?php echo ($i === $pagination['current_page']) ? 'active' : ''; ?>">
                                                <a class="page-link" href="?page=<?php echo $i; ?>&status=<?php echo $statusFilter; ?>">
                                                    <?php echo $i; ?>
                                                </a>
                                            </li>
                                        <?php endfor; ?>
                                        
                                        <?php if ($pagination['has_next']): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?php echo $pagination['next_page']; ?>&status=<?php echo $statusFilter; ?>">
                                                    Next <i class="fas fa-chevron-right"></i>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Request Detail Modals -->
    <?php foreach ($requests as $request): ?>
        <div class="modal fade" id="requestModal<?php echo $request['request_id']; ?>" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Request Details #<?php echo $request['request_id']; ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-primary">Request Information</h6>
                                <table class="table table-sm">
                                    <tr>
                                        <td><strong>Blood Group:</strong></td>
                                        <td><span class="badge bg-danger"><?php echo htmlspecialchars($request['blood_group']); ?></span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Units Needed:</strong></td>
                                        <td><?php echo $request['units_needed']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Needed By:</strong></td>
                                        <td><?php echo formatDate($request['needed_date']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Urgency:</strong></td>
                                        <td><?php echo htmlspecialchars($request['urgency_level']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Status:</strong></td>
                                        <td>
                                            <span class="badge bg-<?php echo $statusColors[$request['request_status']] ?? 'secondary'; ?>">
                                                <?php echo htmlspecialchars($request['request_status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-primary">Contact Information</h6>
                                <table class="table table-sm">
                                    <tr>
                                        <td><strong>Contact Person:</strong></td>
                                        <td><?php echo htmlspecialchars($request['contact_person']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Phone:</strong></td>
                                        <td><?php echo formatPhoneNumber($request['contact_phone']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Location:</strong></td>
                                        <td><?php echo htmlspecialchars($request['location']); ?></td>
                                    </tr>
                                    <?php if (!empty($request['hospital_name'])): ?>
                                        <tr>
                                            <td><strong>Hospital:</strong></td>
                                            <td><?php echo htmlspecialchars($request['hospital_name']); ?></td>
                                        </tr>
                                    <?php endif; ?>
                                    <tr>
                                        <td><strong>Created:</strong></td>
                                        <td><?php echo formatDate($request['created_at'], 'M j, Y h:i A'); ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <?php if (!empty($request['medical_notes'])): ?>
                            <div class="mt-3">
                                <h6 class="text-primary">Medical Notes</h6>
                                <div class="alert alert-info">
                                    <?php echo nl2br(htmlspecialchars($request['medical_notes'])); ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mt-3">
                            <h6 class="text-primary">Response Summary</h6>
                            <div class="d-flex gap-2">
                                <span class="badge bg-primary"><?php echo $request['response_count']; ?> Total Responses</span>
                                <span class="badge bg-success"><?php echo $request['accepted_count']; ?> Accepted</span>
                                <span class="badge bg-warning"><?php echo $request['response_count'] - $request['accepted_count']; ?> Pending</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <?php if ($request['request_status'] === 'Pending'): ?>
                            <a href="donor_search.php?blood_group=<?php echo urlencode($request['blood_group']); ?>&location=<?php echo urlencode($request['location']); ?>" 
                               class="btn btn-primary">
                                <i class="fas fa-search me-1"></i> Find Donors
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmCancel(requestId) {
            if (confirm('Are you sure you want to cancel this blood request? This action cannot be undone.')) {
                window.location.href = 'actions/cancel_request.php?id=' + requestId;
            }
        }
    </script>
</body>
</html>
