<?php
require_once 'config.php';

echo "<h2><i class="fas fa-counterclockwise-arrows-button"></i> Update Database E-Mading</h2>";

try {
    // Tambah tabel yang belum ada
    $tables_to_create = [
        "likes" => "CREATE TABLE IF NOT EXISTS likes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            article_id INT,
            user_id INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "comments" => "CREATE TABLE IF NOT EXISTS comments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            article_id INT,
            user_id INT,
            comment TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "notifications" => "CREATE TABLE IF NOT EXISTS notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            message TEXT NOT NULL,
            type VARCHAR(50) DEFAULT 'info',
            is_read BOOLEAN DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "settings" => "CREATE TABLE IF NOT EXISTS settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(100) UNIQUE NOT NULL,
            setting_value TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "uploads" => "CREATE TABLE IF NOT EXISTS uploads (
            id INT AUTO_INCREMENT PRIMARY KEY,
            filename VARCHAR(255) NOT NULL,
            original_name VARCHAR(255) NOT NULL,
            file_path VARCHAR(500) NOT NULL,
            file_size INT,
            mime_type VARCHAR(100),
            uploaded_by INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )"
    ];

    foreach ($tables_to_create as $table_name => $sql) {
        $pdo->exec($sql);
        echo "<p><i class="fas fa-check-mark-button"></i> Tabel '$table_name' berhasil dibuat/diperbarui</p>";
    }

    // Update kolom yang mungkin belum ada
    $columns_to_add = [
        "ALTER TABLE articles ADD status ENUM('draft', 'pending', 'published') DEFAULT 'published'",
        "ALTER TABLE articles ADD verified BOOLEAN DEFAULT 0",
        "ALTER TABLE articles ADD category VARCHAR(50) DEFAULT 'artikel'"
    ];

    foreach ($columns_to_add as $sql) {
        try {
            $pdo->exec($sql);
            echo "<p><i class="fas fa-check-mark-button"></i> Kolom berhasil ditambahkan</p>";
        } catch(PDOException $e) {
            echo "<p><i class="fas fa-information"></i> Kolom sudah ada</p>";
        }
    }

    echo "<div style='background: #10b981; color: white; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3><i class="fas fa-celebration"></i> Database Berhasil Diperbarui!</h3>";
    echo "<p>Semua tabel yang diperlukan sudah dibuat.</p>";
    echo "<p><a href='login.php' style='background: white; color: #10b981; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Login Sekarang</a></p>";
    echo "</div>";

} catch(PDOException $e) {
    echo "<div style='color: red; padding: 20px; background: #fef2f2; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3><i class="fas fa-cross-mark"></i> Error Update Database</h3>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "</div>";
}
?>

<style>
body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
h2 { color: #1e40af; }
p { margin: 10px 0; }
</style>