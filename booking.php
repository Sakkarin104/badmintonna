<?php 
session_start(); 
/* ดึงไฟล์จากโฟลเดอร์ includes ในระดับเดียวกัน */
include 'includes/db_config.php'; 

/* ตรวจสอบการเชื่อมต่อฐานข้อมูล */
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/* ดึงเฉพาะสนามที่มีสถานะเป็น available (พร้อมใช้งาน) เท่านั้น */
$courts = $conn->query("SELECT * FROM courts WHERE status = 'available'");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - Badmintonna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
    <div class="main-app-container">
        <div class="d-flex align-items-center mb-4">
            <a href="dashboard.php" class="text-dark fs-3 text-decoration-none fw-bold">‹</a>
            <h2 class="flex-grow-1 text-center m-0 fw-bold">Book a Court</h2>
        </div>

        <form action="booking_session.php" method="POST" id="bookingForm">
            
            <div class="mb-4">
                <h6 class="mb-2 fw-bold text-dark">Select Date</h6>
                <input type="date" name="booking_date" id="booking_date" 
                       class="form-control rounded-pill px-4 py-2 border-dark fw-bold shadow-sm" 
                       min="<?php echo date('Y-m-d'); ?>" 
                       max="<?php echo date('Y-m-d', strtotime('+30 days')); ?>" 
                       value="<?php echo date('Y-m-d'); ?>" required>
                <small class="text-muted ps-2">* จองล่วงหน้าได้สูงสุด 30 วัน</small>
            </div>

            <h6 class="mb-2 fw-bold text-dark">Select Court</h6>
            <div class="row g-2 mb-4">
                <?php while($row = $courts->fetch_assoc()): ?>
                    <div class="col-6">
                        <div class="selectable-option">
                            <input type="radio" name="court_id" id="c<?php echo $row['court_id']; ?>" value="<?php echo $row['court_id']; ?>" required>
                            <label for="c<?php echo $row['court_id']; ?>" class="fw-bold py-2 border-dark w-100 text-center" style="color:#000;">
                                <?php echo htmlspecialchars($row['court_name']); ?>
                            </label>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <h6 class="mb-2 fw-bold text-dark">Select Time</h6>
            <div class="row g-2 mb-4">
                <?php 
                $times = ["09:00-10:00", "10:00-11:00", "11:00-12:00", "13:00-14:00", "14:00-15:00", "15:00-16:00", "18:00-19:00", "19:00-20:00"];
                foreach($times as $t): ?>
                    <div class="col-6">
                        <div class="selectable-option">
                            <input type="radio" name="start_time" id="time_<?php echo $t; ?>" value="<?php echo $t; ?>" required>
                            <label for="time_<?php echo $t; ?>" class="fw-bold py-2 border-dark w-100 text-center" style="color:#000;">
                                <?php echo $t; ?>
                            </label>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="submit" class="btn-confirm-custom shadow mt-4 mb-5">Confirm Booking</button>
        </form>
    </div>

    <nav class="bottom-nav">
        <a href="dashboard.php" class="nav-item"><i class="fas fa-home"></i></a>
        <a href="booking.php" class="nav-item active"><i class="fas fa-shopping-bag"></i></a>
        <a href="history.php" class="nav-item"><i class="fas fa-calendar-alt"></i></a>
        <a href="chat_user.php" class="nav-item"><i class="fas fa-comment-dots"></i></a>
        <a href="profile.php" class="nav-item"><i class="fas fa-user"></i></a>
    </nav>
</body>
</html>