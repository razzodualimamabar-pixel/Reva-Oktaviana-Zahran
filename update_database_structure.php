<?php
require_once 'config.php';

echo "<h2>Update Database Structure</h2>";

try {
    // Tambah kolom email jika belum ada
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS email VARCHAR(255) UNIQUE");
    echo "<p>✓ Kolom email ditambahkan</p>";
    
    // Tambah kolom full_name jika belum ada
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS full_name VARCHAR(255)");
    echo "<p>✓ Kolom full_name ditambahkan</p>";
    
    // Update enum role untuk menambahkan 'pending'
    $pdo->exec("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'guru', 'siswa', 'pending') DEFAULT 'pending'");
    echo "<p>✓ Role 'pending' ditambahkan ke enum</p>";
    
    echo "<h3>Database berhasil diperbarui!</h3>";
    echo "<p><a href='register.php'>Test Pendaftaran Baru</a> | <a href='admin_users.php'>Kelola User</a></p>";
    
} catch(PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>