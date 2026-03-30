<!DOCTYPE html><html><head><title>Danh mục</title></head><body>
<h2>Danh mục sản phẩm</h2>
<ul>
<?php while($cat = $categories->fetch_assoc()): ?>
    <li><a href="/category/<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></a></li>
<?php endwhile; ?>
</ul>
<p><a href="/">Về trang chủ</a></p>
</body></html>