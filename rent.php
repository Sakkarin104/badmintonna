<?php
session_start();
include 'includes/db_config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// --- แก้ไขจุดนี้: เปลี่ยนจาก price เป็น price_per_unit และดึง total_stock มาโชว์ ---
$prod = $conn->query("SELECT product_id, product_name, price_per_unit, total_stock FROM products");
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent - Badmintonna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-light">
    <div class="main-app-container">
        <div class="d-flex align-items-center mb-3">
            <a href="dashboard.php" class="text-dark fs-4 text-decoration-none"><i class="fas fa-chevron-left"></i></a>
            <h2 class="flex-grow-1 text-center m-0 fw-bold" style="font-size: 24px;">Rent</h2>
        </div>

        <form action="cart_process.php" method="POST" class="h-100 d-flex flex-column">
            <div class="row g-2">
                <?php while ($row = $prod->fetch_assoc()): ?>
                    <div class="col-6">
                        <div class="rent-product-card">
                            <div class="rent-img-container <?php echo ($row['product_id'] == 1) ? 'racket-img' : 'shuttle-img'; ?>">
                                <img src="assets/images/<?php echo ($row['product_id'] == 1) ? 'racket.jpg' : 'shuttlecock.jpeg'; ?>" alt="Product">
                            </div>

                            <div class="rent-product-info d-flex justify-content-between align-items-center">
                                <div class="product-details text-start">
                                    <div class="fw-bold text-dark" style="font-size: 16px;"><?php echo $row['product_name']; ?></div>
                                    <div class="small text-muted" data-price="<?php echo $row['price_per_unit']; ?>">
                                        <?php echo number_format($row['price_per_unit'], 0); ?> THB
                                    </div>
                                    <small class="text-secondary" style="font-size: 10px;">In Stock: <?php echo $row['total_stock']; ?></small>
                                </div>

                                <div class="rent-qty-box">
                                    <button type="button" class="qty-btn" onclick="updateQty(this, -1)">-</button>
                                    <input type="text" name="items[<?php echo $row['product_id']; ?>]"
                                        class="rent-qty-input" value="0" readonly
                                        data-max="<?php echo $row['total_stock']; ?>">
                                    <button type="button" class="qty-btn" onclick="updateQty(this, 1)">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="footer-section mt-auto mb-5 pb-4">
                <div class="d-flex justify-content-between fw-bold fs-5 mb-2 text-dark">
                    <span>Total</span>
                    <span><span id="grand-total">0</span> THB</span>
                </div>
                <button type="submit" class="btn-confirm-custom shadow">+ Add to Cart</button>
            </div>
        </form>
    </div>

    <script>
        function updateQty(btn, delta) {
            const input = btn.parentElement.querySelector('input');
            const maxVal = parseInt(input.getAttribute('data-max')); // ดึงค่าสต็อกสูงสุดมาเช็ค
            let val = parseInt(input.value) + delta;

            // ตรวจสอบไม่ให้ต่ำกว่า 0 และไม่ให้เกินจำนวนสต็อกที่มี
            if (val < 0) val = 0;
            if (val > maxVal) val = maxVal;

            input.value = val;

            let total = 0;
            document.querySelectorAll('.rent-product-card').forEach(card => {
                const priceElement = card.querySelector('.small.text-muted');
                if (priceElement) {
                    const price = parseInt(priceElement.getAttribute('data-price'));
                    const qtyInput = card.querySelector('.rent-qty-input');
                    const qty = parseInt(qtyInput.value);
                    total += price * qty;
                }
            });
            document.getElementById('grand-total').innerText = total.toLocaleString();
        }
    </script>
</body>

</html>