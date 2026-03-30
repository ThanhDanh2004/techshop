<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Products</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Quản lý sản phẩm</h2>
    <div>
      <a href="/techshop/admin/products/add" class="btn btn-success me-2">Thêm sản phẩm mới</a>
      <a href="/techshop/admin" class="btn btn-outline-secondary">Về Dashboard</a>
    </div>
  </div>

  <div class="card mb-3 p-3">
    <form class="row g-2" action="/techshop/admin/products" method="GET">
      <div class="col-sm-3">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Tìm theo tên" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
      </div>
      <div class="col-sm-2">
        <input type="number" step="0.01" name="min_price" class="form-control form-control-sm" placeholder="Giá từ" value="<?php echo htmlspecialchars($_GET['min_price'] ?? ''); ?>">
      </div>
      <div class="col-sm-2">
        <input type="number" step="0.01" name="max_price" class="form-control form-control-sm" placeholder="Giá đến" value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>">
      </div>
      <div class="col-sm-2">
        <input type="text" name="brand" class="form-control form-control-sm" placeholder="Thương hiệu" value="<?php echo htmlspecialchars($_GET['brand'] ?? ''); ?>">
      </div>
      <div class="col-sm-2">
        <select name="sort" class="form-select form-select-sm">
          <option value="latest" <?php if (($_GET['sort'] ?? '') === 'latest') echo 'selected'; ?>>Mới nhất</option>
          <option value="price_asc" <?php if (($_GET['sort'] ?? '') === 'price_asc') echo 'selected'; ?>>Giá tăng</option>
          <option value="price_desc" <?php if (($_GET['sort'] ?? '') === 'price_desc') echo 'selected'; ?>>Giá giảm</option>
        </select>
      </div>
      <div class="col-sm-1 d-grid">
        <button class="btn btn-primary btn-sm" type="submit">Lọc</button>
      </div>
    </form>
  </div>

  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover table-sm mb-0">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Tên</th>
            <th>Giá</th>
            <th>Tồn kho</th>
            <th>Thương hiệu</th>
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $products->fetch_assoc()): ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo number_format($row['price']); ?>đ</td>
            <td><?php echo $row['stock']; ?></td>
            <td><?php echo htmlspecialchars($row['brand']); ?></td>
            <td>
              <a href="/techshop/admin/products/edit/<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary">Sửa</a>
              <a href="/techshop/admin/products/delete/<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xác nhận xoá sản phẩm này?');">Xóa</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php if (isset($totalPages) && $totalPages > 1): ?>
  <nav aria-label="Trang sản phẩm" class="mt-3">
    <ul class="pagination pagination-sm">
      <?php for ($p = 1; $p <= $totalPages; $p++): ?>
        <li class="page-item <?php echo $p == ($_GET['page'] ?? 1) ? 'active' : ''; ?>">
          <a class="page-link" href="/techshop/admin/products?page=<?php echo $p; ?>&search=<?php echo urlencode($_GET['search'] ?? ''); ?>&min_price=<?php echo urlencode($_GET['min_price'] ?? ''); ?>&max_price=<?php echo urlencode($_GET['max_price'] ?? ''); ?>&brand=<?php echo urlencode($_GET['brand'] ?? ''); ?>&sort=<?php echo urlencode($_GET['sort'] ?? ''); ?>"><?php echo $p; ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>