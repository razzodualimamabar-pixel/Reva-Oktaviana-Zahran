<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
    header('Location: index.php');
    exit;
}

// Get my articles
$stmt = $pdo->prepare("SELECT * FROM articles WHERE author = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['username']]);
$my_articles = $stmt->fetchAll();


?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Siswa - E-Mading</title>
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

        .btn { display: inline-block; padding: 0.75rem 1.5rem; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; margin: 0.25rem; }
        .btn-green { background: linear-gradient(135deg, #059669, #047857); }
        .btn-blue { background: linear-gradient(135deg, #059669, #047857); }
        .btn-purple { background: linear-gradient(135deg, #10b981, #059669); }
        .card { background: white; border-radius: 10px; padding: 2rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        .table th, .table td { padding: 1rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
        .table th { background: #f7fafc; font-weight: 600; }
        .status-badge { padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; color: white; }
        .status-published { background: #10b981; }
        .status-pending { background: #f59e0b; }
        .status-draft { background: #6b7280; }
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
                <h2><i class="fas fa-user-graduate"></i> Panel Siswa</h2>
                <p style="color: #d1fae5; font-size: 0.9rem; margin-top: 0.5rem;"><?= htmlspecialchars($_SESSION['username']) ?></p>
            </div>
            <nav class="sidebar-nav">
                <a href="siswa_panel.php" class="nav-item active"><i class="fas fa-home"></i> Dashboard</a>
                <a href="siswa_create.php" class="nav-item"><i class="fas fa-edit"></i> Tulis Artikel</a>
                <a href="siswa_articles.php" class="nav-item"><i class="fas fa-file-alt"></i> Artikel Saya</a>
                <a href="public_home.php?from_panel=siswa" class="nav-item"><i class="fas fa-book"></i> Baca Artikel</a>
            </nav>
        </div>
        
        <div class="main-content">
            <div class="content-header" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1>Dashboard Siswa</h1>
                    <p style="color: #718096; margin-top: 0.5rem;">Selamat datang kembali! Kelola artikel dan aktivitas Anda di sini.</p>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <a href="profile.php" class="profile-btn" style="color: #64748b; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s; background: #f1f5f9;"><i class="fas fa-user-cog"></i> Profil</a>
                    <a href="logout.php" style="color: #64748b; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s; background: #f1f5f9;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
            
            <div class="content-body">
                <?php if (isset($_GET['message'])): ?>
                    <div style="background: linear-gradient(135deg, #059669, #047857); color: white; padding: 1rem; border-radius: 10px; margin-bottom: 2rem; text-align: center;">
                        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['message']) ?>
                    </div>
                <?php endif; ?>
                

                


                <div class="card">
                    <h3><i class="fas fa-file-alt"></i> Artikel Terbaru Saya</h3>
                    <?php if (count($my_articles) == 0): ?>
                        <div style="text-align: center; padding: 3rem;">
                            <div style="font-size: 3rem; margin-bottom: 1rem; color: #a0aec0;"><i class="fas fa-edit"></i></div>
                            <h4 style="color: #718096; margin-bottom: 1rem;">Belum Ada Artikel</h4>
                            <p style="color: #a0aec0; margin-bottom: 2rem;">Mulai berbagi cerita dan pengalaman Anda!</p>
                            <a href="siswa_create.php" class="btn btn-green"><i class="fas fa-edit"></i> Tulis Artikel Pertama</a>
                        </div>
                    <?php else: ?>
                        <table class="table">
                            <thead>
                                <tr><th>Judul</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach(array_slice($my_articles, 0, 5) as $article): ?>
                                <tr>
                                    <td><?= htmlspecialchars($article['title']) ?></td>
                                    <td>
                                        <span class="status-badge <?= 'status-' . $article['status'] ?>">
                                            <?= $article['status'] == 'published' ? 'Published' : ($article['status'] == 'pending' ? 'Pending' : 'Draft') ?>
                                        </span>
                                    </td>
                                    <td><?= date('d M Y', strtotime($article['created_at'])) ?></td>
                                    <td>
                                        <a href="read.php?id=<?= $article['id'] ?>" class="btn btn-purple" style="font-size: 0.8rem; padding: 0.5rem 1rem;"><i class="fas fa-eye"></i> Lihat</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php if (count($my_articles) > 5): ?>
                        <div style="text-align: center; margin-top: 1rem;">
                            <a href="siswa_articles.php" class="btn btn-blue">Lihat Semua Artikel</a>
                        </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>