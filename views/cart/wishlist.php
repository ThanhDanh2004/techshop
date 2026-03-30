<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wish list - TechShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4 fw-bold">Danh sách yêu thích</h2>

    <?php if (empty($wishlist)): ?>
        <div class="alert alert-info">Không có sản phẩm yêu thích nào.</div>
    <?php else: ?>
        <ul class="list-group">
            <?php foreach ($wishlist as $productId):
                $product = $this->product->find($productId);
                if (!$product) continue;
            ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><?php echo htmlspecialchars($product['name']); ?> - <?php echo number_format($product['price']); ?>đ</span>
                <span>
                    <a href="/techshop/cart/add?product_id=<?php echo $product['id']; ?>" class="btn btn-sm btn-success">Thêm vào giỏ</a>
                    <a href="/techshop/wishlist/remove/<?php echo $product['id']; ?>" class="btn btn-sm btn-danger">Xóa</a>
                </span>
            </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
</body>
</html>