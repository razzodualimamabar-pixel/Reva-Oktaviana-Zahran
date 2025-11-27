<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Handle like functionality
if (isset($_POST['like'])) {
    $article_id = $_POST['article_id'];
    $user_id = $_SESSION['user_id'];
    
    $stmt = $pdo->prepare("SELECT * FROM likes WHERE article_id = ? AND user_id = ?");
    $stmt->execute([$article_id, $user_id]);
    
    if ($stmt->fetch()) {
        $stmt = $pdo->prepare("DELETE FROM likes WHERE article_id = ? AND user_id = ?");
        $stmt->execute([$article_id, $user_id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO likes (article_id, user_id, created_at) VALUES (?, ?, NOW())");
        $stmt->execute([$article_id, $user_id]);
    }
}

$stmt = $pdo->prepare("SELECT a.*, 
    (SELECT COUNT(*) FROM likes WHERE article_id = a.id) as like_count,
    (SELECT COUNT(*) FROM likes WHERE article_id = a.id AND user_id = ?) as user_liked
    FROM articles a WHERE author = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id'], $_SESSION['username']]);
$articles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel Saya - E-Mading</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="dashboard">
    <header class="header">
        <div class="container">
            <h1 class="logo">E-Mading</h1>
            <nav class="nav">
                <a href="dashboard_user.php">Dashboard</a>
                <a href="create_article.php">Tulis Artikel</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <h2><i class="fas fa-page-facing-up"></i> Artikel Saya</h2>
            
            <?php if (isset($_GET['success'])): ?>
                <div style="background: #10b981; color: white; padding: 1rem; border-radius: 8px; margin: 1rem 0;">
                    Artikel berhasil disimpan!
                </div>
            <?php endif; ?>

            <div class="grid">
                <?php foreach($articles as $article): ?>
                <div class="card">
                    <?php if ($article['image']): ?>
                    <div class="card-image">
                        <img src="<?= $article['image'] ?>" alt="<?= htmlspecialchars($article['title']) ?>">
                    </div>
                    <?php endif; ?>
                    
                    <div class="card-content">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                            <span style="background: #1e40af; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">
                                <?= ucfirst($article['category']) ?>
                            </span>
                            <span style="background: <?= $article['status'] == 'published' ? '#10b981' : ($article['status'] == 'pending' ? '#f59e0b' : '#6b7280') ?>; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">
                                <?= $article['status'] == 'published' ? '<i class="fas fa-check-mark-button"></i> Published' : ($article['status'] == 'pending' ? '<i class="fas fa-clock"></i> Pending' : '<i class="fas fa-clipboard"></i> Draft') ?>
                            </span>
                        </div>
                        
                        <h4><?= htmlspecialchars($article['title']) ?></h4>
                        <p><?= substr(htmlspecialchars($article['content']), 0, 100) ?>...</p>
                        
                        <div class="card-meta">
                            <span><?= date('d M Y', strtotime($article['created_at'])) ?></span>
                            <div style="display: flex; gap: 0.5rem; align-items: center;">
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                                    <button type="submit" name="like" style="background: none; border: none; cursor: pointer; font-size: 1.2rem;">
                                        <?= $article['user_liked'] ? '❤️' : '🤍' ?> <?= $article['like_count'] ?>
                                    </button>
                                </form>
                                <a href="article.php?id=<?= $article['id'] ?>" class="btn-read">Lihat</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>
</body>
</html>