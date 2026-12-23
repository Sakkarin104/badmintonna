<?php
session_start();
include 'includes/db_config.php';

// Security Check: Staff Only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle Status Updates (Confirm / Cancel)
if (isset($_GET['action']) && isset($_GET['bid'])) {
    $bid = mysqli_real_escape_string($conn, $_GET['bid']);
    $status = ($_GET['action'] == 'confirm') ? 'confirmed' : 'cancelled';

    $conn->query("UPDATE bookings SET status = '$status' WHERE booking_id = '$bid'");
    echo "<script>alert('Booking status updated to $status'); window.location='admin_manage_booking.php';</script>";
}

// Fetch all bookings with User and Court details
$sql = "SELECT b.*, u.fullname, c.court_name 
        FROM bookings b
        JOIN users u ON b.user_id = u.user_id
        JOIN courts c ON b.court_id = c.court_id
        ORDER BY FIELD(b.status, 'pending', 'confirmed', 'cancelled'), b.booking_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - Staff</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-light">
    <div class="bg-dark text-white py-3 mb-4 shadow-sm" style="border-radius: 0 0 20px 20px;">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <a href="admin_dashboard.php" class="text-white me-3 fs-5"><i class="fas fa-chevron-left"></i></a>
                <h4 class="m-0 fw-bold">Booking Management</h4>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Customer</th>
                            <th>Court Details</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold"><?php echo $row['fullname']; ?></div>
                                    <div class="text-muted small">ID: #<?php echo $row['booking_id']; ?></div>
                                </td>
                                <td>
                                    <div><i class="fas fa-table-tennis-paddle-ball me-1"></i> <?php echo $row['court_name']; ?></div>
                                    <div class="small text-muted">
                                        <i class="fas fa-clock me-1"></i> <?php echo date('d M Y', strtotime($row['booking_date'])); ?>
                                        (<?php echo $row['start_time']; ?>)
                                    </div>
                                </td>
                                <td class="fw-bold"><?php echo number_format($row['total_price'], 0); ?> THB</td>
                                <td>
                                    <span class="badge rounded-pill <?php
                                                                    if ($row['status'] == 'confirmed') echo 'bg-success';
                                                                    elseif ($row['status'] == 'pending') echo 'bg-warning text-dark';
                                                                    else echo 'bg-danger';
                                                                    ?>">
                                        <?php echo strtoupper($row['status']); ?>
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <?php if ($row['status'] == 'pending'): ?>
                                        <a href="admin_manage_booking.php?action=confirm&bid=<?php echo $row['booking_id']; ?>"
                                            class="btn btn-sm btn-success rounded-pill px-3 me-1" onclick="return confirm('Confirm this booking?')">
                                            Confirm
                                        </a>
                                        <a href="admin_manage_booking.php?action=cancel&bid=<?php echo $row['booking_id']; ?>"
                                            class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Reject this booking?')">
                                            Reject
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small italic">Processed</span>
                                    <?php endif; ?>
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