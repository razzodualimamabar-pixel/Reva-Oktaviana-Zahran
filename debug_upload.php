<?php
echo "<h2>Debug Upload Gambar</h2>";

// Cek folder uploads
$upload_dir = 'uploads/';
echo "<h3>Status Folder Uploads:</h3>";
echo "Folder exists: " . (is_dir($upload_dir) ? 'YES' : 'NO') . "<br>";
echo "Folder writable: " . (is_writable($upload_dir) ? 'YES' : 'NO') . "<br>";
echo "Folder path: " . realpath($upload_dir) . "<br>";

// Cek file di folder uploads
echo "<h3>Files in uploads folder:</h3>";
if (is_dir($upload_dir)) {
    $files = scandir($upload_dir);
    foreach ($files as $file) {
        if ($file != '.' && $file != '..' && $file != '.htaccess') {
            echo "<div style='margin: 10px 0; padding: 10px; border: 1px solid #ddd;'>";
            echo "<strong>File:</strong> " . $file . "<br>";
            echo "<strong>Size:</strong> " . filesize($upload_dir . $file) . " bytes<br>";
            echo "<strong>Type:</strong> " . mime_content_type($upload_dir . $file) . "<br>";
            if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif'])) {
                echo "<img src='" . $upload_dir . $file . "' style='max-width: 200px; max-height: 150px; object-fit: cover; border: 1px solid #ccc;'><br>";
            }
            echo "</div>";
        }
    }
    if (count($files) <= 3) { // . .. .htaccess
        echo "<p style='color: #666;'>Tidak ada file gambar yang diupload</p>";
    }
} else {
    echo "<p style='color: red;'>Folder uploads tidak ditemukan!</p>";
}

// Cek konfigurasi PHP
echo "<h3>PHP Upload Configuration:</h3>";
echo "file_uploads: " . (ini_get('file_uploads') ? 'ON' : 'OFF') . "<br>";
echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "<br>";
echo "post_max_size: " . ini_get('post_max_size') . "<br>";
echo "max_file_uploads: " . ini_get('max_file_uploads') . "<br>";

// Test form
if ($_POST) {
    echo "<h3>Upload Test Result:</h3>";
    echo "<pre>";
    print_r($_FILES);
    print_r($_POST);
    echo "</pre>";
    
    if (isset($_FILES['test_image']) && $_FILES['test_image']['error'] == 0) {
        $file_extension = strtolower(pathinfo($_FILES['test_image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = 'debug_' . uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['test_image']['tmp_name'], $upload_path)) {
                echo "<p style='color: green;'>✓ Upload berhasil: " . $upload_path . "</p>";
                echo "<img src='" . $upload_path . "' style='max-width: 300px; border: 1px solid #ccc;'>";
            } else {
                echo "<p style='color: red;'>✗ Upload gagal - tidak bisa memindahkan file</p>";
            }
        } else {
            echo "<p style='color: red;'>✗ Format file tidak didukung</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ Tidak ada file atau ada error</p>";
        if (isset($_FILES['test_image'])) {
            echo "Error code: " . $_FILES['test_image']['error'] . "<br>";
        }
    }
}
?>

<h3>Test Upload:</h3>
<form method="POST" enctype="multipart/form-data" style="border: 1px solid #ddd; padding: 20px; margin: 20px 0;">
    <input type="file" name="test_image" accept="image/*" required>
    <button type="submit" style="background: #4CAF50; color: white; padding: 10px 20px; border: none; cursor: pointer;">Test Upload</button>
</form>

<p><a href="siswa_create.php">← Kembali ke Form Artikel</a></p>