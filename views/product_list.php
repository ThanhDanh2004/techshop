<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechShop - Thế giới công nghệ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f5f5f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar, header { box-shadow: 0 2px 12px rgba(0,0,0,0.1); }
        /* Hero banner (giống layout ảnh mẫu) */
        .hero-wrap { margin-top: 10px; margin-bottom: 22px; }
        .hero-carousel {
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 18px 45px rgba(0,0,0,0.14);
            border: 1px solid rgba(0,0,0,0.05);
        }
        .hero-slide {
            min-height: 420px;
            /* CHỈ SỬA DÒNG NÀY: Xóa gradient đen, thay bằng nền trắng hoặc sáng */
            background: #ffffff; 
        }
        .hero-slide .hero-visual {
            height: 420px;
            object-fit: contain; /* Đổi thành contain để thấy hết máy không bị cắt */
            background: #fff;
        }
        .hero-content h1 {
            font-weight: 900;
            letter-spacing: -0.02em;
            color: #333; /* Đổi màu chữ sang tối để nổi trên nền trắng */
            line-height: 1.05;
        }
        .hero-content .hero-sub {
            color: #666; /* Đổi màu chữ phụ sang xám */
            font-size: 1.05rem;
            margin-bottom: 18px;
        }
        .hero-cta {
            border-radius: 999px;
            padding: 10px 18px;
            font-weight: 800;
        }
        .hero-carousel .carousel-control-prev,
        .hero-carousel .carousel-control-next {
            width: 56px;
            height: 56px;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0,0,0,0.1); /* Đổi màu nút bấm cho dễ thấy trên nền trắng */
            border-radius: 50%;
            opacity: 1;
            color: #c90000;
            margin: 0 12px;
            border: 0;
        }
        .hero-carousel .carousel-control-prev-icon,
        .hero-carousel .carousel-control-next-icon {
            filter: invert(1); /* Đảo màu mũi tên sang đen */
        }
        /* Ổn định chiều cao hero để không bị chồng grid sản phẩm */
        #mainHero .carousel-inner,
        #mainHero .carousel-item,
        #mainHero .hero-slide {
            height: 420px;
        }
        #mainHero .hero-visual {
            height: 420px;
            width: 100%;
            object-fit: contain;
        }
        #mainHero .row.g-0 {
            height: 420px;
        }
        /* Căn giữa khối nội dung để padding không làm tràn */
        #mainHero .row.g-0 > [class*="col-"] {
            height: 100%;
            display: flex;
            align-items: center;
        }
        .product-card { 
            border: none; 
            border-radius: 15px; 
            transition: 0.35s; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            background: #fff;
        }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 16px 30px rgba(0,0,0,0.16); }
        .price-text { color: #ee4d2d; font-size: 1.2rem; font-weight: 900; }
        .btn-buy { border-radius: 20px; font-weight: 700; }
        .badge-new { background:#f92d2d; color:#fff; font-weight:700; }
        .category-strip a { font-size:0.85rem; }        
        .product-card:hover { 
            transform: translateY(-10px); 
            box-shadow: 0 12px 20px rgba(0,0,0,0.1); 
        }
        .price-text { color: #ee4d2d; font-size: 1.2rem; font-weight: bold; }
        .btn-buy { border-radius: 20px; font-weight: bold; }
    </style>
</head>
<body>
    <header class="pt-2 pb-3" style="background:#d60d0d; color:#fff;">
        <div class="container d-flex align-items-center justify-content-between">
            <a class="navbar-brand fw-bold fs-3 text-white" href="/techshop/">TECH<span style="color:#fff;">SHOP</span></a>
            <div class="d-flex gap-3 align-items-center">
                <a href="#" class="text-white text-decoration-none">Tìm cửa hàng</a>
                <a href="#" class="text-white text-decoration-none">Tư vấn 0332901073</a>
            </div>
        </div>
    </header>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background:#c90000;">
        <div class="container">
            <a class="navbar-brand me-4 text-white" href="/techshop/">TECHSHOP</a>
            <div class="collapse navbar-collapse" id="topNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link text-white" href="/techshop/">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="/techshop/cart">Giỏ hàng</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="/techshop/wishlist">Yêu thích</a></li>
                </ul>
            </div>
            <div class="d-flex align-items-center w-100" style="max-width:600px;">
                <form class="d-flex w-100" action="/techshop/" method="GET">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" class="form-control" placeholder="Bạn muốn mua gì hôm nay?">
                    <button class="btn btn-warning text-dark ms-2" type="submit">Tìm kiếm</button>
                </form>
            </div>
            <div class="ms-3 d-flex gap-2 align-items-center">
                <?php if (!empty($_SESSION['user'])): ?>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <a href="/techshop/admin" class="btn btn-outline-light btn-sm">Admin</a>
                    <?php endif; ?>
                    <span class="badge bg-light text-dark">Xin chào <?php echo htmlspecialchars($_SESSION['user']['name']); ?></span>
                    <a href="/techshop/auth/logout" class="btn btn-sm btn-light text-dark">Đăng xuất</a>
                <?php else: ?>
                    <a href="/techshop/auth/user-login" class="btn btn-sm btn-light text-dark">Đăng nhập</a>
                    <a href="/techshop/auth/register" class="btn btn-sm btn-warning text-dark">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container mt-3 mb-3">
        <div class="d-flex align-items-center gap-2 overflow-auto" style="white-space:nowrap;">
            <a href="/techshop/?brand=Apple" class="btn btn-sm btn-light">Apple</a>
            <a href="/techshop/?brand=Samsung" class="btn btn-sm btn-light">Samsung</a>
            <a href="/techshop/?brand=Xiaomi" class="btn btn-sm btn-light">Xiaomi</a>
            <a href="/techshop/?brand=OPPO" class="btn btn-sm btn-light">OPPO</a>
            <a href="/techshop/?brand=Vivo" class="btn btn-sm btn-light">Vivo</a>
            <a href="/techshop/?brand=Nokia" class="btn btn-sm btn-light">Nokia</a>
        </div>
    </div>

    <div class="container hero-wrap">
        <div id="mainHero" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="4000">
            <div class="carousel-inner">
                <div class="carousel-item active hero-slide">
                    <div class="row g-0 align-items-center">
                        <div class="col-lg-6 p-4">
                            <div class="hero-content">
                                <h1 class="mb-3">Macbook Neo.<br/>Giá bất ngờ.</h1>
                                <div class="hero-sub">Ưu đãi cấu hình mới - chọn mua nhanh, giao hàng nhanh.</div>
                                <a href="/techshop/?brand=Apple" class="btn btn-success hero-cta">Đăng ký nhận thông tin</a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <img
                                class="d-block w-100 hero-visual"
                                alt="Hero"
                                src="/techshop/public/images/hero1.jpg"
                            />
                        </div>
                    </div>
                </div>

                <div class="carousel-item hero-slide">
                    <div class="row g-0 align-items-center">
                        <div class="col-lg-6 p-4">
                            <div class="hero-content">
                                <h1 class="mb-3">Điện thoại công nghệ.<br/>Sale cực đã.</h1>
                                <div class="hero-sub">Khuyến mãi theo hãng - săn deal hôm nay.</div>
                                <a href="/techshop/?brand=Samsung" class="btn btn-warning text-dark hero-cta">Khám phá ưu đãi</a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <img
                                class="d-block w-100 hero-visual"
                                alt="Hero"
                                src="/techshop/public/images/hero2.jpg"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#mainHero" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#mainHero" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>

    <div class="container">
        <h2 class="mb-4 fw-bold text-center">SẢN PHẨM</h2>
        <form class="row g-3 mb-4" action="/techshop/" method="GET">
            <div class="col-sm-2">
                <input type="text" name="search" class="form-control" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" placeholder="Từ khóa">
            </div>
            <div class="col-sm-2">
                <input type="number" name="min_price" class="form-control" value="<?php echo htmlspecialchars($_GET['min_price'] ?? ''); ?>" placeholder="Giá từ">
            </div>
            <div class="col-sm-2">
                <input type="number" name="max_price" class="form-control" value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>" placeholder="Giá đến">
            </div>
            <div class="col-sm-2">
                <input type="text" name="brand" class="form-control" value="<?php echo htmlspecialchars($_GET['brand'] ?? ''); ?>" placeholder="Thương hiệu">
            </div>
            <div class="col-sm-2">
                <select name="sort" class="form-select">
                    <option value="">Sắp xếp</option>
                    <option value="latest" <?php if(($_GET['sort'] ?? '') === 'latest') echo 'selected'; ?>>Mới nhất</option>
                    <option value="price_asc" <?php if(($_GET['sort'] ?? '') === 'price_asc') echo 'selected'; ?>>Giá tăng dần</option>
                    <option value="price_desc" <?php if(($_GET['sort'] ?? '') === 'price_desc') echo 'selected'; ?>>Giá giảm dần</option>
                </select>
            </div>
            <div class="col-sm-2 d-grid">
                <button type="submit" class="btn btn-primary">Lọc</button>
            </div>
        </form>
        <div class="row">
            <?php if (isset($products) && $products->num_rows > 0): ?>
                <?php while($row = $products->fetch_assoc()): ?>
                    <div class="col-md-3 mb-4">
                        <div class="card h-100 product-card">
                                <div class="p-3 text-center">
                                <?php
                                    $imgPath = '/techshop/public/images/' . ($row['image'] ?: 'placeholder.png');
                                    $filePath = __DIR__ . '/../public/images/' . $row['image'];
                                    if (empty($row['image']) || !file_exists($filePath)) {
                                        $imgPath = 'https://via.placeholder.com/200x200.png?text=No+Image';
                                    }
                                ?>
                                <img src="<?php echo htmlspecialchars($imgPath); ?>" 
                                     class="card-img-top rounded-3" 
                                     alt="product"
                                     style="height: 200px; object-fit: contain;">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold text-dark"><?php echo htmlspecialchars($row['name']); ?></h5>
                                <p class="card-text text-muted small">Hàng chính hãng mới 100%</p>
                                <div class="mt-auto">
                                    <p class="price-text mb-3"><?php echo number_format($row['price']); ?> VNĐ</p>
                                    <div class="d-grid gap-2">
                                        <a href="/techshop/product/view/<?php echo $row['id']; ?>" class="btn btn-outline-primary btn-sm">Xem chi tiết</a>
                                        <form action="/techshop/cart/add" method="POST" class="d-flex gap-2">
                                            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" class="btn btn-primary btn-sm btn-buy w-100 shadow-sm">Thêm vào giỏ</button>
                                        </form>
                                        <a href="/techshop/wishlist/add/<?php echo $row['id']; ?>" class="btn btn-outline-warning btn-sm">Yêu thích</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center w-100 py-5">
                    <p class="text-muted">Đang cập nhật sản phẩm...</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="bg-light mt-5 pt-5 pb-3 border-top">
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <h5>Danh mục nổi bật</h5>
                    <ul class="list-unstyled">
                        <li><a href="/techshop/?brand=Apple" class="text-decoration-none">ĐIỆN THOẠI, TABLET</a></li>
                        <li><a href="/techshop/?brand=Samsung" class="text-decoration-none">LAPTOP</a></li>
                        <li><a href="/techshop/?brand=Xiaomi" class="text-decoration-none">ÂM THANH, MIC</a></li>
                        <li><a href="/techshop/?brand=OPPO" class="text-decoration-none">PHỤ KIỆN</a></li>
                        <li><a href="/techshop/?brand=Vivo" class="text-decoration-none">TV, ĐIỆN MÁY</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-3">
                    <h5>Hỗ trợ khách hàng</h5>
                    <p><strong>Tổng đài:</strong> 0332901073 (7h30 - 22h00)</p>
                    <p><strong>Phương thức thanh toán:</strong></p>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-secondary">VNPAY</span>
                        <span class="badge bg-secondary">MOMO</span>
                        <span class="badge bg-secondary">ZALO PAY</span>
                        <span class="badge bg-secondary">APPLE PAY</span>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <h5>Chính sách</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-decoration-none">Chính sách bảo hành</a></li>
                        <li><a href="#" class="text-decoration-none">Chính sách đổi trả</a></li>
                        <li><a href="#" class="text-decoration-none">Chính sách bảo mật</a></li>
                        <li><a href="#" class="text-decoration-none">Chính sách vận chuyển</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-3">
                    <h5>Đăng ký ưu đãi</h5>
                    <p>Nhập email để nhận voucher 10%</p>
                    <form class="d-flex flex-column" style="gap: 0.5rem;">
                        <input type="email" class="form-control" placeholder="Nhập email của bạn">
                        <input type="tel" class="form-control" placeholder="Số điện thoại">
                        <button class="btn btn-danger btn-sm" type="button">Nhận ưu đãi</button>
                    </form>
                </div>
            </div>
            <div class="text-center mt-3">
                <small class="text-muted">© 2026 TechShop. Bản quyền thuộc về TechShop. Design by Nguyen Thanh Danh.</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const el = document.getElementById('mainHero');
            if (!el || !window.bootstrap || !window.bootstrap.Carousel) return;

            const carousel = window.bootstrap.Carousel.getOrCreateInstance(el, { interval: 4000 });
            let hoverInterval = null;

            el.addEventListener('mouseenter', function () {
                carousel.next();
                if (hoverInterval) clearInterval(hoverInterval);
                hoverInterval = setInterval(function () {
                    carousel.next();
                }, 900);
            });

            el.addEventListener('mouseleave', function () {
                if (hoverInterval) clearInterval(hoverInterval);
                hoverInterval = null;
                carousel.cycle();
            });
        });
    </script>
</body>
</html>