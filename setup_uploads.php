<?php
echo "<h2>Setup Folder Uploads</h2>";

$upload_dir = 'uploads/';

// Buat folder jika belum ada
if (!is_dir($upload_dir)) {
    if (mkdir($upload_dir, 0755, true)) {
        echo "<p>✅ Folder uploads berhasil dibuat</p>";
    } else {
        echo "<p>❌ Gagal membuat folder uploads</p>";
    }
} else {
    echo "<p>✅ Folder uploads sudah ada</p>";
}

// Set permission
if (is_dir($upload_dir)) {
    chmod($upload_dir, 0755);
    echo "<p>✅ Permission folder uploads diset ke 755</p>";
}

// Cek status folder
echo "<h3>Status Folder:</h3>";
echo "<p>Path: " . realpath($upload_dir) . "</p>";
echo "<p>Exists: " . (is_dir($upload_dir) ? 'YES' : 'NO') . "</p>";
echo "<p>Writable: " . (is_writable($upload_dir) ? 'YES' : 'NO') . "</p>";
echo "<p>Readable: " . (is_readable($upload_dir) ? 'YES' : 'NO') . "</p>";

// Buat file .htaccess untuk keamanan
$htaccess_content = "# Prevent direct access to uploaded files
Options -Indexes
<Files *.php>
    Deny from all
</Files>";

$htaccess_path = $upload_dir . '.htaccess';
if (!file_exists($htaccess_path)) {
    if (file_put_contents($htaccess_path, $htaccess_content)) {
        echo "<p>✅ File .htaccess berhasil dibuat untuk keamanan</p>";
    }
} else {
    echo "<p>✅ File .htaccess sudah ada</p>";
}

echo "<hr>";
echo "<h3>Langkah Selanjutnya:</h3>";
echo "<ol>";
echo "<li>Pastikan XAMPP Apache dan MySQL sudah jalan</li>";
echo "<li>Import database mading_sekolah.sql ke phpMyAdmin</li>";
echo "<li>Test upload di <a href='test_upload_final.php'>test_upload_final.php</a></li>";
echo "<li>Jika berhasil, coba upload artikel di siswa_create.php</li>";
echo "</ol>";
?>