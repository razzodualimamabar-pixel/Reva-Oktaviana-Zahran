<?php
function canCommentAndLike() {
    // Jika tidak login, boleh komentar dan like
    if (!isset($_SESSION['role'])) {
        return true;
    }
    
    // Jika guru atau admin, tidak boleh komentar dan like di halaman publik
    if ($_SESSION['role'] == 'guru' || $_SESSION['role'] == 'admin') {
        return false;
    }
    
    // Siswa boleh komentar dan like
    return true;
}

function getRestrictionMessage() {
    if (!isset($_SESSION['role'])) {
        return '';
    }
    
    if ($_SESSION['role'] == 'guru') {
        return 'Sebagai Guru, Anda dapat mengelola komentar melalui panel guru.';
    }
    
    if ($_SESSION['role'] == 'admin') {
        return 'Sebagai Admin, Anda dapat mengelola komentar melalui panel admin.';
    }
    
    return '';
}
?>