<?php
session_start();
require_once 'config.php';

// Set session untuk test
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['username'] = 'test_user';
    $_SESSION['role'] = 'siswa';
}

if ($_POST) {
    $image_path = '';
    
    // Handle file upload
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $upload_dir = 'uploads/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = 'test_' . uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $upload_path)) {
                $image_path = $upload_path;
                echo "<div style='color: green; padding: 10px; border: 1px solid green; margin: 10px 0;'>";
                echo "✅ Upload berhasil: " . $upload_path . "<br>";
                echo "<img src='" . $upload_path . "' style='max-width: 200px;'>";
                echo "</div>";
                
                // Simpan ke database
                $stmt = $pdo->prepare("INSERT INTO articles (title, content, author, category, image, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
                $stmt->execute(['Test Upload ' . date('H:i:s'), 'Artikel test upload gambar', $_SESSION['username'], 'test', $image_path, 'published']);
                
                echo "<p style='color: blue;'>✅ Artikel tersimpan ke database dengan gambar: " . $image_path . "</p>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Upload Sederhana</title>
</head>
<body>
    <h2>Test Upload Gambar</h2>
    
    <form method="POST" enctype="multipart/form-data" style="border: 1px solid #ccc; padding: 20px;">
        <div>
            <label>Upload Gambar:</label><br>
            <input type="file" name="image_file" accept="image/*" required>
        </div>
        <br>
        <button type="submit">Upload & Simpan Artikel</button>
    </form>
    
    <h3>Artikel Terbaru:</h3>
    <?php
    try {
        $stmt = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC LIMIT 3");
        while($article = $stmt->fetch()) {
            echo "<div style='border: 1px solid #ddd; padding: 10px; margin: 10px 0;'>";
            echo "<strong>" . htmlspecialchars($article['title']) . "</strong><br>";
            echo "Gambar: " . ($article['image'] ? $article['image'] : 'KOSONG') . "<br>";
            if ($article['image'] && file_exists($article['image'])) {
                echo "<img src='" . $article['image'] . "' style='max-width: 150px;'><br>";
            }
            echo "</div>";
        }
    } catch(Exception $e) {
        echo "Error: " . $e->getMessage();
    }
    ?>
    
    <p><a href="public_home.php">← Lihat di Public Home</a></p>
</body>
</html>