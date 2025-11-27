<?php
function getDashboardUrl() {
    if (!isset($_SESSION['role'])) {
        return 'index.php';
    }
    
    switch($_SESSION['role']) {
        case 'admin':
            return 'admin_panel.php';
        case 'guru':
            return 'guru_panel.php';
        case 'siswa':
            return 'siswa_panel.php';
        default:
            return 'index.php';
    }
}
?>