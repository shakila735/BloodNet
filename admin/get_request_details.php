<?php
/**
 * Get Request Details API
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require admin role
Auth::requireRole('Admin');

header('Content-Type: application/json');

$requestId = (int)($_GET['id'] ?? 0);

if ($requestId <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid request ID']);
    exit;
}

try {
    $query = "SELECT br.*, 
                     u.name as requester_name, u.phone as requester_phone, u.email as requester_email,
                     r.role_name as requester_role,
                     (SELECT COUNT(*) FROM request_responses rr WHERE rr.request_id = br.request_id) as response_count,
                     (SELECT COUNT(*) FROM request_responses rr WHERE rr.request_id = br.request_id AND rr.response_status = 'Accepted') as accepted_count
              FROM blood_requests br 
              JOIN users u ON br.requester_id = u.user_id
              JOIN roles r ON u.role_id = r.role_id
              WHERE br.request_id = ?";
    
    $request = $database->fetch($query, [$requestId]);
    
    if ($request) {
        echo json_encode(['success' => true, 'request' => $request]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Request not found']);
    }
    
} catch (Exception $e) {
    error_log("Get request details error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Failed to load request details']);
}
?>
