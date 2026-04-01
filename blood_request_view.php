<?php
/**
 * Blood Request View Page
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../includes/notifications.php';

// Get current user
$currentUser = Auth::getCurrentUser();

// Get request ID
$requestId = (int)($_GET['id'] ?? 0);
if ($requestId === 0) {
    redirect('dashboard.php', 'Invalid request ID', 'error');
}

// Get blood request details
$requestQuery = "SELECT br.*, u.name as requester_name, u.phone as requester_phone, u.email as requester_email,
                        r.role_name as requester_role,
                        hp.hospital_name, hp.address as hospital_address
                 FROM blood_requests br
                 JOIN users u ON br.requester_id = u.user_id
                 JOIN roles r ON u.role_id = r.role_id
                 LEFT JOIN hospital_profiles hp ON br.requester_id = hp.user_id
                 WHERE br.request_id = ?";

$request = $database->fetch($requestQuery, [$requestId]);

if (!$request) {
    redirect('dashboard.php', 'Blood request not found', 'error');
}

// Mark related notifications as read if this is a donor
if ($currentUser['role'] === 'Donor') {
    $notifications = $database->fetchAll(
        "SELECT notification_id FROM notifications 
         WHERE user_id = ? AND related_id = ? AND notification_type = 'blood_request' AND is_read = FALSE",
        [$currentUser['user_id'], $requestId]
    );
    
    foreach ($notifications as $notification) {
        markNotificationAsRead($notification['notification_id'], $currentUser['user_id']);
    }
}

// Check if current donor has already responded
$hasResponded = false;
$responseStatus = null;
if ($currentUser['role'] === 'Donor') {
    $responseCheck = $database->fetch(
        "SELECT response_status FROM request_responses 
         WHERE request_id = ? AND donor_id = ?",
        [$requestId, $currentUser['user_id']]
    );
    
    if ($responseCheck) {
        $hasResponded = true;
        $responseStatus = $responseCheck['response_status'];
    }
}

// Get other responses (for requester/hospital)
$responses = [];
if (in_array($currentUser['role'], ['Requester', 'Hospital', 'Admin'])) {
    $responses = $database->fetchAll(
        "SELECT rr.*, u.name, u.phone, u.email, u.blood_group, u.location
         FROM request_responses rr
         JOIN users u ON rr.donor_id = u.user_id
         WHERE rr.request_id = ?
         ORDER BY rr.responded_at DESC",
        [$requestId]
    );
}

$pageTitle = "Blood Request Details - BloodNet";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/dashboard.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-danger text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="fas fa-tint me-2"></i>
                                Blood Request Details
                            </h4>
                            <div>
                                <?php echo formatUrgencyBadge($request['urgency_level']); ?>
                                <?php echo formatRequestStatusBadge($request['request_status']); ?>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php displayMessage(); ?>
                        
                        <!-- Request Information -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5><i class="bi bi-info-circle me-2"></i>Request Information</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Blood Group:</strong></td>
                                        <td><span class="badge bg-danger fs-6"><?php echo htmlspecialchars($request['blood_group']); ?></span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Units Needed:</strong></td>
                                        <td><?php echo htmlspecialchars($request['units_needed']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Needed By:</strong></td>
                                        <td><?php echo formatDate($request['needed_date']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Location:</strong></td>
                                        <td><?php echo htmlspecialchars($request['location']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Urgency:</strong></td>
                                        <td><?php echo formatUrgencyBadge($request['urgency_level']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Status:</strong></td>
                                        <td><?php echo formatRequestStatusBadge($request['request_status']); ?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5><i class="bi bi-person-circle me-2"></i>Contact Information</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Requester:</strong></td>
                                        <td><?php echo htmlspecialchars($request['requester_name']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Type:</strong></td>
                                        <td><?php echo htmlspecialchars($request['requester_role']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Contact Person:</strong></td>
                                        <td><?php echo htmlspecialchars($request['contact_person']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Contact Phone:</strong></td>
                                        <td><?php echo formatPhoneNumber($request['contact_phone']); ?></td>
                                    </tr>
                                    <?php if (!empty($request['hospital_name'])): ?>
                                    <tr>
                                        <td><strong>Hospital:</strong></td>
                                        <td><?php echo htmlspecialchars($request['hospital_name']); ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <tr>
                                        <td><strong>Posted:</strong></td>
                                        <td><?php echo formatDate($request['created_at'], 'M d, Y H:i'); ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <?php if (!empty($request['medical_notes'])): ?>
                        <div class="alert alert-info">
                            <h6><i class="bi bi-file-text me-2"></i>Medical Notes</h6>
                            <p class="mb-0"><?php echo nl2br(htmlspecialchars($request['medical_notes'])); ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Donor Response Section -->
                        <?php if ($currentUser['role'] === 'Donor'): ?>
                            <div class="border-top pt-4">
                                <h5><i class="bi bi-hand-thumbs-up me-2"></i>Donor Response</h5>
                                
                                <?php if ($hasResponded): ?>
                                    <div class="alert alert-<?php echo $responseStatus === 'Accepted' ? 'success' : 'warning'; ?>">
                                        <i class="bi bi-info-circle me-2"></i>
                                        You have already responded to this request.
                                        <strong>Status: <?php echo htmlspecialchars($responseStatus); ?></strong>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Your blood group matches this request! Would you like to donate?
                                    </div>
                                    
                                    <form method="POST" action="../actions/respond_request.php">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        <input type="hidden" name="request_id" value="<?php echo $requestId; ?>">
                                        <input type="hidden" name="action" value="accept">
                                        
                                        <div class="mb-3">
                                            <label for="response_notes" class="form-label">Additional Notes (Optional)</label>
                                            <textarea class="form-control" name="response_notes" rows="3" 
                                                      placeholder="Any additional information you'd like to provide..."></textarea>
                                        </div>
                                        
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-success">
                                                <i class="bi bi-check-circle me-1"></i>Accept Donation
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary" onclick="history.back()">
                                                <i class="bi bi-arrow-left me-1"></i>Go Back
                                            </button>
                                        </div>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Responses Section for Requester/Hospital -->
                        <?php if (in_array($currentUser['role'], ['Requester', 'Hospital', 'Admin']) && !empty($responses)): ?>
                            <div class="border-top pt-4">
                                <h5><i class="bi bi-people me-2"></i>Donor Responses (<?php echo count($responses); ?>)</h5>
                                
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Donor</th>
                                                <th>Blood Group</th>
                                                <th>Location</th>
                                                <th>Contact</th>
                                                <th>Status</th>
                                                <th>Responded</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($responses as $response): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($response['name']); ?></td>
                                                <td><span class="badge bg-danger"><?php echo htmlspecialchars($response['blood_group']); ?></span></td>
                                                <td><?php echo htmlspecialchars($response['location']); ?></td>
                                                <td>
                                                    <div><?php echo formatPhoneNumber($response['phone']); ?></div>
                                                    <?php if (!empty($response['email'])): ?>
                                                        <small class="text-muted"><?php echo htmlspecialchars($response['email']); ?></small>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo formatRequestStatusBadge($response['response_status']); ?></td>
                                                <td><?php echo formatDate($response['responded_at'], 'M d, H:i'); ?></td>
                                                <td>
                                                    <?php if ($response['response_status'] === 'Pending'): ?>
                                                        <form method="POST" action="../actions/respond_request.php" style="display: inline;">
                                                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                            <input type="hidden" name="request_id" value="<?php echo $requestId; ?>">
                                                            <input type="hidden" name="response_id" value="<?php echo $response['response_id']; ?>">
                                                            <input type="hidden" name="action" value="confirm">
                                                            <button type="submit" class="btn btn-sm btn-success">Confirm</button>
                                                        </form>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Action Buttons -->
                        <div class="mt-4">
                            <a href="<?php echo getDashboardUrl($currentUser['role']); ?>" class="btn btn-primary">
                                <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
                            </a>
                            <?php if (in_array($currentUser['role'], ['Requester', 'Hospital'])): ?>
                                <a href="blood_request_history.php" class="btn btn-outline-primary ms-2">
                                    <i class="bi bi-list me-1"></i>View All Requests
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
