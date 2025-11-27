<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
    header('Location: auth_login.php');
    exit;
}

// Handle article actions
if ($_POST) {
    if (isset($_POST['delete_article'])) {
        $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ? AND author = ?");
        $stmt->execute([$_POST['article_id'], $_SESSION['username']]);
    }
    if (isset($_POST['submit_article'])) {
        $stmt = $pdo->prepare("UPDATE articles SET status = 'pending' WHERE id = ? AND author = ?");
        $stmt->execute([$_POST['article_id'], $_SESSION['username']]);
    }
}

// Get my articles
$stmt = $pdo->prepare("SELECT * FROM articles WHERE author = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['username']]);
$my_articles = $stmt->fetchAll();

// Filter by status if requested
$filter = $_GET['filter'] ?? 'all';
if ($filter != 'all') {
    $my_articles = array_filter($my_articles, function($article) use ($filter) {
        return $article['status'] == $filter;
    });
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel Saya - Panel Siswa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8fafc; }
        .dashboard-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 280px; background: #065f46; color: white; position: fixed; height: 100vh; overflow-y: auto; }
        .sidebar-header { padding: 2rem 1.5rem; border-bottom: 1px solid #047857; }
        .sidebar-nav { padding: 1rem 0; }
        .nav-item { display: block; padding: 1rem 1.5rem; color: #d1fae5; text-decoration: none; transition: all 0.3s; border-left: 3px solid transparent; }
        .nav-item:hover, .nav-item.active { background: #047857; color: white; border-left-color: #10b981; }
        .nav-item i { width: 20px; margin-right: 1rem; }
        .main-content { margin-left: 280px; flex: 1; background: #f9fafb; min-height: 100vh; }
        .content-header { background: white; padding: 1.5rem 2rem; border-bottom: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .content-body { padding: 2rem; }
        .btn { display: inline-block; padding: 0.75rem 1.5rem; background: linear-gradient(135deg, #059669, #047857); color: white; text-decoration: none; border-radius: 8px; font-weight: 600; transition: all 0.3s; border: none; cursor: pointer; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .card { background: white; border-radius: 15px; padding: 2rem; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 2rem; }
        .filter-tabs { display: flex; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap; }
        .article-item { border: 1px solid #e5e7eb; border-radius: 10px; padding: 1.5rem; margin-bottom: 1rem; transition: all 0.2s; }
        .article-item:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .profile-btn { transition: all 0.3s ease; opacity: 0; animation: profileFadeIn 0.5s ease-in-out 0.2s forwards; }
        @keyframes profileFadeIn { from { opacity: 0; transform: translateX(-10px); } to { opacity: 1; transform: translateX(0); } }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <div class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-user-graduate"></i> Panel Siswa</h2>
                <p style="color: #d1fae5; font-size: 0.9rem; margin-top: 0.5rem;"><?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']) ?></p>
            </div>
            <nav class="sidebar-nav">
                <a href="siswa_panel.php" class="nav-item"><i class="fas fa-home"></i> Dashboard</a>
                <a href="siswa_create.php" class="nav-item"><i class="fas fa-edit"></i> Tulis Artikel</a>
                <a href="siswa_articles.php" class="nav-item active"><i class="fas fa-file-alt"></i> Artikel Saya</a>
                <a href="public_home.php?from_panel=siswa" class="nav-item"><i class="fas fa-book"></i> Baca Artikel</a>
                <a href="profile.php" class="nav-item"><i class="fas fa-user-cog"></i> Profil</a>
            </nav>
        </div>
        <div class="main-content">
            <div class="content-header">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h1>Artikel Saya</h1>
                        <p style="color: #6b7280; margin-top: 0.5rem;">Kelola semua artikel yang telah Anda tulis</p>
                    </div>
                    <div style="display: flex; gap: 1rem; align-items: center;">
                        <a href="profile.php" class="profile-btn" style="color: #64748b; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s; background: #f1f5f9;"><i class="fas fa-user-cog"></i> Profil</a>
                        <a href="logout.php" style="color: #64748b; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s; background: #f1f5f9;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <?php if (isset($_GET['error'])): ?>
                    <div style="background: #ef4444; color: white; padding: 1rem; border-radius: 10px; margin-bottom: 2rem; text-align: center;">
                        <?php
                        switch($_GET['error']) {
                            case 'not_found':
                                echo '<i class="fas fa-exclamation-circle"></i> Artikel tidak ditemukan atau bukan milik Anda!';
                                break;
                            case 'published':
                                echo '<i class="fas fa-lock"></i> Artikel yang sudah dipublikasi tidak bisa diedit!';
                                break;
                            default:
                                echo '<i class="fas fa-exclamation-circle"></i> Terjadi kesalahan!';
                        }
                        ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['message'])): ?>
                    <div style="background: #10b981; color: white; padding: 1rem; border-radius: 10px; margin-bottom: 2rem; text-align: center;">
                        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['message']) ?>
                    </div>
                <?php endif; ?>
                
                <!-- Filter Tabs -->
                <div class="filter-tabs">
                    <a href="?filter=all" class="btn <?= $filter == 'all' ? 'active' : '' ?>" style="background: <?= $filter == 'all' ? 'linear-gradient(135deg, #059669, #047857)' : '#e5e7eb' ?>; color: <?= $filter == 'all' ? 'white' : '#6b7280' ?>;">
                        <i class="fas fa-list"></i> Semua (<?= count($my_articles) ?>)
                    </a>
                    <a href="?filter=published" class="btn <?= $filter == 'published' ? 'active' : '' ?>" style="background: <?= $filter == 'published' ? '#10b981' : '#e5e7eb' ?>; color: <?= $filter == 'published' ? 'white' : '#6b7280' ?>;">
                        <i class="fas fa-check-circle"></i> Published (<?= count(array_filter($my_articles, function($a) { return $a['status'] == 'published'; })) ?>)
                    </a>
                    <a href="?filter=pending" class="btn <?= $filter == 'pending' ? 'active' : '' ?>" style="background: <?= $filter == 'pending' ? '#f59e0b' : '#e5e7eb' ?>; color: <?= $filter == 'pending' ? 'white' : '#6b7280' ?>;">
                        <i class="fas fa-clock"></i> Pending (<?= count(array_filter($my_articles, function($a) { return $a['status'] == 'pending'; })) ?>)
                    </a>
                    <a href="?filter=draft" class="btn <?= $filter == 'draft' ? 'active' : '' ?>" style="background: <?= $filter == 'draft' ? '#6b7280' : '#e5e7eb' ?>; color: <?= $filter == 'draft' ? 'white' : '#6b7280' ?>;">
                        <i class="fas fa-edit"></i> Draft (<?= count(array_filter($my_articles, function($a) { return $a['status'] == 'draft'; })) ?>)
                    </a>
                </div>

                <!-- Articles List -->
                <div class="card">
                    <?php if (empty($my_articles)): ?>
                        <div style="text-align: center; padding: 4rem;">
                            <div style="font-size: 4rem; margin-bottom: 1rem; color: #6b7280;"><i class="fas fa-edit"></i></div>
                            <h3 style="color: #6b7280; margin-bottom: 1rem;">
                                <?= $filter == 'all' ? 'Belum Ada Artikel' : 'Tidak Ada Artikel ' . ucfirst($filter) ?>
                            </h3>
                            <p style="color: #9ca3af; margin-bottom: 2rem;">
                                <?= $filter == 'all' ? 'Mulai berbagi cerita dan pengalaman Anda!' : 'Coba filter lain atau tulis artikel baru.' ?>
                            </p>
                            <a href="siswa_create.php" class="btn" style="background: #10b981;"><i class="fas fa-edit"></i> Tulis Artikel Pertama</a>
                        </div>
                    <?php else: ?>
                        <?php foreach($my_articles as $article): ?>
                            <div class="article-item">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                                    <div style="flex: 1;">
                                        <h4 style="color: #1f2937; margin-bottom: 0.5rem; font-size: 1.2rem;">
                                            <?= htmlspecialchars($article['title']) ?>
                                        </h4>
                                        <div style="display: flex; gap: 1rem; align-items: center; margin-bottom: 1rem;">
                                            <span style="background: #e5e7eb; color: #374151; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem;">
                                                <?= ucfirst($article['category']) ?>
                                            </span>
                                            <span style="background: <?= $article['status'] == 'published' ? '#10b981' : ($article['status'] == 'pending' ? '#f59e0b' : '#6b7280') ?>; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem;">
                                                <?= $article['status'] == 'published' ? 'Published' : ($article['status'] == 'pending' ? 'Pending' : 'Draft') ?>
                                            </span>
                                            <span style="color: #9ca3af; font-size: 0.9rem;">
                                                <i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($article['created_at'])) ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <p style="color: #6b7280; line-height: 1.6; margin-bottom: 1.5rem;">
                                    <?= substr(strip_tags($article['content']), 0, 200) ?>...
                                </p>
                                
                                <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                                    <a href="read.php?id=<?= $article['id'] ?>" class="btn" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                                        <i class="fas fa-eye"></i> Lihat
                                    </a>
                                    
                                    <?php if ($article['status'] == 'draft' || $article['status'] == 'pending'): ?>
                                        <a href="siswa_edit.php?id=<?= $article['id'] ?>" class="btn" style="background: #3b82f6; font-size: 0.9rem; padding: 0.5rem 1rem;">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if ($article['status'] == 'draft'): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                                            <button type="submit" name="submit_article" class="btn" style="background: #10b981; font-size: 0.9rem; padding: 0.5rem 1rem;">
                                                <i class="fas fa-paper-plane"></i> Submit untuk Review
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    
                                    <!-- Tombol hapus untuk semua artikel -->
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                        <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                                        <button type="submit" name="delete_article" class="btn" style="background: #ef4444; font-size: 0.9rem; padding: 0.5rem 1rem;">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                    
                                    <?php if ($article['status'] == 'published'): ?>
                                        <span style="color: #10b981; font-size: 0.9rem;">
                                            <i class="fas fa-check-circle"></i> Artikel telah dipublikasikan!
                                        </span>
                                    <?php elseif ($article['status'] == 'pending'): ?>
                                        <span style="color: #f59e0b; font-size: 0.9rem;">
                                            <i class="fas fa-clock"></i> Menunggu review dari guru
                                        </span>
                                    <?php endif; ?>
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