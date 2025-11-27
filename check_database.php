<?php
require_once 'config.php';

echo "<h2>🔍 Cek Struktur Database</h2>";

// Cek struktur tabel articles
try {
    $stmt = $pdo->query("DESCRIBE articles");
    $columns = $stmt->fetchAll();
    
    echo "<h3>Kolom di Tabel Articles:</h3>";
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    
    $has_image = false;
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>" . $column['Field'] . "</td>";
        echo "<td>" . $column['Type'] . "</td>";
        echo "<td>" . $column['Null'] . "</td>";
        echo "<td>" . $column['Key'] . "</td>";
        echo "<td>" . $column['Default'] . "</td>";
        echo "</tr>";
        
        if ($column['Field'] == 'image') {
            $has_image = true;
        }
    }
    echo "</table>";
    
    if (!$has_image) {
        echo "<p style='color: red;'>❌ Kolom 'image' tidak ada! Perlu ditambahkan.</p>";
        
        // Tambahkan kolom image jika tidak ada
        $pdo->exec("ALTER TABLE articles ADD COLUMN image VARCHAR(255) DEFAULT NULL");
        echo "<p style='color: green;'>✅ Kolom 'image' berhasil ditambahkan!</p>";
    } else {
        echo "<p style='color: green;'>✅ Kolom 'image' sudah ada.</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='check_images.php'>Cek Status Gambar</a></p>";
?>