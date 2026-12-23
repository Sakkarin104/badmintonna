<?php 
session_start(); 
/* แก้ไข Path: ดึงไฟล์จากโฟลเดอร์ includes ในระดับเดียวกัน */
include 'includes/db_config.php'; 
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$user_id = $_SESSION['user_id'];

// ดึงข้อมูลประวัติการจอง
$sql = "SELECT b.*, c.court_name FROM bookings b JOIN courts c ON b.court_id = c.court_id WHERE b.user_id = '$user_id' ORDER BY b.created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History - Badmintonna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
    <div class="main-app-container">
        <h2 class="fw-bold text-center my-4">My History</h2>
        
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="history-card">
                    <div class="history-item-header">
                        <div class="fw-bold fs-5"><?php echo $row['court_name']; ?></div>
                        <span class="history-status-badge"><?php echo strtoupper($row['status']); ?></span>
                    </div>
                    
                    <div class="text-muted small mt-2">
                        <i class="fas fa-calendar-alt"></i> Date: 
                        <?php 
                            $date_val = $row['booking_date'] ?? $row['date'];
                            /* ป้องกันการแสดงวันที่ปี -0001 หากข้อมูลใน Database ผิดพลาด */
                            echo ($date_val && $date_val != '0000-00-00') ? date('d M Y', strtotime($date_val)) : 'TBD'; 
                        ?>
                        <br>
                        <i class="fas fa-clock"></i> Time: <?php echo $row['start_time']; ?>
                    </div>
                    
                    <div class="history-total-price">
                        Total: <?php echo number_format($row['total_price'], 0); ?> THB
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="text-center text-muted mt-5">
                <i class="fas fa-history fa-3x mb-3"></i>
                <p>No history found.</p>
            </div>
        <?php endif; ?>
    </div>

    <nav class="bottom-nav">
        <a href="dashboard.php" class="nav-item"><i class="fas fa-home"></i></a>
        <a href="booking.php" class="nav-item"><i class="fas fa-shopping-bag"></i></a>
        <a href="history.php" class="nav-item active"><i class="fas fa-calendar-alt"></i></a>
        <a href="chat_user.php" class="nav-item"><i class="fas fa-comment-dots"></i></a>
        <a href="profile.php" class="nav-item"><i class="fas fa-user"></i></a>
    </nav>
</body>
</html>