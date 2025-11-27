<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}

// Get statistics
$stmt = $pdo->query("SELECT 
    COUNT(*) as total_articles,
    COUNT(CASE WHEN status = 'published' THEN 1 END) as published,
    COUNT(CASE WHEN status = 'draft' THEN 1 END) as drafts,
    COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending
    FROM articles");
$stats = $stmt->fetch();

$stmt = $pdo->query("SELECT category, COUNT(*) as count FROM articles WHERE status = 'published' GROUP BY category ORDER BY count DESC");
$categories = $stmt->fetchAll();

$stmt = $pdo->query("SELECT 
    DATE_FORMAT(created_at, '%Y-%m') as month,
    COUNT(*) as count 
    FROM articles 
    WHERE status = 'published' 
    GROUP BY month 
    ORDER BY month DESC 
    LIMIT 6");
$monthly = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Aktivitas - E-Mading</title>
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
                <a href="moderation.php">Moderasi</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <div class="dashboard-header">
                <h2><i class="fas fa-bar-chart"></i> Laporan Aktivitas E-Mading</h2>
                <p>Statistik dan analisis konten per bulan/kategori</p>
            </div>

            <!-- Overall Stats -->
            <div class="grid" style="margin-bottom: 2rem;">
                <div class="card">
                    <div class="card-content">
                        <h3><i class="fas fa-memo"></i> Total Artikel</h3>
                        <p style="font-size: 2.5rem; font-weight: bold; color: #1e40af;"><?= $stats['total_articles'] ?></p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-content">
                        <h3><i class="fas fa-check-mark-button"></i> Dipublikasi</h3>
                        <p style="font-size: 2.5rem; font-weight: bold; color: #10b981;"><?= $stats['published'] ?></p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-content">
                        <h3><i class="fas fa-clock"></i> Pending</h3>
                        <p style="font-size: 2.5rem; font-weight: bold; color: #f59e0b;"><?= $stats['pending'] ?></p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-content">
                        <h3><i class="fas fa-clipboard"></i> Draft</h3>
                        <p style="font-size: 2.5rem; font-weight: bold; color: #6b7280;"><?= $stats['drafts'] ?></p>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <!-- Category Report -->
                <div style="background: white; padding: 2rem; border-radius: 15px;">
                    <h3><i class="fas fa-bar-chart"></i> Artikel per Kategori</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th>Jumlah</th>
                                <th>Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($categories as $cat): ?>
                            <tr>
                                <td><?= ucfirst($cat['category']) ?></td>
                                <td><?= $cat['count'] ?></td>
                                <td><?= round(($cat['count'] / $stats['published']) * 100, 1) ?>%</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Monthly Report -->
                <div style="background: white; padding: 2rem; border-radius: 15px;">
                    <h3><i class="fas fa-date"></i> Publikasi per Bulan</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Bulan</th>
                                <th>Artikel</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($monthly as $month): ?>
                            <tr>
                                <td><?= date('M Y', strtotime($month['month'] . '-01')) ?></td>
                                <td><?= $month['count'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div style="text-align: center; margin-top: 2rem;">
                <button onclick="window.print()" class="btn"><i class="fas fa-print"></i> Cetak Laporan</button>
                <a href="export_excel.php" class="btn btn-success"><i class="fas fa-bar-chart"></i> Export Excel</a>
            </div>
        </div>
    </main>
</body>
</html>