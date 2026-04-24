<?php

class HomeController
{
    private ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    // GET /home
    public function index(): void
    {
        $perPage = 8;
        $page    = max(1, (int)($_GET['page'] ?? 1));
        $offset  = ($page - 1) * $perPage;
        $total   = $this->productModel->countAll();
        $pages   = (int) ceil($total / $perPage);
        $products = $this->productModel->getPaginated($perPage, $offset);

        require APP_PATH . '/views/home/index.php';
    }

    // GET /product/detail?id=
    public function detail(): void
    {
        $id      = (int)($_GET['id'] ?? 0);
        $product = $this->productModel->findById($id);
        if (!$product) {
            redirect('home');
            return;
        }
        require APP_PATH . '/views/home/detail.php';
    }
}
