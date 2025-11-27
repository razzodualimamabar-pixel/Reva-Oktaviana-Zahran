<?php
session_start();
require_once 'config.php';

$id = $_GET['id'] ?? 0;

// Debug: Check if ID is valid
if (!$id || !is_numeric($id)) {
    header('Location: public_home.php?error=invalid_id');
    exit;
}

try {
    // First check if article exists (any status)
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // If article doesn't exist at all
    if (!$article) {
        header('Location: public_home.php?error=article_not_found');
        exit;
    }
    
    // If article exists but not published
    if ($article['status'] !== 'published') {
        header('Location: public_home.php?error=article_not_published');
        exit;
    }
    
} catch(PDOException $e) {
    // Database error
    header('Location: public_home.php?error=database_error');
    exit;
}

// Get comments with user info
try {
    $stmt = $pdo->prepare("
        SELECT c.* 
        FROM comments c 
        WHERE c.article_id = ? 
        ORDER BY c.created_at DESC
    ");
    $stmt->execute([$id]);
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $comments = [];
    error_log("Comments fetch error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article['title']) ?> - E-Mading</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(59,130,246,0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(16,185,129,0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(139,92,246,0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
            animation: backgroundShift 15s ease-in-out infinite alternate;
        }
        @keyframes backgroundShift {
            0% { opacity: 0.3; transform: scale(1) rotate(0deg); }
            100% { opacity: 0.6; transform: scale(1.1) rotate(5deg); }
        }
        
        /* Animated Background */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }
        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
        }
        .shape {
            position: absolute;
            background: rgba(59, 130, 246, 0.08);
            border-radius: 50%;
            animation: float 15s ease-in-out infinite;
        }
        .shape:nth-child(1) { width: 40px; height: 40px; left: 10%; animation-delay: 0s; }
        .shape:nth-child(2) { width: 60px; height: 60px; left: 80%; animation-delay: 5s; }
        .shape:nth-child(3) { width: 30px; height: 30px; left: 60%; animation-delay: 10s; }
        .shape:nth-child(4) { width: 50px; height: 50px; left: 20%; animation-delay: 3s; }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); opacity: 0.2; }
            50% { transform: translateY(-20px); opacity: 0.4; }
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 1;
        }
        
        /* Header */
        .header {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
            text-decoration: none;
        }
        .nav a {
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            transition: all 0.3s;
            font-weight: 500;
        }
        .nav a:hover {
            background: rgba(255,255,255,0.2);
            color: white;
            transform: translateY(-2px) scale(1.05);
        }
        
        /* Main Content */
        .main-content {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            margin: 2rem;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            overflow: hidden;
            padding: 3rem;
            position: relative;
            transition: all 0.4s ease;
        }
        .main-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(5,150,105,0.02), rgba(59,130,246,0.02));
            opacity: 0;
            transition: opacity 0.4s ease;
            pointer-events: none;
        }
        .main-content:hover::before {
            opacity: 1;
        }
        
        /* Article */
        .article-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        .category-badge {
            background: linear-gradient(45deg, #059669, #047857);
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 2rem;
        }
        .article-title {
            font-size: 3rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 1rem;
            line-height: 1.2;
            position: relative;
            animation: titleSlideIn 1s ease-out;
        }
        @keyframes titleSlideIn {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .article-meta {
            color: #64748b;
            font-size: 1.1rem;
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
        }
        
        .article-image {
            margin: -3rem -3rem 3rem -3rem;
            overflow: hidden;
            border-radius: 0;
        }
        .article-image img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            display: block;
            transition: transform 0.3s ease;
        }
        .article-image img:hover {
            transform: scale(1.02);
        }
        
        .article-content {
            font-size: 1.2rem;
            line-height: 1.8;
            color: #374151;
            margin-bottom: 3rem;
            text-align: justify;
            animation: contentFadeIn 1.2s ease-out 0.3s both;
        }
        @keyframes contentFadeIn {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        
        /* Like Section */
        .like-section {
            text-align: center;
            margin: 3rem 0;
            padding: 2rem;
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            border-radius: 20px;
        }
        .like-btn {
            background: linear-gradient(45deg, #059669, #047857);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
        }
        .like-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 35px rgba(5, 150, 105, 0.4);
        }
        .like-btn.liked {
            background: linear-gradient(45deg, #ef4444, #dc2626);
        }
        
        /* Comments */
        .comments-section {
            margin-top: 4rem;
        }
        .comments-title {
            color: #1e293b;
            font-size: 2rem;
            text-align: center;
            margin-bottom: 2rem;
        }
        .comment-form {
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            padding: 2rem;
            border-radius: 20px;
            margin-bottom: 3rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #374151;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .comment-item {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border-left: 4px solid #059669;
            transition: all 0.3s ease;
            position: relative;
        }
        .comment-item:hover {
            transform: translateY(-2px) scale(1.01);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }
        .comment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .comment-author {
            font-weight: 600;
            color: #1f2937;
        }
        .comment-date {
            color: #9ca3af;
            font-size: 0.9rem;
        }
        .comment-text {
            color: #374151;
            line-height: 1.6;
        }
        
        .empty-comments {
            text-align: center;
            padding: 4rem 2rem;
            color: #6b7280;
        }
        .empty-comments i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.3;
        }
        
        .btn {
            display: inline-block;
            padding: 1rem 2rem;
            background: linear-gradient(45deg, #059669, #047857);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        .btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 35px rgba(5, 150, 105, 0.4);
        }
        .btn-success {
            background: linear-gradient(45deg, #10b981, #059669);
        }
        
        .alert {
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            font-weight: 500;
        }
        .alert-error {
            background: linear-gradient(45deg, #ef4444, #dc2626);
            color: white;
        }
        .alert-success {
            background: linear-gradient(45deg, #10b981, #059669);
            color: white;
        }
        
        .back-section {
            text-align: center;
            margin-top: 4rem;
            padding-top: 2rem;
            border-top: 1px solid #e5e7eb;
        }
        
        /* Fade In Animation */
        .fade-in {
            opacity: 0;
            animation: fadeIn 1s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .main-content { margin: 1rem; padding: 1.5rem; }
            .article-title { font-size: 2rem; }
            .article-meta { flex-direction: column; gap: 0.5rem; }
            .form-row { grid-template-columns: 1fr; }
            .article-image {
                margin: -1.5rem -1.5rem 2rem -1.5rem;
            }
            .article-image img {
                height: 250px;
            }
        }
    </style>
</head>

    <div class="bg-animation">
        <div class="floating-shapes">
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
        </div>
    </div>

<body>
    <header class="header">
        <div class="container">
            <a href="public_home.php" class="logo"><i class="fas fa-newspaper"></i> E-Mading Digital</a>
            <nav class="nav">
                <a href="public_home.php"><i class="fas fa-arrow-left"></i> Kembali</a>
            </nav>
        </div>
    </header>

    <main class="main-content fade-in">
        <div class="container">
            <article>
                <div class="article-header">
                    <span class="category-badge"><?= ucfirst($article['category']) ?></span>
                    <h1 class="article-title"><?= htmlspecialchars($article['title']) ?></h1>
                    <div class="article-meta">
                        <span><i class="fas fa-user"></i> <?= htmlspecialchars($article['author']) ?></span>
                        <span><i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($article['created_at'])) ?></span>
                    </div>
                </div>

                <?php 
                $image_path = $article['image'];
                $show_image = false;
                
                if (!empty($image_path)) {
                    // Cek jika file ada di path yang disimpan
                    if (file_exists($image_path)) {
                        $show_image = true;
                    }
                    // Jika tidak ada, coba cek dengan menambahkan path relatif
                    elseif (file_exists('./' . $image_path)) {
                        $image_path = './' . $image_path;
                        $show_image = true;
                    }
                    // Cek jika path dimulai dengan http (URL eksternal)
                    elseif (filter_var($image_path, FILTER_VALIDATE_URL)) {
                        $show_image = true;
                    }
                }
                
                if ($show_image): ?>
                <div class="article-image">
                    <img src="<?= htmlspecialchars($image_path) ?>" alt="<?= htmlspecialchars($article['title']) ?>" onerror="this.style.display='none';">
                </div>
                <?php endif; ?>
                
                <div class="article-content">
                    <?= nl2br(htmlspecialchars($article['content'])) ?>
                </div>

                <!-- Like Section -->
                <?php if (isset($_SESSION['user_id']) && in_array($_SESSION['role'], ['guru', 'siswa'])): ?>
                    <?php
                    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM likes WHERE article_id = ?");
                    $stmt->execute([$article['id']]);
                    $total_likes = $stmt->fetch()['total'];
                    
                    $stmt = $pdo->prepare("SELECT id FROM likes WHERE article_id = ? AND user_id = ?");
                    $stmt->execute([$article['id'], $_SESSION['user_id']]);
                    $user_liked = $stmt->fetch() ? true : false;
                    ?>
                    <div class="like-section">
                        <button id="likeBtn" onclick="toggleLike(<?= $article['id'] ?>)" 
                                class="like-btn <?= $user_liked ? 'liked' : '' ?>">
                            <i class="fas fa-heart"></i> 
                            <span id="likeText"><?= $user_liked ? 'Unlike' : 'Like' ?></span>
                            (<span id="likeCount"><?= $total_likes ?></span>)
                        </button>
                    </div>
                <?php else: ?>
                    <?php
                    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM likes WHERE article_id = ?");
                    $stmt->execute([$article['id']]);
                    $total_likes = $stmt->fetch()['total'];
                    ?>
                    <div class="like-section">
                        <div style="color: #6b7280; font-size: 1.1rem;">
                            <i class="fas fa-heart"></i> <?= $total_likes ?> likes
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Comments Section -->
                <div class="comments-section">
                    <h3 class="comments-title"><i class="fas fa-comments"></i> Komentar (<?= count($comments) ?>)</h3>
                    
                    <!-- Add Comment Form -->
                    <div class="comment-form">
                        <h4 style="color: #374151; margin-bottom: 1.5rem; font-size: 1.3rem;">Tulis Komentar</h4>
                        
                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-error">
                                <i class="fas fa-exclamation-triangle"></i>
                                <?php if ($_GET['error'] == 'empty'): ?>
                                    Nama dan komentar harus diisi!
                                <?php elseif ($_GET['error'] == 'db'): ?>
                                    Error database: <?= htmlspecialchars($_GET['msg'] ?? 'Unknown error') ?>
                                <?php else: ?>
                                    Gagal menambah komentar!
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($_GET['success'])): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i> Komentar berhasil ditambahkan!
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <form method="POST" action="comment_handler.php">
                                <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                                <input type="hidden" name="redirect_page" value="read.php">
                                
                                <div class="form-group">
                                    <label>Komentar sebagai: <?= htmlspecialchars($_SESSION['username']) ?></label>
                                    <textarea name="comment" rows="4" required placeholder="Tulis komentar Anda..."></textarea>
                                </div>
                                
                                <button type="submit" name="add_comment" class="btn btn-success">
                                    <i class="fas fa-paper-plane"></i> Kirim Komentar
                                </button>
                            </form>
                        <?php else: ?>
                            <div style="text-align: center; padding: 2rem; color: #6b7280;">
                                <i class="fas fa-lock" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                                <p>Silakan <a href="auth_login.php" style="color: #3b82f6;">login</a> untuk berkomentar</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Comments List -->
                    <?php if (empty($comments)): ?>
                        <div class="empty-comments">
                            <i class="fas fa-comments"></i>
                            <h4>Belum ada komentar</h4>
                            <p>Jadilah yang pertama berkomentar!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach($comments as $comment): ?>
                            <div class="comment-item">
                                <div class="comment-header">
                                    <div>
                                        <span class="comment-author">
                                            <?= htmlspecialchars($comment['name'] ?? 'Anonymous') ?>
                                        </span>
                                    </div>
                                    <span class="comment-date"><?= date('d M Y H:i', strtotime($comment['created_at'])) ?></span>
                                </div>
                                <p class="comment-text"><?= nl2br(htmlspecialchars($comment['comment'])) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="back-section">
                    <a href="public_home.php" class="btn"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
                </div>
            </article>
        </div>
    </main>

    <script>
    function toggleLike(articleId) {
        const btn = document.getElementById('likeBtn');
        const text = document.getElementById('likeText');
        const count = document.getElementById('likeCount');
        
        btn.disabled = true;
        
        fetch('like_handler.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'article_id=' + articleId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.action === 'liked') {
                    btn.classList.add('liked');
                    text.textContent = 'Unlike';
                } else {
                    btn.classList.remove('liked');
                    text.textContent = 'Like';
                }
                count.textContent = data.total_likes;
            }
            btn.disabled = false;
        })
        .catch(error => {
            console.error('Error:', error);
            btn.disabled = false;
        });
    }
    </script>
</body>
</html>