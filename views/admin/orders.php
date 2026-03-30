<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Quản lý đơn hàng</h2>
    <a href="/techshop/admin" class="btn btn-outline-secondary">Về Dashboard</a>
  </div>

  <div class="card mb-3 p-3">
    <form class="row g-2 align-items-end" action="/techshop/admin/orders" method="GET">
      <div class="col-sm-3">
        <label class="form-label">Mã đơn hàng</label>
        <input type="number" name="order_id" class="form-control form-control-sm" placeholder="ID" value="<?php echo htmlspecialchars($_GET['order_id'] ?? ''); ?>">
      </div>
      <div class="col-sm-3">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select form-select-sm">
          <option value="">Tất cả</option>
          <option value="pending" <?php echo (isset($_GET['status']) && $_GET['status']==='pending') ? 'selected' : ''; ?>>Đang chờ</option>
          <option value="processing" <?php echo (isset($_GET['status']) && $_GET['status']==='processing') ? 'selected' : ''; ?>>Đang xử lý</option>
          <option value="shipping" <?php echo (isset($_GET['status']) && $_GET['status']==='shipping') ? 'selected' : ''; ?>>Đang giao</option>
          <option value="completed" <?php echo (isset($_GET['status']) && $_GET['status']==='completed') ? 'selected' : ''; ?>>Hoàn thành</option>
          <option value="cancelled" <?php echo (isset($_GET['status']) && $_GET['status']==='cancelled') ? 'selected' : ''; ?>>Đã hủy</option>
        </select>
      </div>
      <div class="col-sm-3">
        <label class="form-label">Khách hàng</label>
        <input type="text" name="customer" class="form-control form-control-sm" placeholder="Tên khách" value="<?php echo htmlspecialchars($_GET['customer'] ?? ''); ?>">
      </div>
      <div class="col-sm-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary btn-sm w-100">Lọc</button>
        <a href="/techshop/admin/orders" class="btn btn-outline-secondary btn-sm w-100">Xóa bộ lọc</a>
      </div>
    </form>
  </div>

  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover table-sm mb-0">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Khách hàng</th>
            <th>Tổng</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($order = $orders->fetch_assoc()): ?>
          <tr>
            <td><?php echo $order['id']; ?></td>
            <td><?php echo htmlspecialchars($order['customer']); ?></td>
            <td><?php echo number_format($order['total']); ?>đ</td>
            <td><span class="badge bg-secondary"><?php echo ucfirst($order['status']); ?></span></td>
            <td>
              <a href="/techshop/admin/order/view/<?php echo $order['id']; ?>" class="btn btn-sm btn-info me-2">Chi tiết</a>
              <form action="/techshop/admin/order/status/<?php echo $order['id']; ?>" method="POST" class="d-flex gap-2 d-inline-flex align-items-center">
                <select name="status" class="form-select form-select-sm">
                  <option value="pending" <?php if($order['status']==='pending') echo 'selected'; ?>>Đang chờ</option>
                  <option value="processing" <?php if($order['status']==='processing') echo 'selected'; ?>>Đang xử lý</option>
                  <option value="shipping" <?php if($order['status']==='shipping') echo 'selected'; ?>>Đang giao</option>
                  <option value="completed" <?php if($order['status']==='completed') echo 'selected'; ?>>Hoàn thành</option>
                  <option value="cancelled" <?php if($order['status']==='cancelled') echo 'selected'; ?>>Đã hủy</option>
                </select>
                <button class="btn btn-sm btn-success">Cập nhật</button>
              </form>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php if (isset($totalPages) && $totalPages > 1): ?>
  <nav aria-label="Trang đơn hàng" class="mt-3">
    <ul class="pagination pagination-sm">
      <?php for ($p = 1; $p <= $totalPages; $p++): ?>
        <li class="page-item <?php echo $p == ($_GET['page'] ?? 1) ? 'active' : ''; ?>">
          <a class="page-link" href="/techshop/admin/orders?page=<?php echo $p; ?>&status=<?php echo urlencode($_GET['status'] ?? ''); ?>&customer=<?php echo urlencode($_GET['customer'] ?? ''); ?>&order_id=<?php echo urlencode($_GET['order_id'] ?? ''); ?>"><?php echo $p; ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
  <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>