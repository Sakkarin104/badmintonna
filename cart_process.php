<?php
session_start();
/* แก้ไข Path: ดึงไฟล์จากโฟลเดอร์ includes ในระดับเดียวกันเพื่อให้เชื่อมต่อ Database ได้ */
include 'includes/db_config.php';

if (!isset($_SESSION['temp_booking'])) {
    // หากไม่มีข้อมูลการจองหลงเหลือใน Session ให้ดีดกลับไปเริ่มใหม่ที่หน้าจอง
    header("Location: booking.php");
    exit();
}

$booking_data = $_SESSION['temp_booking'];
$rent_items = isset($_POST['items']) ? $_POST['items'] : [];
$_SESSION['temp_items'] = $rent_items;

// ดึงราคาค่าสนามจากฐานข้อมูล
$court_id = mysqli_real_escape_string($conn, $booking_data['court_id']);
$court_res = $conn->query("SELECT court_name, price_per_hour FROM courts WHERE court_id = '$court_id'");
$court_info = $court_res->fetch_assoc();
$court_price = $court_info['price_per_hour'] ?? 0;

$total = $court_price;
$item_html = "";

// คำนวณราคาสินค้า (อุปกรณ์เช่า) ที่เลือกมาจากหน้าก่อนหน้า
if (!empty($rent_items)) {
    foreach ($rent_items as $id => $qty) {
        if ($qty > 0) {
            $id = mysqli_real_escape_string($conn, $id);
            // --- แก้ไขจุดนี้: เปลี่ยนจาก price เป็น price_per_unit ---
            $p_res = $conn->query("SELECT product_name, price_per_unit FROM products WHERE product_id = '$id'");
            if ($p_res && $p_row = $p_res->fetch_assoc()) {
                // --- แก้ไขจุดนี้: ใช้ชื่อตัวแปรใหม่ price_per_unit ---
                $sub = $p_row['price_per_unit'] * $qty;
                $total += $sub;
                $item_html .= '
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">' . $p_row['product_name'] . ' x' . $qty . '</span>
                    <span class="fw-bold">' . number_format($sub, 0) . ' THB</span>
                </div>';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Summary - Badmintonna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-light">
    <div class="main-app-container">
        <div class="d-flex align-items-center mb-4">
            <a href="rent.php" class="text-dark fs-4 text-decoration-none"><i class="fas fa-chevron-left"></i></a>
            <h2 class="flex-grow-1 text-center m-0 fw-bold">Summary</h2>
        </div>

        <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px; overflow: hidden;">
            <div class="p-4 bg-white">
                <h5 class="fw-bold mb-3"><i class="fas fa-calendar-check me-2 text-dark"></i>Booking Details</h5>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-secondary">Court</span>
                    <span class="fw-bold"><?php echo $court_info['court_name'] ?? 'N/A'; ?></span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-secondary">Date</span>
                    <span class="fw-bold"><?php echo $booking_data['booking_date']; ?></span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-secondary">Time</span>
                    <span class="fw-bold"><?php echo $booking_data['start_time']; ?></span>
                </div>

                <div class="d-flex justify-content-between pt-2 border-top">
                    <span class="text-dark">Court Fee</span>
                    <span class="fw-bold text-dark"><?php echo number_format($court_price, 0); ?> THB</span>
                </div>
            </div>

            <?php if (!empty($item_html)): ?>
                <div class="p-4 bg-white border-top">
                    <h5 class="fw-bold mb-3"><i class="fas fa-skating me-2 text-dark"></i>Equipment Rent</h5>
                    <?php echo $item_html; ?>
                </div>
            <?php endif; ?>

            <div class="p-4 bg-dark text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fs-5">Total Amount</span>
                    <span class="fs-2 fw-bold"><?php echo number_format($total, 0); ?> THB</span>
                </div>
            </div>
        </div>

        <form action="confirm_pay.php" method="POST" class="mt-auto pb-5">
            <input type="hidden" name="total" value="<?php echo $total; ?>">
            <button type="submit" class="btn-confirm-custom shadow-lg">
                <i class="fas fa-wallet me-2"></i>Pay Now
            </button>
        </form>
    </div>
</body>

</html>