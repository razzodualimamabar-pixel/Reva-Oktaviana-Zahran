<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem E-Mading - Informasi</title>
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
<body class="fade-in">
    <header class="header">
        <div class="container">
            <h1 class="logo"><i class="fas fa-newspaper"></i> E-Mading Sekolah</h1>
            <nav class="nav">
                <a href="welcome.php"><i class="fas fa-home"></i> Beranda</a>
                <a href="public_home.php"><i class="fas fa-book-open"></i> Mode Publik</a>
                <a href="auth_login.php"><i class="fas fa-locked-with-key"></i> Login</a>
            </nav>
        </div>
    </header>

    <main class="main" style="background: white; min-height: 100vh;">
        <div class="container" style="padding: 3rem 20px;">
            <div style="max-width: 800px; margin: 0 auto;">
                <h2 style="text-align: center; color: #1e40af; margin-bottom: 3rem;"><i class="fas fa-rocket"></i> Sistem E-Mading Baru</h2>
                
                <!-- Fitur Utama -->
                <div style="background: #f8fafc; padding: 2rem; border-radius: 15px; margin-bottom: 2rem;">
                    <h3 style="color: #1e40af; margin-bottom: 1.5rem;"><i class="fas fa-sparkles"></i> Fitur Utama</h3>
                    <div style="display: grid; gap: 1rem;">
                        <div><i class="fas fa-check-mark-button"></i> <strong>Halaman Publik Terpisah</strong> - Baca artikel tanpa perlu login</div>
                        <div><i class="fas fa-check-mark-button"></i> <strong>Sistem Pendaftaran</strong> - Admin, Guru, dan Siswa bisa daftar sendiri</div>
                        <div><i class="fas fa-check-mark-button"></i> <strong>Login Berdasarkan Role</strong> - Otomatis diarahkan ke panel yang sesuai</div>
                        <div><i class="fas fa-check-mark-button"></i> <strong>Interface Modern</strong> - Desain yang lebih menarik dan responsif</div>
                    </div>
                </div>

                <!-- Cara Penggunaan -->
                <div style="background: #ecfdf5; padding: 2rem; border-radius: 15px; margin-bottom: 2rem;">
                    <h3 style="color: #10b981; margin-bottom: 1.5rem;"><i class="fas fa-clipboard"></i> Cara Penggunaan</h3>
                    
                    <h4 style="color: #059669; margin-bottom: 1rem;">1. Setup Database</h4>
                    <p style="margin-bottom: 1rem;">Jalankan file berikut untuk memperbarui database:</p>
                    <div style="background: white; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                        <a href="update_users_table.php" class="btn" style="background: #10b981;"><i class="fas fa-wrench"></i> Update Database</a>
                    </div>

                    <h4 style="color: #059669; margin-bottom: 1rem;">2. Daftar Akun Baru</h4>
                    <p style="margin-bottom: 1rem;">Pengguna bisa mendaftar dengan role:</p>
                    <ul style="margin-bottom: 1.5rem;">
                        <li><i class="fas fa-school"></i> <strong>Admin</strong> - Kelola seluruh sistem</li>
                        <li>👨<i class="fas fa-school"></i> <strong>Guru</strong> - Moderasi dan bimbingan</li>
                        <li><i class="fas fa-graduation-cap"></i> <strong>Siswa</strong> - Tulis dan baca artikel</li>
                    </ul>
                    <div style="background: white; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                        <a href="register.php" class="btn" style="background: #10b981;"><i class="fas fa-memo"></i> Daftar Akun</a>
                    </div>

                    <h4 style="color: #059669; margin-bottom: 1rem;">3. Login dan Akses</h4>
                    <p style="margin-bottom: 1rem;">Setelah daftar, login akan otomatis diarahkan ke panel yang sesuai.</p>
                    <div style="background: white; padding: 1rem; border-radius: 8px;">
                        <a href="auth_login.php" class="btn" style="background: #1e40af;"><i class="fas fa-locked-with-key"></i> Login</a>
                    </div>
                </div>

                <!-- Mode Akses -->
                <div style="background: #fef3c7; padding: 2rem; border-radius: 15px; margin-bottom: 2rem;">
                    <h3 style="color: #d97706; margin-bottom: 1.5rem;">🌐 Mode Akses</h3>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                        <div style="background: white; padding: 1.5rem; border-radius: 10px;">
                            <h4 style="color: #1e40af; margin-bottom: 1rem;"><i class="fas fa-book-open"></i> Mode Publik</h4>
                            <p style="margin-bottom: 1rem;">Baca artikel tanpa login</p>
                            <a href="public_home.php" class="btn" style="background: #1e40af;">Akses Publik</a>
                        </div>
                        
                        <div style="background: white; padding: 1.5rem; border-radius: 10px;">
                            <h4 style="color: #10b981; margin-bottom: 1rem;"><i class="fas fa-locked-with-key"></i> Mode Login</h4>
                            <p style="margin-bottom: 1rem;">Fitur lengkap dengan akun</p>
                            <a href="auth_login.php" class="btn" style="background: #10b981;">Login</a>
                        </div>
                    </div>
                </div>

                <!-- Navigasi -->
                <div style="text-align: center; margin-top: 3rem;">
                    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                        <a href="welcome.php" class="btn"><i class="fas fa-home"></i> Beranda</a>
                        <a href="public_home.php" class="btn" style="background: #1e40af;"><i class="fas fa-book-open"></i> Mode Publik</a>
                        <a href="register.php" class="btn" style="background: #10b981;"><i class="fas fa-memo"></i> Daftar</a>
                        <a href="auth_login.php" class="btn" style="background: #f59e0b;"><i class="fas fa-locked-with-key"></i> Login</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 E-Mading Sekolah - Sistem Terintegrasi</p>
        </div>
    </footer>
</body>
</html>