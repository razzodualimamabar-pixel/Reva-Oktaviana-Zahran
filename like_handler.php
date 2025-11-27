<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['guru', 'siswa'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_POST && isset($_POST['article_id'])) {
    $article_id = (int)$_POST['article_id'];
    $user_id = $_SESSION['user_id'];
    
    try {
        // Cek apakah user sudah like artikel ini
        $stmt = $pdo->prepare("SELECT id FROM likes WHERE article_id = ? AND user_id = ?");
        $stmt->execute([$article_id, $user_id]);
        $existing_like = $stmt->fetch();
        
        if ($existing_like) {
            // Unlike - hapus like
            $stmt = $pdo->prepare("DELETE FROM likes WHERE article_id = ? AND user_id = ?");
            $stmt->execute([$article_id, $user_id]);
            $action = 'unliked';
        } else {
            // Like - tambah like
            $stmt = $pdo->prepare("INSERT INTO likes (article_id, user_id, created_at) VALUES (?, ?, NOW())");
            $stmt->execute([$article_id, $user_id]);
            $action = 'liked';
        }
        
        // Hitung total likes
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM likes WHERE article_id = ?");
        $stmt->execute([$article_id]);
        $total_likes = $stmt->fetch()['total'];
        
        echo json_encode([
            'success' => true,
            'action' => $action,
            'total_likes' => $total_likes
        ]);
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>