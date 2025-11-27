<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
    header('Location: login.php');
    exit;
}

// Handle like
if (isset($_POST['like'])) {
    $article_id = $_POST['article_id'];
    $user_id = $_SESSION['user_id'];
    
    $stmt = $pdo->prepare("SELECT * FROM likes WHERE article_id = ? AND user_id = ?");
    $stmt->execute([$article_id, $user_id]);
    
    if ($stmt->fetch()) {
        $stmt = $pdo->prepare("DELETE FROM likes WHERE article_id = ? AND user_id = ?");
        $stmt->execute([$article_id, $user_id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO likes (article_id, user_id) VALUES (?, ?)");
        $stmt->execute([$article_id, $user_id]);
    }
}

// Handle comment
if (isset($_POST['comment'])) {
    $stmt = $pdo->prepare("INSERT INTO comments (article_id, user_id, comment) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['article_id'], $_SESSION['user_id'], $_POST['comment']]);
}

try {
    $stmt = $pdo->query("SELECT a.*, 
        (SELECT COUNT(*) FROM likes WHERE article_id = a.id) as like_count,
        (SELECT COUNT(*) FROM likes WHERE article_id = a.id AND user_id = {$_SESSION['user_id']}) as user_liked
        FROM articles a WHERE status = 'published' ORDER BY created_at DESC LIMIT 10");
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
    <title>Baca Artikel - Siswa</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="dashboard">
    <header class="header">
        <div class="container">
            <h1 class="logo">Siswa - Baca Artikel</h1>
            <nav class="nav">
                <a href="siswa_panel.php"><i class="fas fa-arrow-left"></i> Dashboard</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <h2><i class="fas fa-book-open"></i> Baca & Berinteraksi</h2>
            
            <div class="grid">
                <?php foreach($articles as $article): ?>
                <div class="card">
                    <div class="card-content">
                        <h4><?= htmlspecialchars($article['title']) ?></h4>
                        <p><?= substr(htmlspecialchars($article['content']), 0, 100) ?>...</p>
                        <div class="card-meta">
                            <span><i class="fas fa-memo"></i> <?= htmlspecialchars($article['author']) ?></span>
                            <div style="display: flex; gap: 1rem; align-items: center;">
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                                    <button type="submit" name="like" style="background: none; border: none; cursor: pointer;">
                                        <?= $article['user_liked'] ? '❤️' : '🤍' ?> <?= $article['like_count'] ?>
                                    </button>
                                </form>
                                <a href="read.php?id=<?= $article['id'] ?>" class="btn-read">Baca</a>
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