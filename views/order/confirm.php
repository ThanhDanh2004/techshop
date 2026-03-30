<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt hàng thành công - TechShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .success-card { max-width: 700px; margin: 80px auto; border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .card-header { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; border-radius: 20px 20px 0 0; padding: 30px 25px; text-align: center; }
        .checkmark { font-size: 80px; margin-bottom: 15px; }
        .card-title { font-size: 28px; font-weight: bold; margin-bottom: 10px; }
        .card-subtitle { font-size: 16px; opacity: 0.95; }
        .info-section { padding: 30px 25px; }
        .info-group { background-color: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .info-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #e9ecef; }
        .info-row:last-child { margin-bottom: 0; padding-bottom: 0; border-bottom: none; }
        .info-label { color: #666; font-weight: 500; }
        .info-value { font-weight: 600; color: #333; }
        .verification-box { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; text-align: center; margin: 20px 0; }
        .verification-label { font-size: 12px; opacity: 0.8; text-transform: uppercase; letter-spacing: 1px; }
        .verification-code { font-size: 28px; font-weight: bold; font-family: 'Courier New', monospace; letter-spacing: 2px; margin-top: 10px; }
        .copy-btn { cursor: pointer; margin-left: 10px; opacity: 0.8; transition: 0.3s; }
        .copy-btn:hover { opacity: 1; }
        .payment-badge { display: inline-block; padding: 5px 15px; border-radius: 20px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .badge-cod { background-color: #ffc107; color: white; }
        .badge-paid { background-color: #28a745; color: white; }
        .badge-pending { background-color: #17a2b8; color: white; }
        .items-list { margin: 20px 0; }
        .item-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #e9ecef; }
        .item-name { flex: 1; }
        .item-qty { color: #666; }
        .item-total { font-weight: 600; color: #333; }
        .action-buttons { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 25px; }
        .btn-primary-custom { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); border: none; border-radius: 10px; padding: 12px; font-weight: bold; color: white; text-decoration: none; text-align: center; transition: 0.3s; }
        .btn-primary-custom:hover { opacity: 0.9; color: white; text-decoration: none; }
        .btn-secondary-custom { border: 2px solid #ddd; border-radius: 10px; padding: 12px; font-weight: bold; color: #333; text-decoration: none; text-align: center; transition: 0.3s; }
        .btn-secondary-custom:hover { border-color: #28a745; color: #28a745; text-decoration: none; }
        .security-note { background-color: #e8f5e9; border-left: 4px solid #28a745; padding: 15px; border-radius: 5px; margin-top: 20px; }
        .security-note strong { color: #28a745; }
    </style>
</head>
<body>

<div class="container">
    <div class="card success-card">
        <!-- Header -->
        <div class="card-header">
            <div class="checkmark"><i class="fas fa-check-circle"></i></div>
            <h2 class="card-title">ĐẶT HÀNG THÀNH CÔNG!</h2>
            <p class="card-subtitle">Cảm ơn bạn đã tin dùng TechShop</p>
        </div>

        <div class="info-section">
            <!-- Thông tin đơn hàng chính -->
            <div class="info-group">
                <div class="info-row">
                    <span class="info-label">Mã đơn hàng:</span>
                    <span class="info-value">#<?php echo htmlspecialchars($order['id']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Người nhận:</span>
                    <span class="info-value"><?php echo htmlspecialchars($order['name']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Địa chỉ giao hàng:</span>
                    <span class="info-value"><?php echo htmlspecialchars($order['address']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">SĐT liên hệ:</span>
                    <span class="info-value"><?php echo htmlspecialchars($order['phone']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phương thức thanh toán:</span>
                    <span class="info-value">
                        <span class="payment-badge <?php echo $order['payment_method'] === 'cod' ? 'badge-cod' : 'badge-pending'; ?>">
                            <?php
                                $methods = ['cod' => 'Khi nhận hàng', 'vnpay' => 'VNPay', 'momo' => 'MoMo', 'paypal' => 'PayPal'];
                                echo isset($methods[$order['payment_method']]) ? $methods[$order['payment_method']] : $order['payment_method'];
                            ?>
                        </span>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Trạng thái thanh toán:</span>
                    <span class="info-value">
                        <?php
                            if ($order['payment_status'] === 'paid') {
                                echo '<span class="badge-paid payment-badge">✓ Đã thanh toán</span>';
                            } elseif ($order['payment_status'] === 'pending') {
                                echo '<span class="badge-pending payment-badge">⏳ Chờ xử lý</span>';
                            } else {
                                echo '<span class="badge-pending payment-badge">⏳ Chờ thanh toán</span>';
                            }
                        ?>
                    </span>
                </div>
            </div>

            <!-- Mã xác thực đơn hàng -->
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

            <!-- Chi tiết sản phẩm -->
            <div class="info-group">
                <h5 style="margin-bottom: 15px; font-weight: bold;">📦 Chi tiết đơn hàng</h5>
                <div class="items-list">
                    <?php while ($item = $items->fetch_assoc()): ?>
                    <div class="item-row">
                        <div class="item-name">
                            <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                        </div>
                        <div class="item-qty">
                            x<?php echo htmlspecialchars($item['quantity']); ?>
                        </div>
                        <div class="item-total">
                            <?php echo number_format($item['price'] * $item['quantity']); ?> ₫
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <div class="info-row" style="border-top: 2px solid #dee2e6; padding-top: 15px; margin-top: 15px; font-size: 18px;">
                    <span class="info-label" style="font-size: 18px;">Tổng tiền thanh toán:</span>
                    <span style="color: #dc3545; font-weight: bold; font-size: 20px;">
                        <?php echo number_format($order['total']); ?> ₫
                    </span>
                </div>
            </div>

            <!-- Ghi chú bảo mật -->
            <div class="security-note">
                <strong><i class="fas fa-shield-alt"></i> Lưu ý bảo mật:</strong><br>
                <small>- Ghi nhớ mã xác thực đơn hàng để sử dụng khi theo dõi hoặc liên hệ với chúng tôi<br>
                - Hóa đơn và chi tiết đơn hàng sẽ được gửi qua email<br>
                - Bạn có thể theo dõi trạng thái đơn hàng trong phần "Lịch sử đơn hàng"</small>
            </div>

            <!-- Nút hành động -->
            <div class="action-buttons">
                <a href="/techshop/order/history" class="btn-secondary-custom">
                    <i class="fas fa-history"></i> Lịch sử đơn hàng
                </a>
                <a href="/techshop/" class="btn-primary-custom">
                    <i class="fas fa-shopping-cart"></i> Tiếp tục mua sắm
                </a>
            </div>
        </div>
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