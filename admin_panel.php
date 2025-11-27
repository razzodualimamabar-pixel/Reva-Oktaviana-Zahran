<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: index.php');
    exit;
}

// Handle article publication
if ($_POST) {
    if (isset($_POST['publish_article'])) {
        $stmt = $pdo->prepare("UPDATE articles SET status = 'published' WHERE id = ?");
        $stmt->execute([$_POST['article_id']]);
    }
    if (isset($_POST['reject_article'])) {
        $stmt = $pdo->prepare("UPDATE articles SET status = 'draft' WHERE id = ?");
        $stmt->execute([$_POST['article_id']]);
    }
}

// Get verified articles waiting for publication
$stmt = $pdo->query("SELECT * FROM articles WHERE status = 'verified' ORDER BY created_at DESC");
$verified_articles = $stmt->fetchAll();

// Get statistics
$stmt = $pdo->query("SELECT COUNT(*) as count FROM articles WHERE status = 'pending'");
$pending_count = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM articles WHERE status = 'verified'");
$verified_count = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM articles WHERE status = 'published'");
$published_count = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
$users_count = $stmt->fetch()['count'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - E-Mading</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; overflow-x: hidden; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8fafc; margin: 0; padding: 0; }
        .dashboard-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 280px; background: #065f46; color: white; position: fixed; top: 0; left: 0; height: 100%; overflow: hidden; z-index: 9999; }
        .sidebar-header { padding: 2rem 1.5rem; border-bottom: 1px solid #047857; }
        .sidebar-nav { padding: 1rem 0; }
        .nav-item { display: block; padding: 1rem 1.5rem; color: #d1fae5; text-decoration: none; transition: all 0.3s; }
        .nav-item:hover, .nav-item.active { background: #047857; color: white; }
        .nav-item i { width: 20px; margin-right: 1rem; }
        .main-content { margin-left: 280px; flex: 1; background: #f7fafc; min-height: 100vh; }
        .content-header { background: white; padding: 2rem; }
        .content-body { padding: 2rem; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: white; padding: 2rem; border-radius: 10px; text-align: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .btn { display: inline-block; padding: 0.75rem 1.5rem; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; margin: 0.25rem; border: none; cursor: pointer; }
        .btn-green { background: linear-gradient(135deg, #059669, #047857); }
        .btn-red { background: #ef4444; }
        .btn-blue { background: linear-gradient(135deg, #059669, #047857); }
        .btn-purple { background: linear-gradient(135deg, #10b981, #059669); }
        .card { background: white; border-radius: 10px; padding: 2rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .article-item { border: 1px solid #e2e8f0; padding: 1.5rem; margin-bottom: 1rem; border-radius: 10px; border-left: 4px solid #10b981; }
        .fade-in { opacity: 0; animation: fadeIn 0.8s ease-in-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .profile-btn { transition: all 0.3s ease; opacity: 0; animation: profileFadeIn 0.5s ease-in-out 0.2s forwards; }
        @keyframes profileFadeIn { from { opacity: 0; transform: translateX(-10px); } to { opacity: 1; transform: translateX(0); } }
    </style>
</head>
<body>
    <div class="dashboard-layout fade-in">
        <div class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-user-shield"></i> Panel Admin</h2>
                <p style="color: #a0aec0; font-size: 0.9rem; margin-top: 0.5rem;"><?= htmlspecialchars($_SESSION['username']) ?></p>
            </div>
            <nav class="sidebar-nav">
                <a href="admin_panel.php" class="nav-item active"><i class="fas fa-home"></i> Dashboard</a>
                <a href="admin_articles.php" class="nav-item"><i class="fas fa-file-alt"></i> Kelola Artikel</a>
                <a href="admin_users.php" class="nav-item"><i class="fas fa-users"></i> Kelola User</a>
                <a href="admin_categories.php" class="nav-item"><i class="fas fa-folder"></i> Kategori</a>
                <a href="admin_reports.php" class="nav-item"><i class="fas fa-chart-bar"></i> Laporan</a>
                <a href="public_home.php?from_panel=admin" class="nav-item"><i class="fas fa-book"></i> Baca Artikel</a>
            </nav>
        </div>
        
        <div class="main-content">
            <div class="content-header" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1>Dashboard Admin</h1>
                    <p style="color: #718096; margin-top: 0.5rem;">Publikasi artikel yang telah diverifikasi guru dan kelola sistem</p>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <a href="profile.php" class="profile-btn" style="color: #64748b; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s; background: #f1f5f9;"><i class="fas fa-user-cog"></i> Profil</a>
                    <a href="logout.php" style="color: #64748b; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s; background: #f1f5f9;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
            
            <div class="content-body">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div style="font-size: 2rem; margin-bottom: 0.5rem; color: #f59e0b;"><i class="fas fa-clock"></i></div>
                        <h3 style="color: #f59e0b; margin-bottom: 0.5rem;">Menunggu Guru</h3>
                        <p style="font-size: 2.5rem; font-weight: bold; color: #f59e0b;"><?= $pending_count ?></p>
                    </div>
                    <div class="stat-card">
                        <div style="font-size: 2rem; margin-bottom: 0.5rem; color: #10b981;"><i class="fas fa-check-circle"></i></div>
                        <h3 style="color: #10b981; margin-bottom: 0.5rem;">Siap Publikasi</h3>
                        <p style="font-size: 2.5rem; font-weight: bold; color: #10b981;"><?= $verified_count ?></p>
                    </div>
                    <div class="stat-card">
                        <div style="font-size: 2rem; margin-bottom: 0.5rem; color: #3b82f6;"><i class="fas fa-globe"></i></div>
                        <h3 style="color: #3b82f6; margin-bottom: 0.5rem;">Dipublikasi</h3>
                        <p style="font-size: 2.5rem; font-weight: bold; color: #3b82f6;"><?= $published_count ?></p>
                    </div>
                    <div class="stat-card">
                        <div style="font-size: 2rem; margin-bottom: 0.5rem; color: #8b5cf6;"><i class="fas fa-users"></i></div>
                        <h3 style="color: #8b5cf6; margin-bottom: 0.5rem;">Total User</h3>
                        <p style="font-size: 2.5rem; font-weight: bold; color: #8b5cf6;"><?= $users_count ?></p>
                    </div>
                </div>


            </div>
        </div>
    </div>
</body>
</html>