<?php
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../config/VNPayConfig.php';

class OrderController {
    private $conn;
    private $product;

    public function __construct($db) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->conn = $db;
        $this->product = new Product($db);
        $this->ensureOrderPaymentColumns();
    }

    private function ensureOrderPaymentColumns() {
        $queries = [
            "ALTER TABLE orders ADD COLUMN IF NOT EXISTS payment_method ENUM('cod','vnpay','momo','paypal') NOT NULL DEFAULT 'cod'",
            "ALTER TABLE orders ADD COLUMN IF NOT EXISTS payment_status ENUM('unpaid','pending','paid','failed') NOT NULL DEFAULT 'unpaid'",
            "ALTER TABLE orders ADD COLUMN IF NOT EXISTS verification_code VARCHAR(50)",
            "ALTER TABLE orders ADD COLUMN IF NOT EXISTS transaction_id VARCHAR(100)"
        ];
        foreach ($queries as $sql) { try { $this->conn->query($sql); } catch (Throwable $e) {} }
    }

    public function checkout() {
        if (!isset($_SESSION['user'])) { header('Location: /techshop/auth/login'); exit(); }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { include __DIR__ . '/../views/order/checkout.php'; return; }

        $user = $_SESSION['user'];
        $name = trim($_POST['customer_name'] ?? '');
        $address = trim($_POST['customer_address'] ?? '');
        $phone = trim($_POST['customer_phone'] ?? '');
        $paymentMethod = trim($_POST['payment_method'] ?? 'cod');
        $cart = $_SESSION['cart'] ?? [];

        if (empty($name) || empty($cart)) { header('Location: /techshop/order/checkout?error=invalid'); exit(); }

        $total = 0;
        foreach ($cart as $item) { $total += $item['price'] * $item['quantity']; }
        
        $paymentStatus = ($paymentMethod === 'cod') ? 'unpaid' : 'pending';
        $verificationCode = VNPayConfig::generateVerificationCode(time());

        $stmt = $this->conn->prepare("INSERT INTO orders (user_id, name, address, phone, total, status, payment_method, payment_status, verification_code) VALUES (?, ?, ?, ?, ?, 'pending', ?, ?, ?)");
        $stmt->bind_param('isssdsss', $user['id'], $name, $address, $phone, $total, $paymentMethod, $paymentStatus, $verificationCode);
        $stmt->execute();
        $orderId = $stmt->insert_id;

        $itemStmt = $this->conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($cart as $item) {
            $itemStmt->bind_param('iiid', $orderId, $item['product_id'], $item['quantity'], $item['price']);
            $itemStmt->execute();
        }

        if ($paymentMethod !== 'cod') {
            header('Location: /techshop/order/pay?order_id=' . $orderId . '&method=' . $paymentMethod);
        } else {
            $_SESSION['cart'] = [];
            header('Location: /techshop/order/confirm?id=' . $orderId);
        }
        exit();
    }

    public function pay() {
        $orderId = intval($_GET['order_id'] ?? 0);
        $method = htmlspecialchars($_GET['method'] ?? '');
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->bind_param('i', $orderId);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();

        $paymentUrl = null;
        if ($method === 'vnpay' && $order) {
            $returnUrl = VNPayConfig::getReturnUrl();
            // Ep kieu (int) de khong bi loi Invalid data format
            $amount = (int)$order['total'];
            $paymentUrl = VNPayConfig::createPaymentUrl($orderId, $amount, $returnUrl);
            header('Location: ' . $paymentUrl);
            exit();
        }
        include __DIR__ . '/../views/order/pay.php';
    }

    public function vnpayReturn() {
        if (!VNPayConfig::verifyIpnResponse($_GET)) {
            header('Location: /techshop/order/history?error=signature');
            exit();
        }

        // Lay truc tiep ID tu vnp_TxnRef, khong dung ham parseTransactionCode nua
        $orderId = intval($_GET['vnp_TxnRef'] ?? 0);
        if ($orderId <= 0) {
            header('Location: /techshop/order/history?error=invalid_order');
            exit();
        }

        $responseCode = (string)($_GET['vnp_ResponseCode'] ?? '');
        $transactionId = $_GET['vnp_TransactionNo'] ?? ($_GET['vnp_TxnRef'] ?? '');

        if ($responseCode === '00') {
            $update = $this->conn->prepare("UPDATE orders SET payment_status = 'paid', transaction_id = ? WHERE id = ?");
            $update->bind_param('si', $transactionId, $orderId);
            $update->execute();
            $_SESSION['cart'] = [];
            header('Location: /techshop/order/confirm?id=' . $orderId);
            exit();
        }

        $update = $this->conn->prepare("UPDATE orders SET payment_status = 'failed' WHERE id = ? AND payment_status != 'paid'");
        $update->bind_param('i', $orderId);
        $update->execute();
        header('Location: /techshop/order/history?error=fail');
        exit();
    }

    public function confirm($orderId) {
        $orderId = intval($orderId);
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->bind_param('i', $orderId);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();
        if (!$order) { header('Location: /techshop/order/history?error=order_not_found'); exit(); }

        $itemsStmt = $this->conn->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ?");
        $itemsStmt->bind_param('i', $orderId);
        $itemsStmt->execute();
        $items = $itemsStmt->get_result();
        include __DIR__ . '/../views/order/confirm.php';
    }

    public function history() {
        $userId = $_SESSION['user']['id'] ?? 0;
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $orders = $stmt->get_result();
        include __DIR__ . '/../views/order/history.php';
    }
}