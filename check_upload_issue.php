<?php
require_once 'config.php';

echo "<h2>Cek Masalah Upload</h2>";

// Cek artikel terbaru
$stmt = $pdo->query("SELECT id, title, image, author, created_at FROM articles ORDER BY created_at DESC LIMIT 5");
$articles = $stmt->fetchAll();

echo "<h3>5 Artikel Terbaru:</h3>";
echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>ID</th><th>Judul</th><th>Author</th><th>Path Gambar</th><th>Status File</th></tr>";

foreach ($articles as $article) {
    $image_path = $article['image'];
    $status = 'Kosong';
    
    if (!empty($image_path)) {
        if (strpos($image_path, 'http') === 0) {
            $status = 'URL External';
        } else {
            $status = file_exists($image_path) ? 'File Ada' : 'File Tidak Ada';
        }
    }
    
    echo "<tr>";
    echo "<td>" . $article['id'] . "</td>";
    echo "<td>" . htmlspecialchars($article['title']) . "</td>";
    echo "<td>" . htmlspecialchars($article['author']) . "</td>";
    echo "<td>" . htmlspecialchars($image_path) . "</td>";
    echo "<td>" . $status . "</td>";
    echo "</tr>";
}
echo "</table>";

// Test form upload sederhana
if ($_POST && isset($_FILES['test_file'])) {
    echo "<h3>Hasil Test Upload:</h3>";
    
    $upload_dir = 'uploads/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $file = $_FILES['test_file'];
    echo "File name: " . $file['name'] . "<br>";
    echo "File size: " . $file['size'] . "<br>";
    echo "File error: " . $file['error'] . "<br>";
    
    if ($file['error'] == 0) {
        $new_name = 'test_' . time() . '.jpg';
        $upload_path = $upload_dir . $new_name;
        
        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
            echo "✓ Upload berhasil ke: " . $upload_path . "<br>";
            echo "✓ File size: " . filesize($upload_path) . " bytes<br>";
            echo "<img src='" . $upload_path . "' style='max-width: 200px;'><br>";
            
            // Test insert ke database
            $stmt = $pdo->prepare("INSERT INTO articles (title, content, author, category, image, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute(['Test Upload', 'Test content', 'test', 'informasi', $upload_path, 'published']);
            echo "✓ Data tersimpan ke database<br>";
        } else {
            echo "✗ Upload gagal<br>";
        }
    }
}
?>

<h3>Test Upload:</h3>
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="test_file" accept="image/*" required>
    <button type="submit">Test Upload</button>
</form>

<br><a href="public_home.php">Lihat Hasil</a>