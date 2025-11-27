<?php
session_start();
require_once 'config.php';
require_once 'get_dashboard_url.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article['title']) ?> - E-Magazine</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header">
        <div class="container">
            <h1 class="logo">E-Magazine</h1>
            <nav class="nav">
                <a href="<?= getDashboardUrl() ?>">Beranda</a>
                <a href="articles.php">Artikel</a>
                <a href="dashboard.php">Dashboard</a>
            </nav>
        </div>
    </header>

    <main class="main" style="background: white; min-height: 100vh;">
        <div class="container" style="padding: 2rem 20px;">
            <article style="max-width: 800px; margin: 0 auto;">
                <div style="text-align: center; margin-bottom: 2rem;">
                    <img src="<?= $article['image'] ?? 'placeholder.jpg' ?>" alt="<?= htmlspecialchars($article['title']) ?>" style="width: 100%; max-height: 400px; object-fit: cover; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                </div>
                
                <header style="text-align: center; margin-bottom: 2rem;">
                    <h1 style="font-size: 2.5rem; color: #1e40af; margin-bottom: 1rem;"><?= htmlspecialchars($article['title']) ?></h1>
                    <div style="color: #666; font-size: 1.1rem;">
                        <span>Oleh: <?= htmlspecialchars($article['author']) ?></span> | 
                        <span><?= date('d M Y', strtotime($article['created_at'])) ?></span>
                    </div>
                </header>

                <div style="font-size: 1.1rem; line-height: 1.8; color: #333;">
                    <?= nl2br(htmlspecialchars($article['content'])) ?>
                </div>

                <div style="text-align: center; margin-top: 3rem;">
                    <a href="<?= getDashboardUrl() ?>" class="btn">Kembali ke Beranda</a>
                </div>
            </article>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 E-Magazine Sekolah. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>