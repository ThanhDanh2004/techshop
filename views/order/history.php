<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử đơn hàng - TechShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4 fw-bold">Lịch sử đơn hàng</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Hủy đơn hàng thành công.</div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-warning">Không thể hủy đơn hàng. Vui lòng kiểm tra trạng thái.</div>
    <?php endif; ?>

    <?php if ($orders->num_rows === 0): ?>
        <div class="alert alert-info">Bạn chưa có đơn hàng nào.</div>
    <?php else: ?>
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Ngày</th>
                    <th>Tổng</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = $orders->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td><?php echo $order['created_at']; ?></td>
                        <td><?php echo number_format($order['total']); ?>đ</td>
                        <td><?php echo ucfirst($order['status']); ?></td>
                        <td>
                            <a href="/techshop/order/view/<?php echo $order['id']; ?>" class="btn btn-sm btn-primary">Xem</a>
                            <?php if ($order['status'] === 'pending'): ?>
                                <a href="/techshop/order/cancel/<?php echo $order['id']; ?>" class="btn btn-sm btn-danger">Hủy</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>