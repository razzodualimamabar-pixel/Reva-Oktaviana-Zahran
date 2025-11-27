<?php
session_start();
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $email = $_POST['email'];
    
    if ($password !== $confirm_password) {
        $error = 'Password dan konfirmasi password tidak sama!';
    } else {
        // Cek username sudah ada
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'Username sudah digunakan!';
        } else {
            // Cek email sudah ada
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'Email sudah digunakan!';
            } else {
                try {
                    // Daftar user baru tanpa role (akan ditentukan admin nanti)
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, 'pending')");
                    
                    if ($stmt->execute([$username, $hashed_password, $email])) {
                        $success = 'Pendaftaran berhasil! Silakan tunggu admin menentukan role Anda sebelum bisa login.';
                    } else {
                        $error = 'Terjadi kesalahan saat mendaftar!';
                    }
                } catch(PDOException $e) {
                    if (strpos($e->getMessage(), 'role') !== false) {
                        $error = 'Database belum diupdate. Silakan jalankan <a href="fix_database.php">fix_database.php</a> terlebih dahulu.';
                    } else {
                        $error = 'Error database: ' . $e->getMessage();
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - E-Mading SMK Menengah Kejuruan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 50%, #e2e8f0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 2rem 0;
        }
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(5,150,105,0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(4,120,87,0.06) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(16,185,129,0.04) 0%, transparent 50%);
            pointer-events: none;
            z-index: -2;
            animation: backgroundFloat 20s ease-in-out infinite alternate;
        }
        body::after {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background-image: 
                radial-gradient(circle, rgba(5,150,105,0.03) 1px, transparent 1px),
                radial-gradient(circle, rgba(4,120,87,0.02) 1px, transparent 1px);
            background-size: 60px 60px, 100px 100px;
            animation: floatingDots 30s linear infinite;
            pointer-events: none;
            z-index: -1;
        }
        @keyframes backgroundFloat {
            0% { opacity: 0.4; transform: scale(1) rotate(0deg); }
            100% { opacity: 0.7; transform: scale(1.1) rotate(3deg); }
        }
        @keyframes floatingDots {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(-60px, -60px) rotate(360deg); }
        }



        .register-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 360px;
            position: relative;
            z-index: 10;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-container {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo {
            width: auto;
            height: auto;
            margin: 0 auto 0.8rem;
            background: linear-gradient(135deg, #059669, #047857);
            border-radius: 12px;
            padding: 0.8rem 1.2rem;
            color: white;
            font-size: 0.9rem;
            font-weight: bold;
            text-align: center;
            box-shadow: 0 8px 25px rgba(5, 150, 105, 0.3);
        }

        .school-name {
            color: #2d3748;
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 0.2rem;
        }

        .app-title {
            color: #059669;
            font-size: 0.8rem;
            font-weight: 500;
            margin-bottom: 1.2rem;
        }

        .form-group {
            margin-bottom: 0.8rem;
            position: relative;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.4rem;
            color: #4a5568;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .input-container {
            position: relative;
        }

        .input-container i.fa-user,
        .input-container i.fa-envelope,
        .input-container i.fa-lock {
            position: absolute;
            left: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            z-index: 2;
            font-size: 0.9rem;
        }
        .input-container .toggle-password {
            position: absolute;
            right: 0.8rem;
            left: auto !important;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            cursor: pointer;
            z-index: 3;
            transition: color 0.3s;
            font-size: 0.9rem;
        }
        .toggle-password:hover {
            color: #059669;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 0.7rem 2.2rem 0.7rem 2.2rem;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }

        .form-group select {
            padding-left: 2.5rem;
        }

        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
            transform: translateY(-1px);
        }

        .btn-register {
            width: 100%;
            padding: 0.8rem;
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.8rem;
        }

        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(5, 150, 105, 0.4);
        }

        .error-message {
            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
            color: white;
            padding: 0.8rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            text-align: center;
            animation: shake 0.5s ease-in-out;
            font-size: 0.9rem;
        }

        .success-message {
            background: linear-gradient(135deg, #51cf66, #40c057);
            color: white;
            padding: 0.8rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            text-align: center;
            animation: slideDown 0.5s ease-out;
            font-size: 0.9rem;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-3px); }
            75% { transform: translateX(3px); }
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .links {
            text-align: center;
            margin-top: 1.5rem;
        }

        .links a {
            color: #047857;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            margin: 0 0.8rem;
            font-size: 0.9rem;
        }

        .links a:hover {
            transform: translateY(-2px);
            color: #059669;
        }

        .divider {
            text-align: center;
            margin: 1rem 0;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
        }

        .divider span {
            background: rgba(255, 255, 255, 0.95);
            padding: 0 1rem;
            color: #718096;
            font-size: 0.8rem;
        }

        .fade-in {
            opacity: 0;
            animation: fadeIn 0.8s ease-in-out forwards;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @media (max-width: 480px) {
            .register-container {
                margin: 1rem;
                padding: 2rem;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .school-name {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body class="fade-in">
    <div class="register-container">
        <div class="logo-container">
            <div class="logo">
                <img src="logo bn.png" alt="Logo BN" style="width: 40px; height: 40px; margin-bottom: 0.5rem; border-radius: 6px; display: block; margin-left: auto; margin-right: auto;" onerror="this.style.display='none'">
                SMK BAKTI NUSANTARA 666
            </div>
            <h1 class="school-name">Sekolah Menengah Kejuruan</h1>
            <p class="app-title">E-Mading Digital • Daftar</p>
        </div>

        <?php if ($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i> <?= $success ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-container">
                    <i class="fas fa-user"></i>
                    <input type="text" id="username" name="username" required 
                           placeholder="Username unik">
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-container">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email" required 
                           placeholder="email@example.com">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-container">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" required 
                               placeholder="Password">
                        <i class="fas fa-eye toggle-password" onclick="togglePassword('password', this)"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password</label>
                    <div class="input-container">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="confirm_password" name="confirm_password" required 
                               placeholder="Ulangi password">
                        <i class="fas fa-eye toggle-password" onclick="togglePassword('confirm_password', this)"></i>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-register">
                <i class="fas fa-user-plus"></i> Daftar Sekarang
            </button>
        </form>

        <div class="divider">
            <span>sudah punya akun?</span>
        </div>

        <div class="links">
            <a href="auth_login.php">
                <i class="fas fa-sign-in-alt"></i> Login di Sini
            </a>
            <a href="index.php">
                <i class="fas fa-home"></i> Kembali
            </a>
        </div>
    </div>
    <script>
        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>