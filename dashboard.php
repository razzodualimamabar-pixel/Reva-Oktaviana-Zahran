<?php
session_start();

// Redirect ke dashboard yang sesuai berdasarkan role
if (isset($_SESSION['role'])) {
    switch ($_SESSION['role']) {
        case 'admin':
            header('Location: admin_panel.php');
            break;
        case 'guru':
            header('Location: guru_panel.php');
            break;
        case 'siswa':
            header('Location: siswa_panel.php');
            break;
        default:
            header('Location: index.php');
    }
} else {
    // Jika belum login, redirect ke halaman login
    header('Location: index.php');
}
exit;
?>