<?php
require_once __DIR__ . '/../models/Product.php';

class CartController {
    private $product;

    public function __construct($db) {
        // Kiểm tra session tránh lỗi khởi tạo nhiều lần
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->product = new Product($db);
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (!isset($_SESSION['wishlist'])) {
            $_SESSION['wishlist'] = [];
        }
    }

    public function index() {
        $cart = $_SESSION['cart'];
        include __DIR__ . '/../views/cart/index.php';
    }

    public function add() {
        $productId = intval($_POST['product_id'] ?? $_GET['product_id'] ?? 0);
        $quantity = max(1, intval($_POST['quantity'] ?? $_GET['quantity'] ?? 1));

        $variant = trim($_POST['variant'] ?? '1TB');
        $color = trim($_POST['color'] ?? 'Xanh Đậm');

        $product = $this->product->find($productId);
        if (!$product) {
            header('Location: /techshop/?error=product_not_found');
            return;
        }

        $variantPriceMap = [
            '1TB' => 0,
            '512GB' => -500000,
            '256GB' => -1000000,
        ];
        $colorPriceMap = [
            'Xanh Đậm' => 0,
            'Cam Vũ Trụ' => 300000,
            'Bạc' => 700000,
        ];

        $basePrice = floatval($product['price']);
        $finalPrice = max(0, $basePrice + ($variantPriceMap[$variant] ?? 0) + ($colorPriceMap[$color] ?? 0));

        $cartKey = base64_encode($productId . '|' . $variant . '|' . $color);

        if (isset($_SESSION['cart'][$cartKey])) {
            $_SESSION['cart'][$cartKey]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$cartKey] = [
                'product_id' => $productId,
                'name' => $product['name'],
                'variant' => $variant,
                'color' => $color,
                'price' => $finalPrice,
                'image' => $product['image'],
                'quantity' => $quantity,
            ];
        }

        header('Location: /techshop/cart');
    }

    public function remove($cartKey) {
        // Có thể nhận key dạng base64 mang variant, hoặc id thuần cũ
        if (is_numeric($cartKey)) {
            $productId = intval($cartKey);
            foreach ($_SESSION['cart'] as $key => $item) {
                if (isset($item['product_id']) && intval($item['product_id']) === $productId) {
                    unset($_SESSION['cart'][$key]);
                }
            }
        } else {
            if (isset($_SESSION['cart'][$cartKey])) {
                unset($_SESSION['cart'][$cartKey]);
            }
        }
        header('Location: /techshop/cart');
    }

    public function update() {
        if (isset($_POST['quantity'])) {
            foreach ($_POST['quantity'] as $cartKey => $qty) {
                $qty = max(1, intval($qty));
                if (isset($_SESSION['cart'][$cartKey])) {
                    $_SESSION['cart'][$cartKey]['quantity'] = $qty;
                }
            }
        }
        header('Location: /techshop/cart');
    }

    public function clear() {
        $_SESSION['cart'] = [];
        header('Location: /techshop/cart');
    }

    public function wishlist(){
        $wishlist = $_SESSION['wishlist'];
        include __DIR__ . '/../views/cart/wishlist.php';
    }

    public function addWishlist($productId){
        $productId = intval($productId);
        if (!in_array($productId, $_SESSION['wishlist'])) {
            $_SESSION['wishlist'][] = $productId;
        }
        header('Location: /techshop/wishlist');
    }

    public function removeWishlist($productId){
        $productId = intval($productId);
        if (($idx = array_search($productId, $_SESSION['wishlist'])) !== false) {
            unset($_SESSION['wishlist'][$idx]);
            $_SESSION['wishlist'] = array_values($_SESSION['wishlist']);
        }
        header('Location: /techshop/wishlist');
    }
}
