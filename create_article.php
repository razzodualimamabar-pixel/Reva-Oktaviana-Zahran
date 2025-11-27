<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_POST) {
    $image_path = '';
    $upload_success = false;
    
    // Prioritas 1: Handle file upload dari komputer
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $upload_dir = 'uploads/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $upload_path)) {
                $image_path = $upload_path;
                $upload_success = true;
            }
        }
    } 
    // Prioritas 2: Gunakan URL jika tidak ada file upload
    elseif (!empty($_POST['image'])) {
        $image_path = $_POST['image'];
        $upload_success = true;
    }
    
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("INSERT INTO articles (title, content, author, category, image, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$title, $content, $_SESSION['username'], $category, $image_path, $status]);
    
    header('Location: my_articles.php?success=1');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tulis Artikel - E-Mading</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="dashboard">
    <header class="header">
        <div class="container">
            <h1 class="logo">E-Mading</h1>
            <nav class="nav">
                <a href="dashboard_user.php">Dashboard</a>
                <a href="my_articles.php">Artikel Saya</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <div style="background: white; padding: 2rem; border-radius: 15px; max-width: 800px; margin: 0 auto;">
                <h2><i class="fas fa-edit"></i> Tulis Artikel Baru</h2>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Judul Artikel</label>
                        <input type="text" name="title" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Kategori/Tema</label>
                        <select name="category" style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px;">
                            <option value="prestasi"><i class="fas fa-trophy"></i> Prestasi</option>
                            <option value="opini"><i class="fas fa-comment-dots"></i> Opini</option>
                            <option value="kegiatan"><i class="fas fa-bullseye"></i> Kegiatan</option>
                            <option value="informasi"><i class="fas fa-information"></i> Informasi Sekolah</option>
                            <option value="kreativitas"><i class="fas fa-paint-brush"></i> Karya Kreatif</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Upload Gambar</label>
                        
                        <div style="border: 2px dashed #e5e7eb; border-radius: 8px; padding: 1rem; text-align: center; margin-bottom: 1rem;">
                            <input type="file" name="image_file" accept="image/*" id="imageFile" style="display: none;" onchange="previewImage(this)">
                            <div id="imagePreview" style="margin-bottom: 1rem;"></div>
                            <button type="button" onclick="document.getElementById('imageFile').click(); document.querySelector('input[name=image]').value='';" class="btn" style="background: #10b981; color: white; border: none; padding: 0.5rem 1rem; border-radius: 5px;">
                                <i class="fas fa-upload"></i> Upload dari Komputer
                            </button>
                        </div>
                        
                        <div style="text-align: center; margin: 1rem 0; color: #666;">atau</div>
                        
                        <input type="url" name="image" placeholder="https://example.com/gambar.jpg">
                        <small style="color: #666;">Masukkan URL gambar dari internet (opsional)</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Konten Artikel</label>
                        <textarea name="content" rows="12" required placeholder="Tulis konten artikel Anda di sini..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Status Posting</label>
                        <div style="display: flex; gap: 1rem;">
                            <label style="display: flex; align-items: center; gap: 0.5rem;">
                                <input type="radio" name="status" value="draft" checked>
                                <i class="fas fa-clipboard"></i> Simpan sebagai Draft
                            </label>
                            <label style="display: flex; align-items: center; gap: 0.5rem;">
                                <input type="radio" name="status" value="pending">
                                <i class="fas fa-clock"></i> Kirim untuk Review
                            </label>
                            <?php if ($_SESSION['role'] == 'admin'): ?>
                            <label style="display: flex; align-items: center; gap: 0.5rem;">
                                <input type="radio" name="status" value="published">
                                <i class="fas fa-check-mark-button"></i> Publikasikan Langsung
                            </label>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 1rem;">
                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan Artikel</button>
                        <a href="dashboard_user.php" class="btn"><i class="fas fa-cross-mark"></i> Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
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