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
    if (isset($_POST['add_category'])) {
        $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->execute([$_POST['name'], $_POST['description']]);
    }
    if (isset($_POST['delete_category'])) {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$_POST['category_id']]);
    }
}

$stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Kategori</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        input, button { padding: 5px; margin: 2px; }
        .form { background: #f9f9f9; padding: 15px; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>Kelola Kategori</h1>
    <a href="admin_panel.php">← Kembali ke Dashboard</a>
    
    <div class="form">
        <h3>Tambah Kategori</h3>
        <form method="POST">
            <input type="text" name="name" placeholder="Nama Kategori" required>
            <input type="text" name="description" placeholder="Deskripsi">
            <button type="submit" name="add_category">Tambah</button>
        </form>
    </div>
    
    <h3>Daftar Kategori</h3>
    <table>
        <tr>
            <th>Nama</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
        <?php foreach($categories as $cat): ?>
        <tr>
            <td><?= htmlspecialchars($cat['name']) ?></td>
            <td><?= htmlspecialchars($cat['description']) ?></td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="category_id" value="<?= $cat['id'] ?>">
                    <button type="submit" name="delete_category" onclick="return confirm('Hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>