<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập SMEMBER - TechShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .auth-box { max-width: 1000px; margin: 40px auto; }
        .feature-panel { border: 2px solid #e91e2e; border-radius: 20px; background:#fff; }
        .feature-panel ul { list-style: none; padding: 20px; }
        .feature-panel li { margin-bottom: 12px; font-size: 0.97rem; }
        .feature-panel li b { color: #e91e2e; }
        .card { border-radius: 20px; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .btn-google { background: #fff; color: #444; border: 1px solid #ddd; }
        .btn-google:hover { background: #f7f7f7; }
        .btn-zalo { background: #0e75d4; color: white; }
        .btn-zalo:hover { opacity: 0.88; }
        .role-switch .btn.active { border-width: 2px; }
    </style>
</head>
<body>
<div class="container auth-box">
    <div class="row g-3">
        <div class="col-md-6 feature-panel p-4">
            <h3 class="text-danger fw-bold">Nhập hội khách hàng thành viên SMEMBER</h3>
            <p>Để không bỏ lỡ các ưu đãi hấp dẫn từ TechPhone</p>
            <ul>
                <li>🎁 <b>Chiết khấu đến 5%</b> khi mua các sản phẩm tại TechShop</li>
                <li>🚚 <b>Miễn phí giao hàng</b> cho đơn từ 300.000đ</li>
                <li>🎂 <b>Tặng voucher sinh nhật đến 500.000đ</b></li>
                <li>🔁 <b>Trợ giá thu cũ đổi mới lên đến 1.000.000đ</b></li>
                <li>🏅 <b>Thăng hạng nhận voucher đến 300.000đ</b></li>
                <li>🎓 <b>Ưu đãi S-Student/S-Teacher thêm 10%</b></li>
                <li>🏢 <b>S-Business</b> ưu đãi doanh nghiệp 10%</li>
            </ul>
            <p><a href="#" class="link-danger">Xem chi tiết chính sách ưu đãi Smember</a></p>
        </div>
        <div class="col-md-6">
            <div class="card p-4">
                <h3 class="text-center text-danger fw-bold">Đăng nhập SMEMBER</h3>
                <div class="d-flex justify-content-center gap-2 my-3 role-switch">
                    <a href="/techshop/auth/user-login" class="btn btn-outline-primary btn-sm <?php echo ($role ?? 'customer') === 'customer' ? 'active' : ''; ?>">User</a>
                    <a href="/techshop/auth/admin-login" class="btn btn-outline-danger btn-sm <?php echo ($role ?? 'customer') === 'admin' ? 'active' : ''; ?>">Admin</a>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="post" action="<?php echo $role === 'admin' ? '/techshop/auth/admin-login' : '/techshop/auth/user-login'; ?>">
                    <input type="hidden" name="role" value="<?php echo htmlspecialchars($role ?? 'customer'); ?>">
                    <div class="mb-3">
                        <label class="form-label">Số điện thoại / Email</label>
                        <input type="text" name="email" class="form-control" placeholder="Nhập email hoặc số điện thoại của bạn" required>
                    </div>
                    <div class="mb-3 position-relative">
                        <label class="form-label">Mật khẩu</label>
                        <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu của bạn" required>
                    </div>
                    <button type="submit" class="btn btn-danger w-100 fw-bold">Đăng nhập</button>
                </form>

                <div class="text-center mt-3">
                    <a href="#" class="link-primary">Quên mật khẩu?</a>
                </div>

                <div class="text-center my-3">Hoặc đăng nhập bằng</div>
                <div class="d-grid gap-2">
                    <a href="/techshop/auth/google-auth" class="btn btn-google d-flex align-items-center justify-content-center gap-2" style="border:1px solid #ccc; background:#fff; color:#444;">
                        <span style="display:inline-block;width:22px;height:22px; background:url('https://developers.google.com/identity/images/g-logo.png') no-repeat center/contain;"></span>
                        <span>Đăng nhập bằng Google</span>
                    </a>
                    <a href="#" class="btn btn-zalo d-flex align-items-center justify-content-center gap-2" style="border:1px solid #0e75d4; background:#0e75d4; color:#fff;" onclick="alert('Zalo đang phát triển.'); return false;">
                        <span style="display:inline-block;width:22px;height:22px; background:url('https://zalo.me/public/zalo.nm.png') no-repeat center/contain;"></span>
                        <span>Đăng nhập bằng Zalo</span>
                    </a>
                </div>

                <div class="text-center mt-3">
                    Bạn chưa có tài khoản? <a href="/techshop/auth/register" class="text-danger fw-bold">Đăng ký ngay</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>