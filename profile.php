<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: auth_login.php');
    exit;
}

$message = '';
$error = '';

// Handle form submission
if ($_POST) {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    
    try {
        $profile_picture = null;
        
        // Handle profile picture upload
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
            $upload_dir = 'uploads/profiles/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = strtolower(pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($file_extension, $allowed_extensions)) {
                $new_filename = 'profile_' . $_SESSION['user_id'] . '_' . uniqid() . '.' . $file_extension;
                $upload_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $upload_path)) {
                    $profile_picture = $upload_path;
                }
            }
        }
        
        // Update profile info
        if ($profile_picture) {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, profile_picture = ? WHERE id = ?");
            $stmt->execute([$full_name, $email, $profile_picture, $_SESSION['user_id']]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
            $stmt->execute([$full_name, $email, $_SESSION['user_id']]);
        }
        
        $_SESSION['full_name'] = $full_name;
        $message = 'Profil berhasil diperbarui!';
        
    } catch (Exception $e) {
        $error = 'Terjadi kesalahan: ' . $e->getMessage();
    }
}

// Get user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Get user stats
$stats = [];
if ($_SESSION['role'] === 'siswa') {
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM articles WHERE author = ?");
    $stmt->execute([$_SESSION['username']]);
    $stats['articles'] = $stmt->fetch()['total'];
    
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM articles WHERE author = ? AND status = 'published'");
    $stmt->execute([$_SESSION['username']]);
    $stats['published'] = $stmt->fetch()['total'];
}

// Determine dashboard URL
$dashboard_urls = [
    'admin' => 'admin_panel.php',
    'guru' => 'guru_panel.php', 
    'siswa' => 'siswa_panel.php'
];
$dashboard_url = $dashboard_urls[$_SESSION['role']] ?? 'auth_login.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - E-Mading</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 50%, #e2e8f0 100%);
            position: relative;
            overflow-x: hidden;
        }
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(5,150,105,0.08) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(4,120,87,0.06) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(16,185,129,0.04) 0%, transparent 50%);
            pointer-events: none;
            z-index: -2;
            animation: backgroundPulse 15s ease-in-out infinite alternate;
        }
        body::after {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background-image: 
                radial-gradient(circle, rgba(5,150,105,0.02) 2px, transparent 2px),
                radial-gradient(circle, rgba(16,185,129,0.015) 1px, transparent 1px);
            background-size: 80px 80px, 120px 120px;
            animation: floatingPattern 25s linear infinite;
            pointer-events: none;
            z-index: -1;
        }
        @keyframes backgroundPulse {
            0% { opacity: 0.3; transform: scale(1) rotate(0deg); }
            100% { opacity: 0.6; transform: scale(1.05) rotate(2deg); }
        }
        @keyframes floatingPattern {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(-80px, -80px) rotate(360deg); }
        }
        
        .container { max-width: 800px; margin: 0 auto; padding: 2rem 1rem; }
        
        .header {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(15px);
            padding: 1.5rem 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            position: relative;
            border-bottom: 1px solid rgba(5,150,105,0.1);
        }
        .header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #059669, #047857, #10b981);
            animation: headerLine 3s ease-in-out infinite;
        }
        @keyframes headerLine {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 0.8; }
        }
        .header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 1rem;
        }
        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: #059669;
            text-decoration: none;
        }
        .nav a {
            color: #64748b;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .nav a:hover {
            background: #f0fdf4;
            color: #059669;
        }
        
        .profile-header {
            background: linear-gradient(135deg, #065f46, #047857, #059669);
            color: white;
            padding: 2rem;
            border-radius: 20px;
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(5,150,105,0.3);
        }
        .profile-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 40px 40px;
            animation: headerDots 20s linear infinite;
            pointer-events: none;
        }
        .profile-header::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            animation: headerShimmer 4s ease-in-out infinite;
        }
        @keyframes headerDots {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(-40px, -40px) rotate(360deg); }
        }
        @keyframes headerShimmer {
            0% { left: -100%; }
            50% { left: 100%; }
            100% { left: 100%; }
        }
        .profile-avatar {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
            overflow: hidden;
            position: relative;
            z-index: 2;
            border: 3px solid rgba(255,255,255,0.3);
            animation: avatarFloat 3s ease-in-out infinite alternate;
        }
        @keyframes avatarFloat {
            0% { transform: translateY(0px) scale(1); }
            100% { transform: translateY(-5px) scale(1.02); }
        }
        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .upload-area {
            border: 2px dashed #e5e7eb;
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.3s;
        }
        .upload-area:hover {
            border-color: #059669;
            background: #f0fdf4;
            transform: scale(1.02);
            box-shadow: 0 8px 25px rgba(5,150,105,0.2);
        }
        .role-badge {
            background: rgba(255,255,255,0.2);
            padding: 0.25rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            display: inline-block;
            margin-top: 0.5rem;
        }
        
        .card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(5,150,105,0.05), transparent);
            animation: cardGlow 5s ease-in-out infinite;
        }
        .card:hover {
            transform: translateY(-5px) scale(1.01);
            box-shadow: 0 16px 48px rgba(0,0,0,0.15);
        }
        @keyframes cardGlow {
            0% { left: -100%; }
            50% { left: 100%; }
            100% { left: 100%; }
        }
        .card h3 {
            color: #1e293b;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #374151;
        }
        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #059669;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: linear-gradient(135deg, #059669, #047857);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(5,150,105,0.3);
        }
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        .btn:hover {
            background: linear-gradient(135deg, #047857, #065f46);
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 35px rgba(5,150,105,0.4);
        }
        .btn:hover::before {
            left: 100%;
        }
        .btn-secondary {
            background: #6b7280;
        }
        .btn-secondary:hover {
            background: #4b5563;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .alert-success {
            background: linear-gradient(135deg, #059669, #047857);
            color: white;
        }
        .alert-error {
            background: #ef4444;
            color: white;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: rgba(248,250,252,0.8);
            backdrop-filter: blur(10px);
            padding: 1.5rem;
            border-radius: 16px;
            text-align: center;
            border: 1px solid rgba(5,150,105,0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(5,150,105,0.05), rgba(16,185,129,0.03));
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 10px 30px rgba(5,150,105,0.15);
        }
        .stat-card:hover::before {
            opacity: 1;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #059669;
        }
        .stat-label {
            color: #64748b;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .container { padding: 1rem; }
            .card { padding: 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <a href="<?= $dashboard_url ?>" class="logo">
                <i class="fas fa-newspaper"></i> E-Mading
            </a>
            <nav class="nav">
                <a href="<?= $dashboard_url ?>">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="profile-header">
            <div class="profile-avatar">
                <?php if (!empty($user['profile_picture']) && file_exists($user['profile_picture'])): ?>
                    <img src="<?= htmlspecialchars($user['profile_picture']) ?>" alt="Profile Picture">
                <?php else: ?>
                    <i class="fas fa-user"></i>
                <?php endif; ?>
            </div>
            <h2><?= htmlspecialchars($user['full_name'] ?: $user['username']) ?></h2>
            <p>@<?= htmlspecialchars($user['username']) ?></p>
            <span class="role-badge"><?= ucfirst($_SESSION['role']) ?></span>
        </div>

        <?php if ($_SESSION['role'] === 'siswa' && !empty($stats)): ?>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= $stats['articles'] ?></div>
                <div class="stat-label">Total Artikel</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $stats['published'] ?></div>
                <div class="stat-label">Artikel Published</div>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= $message ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <h3><i class="fas fa-user-edit"></i> Edit Profil</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Foto Profil</label>
                    <div class="upload-area" onclick="document.getElementById('profilePicture').click()">
                        <input type="file" id="profilePicture" name="profile_picture" accept="image/*" style="display: none;" onchange="previewProfilePicture(this)">
                        <div id="profilePreview">
                            <?php if (!empty($user['profile_picture']) && file_exists($user['profile_picture'])): ?>
                                <img src="<?= htmlspecialchars($user['profile_picture']) ?>" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover;">
                            <?php else: ?>
                                <i class="fas fa-camera" style="font-size: 2rem; color: #9ca3af; margin-bottom: 0.5rem;"></i>
                                <p style="color: #6b7280;">Klik untuk upload foto profil</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" placeholder="Masukkan nama lengkap">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" placeholder="Masukkan email">
                </div>
                <button type="submit" class="btn">
                    <i class="fas fa-save"></i> Simpan Profil
                </button>
            </form>
        </div>
    </div>
    <script>
        function previewProfilePicture(input) {
            const preview = document.getElementById('profilePreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = '<img src="' + e.target.result + '" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover;">';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>