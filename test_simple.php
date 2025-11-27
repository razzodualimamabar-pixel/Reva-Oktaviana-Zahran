<?php
require_once 'config.php';

echo "<h2>🧪 Test Sederhana</h2>";

// Test 1: Cek database
echo "<h3>1. Test Database</h3>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM articles");
    $result = $stmt->fetch();
    echo "✅ Database OK - Total artikel: " . $result['total'] . "<br>";
} catch (Exception $e) {
    echo "❌ Database Error: " . $e->getMessage() . "<br>";
}

// Test 2: Cek folder uploads
echo "<h3>2. Test Folder Uploads</h3>";
if (is_dir('uploads')) {
    echo "✅ Folder uploads ada<br>";
    if (is_writable('uploads')) {
        echo "✅ Folder uploads bisa ditulis<br>";
    } else {
        echo "❌ Folder uploads tidak bisa ditulis<br>";
    }
} else {
    echo "❌ Folder uploads tidak ada<br>";
}

// Test 3: Buat file test
echo "<h3>3. Test Upload</h3>";
$test_content = "test image content";
$test_file = 'uploads/test_' . time() . '.txt';
if (file_put_contents($test_file, $test_content)) {
    echo "✅ Bisa membuat file: " . basename($test_file) . "<br>";
    if (file_exists($test_file)) {
        echo "✅ File ada setelah dibuat<br>";
        unlink($test_file); // hapus file test
        echo "✅ File test dihapus<br>";
    }
} else {
    echo "❌ Tidak bisa membuat file<br>";
}

// Test 4: Cek artikel dengan gambar
echo "<h3>4. Test Artikel dengan Gambar</h3>";
$stmt = $pdo->query("SELECT id, title, image FROM articles WHERE image IS NOT NULL AND image != '' LIMIT 3");
$articles = $stmt->fetchAll();

if ($articles) {
    foreach ($articles as $article) {
        echo "<p><strong>ID {$article['id']}:</strong> " . htmlspecialchars($article['title']) . "</p>";
        echo "<p>Path: " . htmlspecialchars($article['image']) . "</p>";
        echo "<p>Exists: " . (file_exists($article['image']) ? "✅ YES" : "❌ NO") . "</p>";
        echo "<hr>";
    }
} else {
    echo "<p>Tidak ada artikel dengan gambar</p>";
}

echo "<h3>📋 Langkah Selanjutnya:</h3>";
echo "<ol>";
echo "<li><a href='check_database.php'>Cek Database</a> - Pastikan kolom image ada</li>";
echo "<li><a href='siswa_create.php'>Upload Artikel Baru</a> - Test upload gambar</li>";
echo "<li><a href='check_images.php'>Cek Status Gambar</a> - Lihat hasil upload</li>";
echo "<li><a href='public_home.php'>Lihat Halaman Beranda</a> - Cek apakah gambar muncul</li>";
echo "</ol>";
?>