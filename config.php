<?php
$host = 'localhost';
$dbname = 'mading_sekolah';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Auto-create uploads folder
if (!is_dir('uploads')) {
    mkdir('uploads', 0755, true);
}
?>