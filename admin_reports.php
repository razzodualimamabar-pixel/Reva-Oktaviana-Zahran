<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: auth_login.php');
    exit;
}

// Overall stats
$stmt = $pdo->query("SELECT COUNT(*) as total_articles, COUNT(CASE WHEN status = 'published' THEN 1 END) as published, COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending FROM articles");
$article_stats = $stmt->fetch();

$stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
$total_users = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) as total FROM categories");
$total_categories = $stmt->fetchColumn();

// Category stats
$stmt = $pdo->query("SELECT category, COUNT(*) as count FROM articles GROUP BY category ORDER BY count DESC");
$categories = $stmt->fetchAll();

// Monthly stats
$stmt = $pdo->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count FROM articles GROUP BY month ORDER BY month DESC LIMIT 6");
$monthly = $stmt->fetchAll();

// Top authors
$stmt = $pdo->query("SELECT author, COUNT(*) as count FROM articles GROUP BY author ORDER BY count DESC LIMIT 5");
$authors = $stmt->fetchAll();

// Detailed articles report
$stmt = $pdo->query("SELECT id, title, author, category, status, created_at FROM articles ORDER BY created_at DESC");
$detailed_articles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Admin</title>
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
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 32px; }
        .stat-card { background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center; }
        .stat-number { font-size: 32px; font-weight: 700; margin-bottom: 8px; }
        .stat-label { color: #64748b; font-size: 14px; }
        .stat-card.primary .stat-number { color: #059669; }
        .stat-card.success .stat-number { color: #10b981; }
        .stat-card.warning .stat-number { color: #f59e0b; }
        .stat-card.info .stat-number { color: #047857; }
        .charts-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px; }
        .card { background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .card-header { padding: 20px; border-bottom: 1px solid #e2e8f0; }
        .card-title { font-size: 18px; font-weight: 600; color: #1e293b; }
        .card-body { padding: 20px; }
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; padding: 12px 16px; text-align: left; font-weight: 600; color: #475569; border-bottom: 1px solid #e2e8f0; }
        td { padding: 12px 16px; border-bottom: 1px solid #f1f5f9; }
        tr:hover { background: #f8fafc; }
        .progress-bar { background: #e5e7eb; height: 8px; border-radius: 4px; overflow: hidden; margin-top: 8px; }
        .progress-fill { background: #059669; height: 100%; transition: width 0.3s; }
        .btn { padding: 10px 20px; background: linear-gradient(135deg, #059669, #047857); color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; }
        .btn:hover { background: linear-gradient(135deg, #047857, #065f46); }
        .text-center { text-align: center; }
        .fade-in { opacity: 0; animation: fadeIn 0.8s ease-in-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .profile-btn { transition: all 0.3s ease; opacity: 0; animation: profileFadeIn 0.5s ease-in-out 0.2s forwards; }
        @keyframes profileFadeIn { from { opacity: 0; transform: translateX(-10px); } to { opacity: 1; transform: translateX(0); } }
        @media (max-width: 768px) {
            .charts-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); }
        }
        @media print {
            .sidebar, .content-header, .btn { display: none !important; }
            .main-content { margin-left: 0 !important; }
            .card { box-shadow: none; border: 1px solid #ddd; }
            body { background: white !important; }
        }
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
                <a href="admin_articles.php" class="nav-item"><i class="fas fa-file-alt"></i> Kelola Artikel</a>
                <a href="admin_users.php" class="nav-item"><i class="fas fa-users"></i> Kelola User</a>
                <a href="admin_categories.php" class="nav-item"><i class="fas fa-folder"></i> Kategori</a>
                <a href="admin_reports.php" class="nav-item active"><i class="fas fa-chart-bar"></i> Laporan</a>
                <a href="public_home.php" class="nav-item"><i class="fas fa-book"></i> Baca Artikel</a>
            </nav>
        </div>
        
        <div class="main-content">
            <div class="content-header" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1>Laporan E-Mading</h1>
                    <p style="color: #718096; margin-top: 0.5rem;">Analisis dan statistik sistem E-Mading</p>
                    <p style="color: #059669; font-size: 0.9rem; margin-top: 0.25rem;">Total: <?= count($detailed_articles) ?> artikel | Penulis: <?= count($authors) ?> orang | Terakhir update: <?= date('d M Y H:i') ?></p>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <a href="profile.php" class="profile-btn" style="color: #64748b; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s; background: #f1f5f9;"><i class="fas fa-user-cog"></i> Profil</a>
                    <a href="logout.php" style="color: #64748b; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s; background: #f1f5f9;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
            
            <div class="content-body">
        
        <div class="stats-grid">
            <div class="stat-card primary">
                <div class="stat-number"><?= $article_stats['total_articles'] ?? 0 ?></div>
                <div class="stat-label">Total Artikel</div>
            </div>
            <div class="stat-card success">
                <div class="stat-number"><?= $article_stats['published'] ?? 0 ?></div>
                <div class="stat-label">Artikel Dipublikasi</div>
            </div>
            <div class="stat-card warning">
                <div class="stat-number"><?= $article_stats['pending'] ?? 0 ?></div>
                <div class="stat-label">Menunggu Review</div>
            </div>
            <div class="stat-card info">
                <div class="stat-number"><?= $total_users ?></div>
                <div class="stat-label">Total Pengguna</div>
            </div>
        </div>
        
        <div class="charts-grid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Artikel per Kategori</h3>
                </div>
                <div class="card-body">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Kategori</th>
                                    <th>Jumlah</th>
                                    <th>Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $total = array_sum(array_column($categories, 'count'));
                                foreach($categories as $cat): 
                                    $percentage = $total > 0 ? ($cat['count'] / $total) * 100 : 0;
                                ?>
                                <tr>
                                    <td><strong><?= ucfirst(htmlspecialchars($cat['category'])) ?></strong></td>
                                    <td><?= $cat['count'] ?></td>
                                    <td>
                                        <?= number_format($percentage, 1) ?>%
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: <?= $percentage ?>%"></div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Penulis Terpopuler</h3>
                </div>
                <div class="card-body">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Penulis</th>
                                    <th>Artikel</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($authors as $author): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($author['author']) ?></strong></td>
                                    <td><?= $author['count'] ?> artikel</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Detail Semua Artikel</h3>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table id="articlesTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Artikel</th>
                                <th>Penulis</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tanggal Dibuat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($detailed_articles as $index => $article): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><strong><?= htmlspecialchars($article['title']) ?></strong></td>
                                <td><?= htmlspecialchars($article['author']) ?></td>
                                <td><?= ucfirst(htmlspecialchars($article['category'])) ?></td>
                                <td>
                                    <span style="padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 500; 
                                        background: <?= $article['status'] == 'published' ? '#dcfce7' : ($article['status'] == 'pending' ? '#fef3c7' : '#f3f4f6') ?>;
                                        color: <?= $article['status'] == 'published' ? '#166534' : ($article['status'] == 'pending' ? '#92400e' : '#374151') ?>">
                                        <?= ucfirst($article['status']) ?>
                                    </span>
                                </td>
                                <td><?= date('d M Y H:i', strtotime($article['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Publikasi per Bulan</h3>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Bulan</th>
                                <th>Artikel Dipublikasi</th>
                                <th>Trend</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($monthly as $index => $month): ?>
                            <tr>
                                <td><strong><?= date('M Y', strtotime($month['month'] . '-01')) ?></strong></td>
                                <td><?= $month['count'] ?> artikel</td>
                                <td>
                                    <?php if ($index < count($monthly) - 1): ?>
                                        <?php $prev = $monthly[$index + 1]['count']; ?>
                                        <?php if ($month['count'] > $prev): ?>
                                            <span style="color: #10b981;">↗ Naik</span>
                                        <?php elseif ($month['count'] < $prev): ?>
                                            <span style="color: #ef4444;">↘ Turun</span>
                                        <?php else: ?>
                                            <span style="color: #64748b;">→ Stabil</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span style="color: #64748b;">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
                <div class="text-center" style="margin-top: 32px;">
                    <button onclick="window.print()" class="btn"><i class="fas fa-print"></i> Cetak PDF</button>
                    <button onclick="exportToWord()" class="btn" style="margin-left: 10px; background: linear-gradient(135deg, #2563eb, #1d4ed8);"><i class="fas fa-file-word"></i> Export Word</button>
                    <button onclick="exportToExcel()" class="btn" style="margin-left: 10px; background: linear-gradient(135deg, #059669, #047857);"><i class="fas fa-file-excel"></i> Export Excel</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        function exportToWord() {
            const content = document.documentElement.outerHTML;
            const blob = new Blob(['\ufeff', content], {
                type: 'application/msword'
            });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'Laporan_E-Mading_' + new Date().toISOString().slice(0,10) + '.doc';
            link.click();
            URL.revokeObjectURL(url);
        }
        
        function exportToExcel() {
            const table = document.getElementById('articlesTable');
            const wb = XLSX.utils.table_to_book(table, {sheet: 'Laporan Artikel'});
            XLSX.writeFile(wb, 'Laporan_E-Mading_' + new Date().toISOString().slice(0,10) + '.xlsx');
        }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
</body>
</html>