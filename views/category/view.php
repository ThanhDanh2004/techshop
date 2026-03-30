<!DOCTYPE html><html><head><title>Danh mục <?php echo htmlspecialchars($category['name']); ?></title></head><body>
<h2>Danh mục: <?php echo htmlspecialchars($category['name']); ?></h2>
<?php while($product = $products->fetch_assoc()): ?>
  <div>
     <h3><?php echo htmlspecialchars($product['name']); ?></h3>
     <p>Giá: <?php echo number_format($product['price']); ?> VNĐ</p>
     <form method="post" action="/cart/add"><input type="hidden" name="product_id" value="<?php echo $product['id']; ?>"><input type="number" name="quantity" min="1" value="1"><button type="submit">Thêm vào giỏ</button></form>
  </div>
<?php endwhile; ?>
<p><a href="/">Về trang chủ</a></p>
</body></html>