<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản lý người dùng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Danh sách người dùng</h2>
    <a href="/techshop/admin" class="btn btn-outline-secondary">Về Dashboard</a>
  </div>
  <?php if (!empty($_SESSION['admin_error'])): ?>
    <div class="alert alert-warning"><?php echo htmlspecialchars($_SESSION['admin_error']); ?></div>
    <?php unset($_SESSION['admin_error']); ?>
  <?php endif; ?>

  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover table-sm mb-0">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Họ tên</th>
            <th>Email</th>
            <th>Vai trò</th>
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($user = $users->fetch_assoc()): ?>
          <tr>
            <td><?php echo $user['id']; ?></td>
            <td><?php echo htmlspecialchars($user['name']); ?></td>
            <td><?php echo htmlspecialchars($user['email']); ?></td>
            <td><?php echo htmlspecialchars($user['role']); ?></td>
            <td>
              <div class="d-flex gap-2">
                <form action="/techshop/admin/user/role/<?php echo $user['id']; ?>" method="POST" class="d-flex gap-2">
                  <select name="role" class="form-select form-select-sm" style="width: 150px;">
                    <option value="customer" <?php if ($user['role'] === 'customer') echo 'selected'; ?>>Customer</option>
                    <option value="admin" <?php if ($user['role'] === 'admin') echo 'selected'; ?>>Admin</option>
                  </select>
                  <button type="submit" class="btn btn-sm btn-primary">Cập nhật</button>
                </form>
                <?php if ($user['id'] != ($_SESSION['user']['id'] ?? 0)): ?>
                <a href="/techshop/admin/user/delete/<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xác nhận xoá user này?');">Xóa</a>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>