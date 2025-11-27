<?php
require_once '../config.php';

$upload_error = '';

if ($_POST) {
    if (isset($_POST['add'])) {
        $image_path = null;
        
        // Handle file upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $upload_dir = '../uploads/';
            $file_size = $_FILES['image']['size'];
            $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $max_size = 5 * 1024 * 1024; // 5MB
            
            if (!in_array($file_extension, $allowed_extensions)) {
                $upload_error = 'Format file tidak didukung. Gunakan JPG, PNG, GIF, atau WEBP.';
            } elseif ($file_size > $max_size) {
                $upload_error = 'Ukuran file terlalu besar. Maksimal 5MB.';
            } else {
                $new_filename = uniqid() . '.' . $file_extension;
                $upload_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $image_path = 'uploads/' . $new_filename;
                } else {
                    $upload_error = 'Gagal mengupload file.';
                }
            }
        } elseif (isset($_FILES['image']) && $_FILES['image']['error'] != 4) {
            $upload_error = 'Terjadi kesalahan saat upload file.';
        }
        
        if (empty($upload_error)) {
            $stmt = $pdo->prepare("INSERT INTO articles (title, content, author, category, image, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$_POST['title'], $_POST['content'], $_POST['author'], $_POST['category'], $image_path]);
            header('Location: articles.php?success=1');
            exit;
        }
    }
    if (isset($_POST['delete'])) {
        $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        header('Location: articles.php?deleted=1');
        exit;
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
    <title>Kelola Artikel - E-Mading</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="dashboard">
    <header class="header">
        <div class="container">
            <h1 class="logo">E-Mading</h1>
            <nav class="nav">
                <a href="index.php">Dashboard</a>
                <a href="../index.php">Website</a>
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <h2>Kelola Media Informasi Sekolah</h2>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="success-alert" style="background: #10b981; color: white; padding: 1rem; border-radius: 8px; margin: 1rem 0; animation: slideInDown 0.6s ease-out, pulse 2s ease-in-out infinite; box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);">
                    ✓ Artikel berhasil ditambahkan!
                </div>
            <?php endif; ?>
            
            <?php if (!empty($upload_error)): ?>
                <div class="error-alert" style="background: #ef4444; color: white; padding: 1rem; border-radius: 8px; margin: 1rem 0; animation: slideInDown 0.6s ease-out, shake 0.5s ease-in-out; box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);">
                    ❌ <?= $upload_error ?>
                </div>
            <?php endif; ?>

            <div class="form-container" style="background: white; padding: 2rem; border-radius: 15px; margin-bottom: 2rem; animation: slideInScale 0.8s ease-out;">
                <h3 style="animation: slideInLeft 1s ease-out; margin-bottom: 1.5rem; color: #059669;">Tambah Konten Baru</h3>
                <form method="POST" enctype="multipart/form-data" class="animated-form">
                    <div class="form-group">
                        <label>Judul</label>
                        <input type="text" name="title" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category" class="form-select">
                            <option value="pengumuman">Pengumuman</option>
                            <option value="kegiatan">Kegiatan</option>
                            <option value="lomba">Lomba</option>
                            <option value="prestasi">Prestasi</option>
                            <option value="kreativitas">Karya Siswa</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Penulis</label>
                        <input type="text" name="author" required>
                    </div>
                    <div class="form-group">
                        <label>📷 Gambar Artikel (Opsional)</label>
                        <input type="file" name="image" accept="image/*" class="file-input">
                        <small style="color: #666; font-size: 0.8rem;">Format: JPG, PNG, GIF, WEBP (Max: 5MB)</small>
                    </div>
                    <div class="form-group">
                        <label>Konten</label>
                        <textarea name="content" rows="6" required></textarea>
                    </div>
                    <button type="submit" name="add" class="btn btn-success btn-animated">📝 Publikasikan</button>
                </form>
            </div>

            <div class="table-container" style="background: white; padding: 2rem; border-radius: 15px; animation: slideInScale 1s ease-out;">
                <h3 style="animation: slideInRight 1.2s ease-out; margin-bottom: 1.5rem; color: #059669;">Daftar Konten</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($articles as $article): ?>
                        <tr>
                            <td>
                                <?php if ($article['image']): ?>
                                    <img src="../<?= $article['image'] ?>" alt="Gambar" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                                <?php else: ?>
                                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #059669, #047857); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem;">📷</div>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($article['title']) ?></td>
                            <td><span style="background: #059669; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;"><?= $article['category'] ?? 'artikel' ?></span></td>
                            <td><?= htmlspecialchars($article['author']) ?></td>
                            <td><?= date('d M Y', strtotime($article['created_at'])) ?></td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="id" value="<?= $article['id'] ?>">
                                    <button type="submit" name="delete" class="btn btn-delete" style="background: #ef4444; font-size: 0.8rem; padding: 0.5rem;" onclick="return confirm('Hapus artikel?')">🗑️ Hapus</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>