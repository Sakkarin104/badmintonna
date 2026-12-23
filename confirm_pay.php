<?php
session_start();
/* แก้ไข Path: ดึงไฟล์จากโฟลเดอร์ includes ในระดับเดียวกัน */
include 'includes/db_config.php';

// ตรวจสอบความปลอดภัย
if (!isset($_SESSION['user_id']) || !isset($_SESSION['temp_booking'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$booking_temp = $_SESSION['temp_booking'];
$total_price = isset($_POST['total']) ? $_POST['total'] : 0;

// 1. เตรียมข้อมูลการจองหลัก
$court_id = mysqli_real_escape_string($conn, $booking_temp['court_id']);
$start_time = mysqli_real_escape_string($conn, $booking_temp['start_time']);

// --- แก้ไขจุดนี้: รับค่า booking_date จาก Session ที่ได้จากหน้าปฏิทิน ---
$booking_date = mysqli_real_escape_string($conn, $booking_temp['booking_date']);

// บันทึกข้อมูลการจองหลัก (เพิ่มคอลัมน์ booking_date เข้าไปในคำสั่ง INSERT)
$sql_booking = "INSERT INTO bookings (user_id, court_id, booking_date, start_time, total_price, status) 
                VALUES ('$user_id', '$court_id', '$booking_date', '$start_time', '$total_price', 'pending')";

if ($conn->query($sql_booking) === TRUE) {
    $last_booking_id = $conn->insert_id;

    // 2. บันทึกอุปกรณ์ที่ยืม (ถ้ามี)
    if (isset($_SESSION['temp_items']) && !empty($_SESSION['temp_items'])) {
        foreach ($_SESSION['temp_items'] as $product_id => $qty) {
            if ($qty > 0) {
                $product_id = mysqli_real_escape_string($conn, $product_id);

                // --- แก้ไขจุดนี้: เปลี่ยนจาก price เป็น price_per_unit ---
                $p_res = $conn->query("SELECT price_per_unit FROM products WHERE product_id = '$product_id'");
                $price = ($p_res && $p_row = $p_res->fetch_assoc()) ? $p_row['price_per_unit'] : 0;
                $subtotal = $price * $qty;

                $sql_rental = "INSERT INTO rental_items (booking_id, product_id, quantity, subtotal) 
                               VALUES ('$last_booking_id', '$product_id', '$qty', '$subtotal')";
                $conn->query($sql_rental);
            }
        }
    }

    // ล้างค่าชั่วคราวทิ้งเพื่อให้เริ่มการจองใหม่ได้
    unset($_SESSION['temp_booking']);
    unset($_SESSION['temp_items']);

    echo "<script>alert('ส่งข้อมูลการจองแล้ว กรุณารอเจ้าหน้าที่ตรวจสอบสถานะ!'); window.location='history.php';</script>";
} else {
    echo "Error: " . $conn->error;
}
