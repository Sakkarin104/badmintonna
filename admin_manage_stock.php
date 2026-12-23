<?php
session_start();
include 'includes/db_config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// ดึงรายการอุปกรณ์และคำนวณสต็อกที่เหลือจริง
// ลบเฉพาะรายการที่ status = 'confirmed' และยังไม่หมดเวลาจอง
$sql_stock = "SELECT p.*, 
    (p.total_stock - IFNULL(SUM(CASE WHEN b.status = 'confirmed' AND b.booking_date = CURRENT_DATE() THEN r.quantity ELSE 0 END), 0)) as available_now
    FROM products p
    LEFT JOIN rental_items r ON p.product_id = r.product_id
    LEFT JOIN bookings b ON r.booking_id = b.booking_id
    GROUP BY p.product_id";
$stock_result = $conn->query($sql_stock);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Inventory Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold"><i class="fas fa-boxes me-2"></i>Equipment Inventory</h2>
            <a href="admin_dashboard.php" class="btn btn-outline-dark rounded-pill">Back</a>
        </div>

        <div class="row g-4">
            <?php while ($item = $stock_result->fetch_assoc()): ?>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="m-0 fw-bold"><?php echo $item['product_name']; ?></h4>
                                <small class="text-muted">Total in store: <?php echo $item['total_stock']; ?></small>
                            </div>
                            <div class="text-end">
                                <span class="fs-2 fw-bold text-primary"><?php echo $item['available_now']; ?></span>
                                <div class="small text-muted">Available Now</div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-5 overflow-hidden">
            <div class="card-header bg-white py-3">
                <h5 class="m-0 fw-bold">Current Rentals</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Customer</th>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>Time Slot</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $rental_sql = "SELECT u.fullname, p.product_name, r.quantity, b.start_time, b.booking_date
                                       FROM rental_items r
                                       JOIN bookings b ON r.booking_id = b.booking_id
                                       JOIN users u ON b.user_id = u.user_id
                                       JOIN products p ON r.product_id = p.product_id
                                       WHERE b.status = 'confirmed' AND b.booking_date >= CURRENT_DATE()
                                       ORDER BY b.booking_date ASC";
                        $rentals = $conn->query($rental_sql);
                        while ($rent = $rentals->fetch_assoc()):
                        ?>
                            <tr>
                                <td><?php echo $rent['fullname']; ?></td>
                                <td><?php echo $rent['product_name']; ?></td>
                                <td class="fw-bold"><?php echo $rent['quantity']; ?></td>
                                <td><?php echo date('d M', strtotime($rent['booking_date'])); ?> (<?php echo $rent['start_time']; ?>)</td>
                                <td><span class="badge bg-success rounded-pill">Active</span></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>