<?php
session_start();
include 'includes/db_config.php';

// Security Check: Staff Only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$customer_id = mysqli_real_escape_string($conn, $_GET['user_id']);

// Update "Read" status when admin opens the chat
$conn->query("UPDATE messages SET is_read = 1 WHERE sender_id = '$customer_id' AND is_admin_reply = 0");

// Handle Reply Submission
if (isset($_POST['reply_msg'])) {
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    if (!empty($msg)) {
        $conn->query("INSERT INTO messages (sender_id, message_text, is_admin_reply, is_read) VALUES ('$customer_id', '$msg', 1, 0)");
        header("Location: admin_chat_room.php?user_id=$customer_id");
        exit();
    }
}

$user_res = $conn->query("SELECT fullname FROM users WHERE user_id = '$customer_id'");
$user_data = $user_res->fetch_assoc();
$chat_res = $conn->query("SELECT * FROM messages WHERE sender_id = '$customer_id' ORDER BY sent_at ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat with <?php echo $user_data['fullname']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .admin-header { background: #000; color: #fff; padding: 15px; border-radius: 0 0 20px 20px; }
        .chat-box { height: 62vh; overflow-y: auto; padding: 20px; background: #fff; border-radius: 20px; }
        .msg-bubble { padding: 12px 18px; border-radius: 15px; margin-bottom: 12px; max-width: 75%; }
        .msg-admin { background: #000; color: #fff; align-self: flex-end; margin-left: auto; border-bottom-right-radius: 2px; }
        .msg-user { background: #f0f0f0; color: #000; align-self: flex-start; border-bottom-left-radius: 2px; }
        .btn-quick-nav { border: 1px solid rgba(255,255,255,0.3); color: #fff; border-radius: 10px; padding: 6px 14px; font-size: 13px; text-decoration: none; transition: 0.3s; font-weight: 500; }
        .btn-quick-nav:hover { background: #fff; color: #000; border-color: #fff; }
    </style>
</head>
<body class="bg-light">
    <div class="admin-header shadow-sm mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <a href="admin_chat_list.php" class="text-white me-3 fs-5"><i class="fas fa-chevron-left"></i></a>
                <h5 class="m-0 fw-bold"><?php echo $user_data['fullname']; ?></h5>
            </div>
            
            <div class="d-flex gap-2">
                <a href="admin_dashboard.php" class="btn-quick-nav">
                    <i class="fas fa-list-check me-1"></i> Bookings
                </a>
                <a href="admin_manage_court.php" class="btn-quick-nav">
                    <i class="fas fa-table-tennis-paddle-ball me-1"></i> Courts
                </a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="chat-box d-flex flex-column shadow-sm mb-3" id="adminChatWindow">
            <?php while($row = $chat_res->fetch_assoc()): ?>
                <div class="msg-bubble <?php echo $row['is_admin_reply'] ? 'msg-admin' : 'msg-user'; ?>">
                    <?php echo $row['message_text']; ?>
                    <div style="font-size: 10px; opacity: 0.6; text-align: right; margin-top: 5px;">
                        <?php echo date('H:i', strtotime($row['sent_at'])); ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <form method="POST" class="d-flex gap-2">
            <input type="text" name="message" class="form-control rounded-pill px-4 border-0 shadow-sm" placeholder="Type a reply..." required autocomplete="off">
            <button type="submit" name="reply_msg" class="btn btn-dark rounded-circle" style="width: 55px; height: 55px;">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </div>

    <script>
        var chatWindow = document.getElementById("adminChatWindow");
        chatWindow.scrollTop = chatWindow.scrollHeight;
    </script>
</body>
</html>