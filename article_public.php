<?php
session_start();
require_once 'config.php';
require_once 'check_role_restriction.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ? AND status = 'published'");
$stmt->execute([$id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    header('Location: public_view.php');
    exit;
}

// Get comments
$stmt = $pdo->prepare("SELECT * FROM comments WHERE article_id = ? ORDER BY created_at DESC");
$stmt->execute([$id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get likes count
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM likes WHERE article_id = ?");
$stmt->execute([$id]);
$likes_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Check if current IP has liked
$ip_address = $_SERVER['REMOTE_ADDR'];
$stmt = $pdo->prepare("SELECT id FROM likes WHERE article_id = ? AND ip_address = ?");
$stmt->execute([$id, $ip_address]);
$has_liked = $stmt->fetch() ? true : false;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article['title']) ?> - E-Mading Publik</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <h1 class="logo"><i class="fas fa-newspaper"></i> E-Mading Publik</h1>
            <nav class="nav">
                <a href="public_home.php"><i class="fas fa-home"></i> Beranda</a>
                <a href="public_view.php"><i class="fas fa-arrow-left"></i> Kembali</a>
            </nav>
        </div>
    </header>

    <main class="main" style="background: white; min-height: 100vh;">
        <div class="container" style="padding: 2rem 20px;">
            <article style="max-width: 800px; margin: 0 auto;">
                <?php if (!empty($article['image']) && trim($article['image']) !== ''): ?>
                <div style="text-align: center; margin-bottom: 2rem;">
                    <?php 
                    $image_value = $article['image'];
                    // Jika gambar adalah URL lengkap, gunakan langsung
                    if (filter_var($image_value, FILTER_VALIDATE_URL)) {
                        $image_src = $image_value;
                    } 
                    // Jika gambar adalah file upload lokal, pastikan path benar
                    elseif (file_exists($image_value)) {
                        $image_src = $image_value;
                    }
                    // Jika file tidak ditemukan, gunakan placeholder
                    else {
                        $image_src = 'https://via.placeholder.com/800x400/3b82f6/ffffff?text=Gambar+Tidak+Ditemukan';
                    }
                    ?>
                    <img src="<?= $image_src ?>" alt="<?= htmlspecialchars($article['title']) ?>" 
                         style="width: 100%; max-height: 400px; object-fit: cover; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);"
                         onerror="this.src='https://via.placeholder.com/800x400/ef4444/ffffff?text=Error+Loading+Image'">
                </div>
                <?php endif; ?>
                
                <header style="text-align: center; margin-bottom: 2rem;">
                    <div style="margin-bottom: 1rem;">
                        <span style="background: #1e40af; color: white; padding: 0.5rem 1rem; border-radius: 25px; font-size: 0.9rem;">
                            <?= ucfirst($article['category']) ?>
                        </span>
                    </div>
                    <h1 style="font-size: 2.5rem; color: #1e40af; margin-bottom: 1rem;"><?= htmlspecialchars($article['title']) ?></h1>
                    <div style="color: #666; font-size: 1.1rem;">
                        <span>Oleh: <?= htmlspecialchars($article['author']) ?></span> | 
                        <span><?= date('d M Y', strtotime($article['created_at'])) ?></span>
                    </div>
                </header>

                <div style="font-size: 1.1rem; line-height: 1.8; color: #333; margin-bottom: 3rem;">
                    <?= nl2br(htmlspecialchars($article['content'])) ?>
                </div>

                <!-- Like Section -->
                <div id="likes" style="text-align: center; margin-bottom: 3rem; padding: 2rem; background: #f8fafc; border-radius: 15px;">
                    <?php if (canCommentAndLike()): ?>
                        <form method="POST" action="comment_handler.php" style="display: inline;">
                            <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                            <button type="submit" name="toggle_like" style="background: <?= $has_liked ? '#ef4444' : '#e5e7eb' ?>; color: <?= $has_liked ? 'white' : '#6b7280' ?>; border: none; padding: 1rem 2rem; border-radius: 25px; font-size: 1.1rem; cursor: pointer; transition: all 0.3s;">
                                <i class="fas fa-heart"></i> <?= $has_liked ? 'Liked' : 'Like' ?> (<?= $likes_count ?>)
                            </button>
                        </form>
                    <?php else: ?>
                        <div style="color: #6b7280; font-size: 1.1rem;">
                            <i class="fas fa-heart"></i> <?= $likes_count ?> Like
                        </div>
                        <?php if (getRestrictionMessage()): ?>
                            <p style="color: #f59e0b; font-size: 0.9rem; margin-top: 1rem;">
                                <i class="fas fa-info-circle"></i> <?= getRestrictionMessage() ?>
                            </p>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <!-- Comments Section -->
                <div id="comments" style="margin-bottom: 3rem;">
                    <h3 style="color: #1e40af; margin-bottom: 2rem; text-align: center;"><i class="fas fa-comments"></i> Komentar (<?= count($comments) ?>)</h3>
                    
                    <!-- Add Comment Form -->
                    <?php if (canCommentAndLike()): ?>
                        <div style="background: #f8fafc; padding: 2rem; border-radius: 15px; margin-bottom: 2rem;">
                            <h4 style="color: #374151; margin-bottom: 1.5rem;">Tulis Komentar</h4>
                            
                            <?php if (isset($_GET['error'])): ?>
                                <div style="background: #ef4444; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                                    <?= $_GET['error'] == 'empty' ? 'Nama dan komentar harus diisi!' : 'Gagal menambah komentar!' ?>
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST" action="comment_handler.php">
                                <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                                    <div>
                                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #374151;">Nama *</label>
                                        <input type="text" name="name" required style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px;">
                                    </div>
                                    <div>
                                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #374151;">Email (opsional)</label>
                                        <input type="email" name="email" style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px;">
                                    </div>
                                </div>
                                <div style="margin-bottom: 1rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #374151;">Komentar *</label>
                                    <textarea name="comment" rows="4" required placeholder="Tulis komentar Anda..." style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px; resize: vertical;"></textarea>
                                </div>
                                <button type="submit" name="add_comment" class="btn" style="background: #10b981;">
                                    <i class="fas fa-paper-plane"></i> Kirim Komentar
                                </button>
                            </form>
                        </div>
                    <?php else: ?>
                        <div style="background: #fef3c7; padding: 2rem; border-radius: 15px; margin-bottom: 2rem; text-align: center;">
                            <h4 style="color: #d97706; margin-bottom: 1rem;"><i class="fas fa-lock"></i> Komentar Terbatas</h4>
                            <p style="color: #92400e;"><?= getRestrictionMessage() ?></p>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Comments List -->
                    <?php if (empty($comments)): ?>
                        <div style="text-align: center; padding: 3rem; color: #6b7280;">
                            <i class="fas fa-comments" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                            <h4>Belum ada komentar</h4>
                            <p>Jadilah yang pertama berkomentar!</p>
                        </div>
                    <?php else: ?>
                        <div style="space-y: 1rem;">
                            <?php foreach($comments as $comment): ?>
                                <div style="background: white; padding: 1.5rem; border-radius: 10px; border-left: 4px solid #1e40af; margin-bottom: 1rem;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                                        <div>
                                            <strong style="color: #1f2937;"><?= htmlspecialchars($comment['name']) ?></strong>
                                            <?php if ($comment['email']): ?>
                                                <span style="color: #6b7280; font-size: 0.9rem;"> • <?= htmlspecialchars($comment['email']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <span style="color: #9ca3af; font-size: 0.9rem;"><?= date('d M Y H:i', strtotime($comment['created_at'])) ?></span>
                                    </div>
                                    <p style="color: #374151; line-height: 1.6;"><?= nl2br(htmlspecialchars($comment['comment'])) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div style="text-align: center;">
                    <a href="public_view.php" class="btn"><i class="fas fa-arrow-left"></i> Kembali ke Daftar Artikel</a>
                </div>
            </article>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 E-Mading Sekolah - Mode Publik</p>
        </div>
    </footer>
</body>
</html>