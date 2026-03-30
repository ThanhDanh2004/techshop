<?php

class Product {
    private $conn;

    public function __construct($db){
        $this->conn = $db;
    }

    // Lấy tất cả sản phẩm, sắp xếp cái mới nhất lên đầu
    public function getAll(){
        $sql = "SELECT * FROM products ORDER BY id DESC";
        $result = $this->conn->query($sql);
        return $result;
    }

    public function getFiltered($search = '', $minPrice = null, $maxPrice = null, $brand = '', $sort = '', $limit = null, $offset = 0) {
        $params = [];
        $clauses = [];

        if (!empty($search)) {
            $clauses[] = 'name LIKE ?';
            $params[] = '%' . $search . '%';
        }

        if ($minPrice !== null && is_numeric($minPrice)) {
            $clauses[] = 'price >= ?';
            $params[] = $minPrice;
        }

        if ($maxPrice !== null && is_numeric($maxPrice)) {
            $clauses[] = 'price <= ?';
            $params[] = $maxPrice;
        }

        if (!empty($brand)) {
            $clauses[] = 'brand = ?';
            $params[] = $brand;
        }

        $sql = 'SELECT * FROM products';
        if (!empty($clauses)) {
            $sql .= ' WHERE ' . implode(' AND ', $clauses);
        }

        switch ($sort) {
            case 'price_asc':
                $sql .= ' ORDER BY price ASC';
                break;
            case 'price_desc':
                $sql .= ' ORDER BY price DESC';
                break;
            case 'latest':
                $sql .= ' ORDER BY id DESC';
                break;
            default:
                $sql .= ' ORDER BY id DESC';
        }

        if ($limit !== null) {
            $sql .= ' LIMIT ? OFFSET ?';
        }

        $stmt = $this->conn->prepare($sql);

        if ($params || $limit !== null) {
            $types = '';
            foreach ($params as $p) {
                $types .= is_int($p) || is_float($p) ? 'd' : 's';
            }

            if ($limit !== null) {
                $types .= 'ii';
                $params[] = intval($limit);
                $params[] = intval($offset);
            }

            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        return $stmt->get_result();
    }

    public function getFilteredCount($search = '', $minPrice = null, $maxPrice = null, $brand = '') {
        $params = [];
        $clauses = [];

        if (!empty($search)) {
            $clauses[] = 'name LIKE ?';
            $params[] = '%' . $search . '%';
        }

        if ($minPrice !== null && is_numeric($minPrice)) {
            $clauses[] = 'price >= ?';
            $params[] = $minPrice;
        }

        if ($maxPrice !== null && is_numeric($maxPrice)) {
            $clauses[] = 'price <= ?';
            $params[] = $maxPrice;
        }

        if (!empty($brand)) {
            $clauses[] = 'brand = ?';
            $params[] = $brand;
        }

        $sql = 'SELECT COUNT(*) as total FROM products';
        if (!empty($clauses)) {
            $sql .= ' WHERE ' . implode(' AND ', $clauses);
        }

        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $types = '';
            foreach ($params as $p) {
                $types .= is_int($p) || is_float($p) ? 'd' : 's';
            }
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        return intval($res['total'] ?? 0);
    }

    // Lấy sản phẩm theo danh mục
    public function getByCategory($categoryId){
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE category_id = ? ORDER BY id DESC");
        if ($stmt === false) {
            error_log('Product::getByCategory prepare failed: ' . $this->conn->error);
            return false;
        }
        $stmt->bind_param('i', $categoryId);
        $stmt->execute();
        return $stmt->get_result();
    }

    // Tìm một sản phẩm cụ thể theo ID
    public function find($id){
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = ?");
        if ($stmt === false) {
            error_log('Product::find prepare failed: ' . $this->conn->error);
            return false;
        }
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // (Tùy chọn) Thêm hàm tìm kiếm sản phẩm nếu bạn muốn làm ô Search
    public function search($keyword){
        $keyword = "%$keyword%";
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE name LIKE ?");
        $stmt->bind_param('s', $keyword);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function create($name, $description, $price, $stock, $category_id, $brand, $image, $specs = null) {
        $stmt = $this->conn->prepare("INSERT INTO products (name, description, price, stock, category_id, brand, image, specs) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt === false) {
            error_log('Product::create prepare failed: ' . $this->conn->error);
            return false;
        }
        $stmt->bind_param('ssdiisss', $name, $description, $price, $stock, $category_id, $brand, $image, $specs);
        return $stmt->execute();
    }

    public function update($id, $name, $description, $price, $stock, $category_id, $brand, $image = null, $specs = null) {
        $stmt = $this->conn->prepare(
            "UPDATE products SET name = ?, description = ?, price = ?, stock = ?, category_id = ?, brand = ?, specs = COALESCE(?, specs), image = COALESCE(?, image) WHERE id = ?"
        );

        if ($stmt === false) {
            error_log('Product::update prepare failed: ' . $this->conn->error);
            return false;
        }

        $stmt->bind_param('ssdiisssi', $name, $description, $price, $stock, $category_id, $brand, $specs, $image, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function getTopSelling($limit = 5) {
        $sql = "SELECT p.*, SUM(oi.quantity) AS sold_qty FROM order_items oi JOIN products p ON p.id = oi.product_id GROUP BY p.id ORDER BY sold_qty DESC LIMIT ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $limit);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getLowStock($threshold = 10) {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE stock <= ? ORDER BY stock ASC");
        $stmt->bind_param('i', $threshold);
        $stmt->execute();
        return $stmt->get_result();
    }
}

?>