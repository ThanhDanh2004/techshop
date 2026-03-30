<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Google - TechShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f1f5f9; }
        .google-box { max-width: 420px; margin: 80px auto; }
        .card { border-radius: 16px; box-shadow: 0 4px 16px rgba(0,0,0,0.12); }
        .btn-google { background-color: #fff; border: 1px solid #ddd; color: #333; }
        .btn-google:hover { background-color: #f7f7f7; }
    </style>
</head>
<body>
<div class="container google-box">
    <div class="card p-4">
        <h3 class="text-center mb-3">Đăng nhập bằng Google</h3>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post" action="/techshop/auth/google-callback">
            <div class="mb-3">
                <label class="form-label">Email Google</label>
                <input type="email" name="email" class="form-control" placeholder="example@gmail.com" value="<?php echo htmlentities($_POST['email'] ?? ''); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tên (tùy chọn)</label>
                <input type="text" name="name" class="form-control" placeholder="Nguyễn Văn A" value="<?php echo htmlentities($_POST['name'] ?? ''); ?>">
            </div>
            <button type="submit" class="btn btn-danger w-100 fw-semibold">Tiếp tục với Google</button>
        </form>

        <div class="text-center mt-3">
            <a href="/techshop/auth/login" class="text-decoration-none">Quay lại trang đăng nhập</a>
        </div>
    </div>
</div>
</body>
</html>
