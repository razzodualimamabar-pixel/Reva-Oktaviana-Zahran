<?php
require_once 'config.php';

echo "<h2>Perbaikan Database untuk Upload Gambar</h2>";

try {
    // Update kolom image di tabel articles agar bisa NULL
    $pdo->exec("ALTER TABLE articles MODIFY COLUMN image varchar(255) DEFAULT NULL");
    echo "<p>✅ Kolom image di tabel articles berhasil diupdate</p>";
    
    // Update data yang kosong menjadi NULL
    $stmt = $pdo->prepare("UPDATE articles SET image = NULL WHERE image = '' OR image = 'placeholder.jpg'");
    $stmt->execute();
    echo "<p>✅ Data image kosong berhasil diupdate ke NULL</p>";
    
    // Cek struktur tabel
    $stmt = $pdo->query("DESCRIBE articles");
    $columns = $stmt->fetchAll();
    
    echo "<h3>Struktur Tabel Articles:</h3>";
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Default</th></tr>";
    foreach($columns as $col) {
        echo "<tr>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch(Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>