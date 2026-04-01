<?php
/**
 * Home Page
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Get user statistics for display
$stats = getUserStats($database);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloodNet - Save Lives Through Blood Donation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Modern Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-gradient-blood fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-droplet-fill me-2 blood-drop"></i>BloodNet
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#how-it-works">How It Works</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#blood-groups">Blood Groups</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#testimonials">Testimonials</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <?php if (Auth::isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="bi bi-speedometer2 me-1"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">
                                <i class="bi bi-box-arrow-right me-1"></i>Logout
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-blood btn-sm text-white ms-2" href="register.php">
                                <i class="bi bi-person-plus me-1"></i>Register
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Modern Hero Section -->
    <section id="home" class="hero">
        <div class="container hero-content">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <div class="fade-in-up">
                        <h1 class="hero-title">Save Lives Through Blood Donation</h1>
                        <p class="hero-subtitle">
                            Connect blood donors with those in need. Our platform makes it easy to find and request blood donations in emergencies and regular medical situations.
                        </p>
                        <div class="hero-buttons">
                            <?php if (Auth::isLoggedIn()): ?>
                                <a href="dashboard.php" class="btn btn-light btn-lg">
                                    <i class="bi bi-speedometer2 me-2"></i>Go to Dashboard
                                </a>
                                <a href="donor_search.php" class="btn btn-outline-light btn-lg">
                                    <i class="bi bi-search me-2"></i>Search Donors
                                </a>
                            <?php else: ?>
                                <a href="register.php" class="btn btn-light btn-lg">
                                    <i class="bi bi-person-plus me-2"></i>Register Now
                                </a>
                                <a href="blood_request_create.php" class="btn btn-outline-light btn-lg">
                                    <i class="bi bi-heart-pulse me-2"></i>Request Blood
                                </a>
                                <a href="donor_search.php" class="btn btn-ghost btn-lg text-white border-white">
                                    <i class="bi bi-search me-2"></i>Search Donors
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center fade-in">
                        <div class="hero-illustration">
                            <i class="bi bi-droplet-fill blood-drop" style="font-size: 15rem; opacity: 0.9;"></i>
                            <div class="pulse mt-4">
                                <i class="bi bi-heart-fill text-white" style="font-size: 3rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modern Statistics Section -->
    <section id="stats" class="stats-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-gray-800">Making a Difference Together</h2>
                <p class="lead text-gray-600">Join our growing community of life-savers</p>
            </div>
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="stats-card">
                        <div class="stats-number"><?php echo number_format($stats['total_users']); ?>+</div>
                        <div class="stats-label">Registered Users</div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stats-card">
                        <div class="stats-number"><?php echo number_format($stats['donor_count']); ?>+</div>
                        <div class="stats-label">Active Donors</div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stats-card">
                        <div class="stats-number"><?php echo number_format($stats['available_donors']); ?>+</div>
                        <div class="stats-label">Available Now</div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stats-card">
                        <div class="stats-number"><?php echo number_format($stats['hospital_count']); ?>+</div>
                        <div class="stats-label">Partner Hospitals</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modern Features Section -->
    <section id="features" class="features-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-gray-800">Why Choose BloodNet?</h2>
                <p class="lead text-gray-600">Comprehensive blood donation management system with modern features</p>
            </div>
            
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon feature-icon-blood">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h5 class="feature-title">Role-Based Access</h5>
                        <p class="feature-description">Separate dashboards for donors, requesters, hospitals, and administrators with appropriate permissions.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon feature-icon-success">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h5 class="feature-title">Secure & Verified</h5>
                        <p class="feature-description">Secure authentication, data protection, and donor verification process to ensure safety.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon feature-icon-info">
                            <i class="bi bi-lightning-fill"></i>
                        </div>
                        <h5 class="feature-title">Quick Response</h5>
                        <p class="feature-description">Real-time availability status and emergency requests for urgent blood needs.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon feature-icon-warning">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <h5 class="feature-title">Location-Based</h5>
                        <p class="feature-description">Find donors and blood banks near your location for faster response.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon feature-icon-blood">
                            <i class="bi bi-droplet-fill"></i>
                        </div>
                        <h5 class="feature-title">All Blood Groups</h5>
                        <p class="feature-description">Support for all blood groups (A+, A-, B+, B-, AB+, AB-, O+, O-).</p>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon feature-icon-success">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h5 class="feature-title">24/7 Availability</h5>
                        <p class="feature-description">Round-the-clock access to find donors and request blood donations.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modern How It Works Section -->
    <section id="how-it-works" class="how-it-works-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-gray-800">How It Works</h2>
                <p class="lead text-gray-600">Simple process to save lives</p>
            </div>
            
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h5 class="step-title">Register</h5>
                        <p class="step-description">Create your account as donor, requester, or hospital</p>
                    </div>
                </div>
                
                <div class="col-md-3 mb-4">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h5 class="step-title">Complete Profile</h5>
                        <p class="step-description">Add your details and blood group information</p>
                    </div>
                </div>
                
                <div class="col-md-3 mb-4">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h5 class="step-title">Request/Donate</h5>
                        <p class="step-description">Request blood or respond to donation requests</p>
                    </div>
                </div>
                
                <div class="col-md-3 mb-4">
                    <div class="step-card">
                        <div class="step-number">4</div>
                        <h5 class="step-title">Save Lives</h5>
                        <p class="step-description">Connect and complete the donation process</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Blood Groups Guide Section -->
    <section id="blood-groups" class="blood-groups-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-gray-800">Blood Groups Guide</h2>
                <p class="lead text-gray-600">Understanding blood types and compatibility</p>
            </div>
            
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="blood-group-card">
                        <div class="blood-group-badge">A+</div>
                        <div class="blood-group-type">A Positive</div>
                        <div class="blood-group-info">Universal recipient for plasma</div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="blood-group-card">
                        <div class="blood-group-badge">A-</div>
                        <div class="blood-group-type">A Negative</div>
                        <div class="blood-group-info">Can donate to A+ and A-</div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="blood-group-card">
                        <div class="blood-group-badge">B+</div>
                        <div class="blood-group-type">B Positive</div>
                        <div class="blood-group-info">Can donate to B+ and AB+</div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="blood-group-card">
                        <div class="blood-group-badge">B-</div>
                        <div class="blood-group-type">B Negative</div>
                        <div class="blood-group-info">Rare blood type, high demand</div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="blood-group-card">
                        <div class="blood-group-badge">AB+</div>
                        <div class="blood-group-type">AB Positive</div>
                        <div class="blood-group-info">Universal recipient</div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="blood-group-card">
                        <div class="blood-group-badge">AB-</div>
                        <div class="blood-group-type">AB Negative</div>
                        <div class="blood-group-info">Rare universal plasma donor</div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="blood-group-card">
                        <div class="blood-group-badge">O+</div>
                        <div class="blood-group-type">O Positive</div>
                        <div class="blood-group-info">Most common, universal donor</div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="blood-group-card">
                        <div class="blood-group-badge">O-</div>
                        <div class="blood-group-type">O Negative</div>
                        <div class="blood-group-info">Universal blood donor</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-gray-800">What People Say</h2>
                <p class="lead text-gray-600">Real stories from our community</p>
            </div>
            
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            BloodNet helped me find a donor for my father's surgery within hours. The platform is easy to use and the response was incredible.
                        </div>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">SJ</div>
                            <div>
                                <div class="testimonial-name">Sarah Johnson</div>
                                <div class="testimonial-role">Family Member</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            As a regular donor, I love how BloodNet makes it easy to update my availability and help those in need in my community.
                        </div>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">MC</div>
                            <div>
                                <div class="testimonial-name">Michael Chen</div>
                                <div class="testimonial-role">Blood Donor</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            Our hospital relies on BloodNet for emergency blood requests. It has significantly improved our response time and patient outcomes.
                        </div>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">DR</div>
                            <div>
                                <div class="testimonial-name">Dr. Rachel Davis</div>
                                <div class="testimonial-role">Hospital Administrator</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modern Call to Action Section -->
    <section class="cta-section">
        <div class="container cta-content">
            <h2 class="cta-title">Ready to Save Lives?</h2>
            <p class="cta-subtitle">Join our community of blood donors and help those in need</p>
            <?php if (!Auth::isLoggedIn()): ?>
                <div class="cta-buttons">
                    <a href="register.php" class="btn btn-light btn-lg">
                        <i class="bi bi-person-plus me-2"></i>Register as Donor
                    </a>
                    <a href="register.php" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-hospital me-2"></i>Register as Hospital
                    </a>
                    <a href="donor_search.php" class="btn btn-ghost btn-lg text-white border-white">
                        <i class="bi bi-search me-2"></i>Search Donors
                    </a>
                </div>
            <?php else: ?>
                <div class="cta-buttons">
                    <a href="dashboard.php" class="btn btn-light btn-lg">
                        <i class="bi bi-speedometer2 me-2"></i>Go to Dashboard
                    </a>
                    <a href="donor_search.php" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-search me-2"></i>Find Donors
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Modern Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5><i class="bi bi-droplet-fill me-2"></i>BloodNet</h5>
                    <p class="text-gray-400">Connecting blood donors with those in need through our innovative platform. Every donation counts, every life matters.</p>
                    <div class="mt-3">
                        <a href="#" class="text-gray-400 me-3"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-gray-400 me-3"><i class="bi bi-twitter fs-5"></i></a>
                        <a href="#" class="text-gray-400 me-3"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="text-gray-400"><i class="bi bi-linkedin fs-5"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="text-uppercase text-gray-500 mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#home" class="text-gray-400">Home</a></li>
                        <li class="mb-2"><a href="#features" class="text-gray-400">Features</a></li>
                        <li class="mb-2"><a href="#how-it-works" class="text-gray-400">How It Works</a></li>
                        <li class="mb-2"><a href="donor_search.php" class="text-gray-400">Search Donors</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="text-uppercase text-gray-500 mb-3">Services</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="register.php" class="text-gray-400">Register</a></li>
                        <li class="mb-2"><a href="blood_request_create.php" class="text-gray-400">Request Blood</a></li>
                        <li class="mb-2"><a href="login.php" class="text-gray-400">Login</a></li>
                        <li class="mb-2"><a href="dashboard.php" class="text-gray-400">Dashboard</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="text-uppercase text-gray-500 mb-3">Support</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-gray-400">Help Center</a></li>
                        <li class="mb-2"><a href="#" class="text-gray-400">Contact Us</a></li>
                        <li class="mb-2"><a href="#" class="text-gray-400">Privacy Policy</a></li>
                        <li class="mb-2"><a href="#" class="text-gray-400">Terms of Service</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="text-uppercase text-gray-500 mb-3">Emergency</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="tel:911" class="text-gray-400">Emergency: 911</a></li>
                        <li class="mb-2"><a href="tel:1-800-RED-CROSS" class="text-gray-400">Red Cross: 1-800-RED-CROSS</a></li>
                        <li class="mb-2"><a href="#" class="text-gray-400">Find Blood Bank</a></li>
                        <li class="mb-2"><a href="#" class="text-gray-400">Emergency Guidelines</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-top mt-4 pt-4">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="text-gray-400 mb-0">&copy; 2024 BloodNet. All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="text-gray-400 mb-0">Made with <i class="bi bi-heart-fill text-danger"></i> for saving lives</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="btn btn-blood btn-lg position-fixed bottom-0 end-0 m-3 rounded-circle shadow-lg" style="display: none; z-index: 1000;">
        <i class="bi bi-arrow-up"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        // Back to top functionality
        const backToTopButton = document.getElementById('backToTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopButton.style.display = 'block';
            } else {
                backToTopButton.style.display = 'none';
            }
        });
        
        backToTopButton.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offset = 80; // Account for fixed navbar
                    const targetPosition = target.offsetTop - offset;
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in-up');
                }
            });
        }, observerOptions);
        
        // Observe all feature cards and stats cards
        document.querySelectorAll('.feature-card, .stats-card, .step-card, .blood-group-card, .testimonial-card').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>
