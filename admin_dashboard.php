<?php
session_start();
include 'includes/db_config.php';

// ระบบป้องกัน: ถ้าไม่ใช่ admin ให้ดีดไปหน้า login ทันที
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// ดึงรายการจองทั้งหมดจากฐานข้อมูล (แสดงรายการจองล่าสุด)
$sql = "SELECT b.*, u.fullname, c.court_name 
        FROM bookings b 
        JOIN users u ON b.user_id = u.user_id 
        JOIN courts c ON b.court_id = c.court_id 
        ORDER BY FIELD(b.status, 'pending', 'confirmed', 'cancelled'), b.created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Badmintonna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold"><i class="fas fa-user-shield me-2"></i>Staff Panel</h2>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-4">Logout</a>
        </div>

        <div class="row g-3 mb-5">
            <div class="col-6 col-md">
                <a href="admin_manage_booking.php" class="btn btn-dark w-100 py-3 rounded-4 shadow-sm border-0 h-100">
                    <i class="fas fa-tasks d-block mb-2 fs-4"></i> Bookings
                </a>
            </div>
            <div class="col-6 col-md">
                <a href="admin_manage_court.php" class="btn btn-dark w-100 py-3 rounded-4 shadow-sm border-0 h-100">
                    <i class="fas fa-table-tennis-paddle-ball d-block mb-2 fs-4"></i> Courts
                </a>
            </div>
            <div class="col-6 col-md">
                <a href="admin_manage_stock.php" class="btn btn-dark w-100 py-3 rounded-4 shadow-sm border-0 h-100">
                    <i class="fas fa-boxes d-block mb-2 fs-4"></i> Inventory
                </a>
            </div>
            <div class="col-6 col-md">
                <a href="admin_manage_users.php" class="btn btn-dark w-100 py-3 rounded-4 shadow-sm border-0 h-100">
                    <i class="fas fa-users-cog d-block mb-2 fs-4"></i> Staff
                </a>
            </div>
            <div class="col-6 col-md">
                <a href="admin_chat_list.php" class="btn btn-outline-dark w-100 py-3 rounded-4 shadow-sm bg-white h-100">
                    <i class="fas fa-comments d-block mb-2 fs-4"></i> Chats
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3">
                <h5 class="m-0 fw-bold">Recent Booking Activities</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Customer</th>
                            <th>Court</th>
                            <th>Date/Time</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="ps-4"><strong><?php echo $row['fullname']; ?></strong></td>
                                <td><?php echo $row['court_name']; ?></td>
                                <td>
                                    <small>
                                        <?php echo isset($row['booking_date']) ? date('d M', strtotime($row['booking_date'])) : $row['booking_day']; ?>
                                        (<?php echo $row['start_time']; ?>)
                                    </small>
                                </td>
                                <td><?php echo number_format($row['total_price'], 0); ?> THB</td>
                                <td>
                                    <span class="badge rounded-pill <?php
                                                                    echo ($row['status'] == 'confirmed') ? 'bg-success' : (($row['status'] == 'pending') ? 'bg-warning text-dark' : 'bg-danger');
                                                                    ?>">
                                        <?php echo strtoupper($row['status']); ?>
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        <a href="admin_chat_room.php?user_id=<?php echo $row['user_id']; ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3 me-1">
                                            <i class="fas fa-comment-dots"></i> Chat
                                        </a>
                                        <?php if ($row['status'] == 'pending'): ?>
                                            <a href="admin_manage_booking.php" class="btn btn-sm btn-warning rounded-pill px-3">
                                                <i class="fas fa-edit"></i> Manage
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>