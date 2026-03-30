<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả thanh toán - TechShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .result-container { max-width: 600px; margin: 80px auto; }
        .result-card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; }
        .result-header { padding: 40px 25px 25px; text-align: center; }
        .result-icon { font-size: 80px; margin-bottom: 20px; }
        .pending-icon { color: #ffc107; }
        .failed-icon { color: #dc3545; }
        .success-icon { color: #28a745; }
        .result-title { font-size: 28px; font-weight: bold; margin-bottom: 10px; }
        .result-desc { color: #666; margin-bottom: 25px; }
        .result-info { background-color: #f8f9fa; padding: 20px; margin: 20px 0; border-radius: 10px; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px; }
        .info-label { color: #999; }
        .info-value { font-weight: 600; color: #333; }
        .action-buttons { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 25px; }
        .btn-action { border-radius: 10px; padding: 12px; font-weight: bold; text-decoration: none; }
        .btn-primary-action { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .btn-primary-action:hover { color: white; text-decoration: none; opacity: 0.9; }
        .btn-secondary-action { border: 2px solid #ddd; color: #333; }
        .btn-secondary-action:hover { text-decoration: none; border-color: #667eea; color: #667eea; }
        .spinner { display: inline-block; }
    </style>
</head>
<body>

<div class="container result-container">
    <div class="card result-card">
        <div class="result-header">
            <?php
                $isPaid = $order['payment_status'] === 'paid';
                $isFailed = $order['payment_status'] === 'failed';
                $isPending = $order['payment_status'] === 'pending' || $order['payment_status'] === 'unpaid';
            ?>

            <?php if ($isPaid): ?>
                <div class="result-icon success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2 class="result-title text-success">THANH TOÁN THÀNH CÔNG!</h2>
                <p class="result-desc">Đơn hàng của bạn đã được xác nhận và sẽ được xử lý ngay.</p>
            <?php elseif ($isFailed): ?>
                <div class="result-icon failed-icon">
                    <i class="fas fa-times-circle"></i>
                </div>
                <h2 class="result-title text-danger">THANH TOÁN THẤT BẠI</h2>
                <p class="result-desc">Giao dịch của bạn không thành công. Vui lòng thử lại.</p>
            <?php else: ?>
                <div class="result-icon pending-icon">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <h2 class="result-title text-warning">CHỜ THANH TOÁN</h2>
                <p class="result-desc">Giao dịch của bạn đang chờ xử lý. Vui lòng đợi trong chốc lát.</p>
            <?php endif; ?>
        </div>

        <div style="padding: 0 25px 25px;">
            <!-- Thông tin đơn hàng -->
            <div class="result-info">
                <div class="info-row">
                    <span class="info-label">Mã đơn hàng:</span>
                    <span class="info-value">#<?php echo htmlspecialchars($order['id']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tổng tiền:</span>
                    <span class="info-value text-danger"><?php echo number_format($order['total']); ?> ₫</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phương thức:</span>
                    <span class="info-value text-uppercase"><?php echo htmlspecialchars($order['payment_method']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Trạng thái:</span>
                    <span class="info-value">
                        <?php
                            $statuses = [
                                'paid' => '<span class="badge bg-success">Đã thanh toán</span>',
                                'pending' => '<span class="badge bg-warning">Chờ xử lý</span>',
                                'failed' => '<span class="badge bg-danger">Thất bại</span>',
                                'unpaid' => '<span class="badge bg-secondary">Chưa thanh toán</span>'
                            ];
                            echo isset($statuses[$order['payment_status']]) ? $statuses[$order['payment_status']] : $order['payment_status'];
                        ?>
                    </span>
                </div>
                <?php if (!empty($order['verification_code'])): ?>
                <div class="info-row">
                    <span class="info-label">Mã xác thực:</span>
                    <span class="info-value" style="font-family: 'Courier New', monospace; font-weight: bold; color: #667eea;">
                        <?php echo htmlspecialchars($order['verification_code']); ?>
                    </span>
                </div>
                <?php endif; ?>
            </div>

            <!-- Thông báo -->
            <?php if ($isPaid): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <strong>Cảm ơn!</strong> Thanh toán của bạn đã được xác nhận. Chúng tôi sẽ liên hệ với bạn sớm nhất về thời gian giao hàng.
                </div>
            <?php elseif ($isFailed): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Lỗi!</strong> Giao dịch không bị lỗi. Vui lòng thử lại hoặc chọn phương thức thanh toán khác.
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle"></i>
                    <strong>Thông báo:</strong> Giao dịch của bạn đang được xử lý. Vui lòng không đóng trang này.
                </div>
            <?php endif; ?>

            <!-- Nút hành động -->
            <div class="action-buttons">
                <a href="/techshop/order/history" class="btn btn-action btn-secondary-action">
                    <i class="fas fa-list"></i> Lịch sử đơn hàng
                </a>
                <a href="/techshop/" class="btn btn-action btn-primary-action">
                    <i class="fas fa-shopping-cart"></i> Tiếp tục mua sắm
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
