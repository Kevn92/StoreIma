<?php
/**
 * Script untuk generate hash password yang benar
 * Jalankan sekali: http://localhost/ImaStore/public/tools/gen_password.php
 * Lalu salin hasilnya ke file SQL atau jalankan UPDATE langsung
 */
echo '<pre>';
echo 'admin123 => ' . password_hash('admin123', PASSWORD_BCRYPT) . PHP_EOL;
echo 'user123  => ' . password_hash('user123',  PASSWORD_BCRYPT) . PHP_EOL;
echo '</pre>';
echo '<p>Salin hash di atas ke database atau jalankan script update_db.php</p>';
