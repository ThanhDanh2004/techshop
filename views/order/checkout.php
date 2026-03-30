<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán - TechShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; }
        .checkout-container { max-width: 600px; margin-top: 50px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .btn-confirm { background-color: #0d6efd; border: none; border-radius: 10px; padding: 12px; font-weight: bold; transition: 0.3s; }
        .btn-confirm:hover { background-color: #0b5ed7; transform: translateY(-2px); }
        .form-label { font-weight: 600; color: #444; }
    </style>
</head>
<body>

<div class="container checkout-container">
    <div class="card p-4 p-md-5">
        <h2 class="text-center mb-4 fw-bold text-primary">THÔNG TIN GIAO HÀNG</h2>
        
        <form action="/techshop/order/checkout" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Họ và tên người nhận:</label>
                <input type="text" class="form-control" id="name" name="customer_name" placeholder="Nguyễn Văn A" required>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Số điện thoại:</label>
                <input type="tel" class="form-control" id="phone" name="customer_phone" placeholder="0901234567" required>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Địa chỉ nhận hàng:</label>
                <textarea class="form-control" id="address" name="customer_address" rows="3" placeholder="Số nhà, tên đường, phường/xã..." required></textarea>
            </div>

            <div class="mb-3">
                <label for="payment" class="form-label">Phương thức thanh toán:</label>
                <select class="form-select" name="payment_method" id="payment" required>
                    <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                    <option value="vnpay">VNPay</option>
                    <option value="momo">MoMo</option>
                    <option value="paypal">PayPal</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="coupon" class="form-label">Mã giảm giá (Coupon):</label>
                <input type="text" class="form-control" id="coupon" name="coupon_code" placeholder="NHAPMA5">
            </div>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-primary btn-confirm">XÁC NHẬN ĐẶT HÀNG</button>
                <a href="/techshop/cart" class="btn btn-link text-decoration-none text-muted text-center">Quay lại giỏ hàng</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>