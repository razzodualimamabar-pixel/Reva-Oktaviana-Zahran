<?php
require_once 'config.php';

try {
    // Hapus semua gambar yang bukan upload file (bukan dimulai dengan 'uploads/')
    $stmt = $pdo->prepare("UPDATE articles SET image = '' WHERE image NOT LIKE 'uploads/%'");
    $result = $stmt->execute();
    $affected = $stmt->rowCount();
    
    echo "✅ Berhasil menghapus " . $affected . " gambar URL external<br>";
    echo "Sekarang hanya gambar upload yang akan ditampilkan.<br>";
    echo "<br><a href='public_home.php'>🏠 Lihat Hasil</a><br>";
    echo "<a href='simple_test.php'>🧪 Test Upload Baru</a>";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>