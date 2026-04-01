<?php
/**
 * Blood Request Creation Page
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/validation.php';
require_once 'includes/notifications.php';

// Require requester or hospital role
if (!Auth::isRequester() && !Auth::isHospital()) {
    Auth::requireRole('Requester'); // This will trigger the 403 error
}

// Get current user
$currentUser = Auth::getCurrentUser();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!verifyCSRFToken($csrfToken)) {
        redirect('blood_request_create.php', 'Invalid request. Please try again.', 'error');
    }
    
    // Validate form data
    $requestData = [
        'blood_group' => $_POST['blood_group'] ?? '',
        'units_needed' => $_POST['units_needed'] ?? '',
        'needed_date' => $_POST['needed_date'] ?? '',
        'location' => $_POST['location'] ?? '',
        'contact_person' => $_POST['contact_person'] ?? '',
        'contact_phone' => $_POST['contact_phone'] ?? '',
        'hospital_name' => $_POST['hospital_name'] ?? '',
        'urgency_level' => $_POST['urgency_level'] ?? 'Medium',
        'medical_notes' => $_POST['medical_notes'] ?? ''
    ];
    
    $errors = Validator::validateBloodRequest($requestData);
    
    if (empty($errors)) {
        try {
            // Insert blood request
            $insertQuery = "INSERT INTO blood_requests 
                           (requester_id, blood_group, units_needed, needed_date, location, 
                            contact_person, contact_phone, hospital_name, urgency_level, medical_notes) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $database->query($insertQuery, [
                $currentUser['user_id'],
                $requestData['blood_group'],
                $requestData['units_needed'],
                $requestData['needed_date'],
                $requestData['location'],
                $requestData['contact_person'],
                $requestData['contact_phone'],
                $requestData['hospital_name'],
                $requestData['urgency_level'],
                $requestData['medical_notes']
            ]);
            
            $requestId = $database->getLastInsertId();
            
            // Log status change
            $historyQuery = "INSERT INTO request_status_history 
                           (request_id, old_status, new_status, changed_by, change_notes) 
                           VALUES (?, NULL, ?, ?, ?)";
            
            $database->query($historyQuery, [
                $requestId,
                'Pending',
                $currentUser['user_id'],
                'Blood request created'
            ]);
            
            // Notify matching donors
            $notificationsCreated = notifyMatchingDonors(
                $requestId,
                $requestData['blood_group'],
                $requestData['location'],
                $requestData['urgency_level'],
                $requestData['units_needed']
            );
            
            $message = 'Blood request posted successfully!';
            if ($notificationsCreated > 0) {
                $message .= " {$notificationsCreated} matching donors have been notified.";
            }
            
            redirect('blood_request_history.php', $message, 'success');
            
        } catch (Exception $e) {
            error_log("Blood request creation error: " . $e->getMessage());
            $errors['general'] = 'Failed to create blood request. Please try again.';
        }
    }
}

$pageTitle = "Create Blood Request";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - BloodNet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/auth.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-tint me-2"></i>
                            Create Blood Request
                        </h4>
                    </div>
                    <div class="card-body">
                        <?php displayMessage(); ?>
                        
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <strong>Validation Errors:</strong>
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="blood_group" class="form-label">Blood Group <span class="text-danger">*</span></label>
                                        <select class="form-select" id="blood_group" name="blood_group" required>
                                            <option value="">Select Blood Group</option>
                                            <?php foreach (getBloodGroups() as $group): ?>
                                                <option value="<?php echo $group; ?>" <?php echo (isset($_POST['blood_group']) && $_POST['blood_group'] === $group) ? 'selected' : ''; ?>>
                                                    <?php echo $group; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="units_needed" class="form-label">Units Needed <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="units_needed" name="units_needed" 
                                               min="1" max="50" value="<?php echo htmlspecialchars($_POST['units_needed'] ?? '1'); ?>" required>
                                        <div class="form-text">Number of blood units required (1 unit = ~350ml)</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="needed_date" class="form-label">Needed By <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="needed_date" name="needed_date" 
                                               value="<?php echo htmlspecialchars($_POST['needed_date'] ?? ''); ?>" 
                                               min="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="urgency_level" class="form-label">Urgency Level</label>
                                        <select class="form-select" id="urgency_level" name="urgency_level">
                                            <option value="Low" <?php echo (isset($_POST['urgency_level']) && $_POST['urgency_level'] === 'Low') ? 'selected' : ''; ?>>Low</option>
                                            <option value="Medium" <?php echo (isset($_POST['urgency_level']) && $_POST['urgency_level'] === 'Medium') ? 'selected' : ''; ?>>Medium</option>
                                            <option value="High" <?php echo (isset($_POST['urgency_level']) && $_POST['urgency_level'] === 'High') ? 'selected' : ''; ?>>High</option>
                                            <option value="Critical" <?php echo (isset($_POST['urgency_level']) && $_POST['urgency_level'] === 'Critical') ? 'selected' : ''; ?>>Critical</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="location" class="form-label">Location <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="location" name="location" 
                                       value="<?php echo htmlspecialchars($_POST['location'] ?? $currentUser['location'] ?? ''); ?>" 
                                       placeholder="Enter city/hospital location" required>
                                <div class="form-text">Where the blood is needed</div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="contact_person" class="form-label">Contact Person <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="contact_person" name="contact_person" 
                                               value="<?php echo htmlspecialchars($_POST['contact_person'] ?? $currentUser['name'] ?? ''); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="contact_phone" class="form-label">Contact Phone <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control" id="contact_phone" name="contact_phone" 
                                               value="<?php echo htmlspecialchars($_POST['contact_phone'] ?? $currentUser['phone'] ?? ''); ?>" 
                                               pattern="[0-9]{10,11}" required>
                                        <div class="form-text">Phone number for donor contact</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="hospital_name" class="form-label">Hospital/Medical Facility</label>
                                <input type="text" class="form-control" id="hospital_name" name="hospital_name" 
                                       value="<?php echo htmlspecialchars($_POST['hospital_name'] ?? ''); ?>" 
                                       placeholder="Name of hospital or medical facility">
                            </div>
                            
                            <div class="mb-3">
                                <label for="medical_notes" class="form-label">Medical Notes (Optional)</label>
                                <textarea class="form-control" id="medical_notes" name="medical_notes" rows="3" 
                                          placeholder="Any additional medical information or special requirements"><?php echo htmlspecialchars($_POST['medical_notes'] ?? ''); ?></textarea>
                                <div class="form-text">Provide any relevant medical details (patient condition, special requirements, etc.)</div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="<?php echo getDashboardUrl($currentUser['role']); ?>" class="btn btn-secondary me-md-2">
                                    <i class="fas fa-arrow-left me-1"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-1"></i> Post Request
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/validation.js"></script>
    <script>
        // Set minimum date to today
        document.getElementById('needed_date').min = new Date().toISOString().split('T')[0];
        
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const neededDate = new Date(document.getElementById('needed_date').value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (neededDate < today) {
                e.preventDefault();
                alert('Needed date cannot be in the past');
                return false;
            }
            
            const unitsNeeded = parseInt(document.getElementById('units_needed').value);
            if (unitsNeeded < 1 || unitsNeeded > 50) {
                e.preventDefault();
                alert('Units needed must be between 1 and 50');
                return false;
            }
        });
    </script>
</body>
</html>
