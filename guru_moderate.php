<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'guru') {
    header('Location: index.php');
    exit;
}

$message = '';
$error = '';

if ($_POST) {
    try {
        if (isset($_POST['verify_article'])) {
            $stmt = $pdo->prepare("UPDATE articles SET status = 'verified' WHERE id = ?");
            $stmt->execute([$_POST['article_id']]);
            $message = "Artikel berhasil diverifikasi!";
        }
        if (isset($_POST['reject_article'])) {
            $stmt = $pdo->prepare("UPDATE articles SET status = 'draft' WHERE id = ?");
            $stmt->execute([$_POST['article_id']]);
            $message = "Artikel berhasil ditolak!";
        }
    } catch(PDOException $e) {
        $error = "Error database: " . $e->getMessage();
    }
}

try {
    // Ambil hanya artikel siswa yang berstatus 'pending'
    $stmt = $pdo->query("SELECT a.id, a.title, a.content, a.author, a.category, a.created_at 
                        FROM articles a 
                        JOIN users u ON a.author = u.username 
                        WHERE u.role = 'siswa' AND a.status = 'pending'
                        ORDER BY a.created_at DESC");
    $pending_articles = $stmt->fetchAll();
} catch(PDOException $e) {
    $pending_articles = [];
    $error = "Error mengambil data: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Artikel - Panel Guru</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8fafc; }
        .dashboard-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 280px; background: #065f46; color: white; position: fixed; height: 100vh; overflow-y: auto; }
        .sidebar-header { padding: 2rem 1.5rem; border-bottom: 1px solid #047857; }
        .sidebar-nav { padding: 1rem 0; }
        .nav-item { display: block; padding: 1rem 1.5rem; color: #d1fae5; text-decoration: none; transition: all 0.3s; }
        .nav-item:hover, .nav-item.active { background: #047857; color: white; }
        .nav-item i { width: 20px; margin-right: 1rem; }
        .main-content { margin-left: 280px; flex: 1; background: #f7fafc; min-height: 100vh; }
        .content-header { background: white; padding: 2rem; }
        .content-body { padding: 2rem; }
        .btn { display: inline-block; padding: 0.75rem 1.5rem; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; margin: 0.25rem; border: none; cursor: pointer; }
        .btn-green { background: linear-gradient(135deg, #059669, #047857); }
        .btn-red { background: #ef4444; }
        .btn-blue { background: linear-gradient(135deg, #059669, #047857); }
        .card { background: white; border-radius: 10px; padding: 2rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 2rem; }
        .article-item { border: 1px solid #e2e8f0; padding: 1.5rem; margin-bottom: 1rem; border-radius: 10px; }
        .alert { padding: 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .alert-success { background: linear-gradient(135deg, #059669, #047857); color: white; }
        .alert-error { background: #ef4444; color: white; }
        .profile-btn { transition: all 0.3s ease; opacity: 0; animation: profileFadeIn 0.5s ease-in-out 0.2s forwards; }
        @keyframes profileFadeIn { from { opacity: 0; transform: translateX(-10px); } to { opacity: 1; transform: translateX(0); } }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <div class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-chalkboard-teacher"></i> Panel Guru</h2>
                <p style="color: #d1fae5; font-size: 0.9rem; margin-top: 0.5rem;"><?= htmlspecialchars($_SESSION['username']) ?></p>
            </div>
            <nav class="sidebar-nav">
                <a href="guru_panel.php" class="nav-item"><i class="fas fa-home"></i> Dashboard</a>
                <a href="guru_moderate.php" class="nav-item active"><i class="fas fa-clipboard-check"></i> Verifikasi Artikel</a>
                <a href="public_home.php" class="nav-item"><i class="fas fa-book"></i> Baca Artikel</a>
            </nav>
        </div>
        
        <div class="main-content">
            <div class="content-header" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1><i class="fas fa-clipboard-check"></i> Verifikasi Artikel Siswa</h1>
                    <p style="color: #718096; margin-top: 0.5rem;">Periksa dan verifikasi artikel yang ditulis siswa</p>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <a href="profile.php" class="profile-btn" style="color: #64748b; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s; background: #f1f5f9;"><i class="fas fa-user-cog"></i> Profil</a>
                    <a href="logout.php" style="color: #64748b; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s; background: #f1f5f9;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
            
            <div class="content-body">
                <?php if ($message): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
                        <br><br>
                        <a href="fix_articles_table.php" style="color: white; text-decoration: underline;">
                            🔧 Klik di sini untuk memperbaiki database
                        </a>
                    </div>
                <?php endif; ?>
                
                <div class="card">
                    <h3>Artikel Siswa Menunggu Verifikasi</h3>
                    <?php if (count($pending_articles) == 0): ?>
                        <div style="text-align: center; padding: 3rem;">
                            <div style="font-size: 3rem; margin-bottom: 1rem; color: #a0aec0;"><i class="fas fa-clipboard-check"></i></div>
                            <h4 style="color: #718096; margin-bottom: 1rem;">Tidak ada artikel yang perlu diverifikasi</h4>
                            <p style="color: #a0aec0;">Semua artikel siswa sudah diverifikasi</p>
                        </div>
                    <?php else: ?>
                        <?php foreach($pending_articles as $article): ?>
                        <div class="article-item">
                            <h4 style="color: #2d3748; margin-bottom: 0.5rem;"><?= htmlspecialchars($article['title']) ?></h4>
                            <div style="display: flex; gap: 1rem; margin-bottom: 1rem; color: #718096; font-size: 0.9rem;">
                                <span><i class="fas fa-user"></i> <?= htmlspecialchars($article['author']) ?></span>
                                <span><i class="fas fa-folder"></i> <?= ucfirst($article['category']) ?></span>
                                <span><i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($article['created_at'])) ?></span>
                            </div>
                            <div style="background: #f8fafc; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                                <p style="color: #4a5568; line-height: 1.6;"><?= substr(htmlspecialchars($article['content']), 0, 200) ?>...</p>
                            </div>
                            <div style="display: flex; gap: 1rem;">
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                                    <button type="submit" name="verify_article" class="btn btn-green">
                                        <i class="fas fa-check"></i> Verifikasi
                                    </button>
                                </form>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                                    <button type="submit" name="reject_article" class="btn btn-red">
                                        <i class="fas fa-times"></i> Tolak
                                    </button>
                                </form>
                                <a href="read.php?id=<?= $article['id'] ?>" class="btn btn-blue">
                                    <i class="fas fa-eye"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>