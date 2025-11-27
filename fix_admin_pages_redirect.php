<?php
/**
 * Redirect untuk fix_admin_pages.php
 * File ini menggantikan fix_admin_pages.php yang lama
 */
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Redirect - Setup Database</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; background: #f8fafc; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { text-align: center; margin-bottom: 30px; }
        .icon { font-size: 48px; margin-bottom: 20px; }
        h1 { color: #1e293b; margin-bottom: 10px; }
        p { color: #64748b; line-height: 1.6; margin-bottom: 20px; }
        .btn { display: inline-block; background: #3b82f6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: 500; }
        .btn:hover { background: #2563eb; }
        .info-box { background: #f0f9ff; border: 1px solid #bfdbfe; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .warning { background: #fef3c7; border: 1px solid #fbbf24; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="icon">🔄</div>
            <h1>File Telah Dipindahkan</h1>
        </div>
        
        <p>File <code>fix_admin_pages.php</code> telah dipindahkan dan digabungkan ke dalam sistem setup yang lebih terstruktur.</p>
        
        <div class="info-box">
            <h3>📍 Lokasi Baru:</h3>
            <p><strong>setup/database_setup.php</strong> - Setup database lengkap dengan semua fungsi perbaikan</p>
        </div>
        
        <div class="info-box warning">
            <h3>⚠️ Perubahan:</h3>
            <ul>
                <li>Fungsi perbaikan admin pages sudah terintegrasi</li>
                <li>Setup database lebih terstruktur dan lengkap</li>
                <li>Semua fungsi fix digabung dalam satu tempat</li>
            </ul>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="setup/database_setup.php" class="btn">🚀 Buka Setup Database Baru</a>
        </div>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="utils/file_organizer.php" style="color: #64748b; text-decoration: none;">📋 Lihat Rencana Reorganisasi File</a>
        </div>
    </div>
    
    <script>
        // Auto redirect setelah 5 detik
        setTimeout(function() {
            window.location.href = 'setup/database_setup.php';
        }, 5000);
    </script>
</body>
</html>