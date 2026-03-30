<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết đơn hàng #<?php echo $order['id']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Chi tiết đơn hàng #<?php echo $order['id']; ?></h2>
        <a href="/techshop/admin/orders" class="btn btn-outline-secondary">Quay lại</a>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card p-3">
                <h5>Thông tin khách hàng</h5>
                <p><strong><?php echo htmlspecialchars($order['customer']); ?></strong></p>
                <p><?php echo htmlspecialchars($order['email']); ?></p>
                <p><?php echo htmlspecialchars($order['address']); ?></p>
                <p><?php echo htmlspecialchars($order['phone']); ?></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <h5>Thông tin đơn hàng</h5>
                <p>Trạng thái: <span class="badge bg-info"><?php echo ucfirst($order['status']); ?></span></p>
                <p>Tổng: <strong><?php echo number_format($order['total']); ?>đ</strong></p>
                <p>Ngày: <?php echo $order['created_at']; ?></p>
            </div>
        </div>
    </div>

    <div class="card p-3">
        <h5>Sản phẩm trong đơn</h5>
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead>
                    <tr><th>SP</th><th>SL</th><th>Giá</th><th>Tổng</th></tr>
                </thead>
                <tbody>
                    <?php while ($item = $items->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo number_format($item['price']); ?>đ</td>
                        <td><?php echo number_format($item['price'] * $item['quantity']); ?>đ</td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>