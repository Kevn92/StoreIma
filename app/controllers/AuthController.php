<?php

class AuthController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // GET /login
    public function loginPage(): void
    {
        if (isset($_SESSION['user_id'])) {
            redirect('home');
        }
        $error = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_error']);
        require APP_PATH . '/views/auth/login.php';
    }

    // POST /login
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('login');
            return;
        }

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($username) || empty($password)) {
            $_SESSION['flash_error'] = 'Username dan password wajib diisi.';
            redirect('login');
            return;
        }

        $user = $this->userModel->findByUsername($username);
        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['flash_error'] = 'Username atau password salah.';
            redirect('login');
            return;
        }

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['username']  = $user['username'];
        $_SESSION['role']      = $user['role'];

        if ($user['role'] === 'admin') {
            redirect('admin/dashboard');
        } else {
            redirect('home');
        }
    }

    // GET /register
    public function registerPage(): void
    {
        if (isset($_SESSION['user_id'])) {
            redirect('home');
        }
        $error   = $_SESSION['flash_error'] ?? null;
        $success = $_SESSION['flash_success'] ?? null;
        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
        require APP_PATH . '/views/auth/register.php';
    }

    // POST /register
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('register');
            return;
        }

        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $confirm  = trim($_POST['confirm_password'] ?? '');

        // Validasi
        $errors = [];
        if (empty($username))                          $errors[] = 'Username wajib diisi.';
        if (strlen($username) < 3)                     $errors[] = 'Username minimal 3 karakter.';
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
        if (empty($password))                          $errors[] = 'Password wajib diisi.';
        if (strlen($password) < 6)                     $errors[] = 'Password minimal 6 karakter.';
        if ($password !== $confirm)                    $errors[] = 'Konfirmasi password tidak cocok.';

        if (!empty($errors)) {
            $_SESSION['flash_error'] = implode('<br>', $errors);
            redirect('register');
            return;
        }

        if ($this->userModel->findByUsername($username)) {
            $_SESSION['flash_error'] = 'Username sudah digunakan.';
            redirect('register');
            return;
        }

        if ($this->userModel->findByEmail($email)) {
            $_SESSION['flash_error'] = 'Email sudah digunakan.';
            redirect('register');
            return;
        }

        $this->userModel->create($username, $email, $password);
        $_SESSION['flash_success'] = 'Registrasi berhasil! Silakan login.';
        redirect('login');
    }

    // GET /logout
    public function logout(): void
    {
        session_destroy();
        redirect('login');
    }
}
