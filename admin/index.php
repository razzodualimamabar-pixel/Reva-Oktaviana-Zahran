<?php
require_once '../config.php';

$stmt = $pdo->query("SELECT COUNT(*) as total FROM articles");
$stats = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - E-Mading</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="dashboard">
    <header class="header">
        <div class="container">
            <h1 class="logo">E-Mading Admin</h1>
            <nav class="nav">
                <a href="../index.php">Website</a>
                <a href="articles.php">Artikel</a>
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <div class="dashboard-header">
                <h2>Panel Administrasi E-Mading</h2>
                <p>Digitalisasi mading sekolah untuk informasi yang lebih cepat</p>
            </div>

            <div class="grid">
                <div class="card dashboard-card">
                    <div class="card-content">
                        <h3><i class="fas fa-newspaper"></i> Media Informasi</h3>
                        <p>Pengumuman, kegiatan, lomba, prestasi</p>
                        <p class="stats-text">Total: <span class="stats-number"><?= $stats['total'] ?></span> artikel</p>
                        <a href="articles.php" class="btn btn-animated">Kelola</a>
                    </div>
                </div>
                <div class="card dashboard-card">
                    <div class="card-content">
                        <h3><i class="fas fa-paint-brush"></i> Media Kreativitas</h3>
                        <p>Artikel, puisi, opini, karya digital siswa</p>
                        <a href="creative.php" class="btn btn-animated">Kelola</a>
                    </div>
                </div>
                <div class="card dashboard-card">
                    <div class="card-content">
                        <h3><i class="fas fa-clipboard"></i> Transparansi & Arsip</h3>
                        <p>Dokumentasi dan akses informasi</p>
                        <a href="archive.php" class="btn btn-animated">Kelola</a>
                    </div>
                </div>
                <div class="card dashboard-card">
                    <div class="card-content">
                        <h3><i class="fas fa-laptop"></i> Pelatihan IT</h3>
                        <p>Sistem berbasis web dengan login multiuser</p>
                        <a href="users.php" class="btn btn-animated">Kelola</a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>