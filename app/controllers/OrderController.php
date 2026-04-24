<?php

class OrderController
{
    private OrderModel   $orderModel;
    private CartModel    $cartModel;
    private ProductModel $productModel;

    public function __construct()
    {
        requireLogin();
        $this->orderModel   = new OrderModel();
        $this->cartModel    = new CartModel();
        $this->productModel = new ProductModel();
    }

    // GET /checkout
    public function checkoutPage(): void
    {
        $userId = $_SESSION['user_id'];
        $cartId = $this->cartModel->getOrCreateCart($userId);
        $items  = $this->cartModel->getCartItems($cartId);
        $total  = $this->cartModel->getTotal($cartId);

        if (empty($items)) {
            $_SESSION['flash_error'] = 'Keranjang belanja kosong.';
            redirect('cart');
            return;
        }

        $error = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_error']);

        require APP_PATH . '/views/order/checkout.php';
    }

    // POST /checkout/process
    public function process(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('checkout');
            return;
        }

        $userId  = $_SESSION['user_id'];
        $alamat  = trim($_POST['alamat'] ?? '');
        $metode  = $_POST['metode_pembayaran'] ?? '';
        $allowed = ['transfer_bank', 'cod'];

        if (empty($alamat)) {
            $_SESSION['flash_error'] = 'Alamat pengiriman wajib diisi.';
            redirect('checkout');
            return;
        }

        if (!in_array($metode, $allowed)) {
            $_SESSION['flash_error'] = 'Metode pembayaran tidak valid.';
            redirect('checkout');
            return;
        }

        $cartId = $this->cartModel->getOrCreateCart($userId);
        $items  = $this->cartModel->getCartItems($cartId);

        if (empty($items)) {
            $_SESSION['flash_error'] = 'Keranjang belanja kosong.';
            redirect('cart');
            return;
        }

        $total = $this->cartModel->getTotal($cartId);

        // Cek stok sebelum order
        foreach ($items as $item) {
            if ($item['stok'] < $item['qty']) {
                $_SESSION['flash_error'] = "Stok produk '{$item['nama']}' tidak mencukupi.";
                redirect('cart');
                return;
            }
        }

        // Buat order
        $orderId = $this->orderModel->createOrder($userId, $alamat, $metode, $total);

        // Simpan order items & kurangi stok
        foreach ($items as $item) {
            $subtotal = $item['harga'] * $item['qty'];
            $this->orderModel->addOrderItem($orderId, $item['product_id'], $item['qty'], $subtotal);
            $this->productModel->decreaseStock($item['product_id'], $item['qty']);
        }

        // Kosongkan cart
        $this->cartModel->clearCart($cartId);

        $_SESSION['flash_success'] = 'Pesanan berhasil dibuat!';
        redirect('orders');
    }

    // GET /orders
    public function myOrders(): void
    {
        $userId = $_SESSION['user_id'];
        $orders = $this->orderModel->getOrdersByUser($userId);

        $success = $_SESSION['flash_success'] ?? null;
        $error   = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        require APP_PATH . '/views/order/my_orders.php';
    }

    // GET /orders/detail?id=
    public function orderDetail(): void
    {
        $id    = (int)($_GET['id'] ?? 0);
        $order = $this->orderModel->getOrderById($id);

        if (!$order || $order['user_id'] != $_SESSION['user_id']) {
            redirect('orders');
            return;
        }

        $items = $this->orderModel->getOrderItems($id);
        require APP_PATH . '/views/order/order_detail.php';
    }
}
