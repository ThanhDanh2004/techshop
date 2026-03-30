<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán - TechShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .payment-container { max-width: 500px; margin-top: 50px; }
        .payment-card { border: none; border-radius: 15px; box-shadow: 0 15px 40px rgba(0,0,0,0.2); }
        .card-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 15px 15px 0 0; padding: 25px; }
        .payment-info { padding: 25px; background-color: #f8f9fa; }
        .info-item { display: flex; justify-content: space-between; margin-bottom: 15px; font-weight: 500; }
        .info-label { color: #666; }
        .info-value { color: #333; font-weight: 600; }
        .verification-code { background-color: white; border: 2px solid #667eea; border-radius: 10px; padding: 15px; text-align: center; margin: 20px 0; }
        .code-title { font-size: 12px; color: #999; text-transform: uppercase; letter-spacing: 1px; }
        .code-value { font-size: 24px; font-weight: bold; color: #667eea; font-family: 'Courier New', monospace; letter-spacing: 2px; margin-top: 8px; }
        .payment-methods { margin: 25px 0; }
        .method-btn { border: 2px solid #ddd; border-radius: 10px; padding: 15px; margin-bottom: 10px; text-align: left; transition: all 0.3s; cursor: pointer; }
        .method-btn:hover { border-color: #667eea; background-color: #f8f9ff; }
        .method-btn.active { border-color: #667eea; background-color: #f0f4ff; }
        .method-icon { font-size: 20px; color: #667eea; margin-right: 10px; }
        .method-name { font-weight: 600; color: #333; }
        .method-desc { font-size: 12px; color: #999; margin-top: 5px; }
        .btn-pay { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 10px; padding: 12px; font-weight: bold; transition: 0.3s; text-transform: uppercase; letter-spacing: 1px; }
        .btn-pay:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4); }
        .security-badge { display: flex; align-items: center; justify-content: center; margin-top: 20px; color: #28a745; font-size: 14px; }
        .security-badge i { margin-right: 8px; }
        .alert-warning { border-left: 4px solid #ffc107; }
    </style>
</head>
<body>

<div class="container payment-container">
    <div class="card payment-card">
        <div class="card-header">
            <h4 class="mb-0"><i class="fas fa-lock"></i> THANH TOÁN AN TOÀN</h4>
        </div>

        <div class="payment-info">
            <!-- Thông tin đơn hàng -->
            <div class="info-item">
                <span class="info-label">Mã đơn hàng:</span>
                <span class="info-value">#<?php echo htmlspecialchars($order['id']); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Tổng tiền:</span>
                <span class="info-value text-danger"><?php echo number_format($order['total']); ?> ₫</span>
            </div>
            <div class="info-item">
                <span class="info-label">Phương thức:</span>
                <span class="info-value" style="text-transform: uppercase;">
                    <?php
                        $methodNames = [
                            'vnpay' => 'VNPay',
                            'momo' => 'MoMo',
                            'paypal' => 'PayPal'
                        ];
                        echo isset($methodNames[$method]) ? $methodNames[$method] : $method;
                    ?>
                </span>
            </div>

            <!-- Mã xác thực đơn hàng -->
            <?php if (!empty($order['verification_code'])): ?>
            <div class="verification-code">
                <div class="code-title">📋 Mã xác thực đơn hàng</div>
                <div class="code-value"><?php echo htmlspecialchars($order['verification_code']); ?></div>
                <small class="text-muted mt-2" style="display: block;">Ghi nhớ mã này để xác thực đơn hàng</small>
            </div>
            <?php endif; ?>

            <!-- Cảnh báo an toàn -->
            <div class="alert alert-warning" role="alert">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>Lưu ý:</strong> Bạn sẽ được chuyển hướng đến trang thanh toán của <?php echo isset($methodNames[$method]) ? $methodNames[$method] : 'nhà cung cấp'; ?>. 
                Không bao giờ chia sẻ thông tin thẻ của bạn với bất kỳ ai.
            </div>

            <!-- Các phương thức thanh toán -->
            <div class="payment-methods">
                <?php if ($method === 'vnpay'): ?>
                    <div class="method-btn active">
                        <div style="display: flex; align-items: center;">
                            <span class="method-icon"><i class="fas fa-credit-card"></i></span>
                            <div>
                                <div class="method-name">VNPay - Ví Điện Tử</div>
                                <div class="method-desc">Thanh toán qua VNPay, hỗ trợ các ngân hàng Việt Nam</div>
                            </div>
                        </div>
                    </div>
                <?php elseif ($method === 'momo'): ?>
                    <div class="method-btn active">
                        <div style="display: flex; align-items: center;">
                            <span class="method-icon"><i class="fas fa-mobile-alt"></i></span>
                            <div>
                                <div class="method-name">MoMo - Ví Di Động</div>
                                <div class="method-desc">Thanh toán qua ứng dụng MoMo</div>
                            </div>
                        </div>
                    </div>
                <?php elseif ($method === 'paypal'): ?>
                    <div class="method-btn active">
                        <div style="display: flex; align-items: center;">
                            <span class="method-icon"><i class="fab fa-paypal"></i></span>
                            <div>
                                <div class="method-name">PayPal</div>
                                <div class="method-desc">Thanh toán quốc tế an toàn</div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Nút thanh toán -->
            <?php if ($method === 'vnpay'): ?>
                <form id="vnpay-form" method="GET" action="<?php echo $paymentUrl ?? '#'; ?>">
                    <button type="submit" class="btn btn-primary btn-pay w-100">
                        <i class="fas fa-credit-card"></i> THANH TOÁN VNPay - <?php echo number_format($order['total']); ?> ₫
                    </button>
                </form>
                <a href="/techshop/order/history" class="btn btn-link w-100 mt-2 text-decoration-none">Quay lại lịch sử đơn hàng</a>
            <?php else: ?>
                <button onclick="processPayment()" class="btn btn-primary btn-pay w-100">
                    <i class="fas fa-check-circle"></i> HOÀN TẤT THANH TOÁN - <?php echo number_format($order['total']); ?> ₫
                </button>
                <a href="/techshop/order/history" class="btn btn-link w-100 mt-2 text-decoration-none">Quay lại lịch sử đơn hàng</a>
            <?php endif; ?>

            <!-- Huy hiệu bảo mật -->
            <div class="security-badge">
                <i class="fas fa-shield-alt"></i> Giao dịch được bảo vệ 100% an toàn
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function processPayment() {
        // Hiển thị loading
        alert('Chức năng thanh toán ' + '<?php echo htmlspecialchars($method); ?>' + ' đang được phát triển. Vui lòng sử dụng VNPay hoặc thanh toán khi nhận hàng.');
        // Khi có API thực tế, thay thế bằng logic thanh toán thực
    }

    // Tự động submit form VNPay nếu có
    window.addEventListener('load', function() {
        const form = document.getElementById('vnpay-form');
        if (form && form.action && form.action !== '#') {
            // Có thể tự động submit nếu muốn (bỏ comment dòng dưới)
            // form.submit();
        }
    });
</script>
</body>
</html>