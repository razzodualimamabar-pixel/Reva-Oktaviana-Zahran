<?php
if ($_POST) {
    echo "<h2>Test Upload Result:</h2>";
    
    if (isset($_FILES['test_image']) && $_FILES['test_image']['error'] == 0) {
        $upload_dir = 'uploads/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
            echo "Folder uploads dibuat<br>";
        }
        
        $file_extension = strtolower(pathinfo($_FILES['test_image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = 'test_' . uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['test_image']['tmp_name'], $upload_path)) {
                echo "✓ Upload berhasil: " . $upload_path . "<br>";
                echo "✓ File size: " . filesize($upload_path) . " bytes<br>";
                echo "✓ File exists: " . (file_exists($upload_path) ? 'YES' : 'NO') . "<br>";
                echo "<img src='" . $upload_path . "' style='max-width: 300px; margin-top: 10px;'><br>";
            } else {
                echo "✗ Upload gagal<br>";
            }
        } else {
            echo "✗ Format file tidak didukung<br>";
        }
    } else {
        echo "✗ Tidak ada file yang diupload atau ada error<br>";
        echo "Error code: " . $_FILES['test_image']['error'] . "<br>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Upload</title>
</head>
<body>
    <h2>Test Upload Gambar</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="test_image" accept="image/*" required>
        <button type="submit">Upload Test</button>
    </form>
    
    <h3>Files in uploads folder:</h3>
    <?php
    $upload_dir = 'uploads/';
    if (is_dir($upload_dir)) {
        $files = scandir($upload_dir);
        foreach ($files as $file) {
            if ($file != '.' && $file != '..' && $file != '.htaccess') {
                echo "<div>";
                echo $file . " - ";
                echo "<img src='" . $upload_dir . $file . "' style='width: 100px; height: 60px; object-fit: cover; margin: 5px;'>";
                echo "</div>";
            }
        }
    }
    ?>
</body>
</html>