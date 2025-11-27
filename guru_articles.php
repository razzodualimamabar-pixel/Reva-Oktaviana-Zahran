<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'guru') {
    header('Location: login.php');
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE author = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['username']]);
    $articles = $stmt->fetchAll();
} catch(PDOException $e) {
    $articles = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel Saya - Guru</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="dashboard">
    <header class="header">
        <div class="container">
            <h1 class="logo">Guru - Artikel Saya</h1>
            <nav class="nav">
                <a href="guru_panel.php"><i class="fas fa-arrow-left"></i> Dashboard</a>
                <a href="guru_create.php">Tulis Baru</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <h2><i class="fas fa-memo"></i> Artikel Saya</h2>
            
            <div style="background: white; padding: 2rem; border-radius: 15px;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($articles as $article): ?>
                        <tr>
                            <td><?= htmlspecialchars($article['title']) ?></td>
                            <td><?= ucfirst($article['category']) ?></td>
                            <td>
                                <span style="background: <?= $article['status'] == 'published' ? '#10b981' : '#f59e0b' ?>; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">
                                    <?= ucfirst($article['status']) ?>
                                </span>
                            </td>
                            <td><?= date('d M Y', strtotime($article['created_at'])) ?></td>
                            <td>
                                <a href="read.php?id=<?= $article['id'] ?>" class="btn" style="font-size: 0.8rem; padding: 0.5rem;">Lihat</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>