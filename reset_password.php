<?php
session_start();
include 'includes/db_config.php';

if (isset($_POST['reset_pwd'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    // ตรวจสอบความถูกต้องจากชื่อและเบอร์
    $check = $conn->query("SELECT * FROM users WHERE fullname='$fullname' AND phone='$phone'");

    if ($check->num_rows > 0) {
        $conn->query("UPDATE users SET password='$new_password' WHERE fullname='$fullname' AND phone='$phone'");
        echo "<script>alert('Reset Password Successful!'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Invalid information! Please check your name and phone number.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Badmintonna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            font-family: 'Helvetica', sans-serif;
        }

        .reset-card {
            background: #fff;
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
            text-align: left;
        }

        .form-control {
            border-radius: 15px;
            padding: 12px 20px;
            border: 1px solid #eee;
            margin-bottom: 5px;
        }

        .btn-dark {
            background-color: #1a1a1a;
            border: none;
            padding: 15px;
            border-radius: 15px;
            font-weight: bold;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="reset-card">
        <h2 class="fw-bold mb-4 text-center">Reset Password</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="small fw-bold mb-1 text-muted">Fullname</label>
                <input type="text" name="fullname" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="small fw-bold mb-1 text-muted">Phone Number</label>
                <input type="text" name="phone" class="form-control" required>
            </div>
            <div class="mb-4">
                <label class="small fw-bold mb-1 text-muted">New Password</label>
                <input type="password" name="new_password" class="form-control" required>
            </div>
            <button type="submit" name="reset_pwd" class="btn btn-dark w-100">Update Password</button>
            <div class="text-center mt-4">
                <a href="login.php" class="text-muted small text-decoration-none">Back to Login</a>
            </div>
        </form>
    </div>
</body>

</html>