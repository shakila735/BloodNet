<?php
/**
 * Notifications Page
 * BloodNet - Role-Based Blood Donor Finder System
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../includes/notifications.php';

// Require donor role
Auth::requireRole('Donor');

// Get current user
$currentUser = Auth::getCurrentUser();

// Handle mark as read action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!verifyCSRFToken($csrfToken)) {
        redirect('notifications.php', 'Invalid request. Please try again.', 'error');
    }
    
    if ($_POST['action'] === 'mark_read' && isset($_POST['notification_id'])) {
        $notificationId = (int)$_POST['notification_id'];
        if (markNotificationAsRead($notificationId, $currentUser['user_id'])) {
            redirect('notifications.php', 'Notification marked as read', 'success');
        }
    } elseif ($_POST['action'] === 'mark_all_read') {
        $markedCount = markAllNotificationsAsRead($currentUser['user_id']);
        redirect('notifications.php', "Marked {$markedCount} notifications as read", 'success');
    }
}

// Get pagination parameters
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

// Get filter parameters
$filter = $_GET['filter'] ?? 'all';
$notifications = [];
$totalNotifications = 0;

// Get notifications based on filter
switch ($filter) {
    case 'unread':
        $notifications = getUserNotifications($currentUser['user_id'], $limit, true);
        $totalNotifications = getUnreadNotificationCount($currentUser['user_id']);
        break;
    case 'read':
        // Get read notifications
        global $database;
        $notifications = $database->fetchAll(
            "SELECT n.*, 
                    CASE 
                        WHEN n.related_id IS NOT NULL AND n.notification_type = 'blood_request' 
                        THEN CONCAT('/blood_request_view.php?id=', n.related_id)
                        ELSE '#'
                    END as action_url
             FROM notifications n 
             WHERE n.user_id = ? AND n.is_read = TRUE 
             ORDER BY n.created_at DESC 
             LIMIT ? OFFSET ?", 
            [$currentUser['user_id'], $limit, $offset]
        );
        $totalResult = $database->fetch(
            "SELECT COUNT(*) as count FROM notifications 
             WHERE user_id = ? AND is_read = TRUE", 
            [$currentUser['user_id']]
        );
        $totalNotifications = $totalResult['count'] ?? 0;
        break;
    default:
        // Get all notifications
        global $database;
        $notifications = $database->fetchAll(
            "SELECT n.*, 
                    CASE 
                        WHEN n.related_id IS NOT NULL AND n.notification_type = 'blood_request' 
                        THEN CONCAT('/blood_request_view.php?id=', n.related_id)
                        ELSE '#'
                    END as action_url
             FROM notifications n 
             WHERE n.user_id = ? 
             ORDER BY n.created_at DESC 
             LIMIT ? OFFSET ?", 
            [$currentUser['user_id'], $limit, $offset]
        );
        $totalResult = $database->fetch(
            "SELECT COUNT(*) as count FROM notifications 
             WHERE user_id = ?", 
            [$currentUser['user_id']]
        );
        $totalNotifications = $totalResult['count'] ?? 0;
        break;
}

// Get pagination data
$pagination = getPaginationData($page, $totalNotifications, $limit);

// Get statistics
$unreadCount = getUnreadNotificationCount($currentUser['user_id']);
$readCount = $totalNotifications - $unreadCount;

$pageTitle = "Notifications - BloodNet";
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
    <style>
        .notification-item.unread {
            border-left: 4px solid #0d6efd;
            background-color: #f8f9fa;
        }
        .notification-item.read {
            opacity: 0.8;
        }
        .notification-item {
            transition: all 0.2s ease;
        }
        .notification-item:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .filter-btn.active {
            background-color: #0d6efd;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
        <div class="container-fluid">
            <a class="navbar-brand" href="../dashboard.php">
                <i class="bi bi-droplet-fill me-2"></i>BloodNet
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="notifications.php">
                            <i class="bi bi-bell me-1"></i>Notifications
                            <?php if ($unreadCount > 0): ?>
                                <span class="badge bg-warning ms-1"><?php echo $unreadCount; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($currentUser['name']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="../profile.php">
                                <i class="bi bi-person me-2"></i>Profile
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="../logout.php">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
                <div class="position-sticky pt-3">
                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                        <span>Donor Menu</span>
                    </h6>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="notifications.php">
                                <i class="bi bi-bell me-2"></i>Notifications
                                <?php if ($unreadCount > 0): ?>
                                    <span class="badge bg-danger ms-1"><?php echo $unreadCount; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../profile.php">
                                <i class="bi bi-person-badge me-2"></i>My Profile
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="bi bi-clipboard-pulse me-2"></i>Blood Requests
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="bi bi-calendar-check me-2"></i>Donation History
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Notifications</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <?php if ($unreadCount > 0): ?>
                            <form method="POST" action="" style="display: inline;">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="action" value="mark_all_read">
                                <button type="submit" class="btn btn-sm btn-outline-primary" onclick="return confirm('Mark all notifications as read?')">
                                    <i class="bi bi-check-all me-1"></i>Mark All as Read
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <?php displayMessage(); ?>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title text-primary"><?php echo $totalNotifications; ?></h5>
                                <p class="card-text">Total Notifications</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title text-warning"><?php echo $unreadCount; ?></h5>
                                <p class="card-text">Unread</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title text-success"><?php echo $readCount; ?></h5>
                                <p class="card-text">Read</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter Buttons -->
                <div class="mb-3">
                    <div class="btn-group" role="group">
                        <a href="?filter=all" class="btn <?php echo $filter === 'all' ? 'btn-primary active' : 'btn-outline-primary'; ?>">
                            All (<?php echo $totalNotifications; ?>)
                        </a>
                        <a href="?filter=unread" class="btn <?php echo $filter === 'unread' ? 'btn-primary active' : 'btn-outline-primary'; ?>">
                            Unread (<?php echo $unreadCount; ?>)
                        </a>
                        <a href="?filter=read" class="btn <?php echo $filter === 'read' ? 'btn-primary active' : 'btn-outline-primary'; ?>">
                            Read (<?php echo $readCount; ?>)
                        </a>
                    </div>
                </div>

                <!-- Notifications List -->
                <div class="card shadow">
                    <div class="card-body">
                        <?php if (empty($notifications)): ?>
                            <div class="text-center py-5">
                                <i class="bi bi-bell text-muted" style="font-size: 4rem;"></i>
                                <h4 class="mt-3 text-muted">No notifications</h4>
                                <p class="text-muted">
                                    <?php 
                                    if ($filter === 'unread') {
                                        echo 'You have no unread notifications.';
                                    } elseif ($filter === 'read') {
                                        echo 'You have no read notifications.';
                                    } else {
                                        echo 'You have no notifications yet.';
                                    }
                                    ?>
                                </p>
                            </div>
                        <?php else: ?>
                            <div class="notification-list">
                                <?php foreach ($notifications as $notification): ?>
                                    <div class="notification-item <?php echo $notification['is_read'] ? 'read' : 'unread'; ?> mb-3 p-3 border rounded">
                                        <div class="row">
                                            <div class="col-md-1">
                                                <div class="text-center">
                                                    <?php
                                                    $iconClass = 'bi-info-circle';
                                                    switch ($notification['notification_type']) {
                                                        case 'blood_request':
                                                            $iconClass = 'bi-droplet-fill text-danger';
                                                            break;
                                                        case 'request_update':
                                                            $iconClass = 'bi-arrow-repeat text-warning';
                                                            break;
                                                        case 'system':
                                                            $iconClass = 'bi-gear text-info';
                                                            break;
                                                        case 'reminder':
                                                            $iconClass = 'bi-bell text-primary';
                                                            break;
                                                    }
                                                    ?>
                                                    <i class="bi <?php echo $iconClass; ?>" style="font-size: 1.5rem;"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="fw-bold"><?php echo htmlspecialchars($notification['title']); ?></div>
                                                <div class="text-muted mb-2"><?php echo htmlspecialchars($notification['message']); ?></div>
                                                <div class="small text-muted">
                                                    <i class="bi bi-clock me-1"></i>
                                                    <?php echo formatDate($notification['created_at'], 'M d, Y H:i'); ?>
                                                    <?php if ($notification['is_read']): ?>
                                                        <span class="ms-3"><i class="bi bi-check-circle me-1"></i>Read on <?php echo formatDate($notification['read_at'], 'M d, H:i'); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="col-md-3 text-end">
                                                <?php if (!$notification['is_read']): ?>
                                                    <form method="POST" action="" style="display: inline-block;">
                                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                        <input type="hidden" name="action" value="mark_read">
                                                        <input type="hidden" name="notification_id" value="<?php echo $notification['notification_id']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-primary me-2">
                                                            <i class="bi bi-check me-1"></i>Mark Read
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                <?php if ($notification['action_url'] !== '#'): ?>
                                                    <a href="<?php echo htmlspecialchars($notification['action_url']); ?>" class="btn btn-sm btn-outline-success">
                                                        <i class="bi bi-eye me-1"></i>View
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- Pagination -->
                            <?php if ($pagination['total_pages'] > 1): ?>
                                <nav aria-label="Notifications pagination">
                                    <ul class="pagination justify-content-center">
                                        <?php if ($pagination['has_prev']): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?filter=<?php echo $filter; ?>&page=<?php echo $pagination['prev_page']; ?>">
                                                    <i class="bi bi-chevron-left"></i> Previous
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <?php
                                        $startPage = max(1, $pagination['current_page'] - 2);
                                        $endPage = min($pagination['total_pages'], $pagination['current_page'] + 2);
                                        
                                        for ($i = $startPage; $i <= $endPage; $i++):
                                        ?>
                                            <li class="page-item <?php echo $i === $pagination['current_page'] ? 'active' : ''; ?>">
                                                <a class="page-link" href="?filter=<?php echo $filter; ?>&page=<?php echo $i; ?>">
                                                    <?php echo $i; ?>
                                                </a>
                                            </li>
                                        <?php endfor; ?>

                                        <?php if ($pagination['has_next']): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?filter=<?php echo $filter; ?>&page=<?php echo $pagination['next_page']; ?>">
                                                    Next <i class="bi bi-chevron-right"></i>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
