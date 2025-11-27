<?php
echo "<h2>🔧 Perbaikan Upload Gambar</h2>";

// 1. Pastikan folder uploads ada dan memiliki permission yang benar
$upload_dir = 'uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
    echo "<p>✅ Folder uploads dibuat</p>";
} else {
    echo "<p>✅ Folder uploads sudah ada</p>";
}

// Set permission yang benar
chmod($upload_dir, 0755);
echo "<p>✅ Permission folder uploads diset ke 755</p>";

// 2. Cek apakah folder bisa ditulis
if (is_writable($upload_dir)) {
    echo "<p>✅ Folder uploads dapat ditulis</p>";
} else {
    echo "<p>❌ Folder uploads tidak dapat ditulis</p>";
}

// 3. Buat file .htaccess untuk keamanan
$htaccess_content = "# Keamanan folder uploads
Options -Indexes
<Files *.php>
    Deny from all
</Files>
";

file_put_contents($upload_dir . '.htaccess', $htaccess_content);
echo "<p>✅ File .htaccess dibuat untuk keamanan</p>";

// 4. Test upload dengan membuat file dummy
$test_file = $upload_dir . 'test_' . uniqid() . '.txt';
if (file_put_contents($test_file, 'Test upload file')) {
    echo "<p>✅ Test upload berhasil: " . basename($test_file) . "</p>";
    unlink($test_file); // Hapus file test
    echo "<p>✅ File test dihapus</p>";
} else {
    echo "<p>❌ Test upload gagal</p>";
}

echo "<hr>";
echo "<h3>📋 Informasi Sistem:</h3>";
echo "<p><strong>Upload Max Filesize:</strong> " . ini_get('upload_max_filesize') . "</p>";
echo "<p><strong>Post Max Size:</strong> " . ini_get('post_max_size') . "</p>";
echo "<p><strong>Max File Uploads:</strong> " . ini_get('max_file_uploads') . "</p>";
echo "<p><strong>Upload Temp Dir:</strong> " . (ini_get('upload_tmp_dir') ?: 'Default') . "</p>";

echo "<hr>";
echo "<h3>🔗 Link Test:</h3>";
echo "<p><a href='siswa_create.php'>Test Upload Artikel (Siswa)</a></p>";
echo "<p><a href='public_home.php'>Lihat Halaman Beranda</a></p>";
?>