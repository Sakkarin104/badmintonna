<?php 
session_start(); 
if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Badmintonna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .hero-title { font-size: 2.2rem; font-weight: 800; margin-bottom: 5px; }
        .hero-sub { font-size: 1rem; color: #666; margin-bottom: 25px; }
        /* ปรับเฉพาะรูปภาพในการ์ดหน้า Index ให้แสดงผลเหมือน Dashboard */
        .index-card img { 
            height: 280px !important; 
            object-fit: cover !important; 
        }
        /* เจาะจงรูปไม้แบดให้เห็นเต็มคันตามที่คุณต้องการ */
        .index-card[href*="login"] img[alt="Racket"] {
            object-fit: contain !important;
            padding: 15px;
            background: #fff;
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-light bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Badmintonna</a>
            <div>
                <a href="login.php" class="btn btn-outline-dark rounded-pill px-3 btn-sm">Sign In</a>
                <a href="register.php" class="btn btn-success rounded-pill px-3 btn-sm" style="background:#8FD6A3; border:none;">Register</a>
            </div>
        </div>
    </nav>

    <div class="main-app-container">
        <div class="text-center mt-4">
            <h1 class="hero-title">พร้อมตบหรือยัง?</h1>
            <p class="hero-sub">จองสนามแบดมินตันและเช่าอุปกรณ์ง่ายๆ ในไม่กี่วินาที</p>
        </div>

        <div class="row g-4 justify-content-center mb-5">
            <div class="col-12 col-md-5">
                <a href="login.php" class="custom-card index-card shadow-sm">
                    <div class="custom-card-title py-3 text-center">Book a Court</div>
                    <img src="assets/images/court.jpg" alt="Court">
                </a>
            </div>
            <div class="col-12 col-md-5">
                <a href="login.php" class="custom-card index-card shadow-sm">
                    <div class="custom-card-title py-3 text-center">Rent Equipment</div>
                    <img src="assets/images/racket.jpg" alt="Racket">
                </a>
            </div>
        </div>
    </div>

    <nav class="bottom-nav">
        <a href="index.php" class="nav-item active"><i class="fas fa-home"></i></a>
        <a href="login.php" class="nav-item"><i class="fas fa-shopping-bag"></i></a>
        <a href="login.php" class="nav-item"><i class="fas fa-calendar-alt"></i></a>
        <a href="chat_user.php" class="nav-item"><i class="fas fa-comment-dots"></i></a>
        <a href="login.php" class="nav-item"><i class="fas fa-user"></i></a>
    </nav>
</body>
</html>