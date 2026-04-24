<?php $pageTitle = 'Daftar Akun'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - ImaStore</title>
    <meta name="description" content="Buat akun ImaStore baru dan mulai belanja">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body class="auth-body">

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-brand">
            <span class="brand-icon large">👗</span>
            <h1>Ima<strong>Store</strong></h1>
            <p>Buat akun baru</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/register/process" method="POST" class="auth-form" id="registerForm">
            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <input type="text" id="username" name="username" class="form-control"
                       placeholder="Minimal 3 karakter" required minlength="3"
                       value="<?= e($_POST['username'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control"
                       placeholder="email@contoh.com" required
                       value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <div class="input-password-wrap">
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Minimal 6 karakter" required minlength="6">
                    <button type="button" class="toggle-password" onclick="togglePassword('password')">👁</button>
                </div>
            </div>
            <div class="form-group">
                <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                <div class="input-password-wrap">
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control"
                           placeholder="Ulangi password" required>
                    <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">👁</button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Daftar Sekarang</button>
        </form>

        <p class="auth-footer">
            Sudah punya akun? <a href="<?= BASE_URL ?>/login">Masuk</a>
        </p>
    </div>
</div>

<script>
function togglePassword(id) {
    const inp = document.getElementById(id);
    inp.type = inp.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>
