<?php
session_start();
require_once 'config.php';

if ($_POST && isset($_POST['add_comment'])) {
    $article_id = (int)$_POST['article_id'];
    $comment_text = trim($_POST['comment']);
    $redirect_page = $_POST['redirect_page'] ?? 'read.php';
    
    // Untuk guest user, gunakan user_id = NULL
    $user_id = $_SESSION['user_id'] ?? null;
    
    if (!empty($comment_text)) {
        try {
            $name = $_SESSION['username'] ?? 'Anonymous';
            $stmt = $pdo->prepare("INSERT INTO comments (article_id, name, comment, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$article_id, $name, $comment_text]);
            header('Location: ' . $redirect_page . '?id=' . $article_id . '&success=1#comments');
        } catch(PDOException $e) {
            error_log("Comment insert error: " . $e->getMessage());
            header('Location: ' . $redirect_page . '?id=' . $article_id . '&error=db&msg=' . urlencode($e->getMessage()));
        }
    } else {
        header('Location: ' . $redirect_page . '?id=' . $article_id . '&error=empty');
    }
    exit;
}

if ($_POST && isset($_POST['toggle_like'])) {
    // Check if user can like
    if (!canCommentAndLike()) {
        header('Location: article_public.php?id=' . $_POST['article_id'] . '&error=restricted');
        exit;
    }
    $article_id = $_POST['article_id'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    
    try {
        // Cek apakah sudah like
        $stmt = $pdo->prepare("SELECT id FROM likes WHERE article_id = ? AND ip_address = ?");
        $stmt->execute([$article_id, $ip_address]);
        
        if ($stmt->fetch()) {
            // Unlike
            $stmt = $pdo->prepare("DELETE FROM likes WHERE article_id = ? AND ip_address = ?");
            $stmt->execute([$article_id, $ip_address]);
        } else {
            // Like
            $stmt = $pdo->prepare("INSERT INTO likes (article_id, ip_address, created_at) VALUES (?, ?, NOW())");
            $stmt->execute([$article_id, $ip_address]);
        }
        
        header('Location: article_public.php?id=' . $article_id . '#likes');
    } catch(PDOException $e) {
        header('Location: article_public.php?id=' . $article_id);
    }
    exit;
}
?>