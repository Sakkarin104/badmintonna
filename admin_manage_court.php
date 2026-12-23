<?php
session_start();
include 'includes/db_config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 1. ระบบเพิ่มสนาม
if (isset($_POST['add_court'])) {
    $name = mysqli_real_escape_string($conn, $_POST['court_name']);
    if (!empty($name)) {
        // เพิ่มคอลัมน์ status เข้าไปด้วย
        $conn->query("INSERT INTO courts (court_name, price_per_hour, status) VALUES ('$name', 40, 'available')");
    }
    header("Location: admin_manage_court.php");
    exit();
}

// 2. ระบบสลับสถานะ (Toggle)
if (isset($_GET['toggle_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['toggle_id']);
    $current_status = isset($_GET['current']) ? $_GET['current'] : 'available';
    $new_status = ($current_status == 'available') ? 'maintenance' : 'available';

    $conn->query("UPDATE courts SET status = '$new_status' WHERE court_id = '$id'");
    header("Location: admin_manage_court.php");
    exit();
}

// 3. ระบบลบ
if (isset($_GET['delete_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    $conn->query("DELETE FROM courts WHERE court_id = '$id'");
    header("Location: admin_manage_court.php");
    exit();
}

$courts = $conn->query("SELECT * FROM courts ORDER BY court_name ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Court Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-header {
            background: #1a1a1a;
            color: #fff;
            padding: 15px;
            border-radius: 0 0 20px 20px;
        }

        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .badge-status {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: bold;
        }
    </style>
</head>

<body class="bg-light">
    <div class="admin-header shadow-sm mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="admin_dashboard.php" class="text-white fs-5"><i class="fas fa-chevron-left"></i></a>
            <h4 class="m-0 fw-bold">Court Management</h4>
            <div style="width: 20px;"></div>
        </div>
    </div>

    <div class="container">
        <div class="card card-custom p-4 mb-4">
            <form method="POST" class="d-flex gap-2">
                <input type="text" name="court_name" class="form-control rounded-pill px-4" placeholder="Enter Court Name" required>
                <button type="submit" name="add_court" class="btn btn-dark rounded-pill px-4 fw-bold">Add Court</button>
            </form>
        </div>

        <div class="card card-custom p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-muted small">
                            <th class="ps-4">COURT NAME</th>
                            <th class="text-center">STATUS</th>
                            <th class="text-end pe-4">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $courts->fetch_assoc()):
                            $status = (isset($row['status']) && !empty($row['status'])) ? $row['status'] : 'available';
                        ?>
                            <tr>
                                <td class="ps-4 fw-bold fs-5"><?php echo htmlspecialchars($row['court_name']); ?></td>
                                <td class="text-center">
                                    <span class="badge-status <?php echo ($status == 'available') ? 'bg-success' : 'bg-danger'; ?> text-white uppercase">
                                        <?php echo $status; ?>
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="admin_manage_court.php?toggle_id=<?php echo $row['court_id']; ?>&current=<?php echo $status; ?>"
                                        class="btn btn-sm <?php echo ($status == 'available') ? 'btn-outline-danger' : 'btn-outline-success'; ?> rounded-pill px-3 me-2">
                                        <i class="fas <?php echo ($status == 'available') ? 'fa-tools' : 'fa-check'; ?> me-1"></i>
                                        <?php echo ($status == 'available') ? 'Maintenance' : 'Open'; ?>
                                    </a>
                                    <a href="admin_manage_court.php?delete_id=<?php echo $row['court_id']; ?>"
                                        class="text-secondary" onclick="return confirm('Delete?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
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