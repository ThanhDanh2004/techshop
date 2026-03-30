<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background: #f4f7fb; }
    .card-custom { border-radius: 14px; box-shadow: 0 10px 22px rgba(0,0,0,0.08); }
    .stat-big { font-size: 1.8rem; font-weight: 700; }
    .stat-label { color: #666; }
</style>
</head>
<body>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Admin Dashboard</h1>
            <p class="text-muted">Tổng quan quản trị cửa hàng TechShop</p>
        </div>
        <div>
            <a href="/techshop/admin/products" class="btn btn-primary me-2">Quản lý sản phẩm</a>
            <a href="/techshop/admin/orders" class="btn btn-outline-secondary">Quản lý đơn hàng</a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="card card-custom p-3">
                <h6 class="mb-1">Người dùng</h6>
                <p class="stat-big"><?php echo number_format($totalUsers); ?></p>
                <p class="stat-label">Tổng số người dùng</p>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card card-custom p-3">
                <h6 class="mb-1">Sản phẩm</h6>
                <p class="stat-big"><?php echo number_format($totalProducts); ?></p>
                <p class="stat-label">Số sản phẩm</p>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card card-custom p-3">
                <h6 class="mb-1">Đơn hàng</h6>
                <p class="stat-big"><?php echo number_format($totalOrders); ?></p>
                <p class="stat-label">Tổng đơn hàng</p>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card card-custom p-3">
                <h6 class="mb-1">Doanh thu</h6>
                <p class="stat-big text-success"><?php echo number_format($salesRes->fetch_assoc()['revenue'] ?? 0); ?>đ</p>
                <p class="stat-label">Ngày gần nhất</p>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card card-custom p-3">
                <h6 class="mb-1">Đơn hàng theo trạng thái</h6>
                <?php while ($row = $ordersRes->fetch_assoc()): ?>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted"><?php echo ucfirst($row['status']); ?></span>
                        <span class="fw-semibold"><?php echo $row['cnt']; ?></span>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-custom p-3">
                <h6 class="mb-1">Sản phẩm bán chạy</h6>
                <ul class="list-unstyled mb-0">
                    <?php while ($p = $topProducts->fetch_assoc()): ?>
                        <li><?php echo htmlspecialchars($p['name']); ?> <span class="badge bg-primary"><?php echo intval($p['sold_qty']); ?></span></li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-custom p-3">
                <h6 class="mb-1">Tồn kho thấp</h6>
                <ul class="list-unstyled mb-0">
                    <?php while ($p = $lowStock->fetch_assoc()): ?>
                        <li><?php echo htmlspecialchars($p['name']); ?> <span class="badge bg-danger"><?php echo intval($p['stock']); ?></span></li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-custom p-3">
                <h6 class="mb-1">Doanh thu tuần</h6>
                <table class="table table-sm mb-0">
                    <thead><tr><th>Ngày</th><th class="text-end">Doanh thu</th></tr></thead>
                    <tbody>
                        <?php mysqli_data_seek($salesRes, 0); while ($row = $salesRes->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['date']); ?></td>
                            <td class="text-end"><?php echo number_format($row['revenue']); ?>đ</td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card card-custom p-3">
                <h5 class="card-title">Chi tiết doanh thu</h5>
                <table class="table table-sm align-middle">
                    <thead>
                        <tr><th>Ngày</th><th>Doanh thu</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        mysqli_data_seek($salesRes, 0);
                        while ($row = $salesRes->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['date']); ?></td>
                            <td><?php echo number_format($row['revenue']); ?>đ</td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-custom p-3">
                <h5 class="card-title">Thông tin nhanh</h5>
                <p>Bạn đang quản lý <b>TechShop</b>. Hãy kiểm tra hàng tồn kho và đơn hàng thường xuyên.</p>
                <ul>
                    <li>Thêm sản phẩm mới: /admin/products/add</li>
                    <li>Kiểm tra đơn hàng: /admin/orders</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>