<?php 
session_start(); 
include 'includes/db_config.php'; // เพิ่มการเชื่อมต่อฐานข้อมูล

if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

// ฟังก์ชันนับข้อความที่ Admin ตอบกลับมา แต่ User ยังไม่ได้เปิดอ่าน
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
    <title>Dashboard - Badmintonna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="main-app-container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h1 class="fw-bold m-0" style="font-size: 40px;">Badmintonna</h1>
            <div class="d-flex align-items-center">
                <span class="me-3 fw-bold" style="font-size: 18px;">สวัสดี, <?php echo $_SESSION['user_name']; ?></span>
                <a href="logout.php" class="btn btn-outline-danger rounded-pill px-4 fw-bold">Logout</a>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-12 col-lg-6">
                <a href="booking.php" class="custom-card">
                    <div class="custom-card-title">Book a Court</div>
                    <img src="assets/images/court.jpg" alt="Court">
                </a>
            </div>
            <div class="col-12 col-lg-6">
                <a href="rent.php" class="custom-card">
                    <div class="custom-card-title">Rent Rackets & Shuttlecocks</div>
                    <img src="assets/images/racket.jpg" alt="Racket">
                </a>
            </div>
        </div>
    </div>

    <nav class="bottom-nav">
        <a href="dashboard.php" class="nav-item active"><i class="fas fa-home"></i></a>
        <a href="booking.php" class="nav-item"><i class="fas fa-shopping-bag"></i></a>
        <a href="history.php" class="nav-item"><i class="fas fa-calendar-alt"></i></a>
        
        <a href="chat_user.php" class="nav-item position-relative">
            <i class="fas fa-comment-dots"></i>
            <?php if($unread_count > 0): ?>
                <span class="position-absolute translate-middle badge rounded-pill bg-danger" 
                      style="top: 10px; left: 80%; font-size: 10px; padding: 4px 6px;">
                    <?php echo $unread_count; ?>
                </span>
            <?php endif; ?>
        </a>
        
        <a href="profile.php" class="nav-item"><i class="fas fa-user"></i></a>
    </nav>
</body>
</html>