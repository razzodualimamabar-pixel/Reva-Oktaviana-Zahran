<?php
// Test upload functionality
echo "<h2>Test Upload Siswa</h2>";

// Check uploads directory
$upload_dir = 'uploads/';
echo "<p>Upload directory: " . realpath($upload_dir) . "</p>";
echo "<p>Directory exists: " . (is_dir($upload_dir) ? 'YES' : 'NO') . "</p>";
echo "<p>Directory writable: " . (is_writable($upload_dir) ? 'YES' : 'NO') . "</p>";

// Check PHP upload settings
echo "<h3>PHP Upload Settings:</h3>";
echo "<p>upload_max_filesize: " . ini_get('upload_max_filesize') . "</p>";
echo "<p>post_max_size: " . ini_get('post_max_size') . "</p>";
echo "<p>max_file_uploads: " . ini_get('max_file_uploads') . "</p>";
echo "<p>file_uploads: " . (ini_get('file_uploads') ? 'ON' : 'OFF') . "</p>";

if ($_POST && isset($_FILES['test_file'])) {
    echo "<h3>Upload Test Result:</h3>";
    echo "<pre>";
    print_r($_FILES['test_file']);
    echo "</pre>";
    
    if ($_FILES['test_file']['error'] == 0) {
        $new_filename = 'test_' . uniqid() . '.jpg';
        $upload_path = $upload_dir . $new_filename;
        
        if (move_uploaded_file($_FILES['test_file']['tmp_name'], $upload_path)) {
            echo "<p style='color: green;'>✅ Upload berhasil: $upload_path</p>";
        } else {
            echo "<p style='color: red;'>❌ Upload gagal</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Error: " . $_FILES['test_file']['error'] . "</p>";
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <p>Test upload file:</p>
    <input type="file" name="test_file" accept="image/*">
    <button type="submit">Upload Test</button>
</form>