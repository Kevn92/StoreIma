<?php

/**
 * Front Controller / Router
 * Semua request masuk melalui file ini
 */

// -------------------------------------------------------
// Bootstrap
// -------------------------------------------------------
define('APP_PATH', dirname(__DIR__) . '/app');

session_start();

require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/database.php';

// -------------------------------------------------------
// Autoload Models & Controllers
// -------------------------------------------------------
$autoloadDirs = [
    dirname(__DIR__) . '/app/models/',
    dirname(__DIR__) . '/app/controllers/',
];

foreach ($autoloadDirs as $dir) {
    foreach (glob($dir . '*.php') as $file) {
        require_once $file;
    }
}

// -------------------------------------------------------
// Helper Functions
// -------------------------------------------------------
function redirect(string $path): void
{
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}

function requireLogin(): void
{
    if (!isset($_SESSION['user_id'])) {
        redirect('login');
    }
}

function requireAdmin(): void
{
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        redirect('home');
    }
}

function formatRupiah(float $number): string
{
    return 'Rp ' . number_format($number, 0, ',', '.');
}

function e(string $string): string
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function productImage(?string $gambar): string
{
    if ($gambar && file_exists(UPLOAD_DIR . $gambar)) {
        return UPLOAD_URL . $gambar;
    }
    return BASE_URL . '/img/no-image.png';
}

function getCartCount(): int
{
    if (!isset($_SESSION['user_id'])) return 0;
    $cartModel = new CartModel();
    $cart      = $cartModel->getCartByUserId((int)$_SESSION['user_id']);
    if (!$cart) return 0;
    return $cartModel->countItems((int)$cart['id']);
}

// -------------------------------------------------------
// Routing
// -------------------------------------------------------
$uri = $_SERVER['REQUEST_URI'];

// Hapus base path /ImaStore/public
$basePath = '/ImaStore/public';
if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

// Hapus query string
$uri = strtok($uri, '?');
$uri = rtrim($uri, '/');
$uri = ltrim($uri, '/');

if ($uri === '') $uri = 'home';

// -------------------------------------------------------
// Route Table
// -------------------------------------------------------
$routes = [
    // Auth
    'login'                        => ['AuthController', 'loginPage'],
    'login/process'                => ['AuthController', 'login'],
    'register'                     => ['AuthController', 'registerPage'],
    'register/process'             => ['AuthController', 'register'],
    'logout'                       => ['AuthController', 'logout'],

    // Home / User
    'home'                         => ['HomeController', 'index'],
    'product/detail'               => ['HomeController', 'detail'],

    // Cart
    'cart'                         => ['CartController', 'index'],
    'cart/add'                     => ['CartController', 'add'],
    'cart/update'                  => ['CartController', 'update'],
    'cart/remove'                  => ['CartController', 'remove'],

    // Orders
    'checkout'                     => ['OrderController', 'checkoutPage'],
    'checkout/process'             => ['OrderController', 'process'],
    'orders'                       => ['OrderController', 'myOrders'],
    'orders/detail'                => ['OrderController', 'orderDetail'],

    // Admin
    'admin/dashboard'              => ['AdminController', 'dashboard'],
    'admin/products'               => ['AdminController', 'products'],
    'admin/products/create'        => ['AdminController', 'createProduct'],
    'admin/products/store'         => ['AdminController', 'storeProduct'],
    'admin/products/edit'          => ['AdminController', 'editProduct'],
    'admin/products/update'        => ['AdminController', 'updateProduct'],
    'admin/products/delete'        => ['AdminController', 'deleteProduct'],
    'admin/orders'                 => ['AdminController', 'orders'],
    'admin/orders/detail'          => ['AdminController', 'orderDetail'],
    'admin/orders/update-status'   => ['AdminController', 'updateOrderStatus'],
];

if (isset($routes[$uri])) {
    [$controllerName, $method] = $routes[$uri];
    $controller = new $controllerName();
    $controller->$method();
} else {
    http_response_code(404);
    require APP_PATH . '/views/errors/404.php';
}
