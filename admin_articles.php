<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: auth_login.php');
    exit;
}

if ($_POST) {
    if (isset($_POST['delete'])) {
        $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
        $stmt->execute([$_POST['id']]);
    }
    if (isset($_POST['publish'])) {
        $stmt = $pdo->prepare("UPDATE articles SET status = 'published' WHERE id = ?");
        $stmt->execute([$_POST['id']]);
    }
}

$stmt = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC");
$articles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Artikel - Admin</title>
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
        .nav-item:hover { background: #047857; color: white; }
        .nav-item.active { background: #047857; color: white; }
        .nav-item i { width: 20px; margin-right: 1rem; }
        .main-content { margin-left: 280px; flex: 1; background: #f7fafc; min-height: 100vh; }
        .content-header { background: white; padding: 2rem; }
        .content-body { padding: 2rem; }
        .card { background: white; border-radius: 10px; padding: 2rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 2rem; }
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; padding: 12px 16px; text-align: left; font-weight: 600; color: #475569; border-bottom: 1px solid #e2e8f0; }
        td { padding: 12px 16px; border-bottom: 1px solid #f1f5f9; }
        tr:hover { background: #f8fafc; }
        .status { padding: 4px 8px; border-radius: 6px; font-size: 12px; font-weight: 500; }
        .status.published { background: #dcfce7; color: #166534; }
        .status.pending { background: #fef3c7; color: #92400e; }
        .status.draft { background: #e5e7eb; color: #374151; }
        .status.verified { background: #dbeafe; color: #1e40af; }
        .btn { padding: 6px 12px; border: none; border-radius: 6px; font-size: 12px; font-weight: 500; cursor: pointer; transition: all 0.2s; }
        .btn-success { background: linear-gradient(135deg, #059669, #047857); color: white; }
        .btn-success:hover { background: linear-gradient(135deg, #047857, #065f46); }
        .btn-danger { background: #ef4444; color: white; }
        .btn-danger:hover { background: #dc2626; }
        .btn-group { display: flex; gap: 4px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center; }
        .stat-number { font-size: 24px; font-weight: 700; color: #1e293b; }
        .stat-label { color: #64748b; font-size: 14px; margin-top: 4px; }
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
                <p style="color: #d1fae5; font-size: 0.9rem; margin-top: 0.5rem;"><?= htmlspecialchars($_SESSION['username']) ?></p>
            </div>
            <nav class="sidebar-nav">
                <a href="admin_panel.php" class="nav-item"><i class="fas fa-home"></i> Dashboard</a>
                <a href="admin_articles.php" class="nav-item active"><i class="fas fa-file-alt"></i> Kelola Artikel</a>
                <a href="admin_users.php" class="nav-item"><i class="fas fa-users"></i> Kelola User</a>
                <a href="admin_categories.php" class="nav-item"><i class="fas fa-folder"></i> Kategori</a>
                <a href="admin_reports.php" class="nav-item"><i class="fas fa-chart-bar"></i> Laporan</a>
                <a href="public_home.php" class="nav-item"><i class="fas fa-book"></i> Baca Artikel</a>
            </nav>
        </div>
        
        <div class="main-content">
            <div class="content-header" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1>Kelola Artikel</h1>
                    <p style="color: #718096; margin-top: 0.5rem;">Kelola semua artikel yang ada di sistem</p>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <a href="profile.php" class="profile-btn" style="color: #64748b; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s; background: #f1f5f9;"><i class="fas fa-user-cog"></i> Profil</a>
                    <a href="logout.php" style="color: #64748b; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s; background: #f1f5f9;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
            
            <div class="content-body">
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?= count($articles) ?></div>
                <div class="stat-label">Total Artikel</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= count(array_filter($articles, fn($a) => ($a['status'] ?? 'published') == 'published')) ?></div>
                <div class="stat-label">Dipublikasi</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= count(array_filter($articles, fn($a) => ($a['status'] ?? 'published') == 'pending')) ?></div>
                <div class="stat-label">Menunggu Review</div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Daftar Artikel</h2>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($articles as $article): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($article['title']) ?></strong></td>
                            <td><?= htmlspecialchars($article['author']) ?></td>
                            <td><?= ucfirst(htmlspecialchars($article['category'])) ?></td>
                            <td>
                                <span class="status <?= $article['status'] ?? 'published' ?>">
                                    <?= ucfirst($article['status'] ?? 'published') ?>
                                </span>
                            </td>
                            <td><?= date('d M Y', strtotime($article['created_at'])) ?></td>
                            <td>
                                <div class="btn-group">
                                    <?php if (($article['status'] ?? 'published') != 'published'): ?>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= $article['id'] ?>">
                                        <button type="submit" name="publish" class="btn btn-success">Publikasi</button>
                                    </form>
                                    <?php endif; ?>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= $article['id'] ?>">
                                        <button type="submit" name="delete" class="btn btn-danger" onclick="return confirm('Yakin hapus artikel ini?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
            </div>
        </div>
    </div>
</body>
</html>