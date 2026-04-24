<?php

class AdminController
{
    private ProductModel $productModel;
    private OrderModel   $orderModel;
    private UserModel    $userModel;

    public function __construct()
    {
        requireLogin();
        requireAdmin();
        $this->productModel = new ProductModel();
        $this->orderModel   = new OrderModel();
        $this->userModel    = new UserModel();
    }

    // GET /admin/dashboard
    public function dashboard(): void
    {
        $totalProducts = $this->productModel->countAll();
        $totalOrders   = $this->orderModel->countAll();
        $totalUsers    = count($this->userModel->getAll());
        $totalRevenue  = $this->orderModel->totalRevenue();
        $recentOrders  = array_slice($this->orderModel->getAllOrders(), 0, 5);

        require APP_PATH . '/views/admin/dashboard.php';
    }

    // ===================== PRODUCTS =====================

    // GET /admin/products
    public function products(): void
    {
        $products = $this->productModel->getAll();
        $success  = $_SESSION['flash_success'] ?? null;
        $error    = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);
        require APP_PATH . '/views/admin/products/index.php';
    }

    // GET /admin/products/create
    public function createProduct(): void
    {
        $error = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_error']);
        require APP_PATH . '/views/admin/products/create.php';
    }

    // POST /admin/products/store
    public function storeProduct(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin/products');
            return;
        }

        $nama      = trim($_POST['nama'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $harga     = (float)($_POST['harga'] ?? 0);
        $stok      = (int)($_POST['stok'] ?? 0);

        if (empty($nama) || $harga <= 0 || $stok < 0) {
            $_SESSION['flash_error'] = 'Nama, harga (> 0), dan stok wajib diisi dengan benar.';
            redirect('admin/products/create');
            return;
        }

        $gambar = $this->handleUpload();

        $this->productModel->create($nama, $deskripsi, $harga, $stok, $gambar);
        $_SESSION['flash_success'] = 'Produk berhasil ditambahkan.';
        redirect('admin/products');
    }

    // GET /admin/products/edit?id=
    public function editProduct(): void
    {
        $id      = (int)($_GET['id'] ?? 0);
        $product = $this->productModel->findById($id);
        if (!$product) {
            redirect('admin/products');
            return;
        }
        $error = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_error']);
        require APP_PATH . '/views/admin/products/edit.php';
    }

    // POST /admin/products/update
    public function updateProduct(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin/products');
            return;
        }

        $id        = (int)($_POST['id'] ?? 0);
        $nama      = trim($_POST['nama'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $harga     = (float)($_POST['harga'] ?? 0);
        $stok      = (int)($_POST['stok'] ?? 0);

        if (!$id || empty($nama) || $harga <= 0 || $stok < 0) {
            $_SESSION['flash_error'] = 'Data tidak valid.';
            redirect('admin/products/edit?id=' . $id);
            return;
        }

        $product     = $this->productModel->findById($id);
        $gambarLama  = $product['gambar'] ?? null;
        $gambarBaru  = $this->handleUpload();

        // Hapus gambar lama jika ada gambar baru
        if ($gambarBaru && $gambarLama && file_exists(UPLOAD_DIR . $gambarLama)) {
            unlink(UPLOAD_DIR . $gambarLama);
        }

        $this->productModel->update($id, $nama, $deskripsi, $harga, $stok, $gambarBaru ?: null);
        $_SESSION['flash_success'] = 'Produk berhasil diperbarui.';
        redirect('admin/products');
    }

    // POST /admin/products/delete
    public function deleteProduct(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin/products');
            return;
        }

        $id      = (int)($_POST['id'] ?? 0);
        $product = $this->productModel->findById($id);

        if ($product && $product['gambar'] && file_exists(UPLOAD_DIR . $product['gambar'])) {
            unlink(UPLOAD_DIR . $product['gambar']);
        }

        $this->productModel->delete($id);
        $_SESSION['flash_success'] = 'Produk berhasil dihapus.';
        redirect('admin/products');
    }

    // ===================== ORDERS =====================

    // GET /admin/orders
    public function orders(): void
    {
        $orders = $this->orderModel->getAllOrders();
        $success = $_SESSION['flash_success'] ?? null;
        unset($_SESSION['flash_success']);
        require APP_PATH . '/views/admin/orders/index.php';
    }

    // GET /admin/orders/detail?id=
    public function orderDetail(): void
    {
        $id    = (int)($_GET['id'] ?? 0);
        $order = $this->orderModel->getOrderById($id);
        if (!$order) {
            redirect('admin/orders');
            return;
        }
        $items = $this->orderModel->getOrderItems($id);
        require APP_PATH . '/views/admin/orders/detail.php';
    }

    // POST /admin/orders/update-status
    public function updateOrderStatus(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin/orders');
            return;
        }
        $id     = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $allowed = ['pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan'];
        if ($id && in_array($status, $allowed)) {
            $this->orderModel->updateStatus($id, $status);
            $_SESSION['flash_success'] = 'Status pesanan berhasil diperbarui.';
        }
        redirect('admin/orders');
    }

    // ===================== HELPER =====================

    private function handleUpload(): ?string
    {
        if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $file      = $_FILES['gambar'];
        $allowed   = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $maxSize   = 2 * 1024 * 1024; // 2MB

        if (!in_array($file['type'], $allowed)) {
            $_SESSION['flash_error'] = 'Format gambar tidak didukung. Gunakan JPG, PNG, WEBP, atau GIF.';
            return null;
        }

        if ($file['size'] > $maxSize) {
            $_SESSION['flash_error'] = 'Ukuran gambar maksimal 2MB.';
            return null;
        }

        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('img_', true) . '.' . $ext;
        $dest     = UPLOAD_DIR . $filename;

        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0755, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            $_SESSION['flash_error'] = 'Gagal mengupload gambar.';
            return null;
        }

        return $filename;
    }
}
