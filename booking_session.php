<?php
session_start();
/* แก้ไข Path: ดึงไฟล์จากโฟลเดอร์ includes ในระดับเดียวกัน */
include 'includes/db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // รับค่าจากฟอร์มในหน้า booking.php
    $court_id = $_POST['court_id'];
    // วันที่ที่ลูกค้าเลือกจากปฏิทินในหน้า booking.php (ช่อง name="booking_date")
    $picked = $_POST['booking_date'] ?? '';
    $d = DateTime::createFromFormat('Y-m-d', $picked);
    $booking_date = ($d && $d->format('Y-m-d') === $picked) ? $picked : date('Y-m-d');
    $booking_day = date('D', strtotime($booking_date)); // เช่น Sat
    $start_time = $_POST['start_time'];

    // เก็บค่าลง Session เพื่อเอาไปใช้ในหน้าสรุปยอด (Summary/Cart)
    $_SESSION['temp_booking'] = [
        'court_id' => $court_id,
        'booking_day' => $booking_day,
        'start_time' => $start_time,
        'booking_date' => $booking_date // วันที่ลูกค้าเลือกจอง (เดิมใช้วันที่ทำรายการ ทำให้วันจองผิด)
    ];

    /* จุดสำคัญ: สั่งให้เด้งไปหน้า rent.php ทันทีหลังจากเก็บค่าเสร็จ 
       ลบ ../ ออกเพราะตอนนี้ไฟล์ PHP ทุกไฟล์อยู่ระดับเดียวกันแล้ว
    */
    header("Location: rent.php");
    exit();
} else {
    // ถ้าไม่ได้มาจากการส่งฟอร์ม ให้ดีดกลับไปหน้าจอง
    header("Location: booking.php");
    exit();
}
?>