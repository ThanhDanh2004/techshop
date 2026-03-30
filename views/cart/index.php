<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng - TechShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4 fw-bold">Giỏ hàng của bạn</h2>
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-4">
            <?php if (empty($cart)): ?>
                <div class="text-center py-5">
                    <h4>Giỏ hàng trống</h4>
                    <a href="/techshop/" class="btn btn-primary mt-3">Tiếp tục mua sắm</a>
                </div>
            <?php else: ?>
                <form action="/techshop/cart/update" method="POST">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Phiên bản / Màu</th>
                                <th>Giá</th>
                                <th style="width: 150px;">Số lượng</th>
                                <th>Tổng</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $totalPrice = 0; ?>
                            <?php foreach ($cart as $cartKey => $item): ?>
                                <?php $subtotal = $item['price'] * $item['quantity']; $totalPrice += $subtotal; ?>
                                <tr>
                                    <td><span class="fw-bold"><?php echo htmlspecialchars($item['name']); ?></span></td>
                                    <td>
                                        <?php echo htmlspecialchars($item['variant'] ?? ''); ?> - <?php echo htmlspecialchars($item['color'] ?? ''); ?>
                                    </td>
                                    <td><?php echo number_format($item['price']); ?>đ</td>
                                    <td>
                                        <input type="number" name="quantity[<?php echo htmlspecialchars($cartKey); ?>]" value="<?php echo $item['quantity']; ?>" class="form-control form-control-sm" min="1">
                                    </td>
                                    <td class="text-danger fw-bold"><?php echo number_format($subtotal); ?>đ</td>
                                    <td>
                                        <a href="/techshop/cart/remove?key=<?php echo urlencode($cartKey); ?>" class="text-secondary"><i class="btn btn-sm btn-outline-danger">Xóa</i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <h4 class="fw-bold">Tổng cộng: <span class="text-danger"><?php echo number_format($totalPrice); ?>đ</span></h4>
                        <div>
                            <button type="submit" class="btn btn-outline-secondary me-2">Cập nhật giỏ hàng</button>
                            <a href="/techshop/order/checkout" class="btn btn-success px-4">Thanh toán ngay</a>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>