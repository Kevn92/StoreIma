<?php

class CartController
{
    private CartModel    $cartModel;
    private ProductModel $productModel;

    public function __construct()
    {
        requireLogin();
        $this->cartModel    = new CartModel();
        $this->productModel = new ProductModel();
    }

    // GET /cart
    public function index(): void
    {
        $userId = $_SESSION['user_id'];
        $cartId = $this->cartModel->getOrCreateCart($userId);
        $items  = $this->cartModel->getCartItems($cartId);
        $total  = $this->cartModel->getTotal($cartId);

        $success = $_SESSION['flash_success'] ?? null;
        $error   = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        require APP_PATH . '/views/cart/index.php';
    }

    // POST /cart/add
    public function add(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('cart');
            return;
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $qty       = max(1, (int)($_POST['qty'] ?? 1));
        $userId    = $_SESSION['user_id'];

        $product = $this->productModel->findById($productId);
        if (!$product) {
            $_SESSION['flash_error'] = 'Produk tidak ditemukan.';
            redirect('cart');
            return;
        }

        if ($product['stok'] < $qty) {
            $_SESSION['flash_error'] = 'Stok tidak mencukupi.';
            redirect('product/detail?id=' . $productId);
            return;
        }

        $cartId = $this->cartModel->getOrCreateCart($userId);
        $this->cartModel->addItem($cartId, $productId, $qty);

        $_SESSION['flash_success'] = 'Produk berhasil ditambahkan ke keranjang!';
        redirect('cart');
    }

    // POST /cart/update
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('cart');
            return;
        }

        $itemId = (int)($_POST['item_id'] ?? 0);
        $qty    = max(1, (int)($_POST['qty'] ?? 1));

        $this->cartModel->updateItem($itemId, $qty);
        $_SESSION['flash_success'] = 'Keranjang berhasil diperbarui.';
        redirect('cart');
    }

    // POST /cart/remove
    public function remove(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('cart');
            return;
        }

        $itemId = (int)($_POST['item_id'] ?? 0);
        $this->cartModel->removeItem($itemId);
        $_SESSION['flash_success'] = 'Item berhasil dihapus dari keranjang.';
        redirect('cart');
    }
}
