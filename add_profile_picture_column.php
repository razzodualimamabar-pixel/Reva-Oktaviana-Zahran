<?php
require_once 'config.php';

try {
    // Add profile_picture column to users table
    $stmt = $pdo->prepare("ALTER TABLE users ADD COLUMN profile_picture VARCHAR(255) NULL");
    $stmt->execute();
    
    echo "Kolom profile_picture berhasil ditambahkan ke tabel users.";
    
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Kolom profile_picture sudah ada.";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
?>