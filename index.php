<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/CategoryController.php';
require_once __DIR__ . '/controllers/CartController.php';
require_once __DIR__ . '/controllers/OrderController.php';
require_once __DIR__ . '/controllers/AdminController.php';

// Lấy đường dẫn hiện tại
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// QUAN TRỌNG: Loại bỏ "/techshop" để Router chạy đúng trên XAMPP
$basePath = '/techshop';
if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}
$uri = rtrim($uri, '/') ?: '/';

switch (true) {
    case $uri === '/':
        $c = new ProductController($conn);
        $c->index();
        break;

    case $uri === '/auth/login':
        $c = new AuthController($conn);
        $c->loginPage();
        break;

    case $uri === '/auth/user-login':
        $c = new AuthController($conn);
        $c->userLogin();
        break;

    case $uri === '/auth/admin-login':
        $c = new AuthController($conn);
        $c->adminLogin();
        break;

    case $uri === '/auth/google-login':
        header('Location: /techshop/auth/google-auth');
        break;

    case $uri === '/auth/register':
        $c = new AuthController($conn);
        $c->register();
        break;

    case $uri === '/auth/logout':
        $c = new AuthController($conn);
        $c->logout();
        break;

    case $uri === '/auth/google-auth':
        $c = new AuthController($conn);
        $c->googleAuth();
        break;

    case $uri === '/auth/google-callback':
        $c = new AuthController($conn);
        $c->googleCallback();
        break;

    case strpos($uri, '/product/view/') === 0:
        $c = new ProductController($conn);
        $productId = intval(substr($uri, strlen('/product/view/')));
        $c->view($productId);
        break;

    case $uri === '/cart':
        $c = new CartController($conn);
        $c->index();
        break;

    case $uri === '/cart/add':
        $c = new CartController($conn);
        $c->add();
        break;

    case $uri === '/cart/update':
        $c = new CartController($conn);
        $c->update();
        break;

    case $uri === '/cart/remove':
        $c = new CartController($conn);
        $cartKey = $_GET['key'] ?? '';
        if ($cartKey !== '') {
            $c->remove($cartKey);
        } else {
            // fallback cho định danh cũ
            $c->remove(0);
        }
        break;

    case strpos($uri, '/cart/remove/') === 0:
        $c = new CartController($conn);
        $cartKey = substr($uri, strlen('/cart/remove/'));
        $c->remove($cartKey);
        break;

    case $uri === '/cart/clear':
        $c = new CartController($conn);
        $c->clear();
        break;

    case $uri === '/wishlist':
        $c = new CartController($conn);
        $c->wishlist();
        break;

    case strpos($uri, '/wishlist/add/') === 0:
        $c = new CartController($conn);
        $pId = intval(substr($uri, strlen('/wishlist/add/')));
        $c->addWishlist($pId);
        break;

    case strpos($uri, '/wishlist/remove/') === 0:
        $c = new CartController($conn);
        $pId = intval(substr($uri, strlen('/wishlist/remove/')));
        $c->removeWishlist($pId);
        break;

    case $uri === '/order/checkout':
        $c = new OrderController($conn);
        $c->checkout();
        break;

    case $uri === '/order/history':
        $c = new OrderController($conn);
        $c->history();
        break;

    case $uri === '/admin':
        $c = new AdminController($conn);
        $c->dashboard();
        break;

    case $uri === '/admin/products':
        $c = new AdminController($conn);
        $c->productList();
        break;

    case $uri === '/admin/products/add':
        $c = new AdminController($conn);
        $c->productForm();
        break;

    case strpos($uri, '/admin/products/edit/') === 0:
        $c = new AdminController($conn);
        $id = intval(substr($uri, strlen('/admin/products/edit/')));
        $c->productForm($id);
        break;

    case $uri === '/admin/product/save':
        $c = new AdminController($conn);
        $c->saveProduct();
        break;

    case strpos($uri, '/admin/products/delete/') === 0:
        $c = new AdminController($conn);
        $id = intval(substr($uri, strlen('/admin/products/delete/')));
        $c->deleteProduct($id);
        break;

    case $uri === '/admin/orders':
        $c = new AdminController($conn);
        $c->orderList();
        break;

    case $uri === '/admin/users':
        $c = new AdminController($conn);
        $c->userList();
        break;

    case strpos($uri, '/admin/user/role/') === 0:
        $c = new AdminController($conn);
        $id = intval(substr($uri, strlen('/admin/user/role/')));
        $c->changeUserRole($id);
        break;

    case strpos($uri, '/admin/user/delete/') === 0:
        $c = new AdminController($conn);
        $id = intval(substr($uri, strlen('/admin/user/delete/')));
        $c->deleteUser($id);
        break;

    case strpos($uri, '/admin/order/view/') === 0:
        $c = new AdminController($conn);
        $id = intval(substr($uri, strlen('/admin/order/view/')));
        $c->orderDetail($id);
        break;

    case strpos($uri, '/admin/order/status/') === 0:
        $c = new AdminController($conn);
        $id = intval(substr($uri, strlen('/admin/order/status/')));
        $c->changeOrderStatus($id);
        break;

    case strpos($uri, '/order/view/') === 0:
        $c = new OrderController($conn);
        $orderId = intval(substr($uri, strlen('/order/view/')));
        $c->view($orderId);
        break;

    case strpos($uri, '/order/cancel/') === 0:
        $c = new OrderController($conn);
        $orderId = intval(substr($uri, strlen('/order/cancel/')));
        $c->cancel($orderId);
        break;

    case $uri === '/order/pay':
        $c = new OrderController($conn);
        $c->pay();
        break;

    case $uri === '/order/confirm':
        // Lấy ID đơn hàng từ tham số ?id= trên URL
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $c = new OrderController($conn);
        $c->confirm($id);
        break;

    case $uri === '/order/vnpay-callback':
        // VNPay server-to-server callback (IPN)
        $c = new OrderController($conn);
        $c->vnpayCallback();
        break;

    case $uri === '/order/vnpay-return':
        // User return from VNPay payment page
        $c = new OrderController($conn);
        $c->vnpayReturn();
        break;

    default:
        header('HTTP/1.0 404 Not Found');
        echo "Trang không tồn tại: " . htmlspecialchars($uri);
        break;
}