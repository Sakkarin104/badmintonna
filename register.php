<?php
session_start();
/* แก้ไข Path: ดึงไฟล์จากโฟลเดอร์ includes ในระดับเดียวกัน */
include 'includes/db_config.php'; 

if (isset($_POST['register'])) {
    $name = $_POST['fullname'];
    $phone = $_POST['phone'];
    // ทำการ Hash รหัสผ่านเพื่อความปลอดภัย
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // ใช้คำสั่ง SQL เพื่อเพิ่มข้อมูลผู้ใช้ใหม่ลงในตาราง users
    $sql = "INSERT INTO users (fullname, phone, password) VALUES ('$name', '$phone', '$password')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('สมัครสมาชิกเรียบร้อยแล้ว!'); window.location='login.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Badmintonna - Register</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; text-align: center; padding: 50px; background-color: #f9f9f9; }
        .register-container { background: white; padding: 30px; border-radius: 20px; display: inline-block; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 320px; }
        .input-box { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 10px; box-sizing: border-box; }
        .btn-green { background-color: #8FD6A3; color: white; border: none; padding: 15px; width: 100%; border-radius: 10px; cursor: pointer; font-weight: bold; font-size: 16px; }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>Sign Up</h2>
        <form method="POST">
            <input type="text" name="fullname" class="input-box" placeholder="Full Name" required>
            <input type="text" name="phone" class="input-box" placeholder="Phone Number" required>
            <input type="password" name="password" class="input-box" placeholder="Password" required>
            <button type="submit" name="register" class="btn-green">Sign Up</button>
        </form>
        <p>Already have an account? <a href="login.php" style="color: #8FD6A3; text-decoration: none;">Sign In</a></p>
    </div>
</body>
</html>