<?php
/**
 * Handle Request Response
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../includes/notifications.php';

// Get current user
$currentUser = Auth::getCurrentUser();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!verifyCSRFToken($csrfToken)) {
        redirect('../blood_request_view.php?id=' . ($_POST['request_id'] ?? ''), 'Invalid request. Please try again.', 'error');
    }
    
    $action = $_POST['action'] ?? '';
    $requestId = (int)($_POST['request_id'] ?? 0);
    
    if ($requestId === 0) {
        redirect('../dashboard.php', 'Invalid request', 'error');
    }
    
    // Get blood request details
    $request = $database->fetch(
        "SELECT * FROM blood_requests WHERE request_id = ?", 
        [$requestId]
    );
    
    if (!$request) {
        redirect('../dashboard.php', 'Blood request not found', 'error');
    }
    
    try {
        switch ($action) {
            case 'accept':
                // Donor accepting the request
                if ($currentUser['role'] !== 'Donor') {
                    redirect('../dashboard.php', 'Unauthorized action', 'error');
                }
                
                // Check if already responded
                $existingResponse = $database->fetch(
                    "SELECT response_id FROM request_responses 
                     WHERE request_id = ? AND donor_id = ?",
                    [$requestId, $currentUser['user_id']]
                );
                
                if ($existingResponse) {
                    redirect('../blood_request_view.php?id=' . $requestId, 'You have already responded to this request', 'warning');
                }
                
                // Insert response
                $responseNotes = $_POST['response_notes'] ?? '';
                $database->query(
                    "INSERT INTO request_responses 
                     (request_id, donor_id, response_status, response_notes) 
                     VALUES (?, ?, 'Accepted', ?)",
                    [$requestId, $currentUser['user_id'], $responseNotes]
                );
                
                // Notify requester
                $notificationTitle = "Donor Response Received";
                $notificationMessage = "A donor has accepted your blood request for {$request['blood_group']} blood. Check the request details for contact information.";
                createNotification($request['requester_id'], 'request_update', $notificationTitle, $notificationMessage, $requestId);
                
                redirect('../blood_request_view.php?id=' . $requestId, 'Thank you for accepting! Your response has been sent to the requester.', 'success');
                break;
                
            case 'confirm':
                // Requester confirming donor response
                if (!in_array($currentUser['role'], ['Requester', 'Hospital'])) {
                    redirect('../dashboard.php', 'Unauthorized action', 'error');
                }
                
                $responseId = (int)($_POST['response_id'] ?? 0);
                if ($responseId === 0) {
                    redirect('../blood_request_view.php?id=' . $requestId, 'Invalid response ID', 'error');
                }
                
                // Update response status
                $database->query(
                    "UPDATE request_responses 
                     SET response_status = 'Confirmed' 
                     WHERE response_id = ? AND request_id = ?",
                    [$responseId, $requestId]
                );
                
                // Get donor info
                $donorResponse = $database->fetch(
                    "SELECT rr.*, u.name, u.email 
                     FROM request_responses rr
                     JOIN users u ON rr.donor_id = u.user_id
                     WHERE rr.response_id = ?",
                    [$responseId]
                );
                
                if ($donorResponse) {
                    // Notify donor
                    $notificationTitle = "Donation Confirmed";
                    $notificationMessage = "Your donation offer for the {$request['blood_group']} blood request has been confirmed. Please prepare for donation.";
                    createNotification($donorResponse['donor_id'], 'request_update', $notificationTitle, $notificationMessage, $requestId);
                }
                
                redirect('../blood_request_view.php?id=' . $requestId, 'Donor response confirmed successfully!', 'success');
                break;
                
            default:
                redirect('../dashboard.php', 'Invalid action', 'error');
        }
        
    } catch (Exception $e) {
        error_log("Request response error: " . $e->getMessage());
        redirect('../blood_request_view.php?id=' . $requestId, 'Failed to process response. Please try again.', 'error');
    }
} else {
    redirect('../dashboard.php', 'Invalid request method', 'error');
}
