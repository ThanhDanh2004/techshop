<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết đơn hàng #<?php echo $order['id']; ?> - TechShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .detail-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; border-radius: 10px; margin-bottom: 30px; }
        .header-title { font-size: 32px; font-weight: bold; margin-bottom: 10px; }
        .header-info { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px; }
        .info-item { }
        .info-label { font-size: 12px; opacity: 0.8; text-transform: uppercase; letter-spacing: 1px; }
        .info-value { font-size: 18px; font-weight: bold; margin-top: 5px; }
        .status-badge { display: inline-block; padding: 8px 15px; border-radius: 20px; font-weight: bold; }
        .status-pending { background-color: rgba(255, 255, 255, 0.2); }
        .status-processing { background-color: rgba(135, 206, 235, 0.3); }
        .status-shipping { background-color: rgba(255, 215, 0, 0.3); }
        .status-completed { background-color: rgba(144, 238, 144, 0.3); }
        .status-cancelled { background-color: rgba(255, 99, 71, 0.3); }
        .payment-status-badge { display: inline-block; padding: 5px 12px; border-radius: 15px; font-size: 12px; font-weight: bold; }
        .payment-unpaid { background-color: #fff3cd; color: #856404; }
        .payment-paid { background-color: #d4edda; color: #155724; }
        .payment-pending { background-color: #cfe2ff; color: #084298; }
        .payment-failed { background-color: #f8d7da; color: #721c24; }
        .info-card { background: white; border: none; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .info-card-header { background-color: #f8f9fa; padding: 15px 20px; border-bottom: 1px solid #e9ecef; border-radius: 10px 10px 0 0; font-weight: bold; }
        .info-card-body { padding: 20px; }
        .verification-box { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .verification-label { font-size: 12px; opacity: 0.8; text-transform: uppercase; letter-spacing: 1px; }
        .verification-code { font-size: 24px; font-weight: bold; font-family: 'Courier New', monospace; letter-spacing: 2px; margin-top: 10px; }
        .copy-btn { cursor: pointer; margin-left: 10px; opacity: 0.8; }
        .copy-btn:hover { opacity: 1; }
        .detail-table { width: 100%; }
        .detail-table th { background-color: #f8f9fa; font-weight: bold; }
        .detail-table td { padding: 15px; border-bottom: 1px solid #e9ecef; }
        .summary-row { display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #e9ecef; }
        .summary-row:last-child { border-bottom: none; }
        .summary-total { font-size: 20px; font-weight: bold; color: #dc3545; }
        .action-buttons { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; margin-top: 20px; }
        .btn-action { border-radius: 8px; padding: 10px; font-weight: bold; }
    </style>
</head>
<body>

<div class="container mt-4 mb-5">
    <!-- Header -->
    <div class="detail-header">
        <div class="header-title">
            <i class="fas fa-shopping-bag"></i> Đơn hàng #<?php echo htmlspecialchars($order['id']); ?>
        </div>
        <div class="header-info">
            <div class="info-item">
                <div class="info-label">Trạng thái xử lý</div>
                <div class="info-value">
                    <span class="status-badge status-<?php echo htmlspecialchars($order['status']); ?>">
                        <?php
                            $statuses = [
                                'pending' => '⏳ Chờ xử lý',
                                'processing' => '📦 Đang xử lý',
                                'shipping' => '🚚 Đang giao hàng',
                                'completed' => '✓ Hoàn thành',
                                'cancelled' => '✗ Đã hủy'
                            ];
                            echo isset($statuses[$order['status']]) ? $statuses[$order['status']] : $order['status'];
                        ?>
                    </span>
                </div>
            </div>
            <div class="info-item">
                <div class="info-label">Thanh toán</div>
                <div class="info-value">
                    <span class="payment-status-badge payment-<?php echo htmlspecialchars($order['payment_status'] ?? 'unpaid'); ?>">
                        <?php
                            $paymentStatuses = [
                                'unpaid' => '⏳ Chưa thanh toán',
                                'pending' => '🔄 Chờ xử lý',
                                'paid' => '✓ Đã thanh toán',
                                'failed' => '✗ Thất bại'
                            ];
                            echo isset($paymentStatuses[$order['payment_status']]) ? $paymentStatuses[$order['payment_status']] : $order['payment_status'];
                        ?>
                    </span>
                </div>
            </div>
            <div class="info-item">
                <div class="info-label">Ngày đặt hàng</div>
                <div class="info-value"><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></div>
            </div>
        </div>
    </div>

    <!-- Verification Code -->
    <?php if (!empty($order['verification_code'])): ?>
    <div class="verification-box">
        <div class="verification-label">📋 Mã xác thực đơn hàng</div>
        <div class="verification-code">
            <?php echo htmlspecialchars($order['verification_code']); ?>
            <i class="fas fa-copy copy-btn" onclick="copyToClipboard(this)" data-code="<?php echo htmlspecialchars($order['verification_code']); ?>" title="Sao chép"></i>
        </div>
        <small style="display: block; margin-top: 10px; opacity: 0.8;">Ghi nhớ mã này để xác thực đơn hàng</small>
    </div>
    <?php endif; ?>

    <!-- Thông tin đơn hàng -->
    <div class="info-card">
        <div class="info-card-header">
            <i class="fas fa-info-circle"></i> Thông tin đơn hàng
        </div>
        <div class="info-card-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                <div>
                    <p><strong style="color: #666;">Người nhận:</strong><br><?php echo htmlspecialchars($order['name']); ?></p>
                    <p><strong style="color: #666;">Địa chỉ:</strong><br><?php echo htmlspecialchars($order['address']); ?></p>
                    <p><strong style="color: #666;">SĐT:</strong><br><?php echo htmlspecialchars($order['phone']); ?></p>
                </div>
                <div>
                    <p><strong style="color: #666;">Phương thức thanh toán:</strong><br>
                    <?php
                        $methods = [
                            'cod' => '💵 Thanh toán khi nhận hàng',
                            'vnpay' => '💳 VNPay',
                            'momo' => '📱 MoMo',
                            'paypal' => '🌐 PayPal'
                        ];
                        echo isset($methods[$order['payment_method']]) ? $methods[$order['payment_method']] : htmlspecialchars($order['payment_method']);
                    ?>
                    </p>
                    <?php if (!empty($order['transaction_id'])): ?>
                    <p><strong style="color: #666;">Mã giao dịch:</strong><br><?php echo htmlspecialchars($order['transaction_id']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Sản phẩm -->
    <div class="info-card">
        <div class="info-card-header">
            <i class="fas fa-box"></i> Chi tiết sản phẩm
        </div>
        <div class="info-card-body">
            <table class="detail-table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th style="text-align: right;">Giá</th>
                        <th style="text-align: center;">Số lượng</th>
                        <th style="text-align: right;">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($item = $items->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td style="text-align: right;"><?php echo number_format($item['price']); ?> ₫</td>
                        <td style="text-align: center;">
                            <span class="badge bg-light text-dark"><?php echo htmlspecialchars($item['quantity']); ?></span>
                        </td>
                        <td style="text-align: right; font-weight: bold;">
                            <?php echo number_format($item['price'] * $item['quantity']); ?> ₫
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tóm tắt thanh toán -->
    <div class="info-card">
        <div class="info-card-header">
            <i class="fas fa-calculator"></i> Tóm tắt thanh toán
        </div>
        <div class="info-card-body">
            <div class="summary-row">
                <span>Tổng cộng:</span>
                <span><?php echo number_format($order['total']); ?> ₫</span>
            </div>
            <div class="summary-row">
                <span style="font-size: 18px; font-weight: bold;">Tổng thanh toán:</span>
                <span class="summary-total"><?php echo number_format($order['total']); ?> ₫</span>
            </div>
        </div>
    </div>

    <!-- Nút hành động -->
    <div class="action-buttons">
        <a href="/techshop/order/history" class="btn btn-secondary btn-action">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
        <?php if ($order['status'] === 'pending'): ?>
        <a href="/techshop/order/cancel/<?php echo $order['id']; ?>" class="btn btn-danger btn-action" onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?');">
            <i class="fas fa-times"></i> Hủy đơn hàng
        </a>
        <?php endif; ?>
        <a href="/techshop/" class="btn btn-primary btn-action">
            <i class="fas fa-shopping-cart"></i> Tiếp tục mua sắm
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function copyToClipboard(element) {
        const code = element.getAttribute('data-code');
        navigator.clipboard.writeText(code).then(() => {
            const originalIcon = element.className;
            element.className = 'fas fa-check';
            element.style.color = '#fff';
            setTimeout(() => {
                element.className = originalIcon;
                element.style.color = 'inherit';
            }, 2000);
        });
    }
</script>
</body>
</html>