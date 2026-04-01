<?php
/**
 * Donor Profile Page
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

// Get donor ID from URL
$donorId = $_GET['id'] ?? '';

if (empty($donorId) || !is_numeric($donorId)) {
    redirect('donor_search.php', 'Invalid donor ID', 'error');
}

try {
    // Get donor information
    $donorQuery = "SELECT u.user_id, u.name, u.phone, u.email, u.blood_group, u.location, 
                         u.availability_status, u.verification_status, u.created_at,
                         dp.date_of_birth, dp.gender, dp.weight_kg, dp.height_cm, 
                         dp.last_donation_date, dp.total_donations, dp.medical_conditions
                  FROM users u 
                  LEFT JOIN donor_profiles dp ON u.user_id = dp.user_id
                  WHERE u.user_id = ? AND u.role_id = (SELECT role_id FROM roles WHERE role_name = 'Donor') 
                  AND u.is_active = 1";
    
    $donor = $database->fetch($donorQuery, [$donorId]);
    
    if (!$donor) {
        redirect('donor_search.php', 'Donor not found', 'error');
    }
    
} catch (Exception $e) {
    error_log("Donor profile error: " . $e->getMessage());
    redirect('donor_search.php', 'Failed to load donor profile', 'error');
}

$pageTitle = "Donor Profile - " . htmlspecialchars($donor['name']);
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
                    <div class="card-header bg-danger text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="fas fa-user me-2"></i>
                                Donor Profile
                            </h4>
                            <div>
                                <a href="donor_search.php" class="btn btn-light btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i> Back to Search
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php displayMessage(); ?>
                        
                        <!-- Donor Basic Information -->
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="me-3">
                                        <div class="avatar-circle bg-danger text-white d-flex align-items-center justify-content-center" 
                                             style="width: 80px; height: 80px; border-radius: 50%; font-size: 2rem;">
                                            <?php echo strtoupper(substr($donor['name'], 0, 1)); ?>
                                        </div>
                                    </div>
                                    <div>
                                        <h3 class="mb-1"><?php echo htmlspecialchars($donor['name']); ?></h3>
                                        <div class="d-flex align-items-center gap-2">
                                            <?php if ($donor['verification_status'] === 'Verified'): ?>
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle me-1"></i> Verified Donor
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-clock me-1"></i> Pending Verification
                                                </span>
                                            <?php endif; ?>
                                            
                                            <span class="badge bg-<?php echo ($donor['availability_status'] === 'Available') ? 'success' : 'secondary'; ?>">
                                                <i class="fas fa-circle me-1"></i>
                                                <?php echo htmlspecialchars($donor['availability_status']); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <div class="blood-group-display">
                                    <div class="badge bg-danger p-3" style="font-size: 1.5rem;">
                                        <?php echo htmlspecialchars($donor['blood_group']); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Contact Information -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="mb-3">
                                    <i class="fas fa-address-card me-2 text-primary"></i>
                                    Contact Information
                                </h5>
                                <div class="contact-info">
                                    <div class="mb-2">
                                        <i class="fas fa-phone text-muted me-2"></i>
                                        <strong>Phone:</strong> <?php echo formatPhoneNumber($donor['phone']); ?>
                                    </div>
                                    <?php if (!empty($donor['email'])): ?>
                                        <div class="mb-2">
                                            <i class="fas fa-envelope text-muted me-2"></i>
                                            <strong>Email:</strong> <?php echo htmlspecialchars($donor['email']); ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="mb-2">
                                        <i class="fas fa-map-marker-alt text-muted me-2"></i>
                                        <strong>Location:</strong> <?php echo htmlspecialchars($donor['location']); ?>
                                    </div>
                                    <div class="mb-2">
                                        <i class="fas fa-calendar text-muted me-2"></i>
                                        <strong>Member Since:</strong> <?php echo formatDate($donor['created_at']); ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <h5 class="mb-3">
                                    <i class="fas fa-hand-holding-heart me-2 text-danger"></i>
                                    Donation History
                                </h5>
                                <div class="donation-stats">
                                    <div class="mb-2">
                                        <i class="fas fa-tint text-muted me-2"></i>
                                        <strong>Total Donations:</strong> <?php echo $donor['total_donations'] ?? 0; ?>
                                    </div>
                                    <?php if (!empty($donor['last_donation_date'])): ?>
                                        <div class="mb-2">
                                            <i class="fas fa-calendar-check text-muted me-2"></i>
                                            <strong>Last Donation:</strong> <?php echo formatDate($donor['last_donation_date']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Additional Information -->
                        <?php if (!empty($donor['date_of_birth']) || !empty($donor['gender']) || !empty($donor['weight_kg']) || !empty($donor['height_cm'])): ?>
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="mb-3">
                                        <i class="fas fa-user-md me-2 text-info"></i>
                                        Additional Information
                                    </h5>
                                    <div class="row">
                                        <?php if (!empty($donor['date_of_birth'])): ?>
                                            <div class="col-md-3 mb-2">
                                                <i class="fas fa-birthday-cake text-muted me-2"></i>
                                                <strong>Age:</strong> <?php echo calculateAge($donor['date_of_birth']); ?> years
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($donor['gender'])): ?>
                                            <div class="col-md-3 mb-2">
                                                <i class="fas fa-venus-mars text-muted me-2"></i>
                                                <strong>Gender:</strong> <?php echo htmlspecialchars($donor['gender']); ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($donor['weight_kg'])): ?>
                                            <div class="col-md-3 mb-2">
                                                <i class="fas fa-weight text-muted me-2"></i>
                                                <strong>Weight:</strong> <?php echo $donor['weight_kg']; ?> kg
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($donor['height_cm'])): ?>
                                            <div class="col-md-3 mb-2">
                                                <i class="fas fa-ruler-vertical text-muted me-2"></i>
                                                <strong>Height:</strong> <?php echo $donor['height_cm']; ?> cm
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Medical Information -->
                        <?php if (!empty($donor['medical_conditions'])): ?>
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="mb-3">
                                        <i class="fas fa-notes-medical me-2 text-warning"></i>
                                        Medical Information
                                    </h5>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <?php echo nl2br(htmlspecialchars($donor['medical_conditions'])); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Action Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex gap-2 flex-wrap">
                                    <?php if ($donor['availability_status'] === 'Available'): ?>
                                        <a href="blood_request_create.php?contact_donor=<?php echo $donor['user_id']; ?>" 
                                           class="btn btn-primary">
                                            <i class="fas fa-tint me-1"></i> Request Blood
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-secondary" disabled>
                                            <i class="fas fa-clock me-1"></i> Currently Unavailable
                                        </button>
                                    <?php endif; ?>
                                    
                                    <a href="tel:<?php echo preg_replace('/[^0-9]/', '', $donor['phone']); ?>" 
                                       class="btn btn-success">
                                        <i class="fas fa-phone me-1"></i> Call Donor
                                    </a>
                                    
                                    <?php if (!empty($donor['email'])): ?>
                                        <a href="mailto:<?php echo htmlspecialchars($donor['email']); ?>" 
                                           class="btn btn-info">
                                            <i class="fas fa-envelope me-1"></i> Send Email
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Important Notice -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="alert alert-warning">
                                    <h6 class="alert-heading">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Important Notice
                                    </h6>
                                    <ul class="mb-0">
                                        <li>Please verify the donor's availability before contacting them</li>
                                        <li>Respect the donor's privacy and contact only during reasonable hours</li>
                                        <li>Follow proper medical procedures for blood collection and testing</li>
                                        <li>Emergency requests should be directed to hospitals or blood banks</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <style>
        .avatar-circle {
            background: linear-gradient(135deg, #dc3545, #c82333);
        }
        
        .blood-group-display {
            text-align: center;
        }
        
        .contact-info div, .donation-stats div {
            font-size: 0.95em;
        }
        
        .contact-info i, .donation-stats i {
            width: 20px;
        }
    </style>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
