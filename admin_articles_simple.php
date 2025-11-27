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
<html>
<head>
    <title>Kelola Artikel</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        button { padding: 5px; margin: 2px; }
    </style>
</head>
<body>
    <h1>Kelola Artikel</h1>
    <a href="admin_panel.php">← Kembali ke Dashboard</a>
    
    <h3>Daftar Artikel</h3>
    <table>
        <tr>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
        <?php foreach($articles as $article): ?>
        <tr>
            <td><?= htmlspecialchars($article['title']) ?></td>
            <td><?= htmlspecialchars($article['author']) ?></td>
            <td><?= htmlspecialchars($article['category']) ?></td>
            <td><?= htmlspecialchars($article['status'] ?? 'published') ?></td>
            <td><?= date('d M Y', strtotime($article['created_at'])) ?></td>
            <td>
                <?php if (($article['status'] ?? 'published') != 'published'): ?>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $article['id'] ?>">
                    <button type="submit" name="publish">Publikasi</button>
                </form>
                <?php endif; ?>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $article['id'] ?>">
                    <button type="submit" name="delete" onclick="return confirm('Hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>