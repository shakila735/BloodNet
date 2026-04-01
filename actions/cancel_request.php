<?php
/**
 * Cancel Blood Request Action
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require requester or hospital role
Auth::requireRole('Requester');
Auth::requireRole('Hospital');

// Get current user
$currentUser = Auth::getCurrentUser();

// Get request ID
$requestId = $_GET['id'] ?? '';

if (empty($requestId) || !is_numeric($requestId)) {
    redirect('blood_request_history.php', 'Invalid request ID', 'error');
}

try {
    // Verify request belongs to current user and is in pending status
    $checkQuery = "SELECT request_id, request_status FROM blood_requests 
                  WHERE request_id = ? AND requester_id = ?";
    
    $request = $database->fetch($checkQuery, [$requestId, $currentUser['user_id']]);
    
    if (!$request) {
        redirect('blood_request_history.php', 'Request not found', 'error');
    }
    
    if ($request['request_status'] !== 'Pending') {
        redirect('blood_request_history.php', 'Only pending requests can be cancelled', 'error');
    }
    
    // Start transaction
    $database->beginTransaction();
    
    // Update request status
    $updateQuery = "UPDATE blood_requests SET request_status = 'Cancelled', updated_at = CURRENT_TIMESTAMP 
                   WHERE request_id = ?";
    
    $database->query($updateQuery, [$requestId]);
    
    // Log status change
    $historyQuery = "INSERT INTO request_status_history 
                   (request_id, old_status, new_status, changed_by, change_notes) 
                   VALUES (?, ?, ?, ?, ?)";
    
    $database->query($historyQuery, [
        $requestId,
        'Pending',
        'Cancelled',
        $currentUser['user_id'],
        'Request cancelled by requester'
    ]);
    
    // Commit transaction
    $database->commit();
    
    redirect('blood_request_history.php', 'Blood request cancelled successfully', 'success');
    
} catch (Exception $e) {
    $database->rollback();
    error_log("Cancel request error: " . $e->getMessage());
    redirect('blood_request_history.php', 'Failed to cancel request. Please try again.', 'error');
}
?>
