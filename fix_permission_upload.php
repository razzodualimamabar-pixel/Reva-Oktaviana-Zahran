<?php
echo "<h2>Fix Permission Upload</h2>";

$upload_dir = 'uploads/';

// Cek dan perbaiki permission
if (is_dir($upload_dir)) {
    chmod($upload_dir, 0777);
    echo "<p>✅ Permission folder uploads diset ke 777</p>";
} else {
    mkdir($upload_dir, 0777, true);
    echo "<p>✅ Folder uploads dibuat dengan permission 777</p>";
}

// Cek status
echo "<h3>Status Folder:</h3>";
echo "<p>Path: " . realpath($upload_dir) . "</p>";
echo "<p>Exists: " . (is_dir($upload_dir) ? 'YES' : 'NO') . "</p>";
echo "<p>Writable: " . (is_writable($upload_dir) ? 'YES' : 'NO') . "</p>";
echo "<p>Permission: " . substr(sprintf('%o', fileperms($upload_dir)), -4) . "</p>";

// Test upload
if ($_POST && isset($_FILES['test_file'])) {
    echo "<h3>Test Upload:</h3>";
    
    if ($_FILES['test_file']['error'] == 0) {
        $filename = uniqid() . '.jpg';
        $upload_path = $upload_dir . $filename;
        
        if (move_uploaded_file($_FILES['test_file']['tmp_name'], $upload_path)) {
            echo "<p style='color: green;'>✅ Upload berhasil: $upload_path</p>";
            echo "<img src='$upload_path' style='max-width: 200px;'>";
        } else {
            echo "<p style='color: red;'>❌ Upload gagal</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Error: " . $_FILES['test_file']['error'] . "</p>";
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <p>Test Upload:</p>
    <input type="file" name="test_file" accept="image/*">
    <button type="submit">Upload</button>
</form>

<hr>
<p><strong>Sekarang coba upload di siswa_create.php lagi!</strong></p>