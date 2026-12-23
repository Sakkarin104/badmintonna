<?php
session_start();
include 'includes/db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// เมื่อเปิดหน้าแชท ให้เคลียร์สถานะเป็น "อ่านแล้ว" สำหรับข้อความที่ Admin ตอบมา
$conn->query("UPDATE messages SET is_read = 1 WHERE sender_id = '$user_id' AND is_admin_reply = 1");

// เมื่อมีการกดส่งข้อความ
if (isset($_POST['send_msg'])) {
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    if (!empty($msg)) {
        $conn->query("INSERT INTO messages (sender_id, message_text, is_admin_reply, is_read) VALUES ('$user_id', '$msg', 0, 0)");
        header("Location: chat_user.php"); // Refresh เพื่อเคลียร์ช่อง Input
        exit();
    }
}

// ดึงประวัติการแชท
$chat_res = $conn->query("SELECT * FROM messages WHERE sender_id = '$user_id' ORDER BY sent_at ASC");

// นับข้อความใหม่ (สำหรับแสดงในจุดแดงของเมนูล่าง)
$unread_query = $conn->query("SELECT COUNT(*) as unread FROM messages WHERE sender_id = '$user_id' AND is_admin_reply = 1 AND is_read = 0");
$unread_data = $unread_query->fetch_assoc();
$unread_count = $unread_data['unread'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Support - Badmintonna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .chat-box { height: 60vh; overflow-y: auto; padding: 15px; background: #fff; border-radius: 20px; }
        .msg-bubble { padding: 10px 15px; border-radius: 15px; margin-bottom: 10px; max-width: 80%; position: relative; }
        .msg-user { background: #000; color: #fff; align-self: flex-end; margin-left: auto; border-bottom-right-radius: 2px; }
        .msg-admin { background: #f0f0f0; color: #000; align-self: flex-start; border-bottom-left-radius: 2px; }
    </style>
</head>
<body class="bg-light">
    <div class="main-app-container">
        <div class="d-flex align-items-center mb-3">
            <a href="dashboard.php" class="text-dark fs-4 text-decoration-none"><i class="fas fa-chevron-left"></i></a>
            <h2 class="flex-grow-1 text-center m-0 fw-bold">Chat Support</h2>
        </div>

        <div class="chat-box d-flex flex-column shadow-sm mb-3" id="chatWindow">
            <?php while($row = $chat_res->fetch_assoc()): ?>
                <div class="msg-bubble <?php echo $row['is_admin_reply'] ? 'msg-admin' : 'msg-user'; ?>">
                    <?php echo $row['message_text']; ?>
                    <div style="font-size: 9px; opacity: 0.6; text-align: right; margin-top: 4px;">
                        <?php echo date('H:i', strtotime($row['sent_at'])); ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <form method="POST" class="d-flex gap-2 mb-5 pb-4">
            <input type="text" name="message" class="form-control rounded-pill border-0 shadow-sm px-4" placeholder="Type a message..." required autocomplete="off">
            <button type="submit" name="send_msg" class="btn btn-dark rounded-circle" style="width: 50px; height: 50px;">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </div>

    <nav class="bottom-nav">
        <a href="dashboard.php" class="nav-item"><i class="fas fa-home"></i></a>
        <a href="booking.php" class="nav-item"><i class="fas fa-shopping-bag"></i></a>
        <a href="history.php" class="nav-item"><i class="fas fa-calendar-alt"></i></a>
        <a href="chat_user.php" class="nav-item active position-relative">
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

    <script>
        // เลื่อนลงล่างสุดอัตโนมัติ
        var chatWindow = document.getElementById("chatWindow");
        chatWindow.scrollTop = chatWindow.scrollHeight;
    </script>
</body>
</html>