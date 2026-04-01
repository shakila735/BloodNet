<?php
/**
 * 403 Forbidden Page
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once 'functions.php';

$pageTitle = "Access Denied - 403";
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
    
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-lock text-danger" style="font-size: 4rem;"></i>
                        </div>
                        
                        <h1 class="display-4 text-danger mb-3">403</h1>
                        <h2 class="h4 mb-3">Access Denied</h2>
                        
                        <p class="text-muted mb-4">
                            You don't have permission to access this page. 
                            Please contact your administrator if you believe this is an error.
                        </p>
                        
                        <div class="d-flex justify-content-center gap-2">
                            <a href="javascript:history.back()" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Go Back
                            </a>
                            <?php if (Auth::isLoggedIn()): ?>
                                <a href="dashboard.php" class="btn btn-primary">
                                    <i class="fas fa-home me-1"></i> Dashboard
                                </a>
                            <?php else: ?>
                                <a href="index.php" class="btn btn-primary">
                                    <i class="fas fa-home me-1"></i> Home
                                </a>
                            <?php endif; ?>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="text-muted small">
                            <p class="mb-1">
                                <strong>Error Code:</strong> 403 Forbidden
                            </p>
                            <p class="mb-0">
                                <strong>Time:</strong> <?php echo date('Y-m-d H:i:s'); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <style>
        .card {
            border-left: 5px solid #dc3545;
        }
    </style>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
