<?php
session_start();
/* ล้างข้อมูล Session ทั้งหมดของผู้ใช้ */
session_unset();
session_destroy();

/* เมื่อ Logout เสร็จ ให้ดีดกลับไปหน้า Login ที่อยู่ในระดับโฟลเดอร์เดียวกัน */
header("Location: login.php");
exit();
?>