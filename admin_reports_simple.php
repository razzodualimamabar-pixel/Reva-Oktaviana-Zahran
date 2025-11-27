<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: auth_login.php');
    exit;
}

// Stats
$stmt = $pdo->query("SELECT COUNT(*) as total FROM articles");
$total_articles = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
$total_users = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT category, COUNT(*) as count FROM articles GROUP BY category");
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .stats { background: #f9f9f9; padding: 15px; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>Laporan E-Mading</h1>
    <a href="admin_panel.php">← Kembali ke Dashboard</a>
    
    <div class="stats">
        <h3>Statistik Umum</h3>
        <p>Total Artikel: <?= $total_articles ?></p>
        <p>Total User: <?= $total_users ?></p>
    </div>
    
    <h3>Artikel per Kategori</h3>
    <table>
        <tr>
            <th>Kategori</th>
            <th>Jumlah Artikel</th>
        </tr>
        <?php foreach($categories as $cat): ?>
        <tr>
            <td><?= htmlspecialchars($cat['category']) ?></td>
            <td><?= $cat['count'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>