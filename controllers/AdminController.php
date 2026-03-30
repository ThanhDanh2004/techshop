<?php
require_once __DIR__ . '/../models/Product.php';

class AdminController {
    private $conn;
    private $product;

    public function __construct($db) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: /techshop/auth/login');
            exit();
        }
        $this->conn = $db;
        $this->product = new Product($db);
    }

    public function dashboard() {
        $ordersRes = $this->conn->query("SELECT status, COUNT(*) as cnt, SUM(total) as total FROM orders GROUP BY status");
        $productsRes = $this->conn->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 10");
        $salesRes = $this->conn->query("SELECT DATE(created_at) as date, SUM(total) as revenue FROM orders GROUP BY DATE(created_at) ORDER BY date DESC LIMIT 15");
        $topProducts = $this->product->getTopSelling(5);
        $lowStock = $this->product->getLowStock(10);

        $usersRes = $this->conn->query("SELECT COUNT(*) as total FROM users");
        $totalUsers = intval($usersRes->fetch_assoc()['total'] ?? 0);
        $totalProducts = intval($this->conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'] ?? 0);
        $totalOrders = intval($this->conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'] ?? 0);

        include __DIR__ . '/../views/admin/dashboard.php';
    }

    public function productList() {
        $search = trim($_GET['search'] ?? '');
        $minPrice = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? floatval($_GET['min_price']) : null;
        $maxPrice = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? floatval($_GET['max_price']) : null;
        $brand = trim($_GET['brand'] ?? '');
        $sort = trim($_GET['sort'] ?? 'latest');

        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $total = $this->product->getFilteredCount($search, $minPrice, $maxPrice, $brand);
        $totalPages = max(1, ceil($total / $perPage));

        $products = $this->product->getFiltered($search, $minPrice, $maxPrice, $brand, $sort, $perPage, $offset);
        $lowStock = $this->product->getLowStock(10);

        include __DIR__ . '/../views/admin/products.php';
    }

    public function productForm($id = null) {
        $current = null;
        if ($id) {
            $current = $this->product->find(intval($id));
            if (!$current) {
                header('Location: /techshop/admin/products');
                exit();
            }
        }
        include __DIR__ . '/../views/admin/product_form.php';
    }

    public function saveProduct() {
        $id = intval($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $stock = intval($_POST['stock'] ?? 0);
        $category_id = intval($_POST['category_id'] ?? 0);
        $brand = trim($_POST['brand'] ?? '');
        $specs = trim($_POST['specs'] ?? '');
        $image = null;

        if (!empty($_FILES['image']['name'])) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array($ext, $allowed)) {
                $error = 'Chỉ cho phép file ảnh JPG/PNG/GIF';
                include __DIR__ . '/../views/admin/product_form.php';
                return;
            }
            $filename = uniqid('p_') . '.' . $ext;
            $target = __DIR__ . '/../public/images/' . $filename;
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $error = 'Không thể tải ảnh lên';
                include __DIR__ . '/../views/admin/product_form.php';
                return;
            }
            $image = $filename;
        }

        if ($id > 0) {
            $this->product->update($id, $name, $description, $price, $stock, $category_id, $brand, $image, $specs);
        } else {
            $this->product->create($name, $description, $price, $stock, $category_id, $brand, $image, $specs);
        }

        header('Location: /techshop/admin/products');
        exit();
    }

    public function deleteProduct($id) {
        $id = intval($id);
        $product = $this->product->find($id);
        if ($product && !empty($product['image'])) {
            $file = __DIR__ . '/../public/images/' . $product['image'];
            if (file_exists($file)) unlink($file);
        }
        $this->product->delete($id);
        header('Location: /techshop/admin/products');
        exit();
    }

    public function orderList() {
        $status = trim($_GET['status'] ?? '');
        $customer = trim($_GET['customer'] ?? '');
        $orderId = intval($_GET['order_id'] ?? 0);
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $baseSql = "FROM orders o JOIN users u ON u.id = o.user_id";
        $conditions = [];
        $params = [];

        if ($orderId > 0) {
            $conditions[] = 'o.id = ?';
            $params[] = $orderId;
        }

        if ($status !== '') {
            $conditions[] = 'o.status = ?';
            $params[] = $status;
        }

        if ($customer !== '') {
            $conditions[] = 'u.name LIKE ?';
            $params[] = '%' . $customer . '%';
        }

        $where = '';
        if ($conditions) {
            $where = ' WHERE ' . implode(' AND ', $conditions);
        }

        $countSql = "SELECT COUNT(*) AS total " . $baseSql . $where;
        if ($params) {
            $countStmt = $this->conn->prepare($countSql);
            $types = str_repeat('s', count($params));
            $countStmt->bind_param($types, ...$params);
            $countStmt->execute();
            $total = $countStmt->get_result()->fetch_assoc()['total'];
        } else {
            $totalRes = $this->conn->query($countSql);
            $total = $totalRes->fetch_assoc()['total'];
        }

        $orderSql = "SELECT o.*, u.name as customer " . $baseSql . $where . " ORDER BY o.created_at DESC LIMIT ? OFFSET ?";

        if ($params) {
            $stmt = $this->conn->prepare($orderSql);
            $types = str_repeat('s', count($params)) . 'ii';
            $paramsWithLimit = array_merge($params, [$perPage, $offset]);
            $stmt->bind_param($types, ...$paramsWithLimit);
            $stmt->execute();
            $orders = $stmt->get_result();
        } else {
            $stmt = $this->conn->prepare($orderSql);
            $stmt->bind_param('ii', $perPage, $offset);
            $stmt->execute();
            $orders = $stmt->get_result();
        }

        $totalPages = max(1, ceil($total / $perPage));

        include __DIR__ . '/../views/admin/orders.php';
    }

    public function orderDetail($orderId) {
        $orderId = intval($orderId);
        $stmt = $this->conn->prepare("SELECT o.*, u.name AS customer, u.email FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = ?");
        $stmt->bind_param('i', $orderId);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();

        if (!$order) {
            header('Location: /techshop/admin/orders');
            exit();
        }

        $itemsStmt = $this->conn->prepare("SELECT oi.*, p.name as product_name FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ?");
        $itemsStmt->bind_param('i', $orderId);
        $itemsStmt->execute();
        $items = $itemsStmt->get_result();

        include __DIR__ . '/../views/admin/order_detail.php';
    }

    public function userList() {
        $users = $this->conn->query("SELECT * FROM users ORDER BY id DESC");
        include __DIR__ . '/../views/admin/users.php';
    }

    public function changeUserRole($userId) {
        $userId = intval($userId);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /techshop/admin/users');
            exit();
        }

        $newRole = $_POST['role'] ?? 'customer';
        if (!in_array($newRole, ['customer', 'admin'])) {
            $newRole = 'customer';
        }

        $stmt = $this->conn->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->bind_param('si', $newRole, $userId);
        $stmt->execute();

        header('Location: /techshop/admin/users');
        exit();
    }

    public function deleteUser($userId) {
        $userId = intval($userId);

        if ($userId === ($_SESSION['user']['id'] ?? null)) {
            $_SESSION['admin_error'] = 'Không thể xoá chính bạn.';
            header('Location: /techshop/admin/users');
            exit();
        }

        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();

        header('Location: /techshop/admin/users');
        exit();
    }

    public function changeOrderStatus($orderId) {
        $orderId = intval($orderId);
        $newStatus = $_POST['status'] ?? 'pending';
        $allowed = ['pending','processing','shipping','completed','cancelled'];
        if (!in_array($newStatus, $allowed)) {
            $newStatus = 'pending';
        }
        $stmt = $this->conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param('si', $newStatus, $orderId);
        $stmt->execute();
        header('Location: /techshop/admin/orders');
    }
}
