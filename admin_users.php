<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: index.php');
    exit;
}

$message = '';
$error = '';

if ($_POST) {
    if (isset($_POST['add_user'])) {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $email = trim($_POST['email']);
        $role = $_POST['role'];
        
        if (!empty($username) && !empty($password) && !empty($email)) {
            try {
                // Check if username already exists
                $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
                $stmt->execute([$username]);
                if ($stmt->fetch()) {
                    $error = "Username sudah digunakan!";
                } else {
                    // Check if email already exists
                    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                    $stmt->execute([$email]);
                    if ($stmt->fetch()) {
                        $error = "Email sudah digunakan!";
                    } else {
                        $stmt = $pdo->prepare("INSERT INTO users (username, password, email, role, created_at) VALUES (?, ?, ?, ?, NOW())");
                        $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $email, $role]);
                        $message = "User berhasil ditambahkan!";
                    }
                }
            } catch(PDOException $e) {
                $error = "Gagal menambahkan user: " . $e->getMessage();
            }
        } else {
            $error = "Username, email, dan password harus diisi!";
        }
    }
    
    if (isset($_POST['update_role'])) {
        try {
            $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
            $stmt->execute([$_POST['new_role'], $_POST['user_id']]);
            $message = "Role user berhasil diperbarui!";
        } catch(PDOException $e) {
            $error = "Gagal memperbarui role: " . $e->getMessage();
        }
    }
    
    if (isset($_POST['delete_user'])) {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND id != ?");
            $stmt->execute([$_POST['user_id'], $_SESSION['user_id']]);
            $message = "User berhasil dihapus!";
        } catch(PDOException $e) {
            $error = "Gagal menghapus user: " . $e->getMessage();
        }
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll();
} catch(PDOException $e) {
    $users = [];
    $error = "Gagal memuat data user: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - Admin</title>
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
        .nav-item:hover, .nav-item.active { background: #047857; color: white; }
        .nav-item i { width: 20px; margin-right: 1rem; }
        .main-content { margin-left: 280px; flex: 1; background: #f7fafc; min-height: 100vh; }
        .content-header { background: white; padding: 2rem; }
        .content-body { padding: 2rem; }
        .btn { display: inline-block; padding: 0.75rem 1.5rem; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; margin: 0.25rem; border: none; cursor: pointer; }
        .btn-green { background: linear-gradient(135deg, #059669, #047857); }
        .btn-red { background: #ef4444; }
        .btn-blue { background: linear-gradient(135deg, #059669, #047857); }
        .card { background: white; border-radius: 10px; padding: 2rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 2rem; }
        .table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        .table th, .table td { padding: 1rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
        .table th { background: #f7fafc; font-weight: 600; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 1rem; align-items: end; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #374151; }
        .form-group input, .form-group select { width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px; }
        .alert { padding: 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .alert-success { background: linear-gradient(135deg, #059669, #047857); color: white; }
        .alert-error { background: #ef4444; color: white; }
        .fade-in { opacity: 0; animation: fadeIn 0.8s ease-in-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .profile-btn { transition: all 0.3s ease; opacity: 0; animation: profileFadeIn 0.5s ease-in-out 0.2s forwards; }
        @keyframes profileFadeIn { from { opacity: 0; transform: translateX(-10px); } to { opacity: 1; transform: translateX(0); } }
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
                <a href="admin_users.php" class="nav-item active"><i class="fas fa-users"></i> Kelola User</a>
                <a href="admin_categories.php" class="nav-item"><i class="fas fa-folder"></i> Kategori</a>
                <a href="admin_reports.php" class="nav-item"><i class="fas fa-chart-bar"></i> Laporan</a>
                <a href="public_home.php" class="nav-item"><i class="fas fa-book"></i> Baca Artikel</a>
            </nav>
        </div>
        
        <div class="main-content">
            <div class="content-header" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1><i class="fas fa-users"></i> Kelola User</h1>
                    <p style="color: #718096; margin-top: 0.5rem;">Tambah, edit, dan hapus user sistem</p>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <a href="profile.php" class="profile-btn" style="color: #64748b; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s; background: #f1f5f9;"><i class="fas fa-user-cog"></i> Profil</a>
                    <a href="logout.php" style="color: #64748b; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s; background: #f1f5f9;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
            
            <div class="content-body">
                <?php if ($message): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
                
                <div class="card">
                    <h3>Tambah User Baru</h3>
                    <form method="POST">
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr auto; gap: 1rem; align-items: end;">
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="username" required placeholder="Masukkan username">
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" required placeholder="Masukkan email">
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="password" required placeholder="Masukkan password">
                            </div>
                            <div class="form-group">
                                <label>Role</label>
                                <select name="role" required>
                                    <option value="pending">Pending</option>
                                    <option value="siswa">Siswa</option>
                                    <option value="guru">Guru</option>
                                </select>
                            </div>
                            <button type="submit" name="add_user" class="btn btn-green">
                                <i class="fas fa-plus"></i> Tambah
                            </button>
                        </div>
                    </form>
                </div>
                
                <div class="card">
                    <h3>Daftar User</h3>
                    <p style="color: #6b7280; margin-bottom: 1rem;"><i class="fas fa-info-circle"></i> User dengan role "Pending" tidak bisa login sampai Anda mengubah role mereka.</p>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Bergabung</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($users as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['username']) ?></td>
                                <td><?= htmlspecialchars($user['email'] ?? 'Tidak ada') ?></td>
                                <td>
                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                    <form method="POST" style="display: inline; margin-right: 0.5rem;">
                                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                        <select name="new_role" onchange="this.form.submit()" style="padding: 0.25rem; border-radius: 4px; border: 1px solid #e5e7eb;">
                                            <option value="pending" <?= $user['role'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="siswa" <?= $user['role'] == 'siswa' ? 'selected' : '' ?>>Siswa</option>
                                            <option value="guru" <?= $user['role'] == 'guru' ? 'selected' : '' ?>>Guru</option>
                                        </select>
                                        <input type="hidden" name="update_role" value="1">
                                    </form>
                                    <?php else: ?>
                                    <span style="background: <?= $user['role'] == 'admin' ? '#ef4444' : ($user['role'] == 'guru' ? '#f59e0b' : ($user['role'] == 'pending' ? '#6b7280' : '#3b82f6')) ?>; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem;">
                                        <?= ucfirst($user['role']) ?>
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                                <td>
                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus user <?= htmlspecialchars($user['username']) ?>?')">
                                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                        <button type="submit" name="delete_user" class="btn btn-red" style="font-size: 0.8rem; padding: 0.5rem 1rem;">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                    <?php else: ?>
                                    <span style="color: #10b981; font-weight: 600;">
                                        <i class="fas fa-user-check"></i> Current User
                                    </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>