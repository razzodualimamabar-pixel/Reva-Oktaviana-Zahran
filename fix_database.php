<?php
require_once 'config.php';

echo "<h2>Fix Database untuk Role Pending</h2>";

try {
    // Update enum role untuk menambahkan 'pending'
    $pdo->exec("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'guru', 'siswa', 'pending') DEFAULT 'pending'");
    echo "<p style='color: green;'>✓ Role 'pending' berhasil ditambahkan</p>";
    
    // Tambah kolom email jika belum ada
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS email VARCHAR(255) UNIQUE");
    echo "<p style='color: green;'>✓ Kolom email berhasil ditambahkan</p>";
    
    echo "<h3>Database berhasil diperbaiki!</h3>";
    echo "<p><a href='register.php'>Test Pendaftaran</a> | <a href='admin_users.php'>Kelola User</a></p>";
    
} catch(PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    echo "<p>Pastikan XAMPP MySQL sudah berjalan</p>";
}
?>