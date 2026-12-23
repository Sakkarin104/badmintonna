<?php
session_start();
include 'includes/db_config.php';

// ระบบป้องกัน: เฉพาะ Admin เท่านั้นที่เข้าถึงหน้านี้ได้
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// เมื่อมีการกดเปลี่ยน Role
if (isset($_GET['action']) && isset($_GET['uid'])) {
    $uid = mysqli_real_escape_string($conn, $_GET['uid']);
    $new_role = ($_GET['action'] == 'promote') ? 'admin' : 'user';
    
    // ป้องกันไม่ให้ Admin เปลี่ยน Role ตัวเอง (เพื่อไม่ให้หลุดจากระบบ Admin โดยไม่ตั้งใจ)
    if ($uid != $_SESSION['user_id']) {
        $conn->query("UPDATE users SET role = '$new_role' WHERE user_id = '$uid'");
        echo "<script>alert('อัปเดตสิทธิ์เรียบร้อยแล้ว'); window.location='admin_manage_users.php';</script>";
    }
}

// ดึงรายชื่อผู้ใช้ทั้งหมด (เรียงตามชื่อ)
$result = $conn->query("SELECT user_id, fullname, phone, role FROM users ORDER BY fullname ASC");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Staff Only</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex align-items-center mb-4">
            <a href="admin_dashboard.php" class="text-dark fs-4 me-3"><i class="fas fa-arrow-left"></i></a>
            <h2 class="fw-bold m-0">User Management</h2>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Name</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold"><?php echo $row['fullname']; ?></div>
                                <?php if($row['user_id'] == $_SESSION['user_id']): ?>
                                    <span class="badge bg-primary small" style="font-size: 10px;">YOU</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $row['phone']; ?></td>
                            <td>
                                <span class="badge rounded-pill <?php echo ($row['role'] == 'admin') ? 'bg-dark' : 'bg-secondary'; ?>">
                                    <?php echo strtoupper($row['role']); ?>
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <?php if($row['user_id'] != $_SESSION['user_id']): ?>
                                    <?php if($row['role'] == 'user'): ?>
                                        <a href="admin_manage_users.php?action=promote&uid=<?php echo $row['user_id']; ?>" 
                                           class="btn btn-sm btn-dark rounded-pill px-3" 
                                           onclick="return confirm('ยืนยันการมอบสิทธิ์ Admin ให้ผู้ใช้นี้?')">
                                           <i class="fas fa-user-shield me-1"></i> Promote
                                        </a>
                                    <?php else: ?>
                                        <a href="admin_manage_users.php?action=demote&uid=<?php echo $row['user_id']; ?>" 
                                           class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                           onclick="return confirm('ยืนยันการยกเลิกสิทธิ์ Admin?')">
                                           <i class="fas fa-user-minus me-1"></i> Demote
                                        </a>
                                    <?php endif; ?>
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