<?php
session_start();
include 'includes/db_config.php';

if (isset($_POST['login'])) {
    // รับค่าจากช่องแรก (ตั้งชื่อว่า identifier เพื่อให้สื่อว่าจะเป็นชื่อหรือเบอร์ก็ได้)
    $identifier = mysqli_real_escape_string($conn, $_POST['identifier']);
    $password = $_POST['password'];

    // ค้นหาผู้ใช้จาก Fullname หรือเบอร์โทรศัพท์
    $result = $conn->query("SELECT * FROM users WHERE phone = '$identifier' OR fullname = '$identifier'");

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();
        } else {
            echo "<script>alert('รหัสผ่านไม่ถูกต้อง');</script>";
        }
    } else {
        echo "<script>alert('ไม่พบข้อมูลผู้ใช้นี้ในระบบ');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>Badmintonna - Login</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            text-align: center;
            padding: 50px;
            background-color: #f9f9f9;
        }

        .login-container {
            background: white;
            padding: 30px;
            border-radius: 20px;
            display: inline-block;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 320px;
        }

        .input-box {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 10px;
            box-sizing: border-box;
        }

        .btn-green {
            background-color: #8FD6A3;
            color: white;
            border: none;
            padding: 15px;
            width: 100%;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            margin-top: 10px;
        }

        .forgot-link {
            display: block;
            text-align: right;
            font-size: 12px;
            color: #888;
            text-decoration: none;
            margin-bottom: 10px;
        }

        .forgot-link:hover {
            color: #8FD6A3;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <h1>Badmintonna</h1>
        <h2>Welcome!</h2>
        <form method="POST">
            <input type="text" name="identifier" class="input-box" placeholder="Fullname or Phone Number" required>
            <input type="password" name="password" class="input-box" placeholder="Password" required>
            <a href="reset_password.php" class="forgot-link">Forgot Password?</a>
            <button type="submit" name="login" class="btn-green">Sign In</button>
        </form>
        <p style="font-size: 14px; margin-top: 20px;">Don't have an account? <a href="register.php" style="color: #8FD6A3; text-decoration: none; font-weight: bold;">Register Now</a></p>
    </div>
</body>

</html>