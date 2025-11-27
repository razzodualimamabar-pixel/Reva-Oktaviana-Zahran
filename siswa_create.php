<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
    header('Location: auth_login.php');
    exit;
}

// Get categories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll();

$upload_error = '';

if ($_POST) {
    $image_path = null;
    
    // Handle file upload
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $upload_dir = __DIR__ . '/uploads/';
        
        // Pastikan folder ada dan writable
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        chmod($upload_dir, 0777);
        
        $file_size = $_FILES['image_file']['size'];
        $file_extension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($file_extension, $allowed_extensions)) {
            $upload_error = 'Format file tidak didukung. Gunakan JPG, PNG, GIF, atau WEBP.';
        } elseif ($file_size > $max_size) {
            $upload_error = 'Ukuran file terlalu besar. Maksimal 5MB.';
        } else {
            $new_filename = uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $upload_path)) {
                $image_path = 'uploads/' . $new_filename;
            } else {
                $upload_error = 'Gagal mengupload file. Path: ' . $upload_path;
            }
        }
    } elseif (isset($_FILES['image_file']) && $_FILES['image_file']['error'] != 4) {
        $upload_error = 'Terjadi kesalahan saat upload file.';
    }
    
    if (empty($upload_error)) {
        $status = isset($_POST['save_draft']) ? 'draft' : 'pending';
        $stmt = $pdo->prepare("INSERT INTO articles (title, content, author, category, image, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$_POST['title'], $_POST['content'], $_SESSION['username'], $_POST['category'], $image_path, $status]);
        
        $message = $status == 'draft' ? 'Artikel disimpan sebagai draft' : 'Artikel dikirim ke guru untuk verifikasi';
        header('Location: siswa_panel.php?message=' . urlencode($message));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tulis Artikel - Panel Siswa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8fafc; }
        .dashboard-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 280px; background: #065f46; color: white; position: fixed; height: 100vh; overflow-y: auto; }
        .sidebar-header { padding: 2rem 1.5rem; border-bottom: 1px solid #047857; }
        .sidebar-nav { padding: 1rem 0; }
        .nav-item { display: block; padding: 1rem 1.5rem; color: #d1fae5; text-decoration: none; transition: all 0.3s; border-left: 3px solid transparent; }
        .nav-item:hover, .nav-item.active { background: #047857; color: white; border-left-color: #10b981; }
        .nav-item i { width: 20px; margin-right: 1rem; }
        .main-content { margin-left: 280px; flex: 1; background: #f9fafb; min-height: 100vh; }
        .content-header { background: white; padding: 1.5rem 2rem; border-bottom: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .content-body { padding: 2rem; }
        .btn { display: inline-block; padding: 0.75rem 1.5rem; background: linear-gradient(135deg, #059669, #047857); color: white; text-decoration: none; border-radius: 8px; font-weight: 600; transition: all 0.3s; border: none; cursor: pointer; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #374151; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 1rem; transition: all 0.3s; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #059669; }
        .card { background: white; border-radius: 15px; padding: 2rem; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .profile-btn { transition: all 0.3s ease; opacity: 0; animation: profileFadeIn 0.5s ease-in-out 0.2s forwards; }
        @keyframes profileFadeIn { from { opacity: 0; transform: translateX(-10px); } to { opacity: 1; transform: translateX(0); } }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <div class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-user-graduate"></i> Panel Siswa</h2>
                <p style="color: #9ca3af; font-size: 0.9rem; margin-top: 0.5rem;"><?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']) ?></p>
            </div>
            <nav class="sidebar-nav">
                <a href="siswa_panel.php" class="nav-item"><i class="fas fa-home"></i> Dashboard</a>
                <a href="siswa_create.php" class="nav-item active"><i class="fas fa-edit"></i> Tulis Artikel</a>
                <a href="siswa_articles.php" class="nav-item"><i class="fas fa-file-alt"></i> Artikel Saya</a>
                <a href="public_home.php?from_panel=siswa" class="nav-item"><i class="fas fa-book"></i> Baca Artikel</a>
            </nav>
        </div>
        <div class="main-content">
            <div class="content-header" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1>Tulis Artikel Baru</h1>
                    <p style="color: #6b7280; margin-top: 0.5rem;">Bagikan cerita, pengalaman, dan kreativitas Anda dengan komunitas sekolah</p>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <a href="profile.php" class="profile-btn" style="color: #64748b; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s; background: #f1f5f9;"><i class="fas fa-user-cog"></i> Profil</a>
                    <a href="logout.php" style="color: #64748b; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s; background: #f1f5f9;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
            <div class="content-body">
                <?php if (!empty($upload_error)): ?>
                    <div style="background: #ef4444; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; max-width: 900px; margin-left: auto; margin-right: auto;">
                        ❌ <?= $upload_error ?>
                    </div>
                <?php endif; ?>
                
                <div class="card" style="max-width: 900px; margin: 0 auto;">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label><i class="fas fa-edit"></i> Judul Artikel</label>
                            <input type="text" name="title" required placeholder="Masukkan judul yang menarik...">
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-folder"></i> Kategori</label>
                            <select name="category" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?= $cat['name'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-image"></i> Gambar Artikel</label>
                            
                            <div style="border: 2px dashed #e5e7eb; border-radius: 8px; padding: 2rem; text-align: center; background: #f8fafc;">
                                <input type="file" name="image_file" accept="image/*" id="imageFile" style="display: none;" onchange="previewImage(this)">
                                <div id="imagePreview" style="margin-bottom: 1rem;"></div>
                                <i class="fas fa-cloud-upload-alt" style="font-size: 3rem; color: #d1d5db; margin-bottom: 1rem;"></i>
                                <p style="color: #6b7280; margin-bottom: 1rem;">Klik tombol di bawah untuk memilih gambar dari komputer Anda</p>
                                <button type="button" onclick="document.getElementById('imageFile').click();" class="btn" style="background: linear-gradient(135deg, #10b981, #059669);">
                                    <i class="fas fa-upload"></i> Pilih Gambar dari Komputer
                                </button>
                                <p style="color: #9ca3af; font-size: 0.9rem; margin-top: 1rem;">Format yang didukung: JPG, JPEG, PNG, GIF, WEBP</p>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-scroll"></i> Konten Artikel</label>
                            <textarea name="content" rows="15" required placeholder="Tulis artikel Anda di sini..."></textarea>
                        </div>
                        
                        <div style="background: #f8fafc; padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem;">
                            <h4 style="color: #1e40af; margin-bottom: 1rem;"><i class="fas fa-lightbulb"></i> Tips Menulis Artikel yang Baik:</h4>
                            <ul style="color: #6b7280; line-height: 1.6;">
                                <li>Gunakan judul yang menarik dan deskriptif</li>
                                <li>Mulai dengan pembukaan yang engaging</li>
                                <li>Gunakan paragraf pendek untuk kemudahan membaca</li>
                                <li>Sertakan pengalaman atau contoh konkret</li>
                                <li>Akhiri dengan kesimpulan atau ajakan bertindak</li>
                            </ul>
                        </div>
                        
                        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                            <button type="submit" class="btn" style="background: #10b981;"><i class="fas fa-paper-plane"></i> Kirim untuk Review</button>
                            <button type="submit" name="save_draft" class="btn" style="background: #6b7280;"><i class="fas fa-clipboard"></i> Simpan Draft</button>
                            <a href="siswa_panel.php" class="btn" style="background: #ef4444;"><i class="fas fa-times"></i> Batal</a>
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