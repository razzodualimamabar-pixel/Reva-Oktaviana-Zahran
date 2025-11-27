<?php
echo "<h1>Debug Upload Complete</h1>";

// 1. Cek PHP Settings
echo "<h2>1. PHP Upload Settings</h2>";
echo "<p>file_uploads: " . (ini_get('file_uploads') ? 'ON' : 'OFF') . "</p>";
echo "<p>upload_max_filesize: " . ini_get('upload_max_filesize') . "</p>";
echo "<p>post_max_size: " . ini_get('post_max_size') . "</p>";
echo "<p>max_file_uploads: " . ini_get('max_file_uploads') . "</p>";
echo "<p>upload_tmp_dir: " . (ini_get('upload_tmp_dir') ?: 'default') . "</p>";

// 2. Cek Directory
echo "<h2>2. Directory Status</h2>";
$upload_dir = __DIR__ . '/uploads/';
echo "<p>Upload dir: $upload_dir</p>";
echo "<p>Exists: " . (is_dir($upload_dir) ? 'YES' : 'NO') . "</p>";
echo "<p>Writable: " . (is_writable($upload_dir) ? 'YES' : 'NO') . "</p>";
echo "<p>Permission: " . (is_dir($upload_dir) ? substr(sprintf('%o', fileperms($upload_dir)), -4) : 'N/A') . "</p>";

// 3. Test Upload
if ($_POST && isset($_FILES['test_image'])) {
    echo "<h2>3. Upload Test Result</h2>";
    
    echo "<h3>File Info:</h3>";
    echo "<pre>";
    print_r($_FILES['test_image']);
    echo "</pre>";
    
    if ($_FILES['test_image']['error'] == 0) {
        $filename = uniqid() . '.jpg';
        $upload_path = $upload_dir . $filename;
        
        echo "<p>Trying to upload to: $upload_path</p>";
        
        if (move_uploaded_file($_FILES['test_image']['tmp_name'], $upload_path)) {
            echo "<p style='color: green;'>✅ SUCCESS! File uploaded to: $upload_path</p>";
            if (file_exists($upload_path)) {
                echo "<p>✅ File exists after upload</p>";
                echo "<p>File size: " . filesize($upload_path) . " bytes</p>";
                echo "<img src='uploads/$filename' style='max-width: 200px; border: 1px solid #ccc;'>";
            }
        } else {
            echo "<p style='color: red;'>❌ FAILED to upload</p>";
            echo "<p>Error details:</p>";
            echo "<ul>";
            echo "<li>Source exists: " . (file_exists($_FILES['test_image']['tmp_name']) ? 'YES' : 'NO') . "</li>";
            echo "<li>Destination dir writable: " . (is_writable(dirname($upload_path)) ? 'YES' : 'NO') . "</li>";
            echo "<li>Destination exists: " . (file_exists($upload_path) ? 'YES' : 'NO') . "</li>";
            echo "</ul>";
        }
    } else {
        echo "<p style='color: red;'>❌ Upload error: " . $_FILES['test_image']['error'] . "</p>";
    }
}
?>

<form method="POST" enctype="multipart/form-data" style="border: 1px solid #ccc; padding: 20px; margin: 20px 0;">
    <h3>Upload Test:</h3>
    <input type="file" name="test_image" accept="image/*" required>
    <button type="submit">Test Upload</button>
</form>

<hr>
<h2>Next Steps:</h2>
<ol>
    <li>Test upload di form di atas</li>
    <li>Jika berhasil, coba di <a href="siswa_create.php">siswa_create.php</a></li>
    <li>Jika masih error, cek error log Apache/PHP</li>
</ol>