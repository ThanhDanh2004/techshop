<?php
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Product.php';

class CategoryController {
    private $category;
    private $product;

    public function __construct($db) {
        $this->category = new Category($db);
        $this->product = new Product($db);
    }

    public function index() {
        $categories = $this->category->getAll();
        include __DIR__ . '/../views/category/list.php';
    }

    public function view($id) {
        $category = $this->category->findById($id);
        if (!$category) {
            header('HTTP/1.0 404 Not Found');
            echo 'Category not found';
            exit;
        }
        $products = $this->product->getByCategory($id);
        include __DIR__ . '/../views/category/view.php';
    }
}
?>