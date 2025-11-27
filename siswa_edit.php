<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'] ?? 0;

// Get article
$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ? AND author = ?");
$stmt->execute([$id, $_SESSION['username']]);
$article = $stmt->fetch();

if (!$article) {
    header('Location: siswa_articles.php?error=not_found');
    exit;
}

// Only allow editing draft and pending articles
if ($article['status'] == 'published') {
    header('Location: siswa_articles.php?error=published');
    exit;
}

// Get categories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll();

if ($_POST) {
    $image_path = $article['image']; // Keep existing image by default
    
    // Handle file upload dari komputer
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $upload_dir = 'uploads/';
        
        $file_extension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $upload_path)) {
                $image_path = $upload_path;
            }
        }
    }
    
    $status = isset($_POST['save_draft']) ? 'draft' : 'pending';
    $stmt = $pdo->prepare("UPDATE articles SET title = ?, content = ?, category = ?, image = ?, status = ? WHERE id = ? AND author = ?");
    $stmt->execute([$_POST['title'], $_POST['content'], $_POST['category'], $image_path, $status, $id, $_SESSION['username']]);
    
    $message = $status == 'draft' ? 'Artikel berhasil disimpan sebagai draft' : 'Artikel berhasil diperbarui dan dikirim untuk verifikasi';
    header('Location: siswa_articles.php?message=' . urlencode($message));
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Artikel - Panel Siswa</title>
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
        .btn { display: inline-block; padding: 0.75rem 1.5rem; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; margin: 0.25rem; border: none; cursor: pointer; }
        .btn-green { background: linear-gradient(135deg, #059669, #047857); }
        .btn-gray { background: #6b7280; }
        .btn-red { background: #ef4444; }
        .card { background: white; border-radius: 10px; padding: 2rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #374151; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px; }
        .profile-btn { transition: all 0.3s ease; opacity: 0; animation: profileFadeIn 0.5s ease-in-out 0.2s forwards; }
        @keyframes profileFadeIn { from { opacity: 0; transform: translateX(-10px); } to { opacity: 1; transform: translateX(0); } }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <div class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-user-graduate"></i> Panel Siswa</h2>
                <p style="color: #a0aec0; font-size: 0.9rem; margin-top: 0.5rem;"><?= htmlspecialchars($_SESSION['username']) ?></p>
            </div>
            <nav class="sidebar-nav">
                <a href="siswa_panel.php" class="nav-item"><i class="fas fa-home"></i> Dashboard</a>
                <a href="siswa_create.php" class="nav-item"><i class="fas fa-edit"></i> Tulis Artikel</a>
                <a href="siswa_articles.php" class="nav-item active"><i class="fas fa-file-alt"></i> Artikel Saya</a>
                <a href="public_home.php" class="nav-item"><i class="fas fa-book"></i> Baca Artikel</a>
            </nav>
        </div>
        
        <div class="main-content">
            <div class="content-header" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1>Edit Artikel</h1>
                    <p style="color: #718096; margin-top: 0.5rem;">Edit artikel Anda sebelum dipublikasi</p>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <a href="profile.php" class="profile-btn" style="color: #64748b; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s; background: #f1f5f9;"><i class="fas fa-user-cog"></i> Profil</a>
                    <a href="logout.php" style="color: #64748b; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s; background: #f1f5f9;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
            
            <div class="content-body">
                <div class="card" style="max-width: 900px; margin: 0 auto;">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label><i class="fas fa-edit"></i> Judul Artikel</label>
                            <input type="text" name="title" required value="<?= htmlspecialchars($article['title']) ?>">
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-folder"></i> Kategori</label>
                            <select name="category" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?= $cat['name'] ?>" <?= $article['category'] == $cat['name'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-image"></i> Gambar Artikel</label>
                            <?php if ($article['image']): ?>
                                <div style="margin-bottom: 1rem; padding: 1rem; background: #f8fafc; border-radius: 8px;">
                                    <p style="color: #6b7280; margin-bottom: 0.5rem; font-weight: 600;">Gambar saat ini:</p>
                                    <img src="<?= $article['image'] ?>" style="max-width: 200px; max-height: 200px; border-radius: 8px; object-fit: cover; border: 2px solid #e5e7eb;">
                                    <p style="color: #9ca3af; font-size: 0.8rem; margin-top: 0.5rem;"><?= basename($article['image']) ?></p>
                                </div>
                            <?php endif; ?>
                            <div style="border: 2px dashed #e5e7eb; border-radius: 8px; padding: 2rem; text-align: center; background: #f8fafc;">
                                <input type="file" name="image_file" accept="image/*" id="imageFile" style="display: none;" onchange="previewImage(this)">
                                <div id="imagePreview" style="margin-bottom: 1rem;"></div>
                                <i class="fas fa-cloud-upload-alt" style="font-size: 3rem; color: #d1d5db; margin-bottom: 1rem;"></i>
                                <p style="color: #6b7280; margin-bottom: 1rem;">Pilih gambar baru dari komputer Anda untuk mengganti gambar saat ini</p>
                                <button type="button" onclick="document.getElementById('imageFile').click()" class="btn btn-green">
                                    <i class="fas fa-upload"></i> <?= $article['image'] ? 'Ganti Gambar' : 'Upload Gambar' ?>
                                </button>
                                <p style="color: #9ca3af; font-size: 0.9rem; margin-top: 1rem;">Format yang didukung: JPG, JPEG, PNG, GIF, WEBP</p>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-scroll"></i> Konten Artikel</label>
                            <textarea name="content" rows="15" required><?= htmlspecialchars($article['content']) ?></textarea>
                        </div>
                        
                        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                            <button type="submit" class="btn btn-green"><i class="fas fa-save"></i> Simpan & Kirim Review</button>
                            <button type="submit" name="save_draft" class="btn btn-gray"><i class="fas fa-clipboard"></i> Simpan Draft</button>
                            <a href="siswa_articles.php" class="btn btn-red"><i class="fas fa-times"></i> Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = '<img src="' + e.target.result + '" style="max-width: 200px; max-height: 200px; border-radius: 8px; object-fit: cover;">';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>