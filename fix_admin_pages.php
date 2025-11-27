<?php
/**
 * DEPRECATED: File ini telah dipindahkan ke setup/database_setup.php
 * Redirect otomatis ke setup yang baru
 */

// Redirect ke setup yang baru
header('Location: setup/database_setup.php');
exit;

// Jika header redirect gagal, tampilkan pesan
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>File Dipindahkan</title>
    <meta http-equiv="refresh" content="3;url=setup/database_setup.php">
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; text-align: center; background: #f8fafc; }
        .container { max-width: 500px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .icon { font-size: 48px; margin-bottom: 20px; }
        h1 { color: #1e293b; margin-bottom: 20px; }
        p { color: #64748b; margin-bottom: 20px; }
        .btn { display: inline-block; background: #3b82f6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon">🔄</div>
        <h1>File Telah Dipindahkan</h1>
        <p>File ini telah dipindahkan ke <strong>setup/database_setup.php</strong></p>
        <p>Anda akan diarahkan otomatis dalam 3 detik...</p>
        <a href="setup/database_setup.php" class="btn">Buka Setup Baru</a>
    </div>
</body>
</html>