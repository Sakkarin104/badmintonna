<?php
session_start();
include 'includes/db_config.php';

// ป้องกัน User ทั่วไปแอบเข้ามา
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// ดึงรายชื่อลูกค้าที่เคยส่งข้อความหา Admin
$sql = "SELECT DISTINCT u.user_id, u.fullname, 
        (SELECT message_text FROM messages WHERE sender_id = u.user_id ORDER BY sent_at DESC LIMIT 1) as last_msg,
        (SELECT sent_at FROM messages WHERE sender_id = u.user_id ORDER BY sent_at DESC LIMIT 1) as last_time
        FROM users u
        JOIN messages m ON u.user_id = m.sender_id
        ORDER BY last_time DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Customer Support - Staff</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex align-items-center mb-4">
            <a href="admin_dashboard.php" class="text-dark fs-4 me-3"><i class="fas fa-arrow-left"></i></a>
            <h2 class="fw-bold m-0">Customer Chats</h2>
        </div>

        <div class="list-group shadow-sm rounded-4 overflow-hidden">
            <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <a href="admin_chat_room.php?user_id=<?php echo $row['user_id']; ?>" class="list-group-item list-group-item-action py-3 border-0 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 fw-bold"><?php echo $row['fullname']; ?></h6>
                            <p class="mb-0 text-muted small"><?php echo $row['last_msg']; ?></p>
                        </div>
                        <span class="text-muted small"><?php echo date('H:i', strtotime($row['last_time'])); ?></span>
                    </div>
                </a>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="p-5 text-center bg-white text-muted">ไม่มีข้อความจากลูกค้าในขณะนี้</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>