<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $current ? 'Sửa sản phẩm' : 'Thêm sản phẩm'; ?> - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2><?php echo $current ? 'Sửa sản phẩm' : 'Thêm sản phẩm'; ?></h2>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form action="/techshop/admin/product/save" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $current['id'] ?? ''; ?>">
        <div class="mb-3">
            <label class="form-label">Tên sản phẩm</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($current['name'] ?? ''); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($current['description'] ?? ''); ?></textarea>
        </div>
        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label">Giá</label>
                <input type="number" step="0.01" min="0" name="price" class="form-control" value="<?php echo htmlspecialchars($current['price'] ?? '0'); ?>" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Tồn kho</label>
                <input type="number" min="0" name="stock" class="form-control" value="<?php echo htmlspecialchars($current['stock'] ?? '0'); ?>" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Thương hiệu</label>
                <input type="text" name="brand" class="form-control" value="<?php echo htmlspecialchars($current['brand'] ?? ''); ?>">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Danh mục</label>
                <input type="number" name="category_id" class="form-control" value="<?php echo htmlspecialchars($current['category_id'] ?? '0'); ?>">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Thông số kỹ thuật</label>
            <div class="d-flex gap-2 mb-1">
                <button type="button" id="spec-template-btn" class="btn btn-sm btn-outline-primary">Dùng mẫu chuẩn</button>
                <small class="text-muted">Mỗi dòng: <code>Tên thông số: Giá trị</code>. Dùng <code>-</code> cho danh sách con.</small>
            </div>
            <textarea name="specs" id="specs-field" class="form-control" rows="5" placeholder="Mỗi dòng là một thông số"><?php echo htmlspecialchars($current['specs'] ?? ''); ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Ảnh</label>
            <input type="file" name="image" class="form-control">
            <?php if (!empty($current['image'])): ?>
                <p class="mt-2">Ảnh hiện tại: <?php echo htmlspecialchars($current['image']); ?></p>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-success"><?php echo $current ? 'Lưu thay đổi' : 'Thêm mới'; ?></button>
        <a href="/techshop/admin/products" class="btn btn-secondary">Hủy</a>
    </form>
</div>
<script>
    document.getElementById('spec-template-btn').addEventListener('click', function() {
        const template = `Loại card đồ họa: Intel Arc graphics
Dung lượng RAM: 16GB
Loại RAM: LPDDR5X, 8533MT/s
Ổ cứng: Ổ đĩa thể rắn M.2 PCIe NVMe 1TB
Kích thước màn hình: 13.4 inches
Công nghệ màn hình:
- Chống phản chiếu
- Độ sáng 500 nit
- EyeSafe
- InfinityEdge
Pin: Pin liền, 3-cell, 55 Wh "smart" lithium-ion
Hệ điều hành: Windows 11 Home + OfficeHome24 + O365
Độ phân giải màn hình: 2560 x 1600 pixels (2K)
Loại CPU: Intel Core Ultra 5 226V (2.1 GHz - 4.5 GHz, 8 lõi / 8 luồng, 8 MB Intel Smart Cache)`;
        document.getElementById('specs-field').value = template;
    });
</script>
</body>
</html>