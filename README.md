# Badmintonna

ระบบจองคอร์ตแบดมินตันและเช่าอุปกรณ์ ออกแบบให้ใช้บนมือถือเป็นหลัก พร้อมหลังบ้านสำหรับผู้ดูแล

*A mobile-first badminton court booking app with equipment rental, an admin back office, and customer chat. PHP + MySQL + Bootstrap 5.*

| จองคอร์ต | เช่าอุปกรณ์ | สรุปยอด | ประวัติการจอง |
|---|---|---|---|
| ![](docs/screenshots/booking.jpg) | ![](docs/screenshots/rent.jpg) | ![](docs/screenshots/after_cart.jpg) | ![](docs/screenshots/history.jpg) |

## ความสามารถหลัก

**ฝั่งลูกค้า**
- จองคอร์ตตามวันและช่วงเวลา (ล่วงหน้าได้สูงสุด 30 วัน)
- เช่าไม้แบดและลูกขนไก่ในขั้นตอนเดียวกัน แล้วดูสรุปยอดก่อนชำระ
- ดูประวัติและสถานะการจอง
- แชทสอบถามผู้ดูแล

**ฝั่งผู้ดูแล**
- ยืนยันหรือปฏิเสธการจอง
- เพิ่มคอร์ต และเปิดปิดคอร์ตเพื่อซ่อมบำรุง
- ดูสต็อกอุปกรณ์และรายการเช่า
- จัดการผู้ใช้ (เลื่อนเป็นผู้ดูแล / ลดสิทธิ์)
- ตอบแชทลูกค้า พร้อมแจ้งจำนวนข้อความที่ยังไม่ได้อ่าน

![หลังบ้านผู้ดูแล](docs/screenshots/admin_dashboard.jpg)

## เทคโนโลยี

PHP 8 (mysqli) · MySQL / MariaDB (6 ตาราง) · Bootstrap 5 · Font Awesome

## วิธีติดตั้ง (XAMPP)

1. คัดลอกโฟลเดอร์ไปไว้ที่ `C:\xampp\htdocs\Badmintonna`
2. phpMyAdmin → สร้างฐานข้อมูลชื่อ `badmintonna` → Import `badmintonna.sql`
3. เปิด `http://localhost/Badmintonna/`
4. บัญชีทดลอง (รหัสผ่าน `demo1234` ทั้งสองบัญชี)
   - ลูกค้า: เบอร์ `0800000001`
   - ผู้ดูแล: เบอร์ `0800000002`

ค่าการเชื่อมต่อฐานข้อมูลอยู่ที่ `includes/db_config.php`

---
ผู้พัฒนา: ศักรินทร์ น้อยอุดม
