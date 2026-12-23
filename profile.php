<?php 
session_start(); 
include 'includes/db_config.php'; // เพิ่มการเชื่อมต่อ DB

if(!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

// ฟังก์ชันนับข้อความที่ยังไม่ได้อ่าน
$user_id = $_SESSION['user_id'];
$unread_query = $conn->query("SELECT COUNT(*) as unread FROM messages WHERE sender_id = '$user_id' AND is_admin_reply = 1 AND is_read = 0");
$unread_data = $unread_query->fetch_assoc();
$unread_count = $unread_data['unread'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Badmintonna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
    <div class="main-app-container">
        <div class="profile-card text-center mb-4">
            <div class="profile-avatar-circle mb-3">
                <i class="fas fa-user-circle fa-5x text-secondary"></i>
            </div>
            <h2 class="fw-bold m-0"><?php echo $_SESSION['user_name']; ?></h2>
            <p class="text-muted small">Badmintonna Member</p>
        </div>

        <div class="bg-white rounded-4 shadow-sm overflow-hidden mb-4">
            <a href="history.php" class="profile-menu-item">
                <div class="d-flex align-items-center">
                    <i class="fas fa-calendar-check me-3 text-dark"></i>
                    <span>My Bookings</span>
                </div>
                <i class="fas fa-chevron-right small text-muted"></i>
            </a>
            <a href="#" class="profile-menu-item">
                <div class="d-flex align-items-center">
                    <i class="fas fa-credit-card me-3 text-dark"></i>
                    <span>Payment Methods</span>
                </div>
                <i class="fas fa-chevron-right small text-muted"></i>
            </a>
            <a href="#" class="profile-menu-item">
                <div class="d-flex align-items-center">
                    <i class="fas fa-shield-alt me-3 text-dark"></i>
                    <span>Privacy & Security</span>
                </div>
                <i class="fas fa-chevron-right small text-muted"></i>
            </a>
            <a href="#" class="profile-menu-item border-0">
                <div class="d-flex align-items-center">
                    <i class="fas fa-question-circle me-3 text-dark"></i>
                    <span>Help & Support</span>
                </div>
                <i class="fas fa-chevron-right small text-muted"></i>
            </a>
        </div>

        <div class="px-2">
            <a href="logout.php" class="btn btn-logout-custom w-100 shadow-sm py-3 fw-bold">
                <i class="fas fa-sign-out-alt me-2"></i>Logout
            </a>
        </div>
    </div>

    <nav class="bottom-nav">
        <a href="dashboard.php" class="nav-item">
            <i class="fas fa-home"></i>
        </a>
        <a href="booking.php" class="nav-item">
            <i class="fas fa-shopping-bag"></i>
        </a>
        <a href="history.php" class="nav-item">
            <i class="fas fa-calendar-alt"></i>
        </a>
        
        <a href="chat_user.php" class="nav-item position-relative">
            <i class="fas fa-comment-dots"></i>
            <?php if($unread_count > 0): ?>
                <span class="position-absolute translate-middle badge rounded-pill bg-danger" 
                style="top: 10px; left: 80%; font-size: 10px; padding: 4px 6px;">
                <?php echo $unread_count; ?>
                </span>
            <?php endif; ?>
        </a>

        <a href="profile.php" class="nav-item active">
            <i class="fas fa-user"></i>
        </a>
    </nav>
</body>
</html>