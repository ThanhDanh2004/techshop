<?php

require_once __DIR__ . '/../models/Product.php';

class ProductController{

    private $product;

    public function __construct($db){
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->product = new Product($db);

    }

    public function index(){

        $search = trim($_GET['search'] ?? '');
        $minPrice = $_GET['min_price'] ?? null;
        $maxPrice = $_GET['max_price'] ?? null;
        $brand = trim($_GET['brand'] ?? '');
        $sort = trim($_GET['sort'] ?? '');

        $products = $this->product->getFiltered($search, $minPrice, $maxPrice, $brand, $sort);

        include __DIR__ . '/../views/product_list.php';

    }

    public function view($id){
        $productId = intval($id);
        $product = $this->product->find($productId);
        if (!$product) {
            header('Location: /techshop/?error=product_not_found');
            exit();
        }
        include __DIR__ . '/../views/product/view.php';
    }

}

?>