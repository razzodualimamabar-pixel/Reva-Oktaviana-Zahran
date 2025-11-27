<?php
require_once 'config.php';

try {
    // Tambah kolom full_name dan email jika belum ada
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS full_name VARCHAR(255) DEFAULT NULL");
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS email VARCHAR(255) DEFAULT NULL");
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
    
    echo "<i class="fas fa-check-mark-button"></i> Tabel users berhasil diperbarui!<br>";
    echo "Kolom yang ditambahkan:<br>";
    echo "- full_name (VARCHAR 255)<br>";
    echo "- email (VARCHAR 255)<br>";
    echo "- created_at (TIMESTAMP)<br><br>";
    
    echo "<a href='register.php'><i class="fas fa-memo"></i> Coba Daftar Akun</a> | ";
    echo "<a href='auth_login.php'><i class="fas fa-locked-with-key"></i> Login</a> | ";
    echo "<a href='public_home.php'><i class="fas fa-book-open"></i> Mode Publik</a>";
    
} catch(PDOException $e) {
    echo "<i class="fas fa-cross-mark"></i> Error: " . $e->getMessage();
}
?>