<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}

if ($_POST) {
    if (isset($_POST['approve'])) {
        $stmt = $pdo->prepare("UPDATE articles SET status = 'published' WHERE id = ?");
        $stmt->execute([$_POST['article_id']]);
    }
    if (isset($_POST['reject'])) {
        $stmt = $pdo->prepare("UPDATE articles SET status = 'draft' WHERE id = ?");
        $stmt->execute([$_POST['article_id']]);
    }
}

$stmt = $pdo->query("SELECT * FROM articles WHERE status = 'pending' ORDER BY created_at DESC");
$pending_articles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moderasi Konten - E-Mading</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(45deg, #60a5fa, #34d399, #fbbf24);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
        }
        .fade-in { opacity: 0; animation: fadeIn 0.8s ease-in-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="dashboard fade-in">
    <header class="header">
        <div class="container">
            <h1 class="logo">E-Mading</h1>
            <nav class="nav">
                <a href="dashboard_user.php">Dashboard</a>
                <a href="manage_users.php">Kelola User</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <h2><i class="fas fa-shield"></i> Moderasi Konten</h2>
            <p>Review artikel sebelum dipublikasikan</p>

            <?php if (count($pending_articles) == 0): ?>
                <div style="background: white; padding: 3rem; border-radius: 15px; text-align: center;">
                    <h3><i class="fas fa-check-mark-button"></i> Tidak ada artikel yang perlu direview</h3>
                    <p>Semua artikel sudah dimoderasi</p>
                </div>
            <?php else: ?>
                <div style="background: white; padding: 2rem; border-radius: 15px;">
                    <h3>Artikel Menunggu Persetujuan (<?= count($pending_articles) ?>)</h3>
                    
                    <?php foreach($pending_articles as $article): ?>
                    <div style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 1.5rem; margin-bottom: 1rem;">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                            <div>
                                <h4 style="margin-bottom: 0.5rem;"><?= htmlspecialchars($article['title']) ?></h4>
                                <div style="color: #666; font-size: 0.9rem;">
                                    <span>Penulis: <?= htmlspecialchars($article['author']) ?></span> | 
                                    <span>Kategori: <?= ucfirst($article['category']) ?></span> | 
                                    <span><?= date('d M Y H:i', strtotime($article['created_at'])) ?></span>
                                </div>
                            </div>
                            <span style="background: #f59e0b; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">
                                <i class="fas fa-clock"></i> Pending
                            </span>
                        </div>
                        
                        <div style="margin-bottom: 1rem; padding: 1rem; background: #f9fafb; border-radius: 8px;">
                            <p><?= nl2br(htmlspecialchars(substr($article['content'], 0, 300))) ?>...</p>
                        </div>
                        
                        <div style="display: flex; gap: 1rem;">
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                                <button type="submit" name="approve" class="btn btn-success"><i class="fas fa-check-mark-button"></i> Setujui & Publikasikan</button>
                            </form>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                                <button type="submit" name="reject" class="btn" style="background: #ef4444;"><i class="fas fa-cross-mark"></i> Tolak</button>
                            </form>
                            <a href="article.php?id=<?= $article['id'] ?>" class="btn"><i class="fas fa-eye"></i> Lihat Detail</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>