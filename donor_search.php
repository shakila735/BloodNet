<?php
/**
 * Donor Search Page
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

// Initialize search variables
$bloodGroup = $_GET['blood_group'] ?? '';
$location = $_GET['location'] ?? '';
$searchPerformed = false;
$donors = [];

// Handle search
if ($_SERVER['REQUEST_METHOD'] === 'GET' && (!empty($bloodGroup) || !empty($location))) {
    $searchPerformed = true;
    
    try {
        // Build search query
        $whereConditions = [];
        $params = [];
        
        // Only search for donors
        $whereConditions[] = "u.role_id = (SELECT role_id FROM roles WHERE role_name = 'Donor')";
        $whereConditions[] = "u.is_active = 1";
        $whereConditions[] = "u.availability_status = 'Available'";
        
        if (!empty($bloodGroup)) {
            $whereConditions[] = "u.blood_group = ?";
            $params[] = $bloodGroup;
        }
        
        if (!empty($location)) {
            $whereConditions[] = "u.location LIKE ?";
            $params[] = "%$location%";
        }
        
        $whereClause = implode(' AND ', $whereConditions);
        
        $searchQuery = "SELECT u.user_id, u.name, u.phone, u.email, u.blood_group, u.location, 
                               u.availability_status, u.verification_status, u.created_at,
                               dp.date_of_birth, dp.gender, dp.last_donation_date, dp.total_donations
                        FROM users u 
                        LEFT JOIN donor_profiles dp ON u.user_id = dp.user_id
                        WHERE $whereClause
                        ORDER BY u.verification_status DESC, u.name ASC
                        LIMIT 50";
        
        $donors = $database->fetchAll($searchQuery, $params);
        
    } catch (Exception $e) {
        error_log("Donor search error: " . $e->getMessage());
        $_SESSION['message'] = 'Search failed. Please try again.';
        $_SESSION['message_type'] = 'error';
    }
}

$pageTitle = "Search Donors";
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
                        <h4 class="mb-0">
                            <i class="fas fa-search me-2"></i>
                            Search Blood Donors
                        </h4>
                    </div>
                    <div class="card-body">
                        <?php displayMessage(); ?>
                        
                        <!-- Search Form -->
                        <form method="GET" action="" class="mb-4">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="blood_group" class="form-label">Blood Group</label>
                                    <select class="form-select" id="blood_group" name="blood_group">
                                        <option value="">All Blood Groups</option>
                                        <?php foreach (getBloodGroups() as $group): ?>
                                            <option value="<?php echo $group; ?>" <?php echo ($bloodGroup === $group) ? 'selected' : ''; ?>>
                                                <?php echo $group; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="location" class="form-label">Location</label>
                                    <input type="text" class="form-control" id="location" name="location" 
                                           value="<?php echo htmlspecialchars($location); ?>" 
                                           placeholder="Enter city or area">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search me-1"></i> Search Donors
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        
                        <!-- Search Results -->
                        <?php if ($searchPerformed): ?>
                            <div class="border-top pt-4">
                                <h5 class="mb-3">
                                    Search Results 
                                    <span class="badge bg-secondary"><?php echo count($donors); ?> donors found</span>
                                </h5>
                                
                                <?php if (empty($donors)): ?>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        No donors found matching your criteria. Try adjusting your search filters.
                                    </div>
                                <?php else: ?>
                                    <div class="row">
                                        <?php foreach ($donors as $donor): ?>
                                            <div class="col-md-6 col-lg-4 mb-3">
                                                <div class="card donor-card h-100">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                                            <h6 class="card-title mb-0">
                                                                <?php echo htmlspecialchars($donor['name']); ?>
                                                            </h6>
                                                            <div>
                                                                <?php if ($donor['verification_status'] === 'Verified'): ?>
                                                                    <span class="badge bg-success" title="Verified Donor">
                                                                        <i class="fas fa-check-circle"></i>
                                                                    </span>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="donor-info">
                                                            <div class="mb-2">
                                                                <span class="badge bg-danger blood-group-badge">
                                                                    <?php echo htmlspecialchars($donor['blood_group']); ?>
                                                                </span>
                                                                <span class="badge bg-success ms-1">
                                                                    <i class="fas fa-circle me-1"></i>
                                                                    Available
                                                                </span>
                                                            </div>
                                                            
                                                            <div class="mb-1">
                                                                <i class="fas fa-map-marker-alt text-muted me-2"></i>
                                                                <?php echo htmlspecialchars($donor['location']); ?>
                                                            </div>
                                                            
                                                            <div class="mb-1">
                                                                <i class="fas fa-phone text-muted me-2"></i>
                                                                <?php echo formatPhoneNumber($donor['phone']); ?>
                                                            </div>
                                                            
                                                            <?php if (!empty($donor['total_donations'])): ?>
                                                                <div class="mb-1">
                                                                    <i class="fas fa-hand-holding-heart text-muted me-2"></i>
                                                                    <?php echo $donor['total_donations']; ?> donations
                                                                </div>
                                                            <?php endif; ?>
                                                            
                                                            <?php if (!empty($donor['last_donation_date'])): ?>
                                                                <div class="mb-1">
                                                                    <i class="fas fa-calendar text-muted me-2"></i>
                                                                    Last: <?php echo formatDate($donor['last_donation_date'], 'M j, Y'); ?>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        
                                                        <div class="mt-3">
                                                            <a href="donor_profile.php?id=<?php echo $donor['user_id']; ?>" 
                                                               class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-user me-1"></i> View Profile
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <style>
        .donor-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border-left: 4px solid #dc3545;
        }
        
        .donor-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .blood-group-badge {
            font-size: 0.9em;
            font-weight: bold;
        }
        
        .donor-info {
            font-size: 0.9em;
        }
        
        .donor-info i {
            width: 16px;
        }
    </style>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-submit on blood group change for quick filtering
        document.getElementById('blood_group').addEventListener('change', function() {
            if (this.value) {
                this.form.submit();
            }
        });
    </script>
</body>
</html>
