<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký SMEMBER - TechShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .register-container { max-width: 500px; margin-top: 40px; }
        .card { border: none; border-radius: 20px; box-shadow: 0 4px 18px rgba(0,0,0,0.12); }
    </style>
</head>
<body>
<div class="container register-container">
    <div class="card p-4">
        <h2 class="text-center mb-4 fw-bold text-danger">ĐĂNG KÝ TÀI KHOẢN SMEMBER</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post" action="/techshop/auth/register">
            <div class="mb-3">
                <label class="form-label">Vai trò</label>
                <select name="role" class="form-select" required>
                    <option value="customer" <?php echo (isset($_POST['role']) && $_POST['role'] === 'customer') ? 'selected' : ''; ?>>Khách hàng</option>
                    <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] === 'admin') ? 'selected' : ''; ?>>Quản trị</option>
                </select>
                <small class="text-muted">Chỉ admin hiện tại mới được tạo admin. Hoặc bạn chọn Khách hàng.</small>
            </div>
            <div class="mb-3">
                <label class="form-label">Họ và tên</label>
                <input type="text" name="name" class="form-control" placeholder="Nguyễn Văn A" value="<?php echo htmlentities($_POST['name'] ?? ''); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@gmail.com" value="<?php echo htmlentities($_POST['email'] ?? ''); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mật khẩu</label>
                <input type="password" name="password" class="form-control" placeholder="Tối thiểu 6 ký tự" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Xác nhận mật khẩu</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-danger w-100 fw-bold py-2">ĐĂNG KÝ</button>
        </form>

        <div class="text-center mt-3">
            <span class="text-muted">Hoặc</span>
            <a href="/techshop/auth/google-auth" class="btn btn-outline-secondary btn-sm mx-1" style="display:inline-flex; align-items:center; gap:8px;">
                <span style="display:inline-block;width:20px;height:20px;background:url('https://developers.google.com/identity/images/g-logo.png') no-repeat center/contain;"></span> Đăng ký bằng Google
            </a>
        </div>

        <div class="text-center mt-3">
            <a href="/techshop/auth/login" class="text-decoration-none text-muted">Đã có tài khoản? Đăng nhập</a>
        </div>
    </div>
</div>
</body>
</html>