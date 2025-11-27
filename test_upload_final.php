<?php
echo "<h2>Test Upload Foto - Final Check</h2>";

// Check uploads directory
$upload_dir = 'uploads/';
echo "<h3>Directory Check:</h3>";
echo "<p>Upload directory: " . realpath($upload_dir) . "</p>";
echo "<p>Directory exists: " . (is_dir($upload_dir) ? 'YES' : 'NO') . "</p>";
echo "<p>Directory writable: " . (is_writable($upload_dir) ? 'YES' : 'NO') . "</p>";

// Check PHP settings
echo "<h3>PHP Settings:</h3>";
echo "<p>upload_max_filesize: " . ini_get('upload_max_filesize') . "</p>";
echo "<p>post_max_size: " . ini_get('post_max_size') . "</p>";
echo "<p>file_uploads: " . (ini_get('file_uploads') ? 'ON' : 'OFF') . "</p>";

// Test upload
if ($_POST && isset($_FILES['test_image'])) {
    echo "<h3>Upload Test Result:</h3>";
    
    $upload_error = '';
    $image_path = null;
    
    if ($_FILES['test_image']['error'] == 0) {
        $file_size = $_FILES['test_image']['size'];
        $file_extension = strtolower(pathinfo($_FILES['test_image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($file_extension, $allowed_extensions)) {
            $upload_error = 'Format file tidak didukung. Gunakan JPG, PNG, GIF, atau WEBP.';
        } elseif ($file_size > $max_size) {
            $upload_error = 'Ukuran file terlalu besar. Maksimal 5MB.';
        } else {
            $new_filename = uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['test_image']['tmp_name'], $upload_path)) {
                $image_path = 'uploads/' . $new_filename;
                echo "<p style='color: green;'>✅ Upload berhasil!</p>";
                echo "<p>File path: $image_path</p>";
                echo "<p>File size: " . number_format($file_size/1024, 2) . " KB</p>";
                echo "<img src='$image_path' style='max-width: 200px; border: 1px solid #ccc; margin: 10px 0;'>";
            } else {
                $upload_error = 'Gagal mengupload file.';
            }
        }
    } else {
        $upload_error = 'Error upload: ' . $_FILES['test_image']['error'];
    }
    
    if (!empty($upload_error)) {
        echo "<p style='color: red;'>❌ $upload_error</p>";
    }
}
?>

<form method="POST" enctype="multipart/form-data" style="margin: 20px 0; padding: 20px; border: 1px solid #ccc;">
    <h3>Test Upload:</h3>
    <input type="file" name="test_image" accept="image/*" required>
    <button type="submit" style="margin-left: 10px; padding: 5px 15px;">Upload Test</button>
</form>

<hr>
<h3>Cara Menggunakan:</h3>
<ol>
    <li>Pastikan XAMPP MySQL sudah jalan</li>
    <li>Import database mading_sekolah.sql</li>
    <li>Test upload di form di atas</li>
    <li>Jika berhasil, coba upload di siswa_create.php</li>
</ol>