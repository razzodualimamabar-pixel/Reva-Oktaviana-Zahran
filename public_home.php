<?php
session_start();
require_once 'config.php';

// Tentukan dashboard URL berdasarkan role user
$dashboard_url = 'auth_login.php';
$dashboard_text = 'Login';
$dashboard_icon = 'fas fa-sign-in-alt';
$show_back_to_panel = false;
$back_panel_url = '';
$back_panel_text = '';
$back_panel_icon = '';

if (isset($_SESSION['role'])) {
    $dashboard_url = 'public_home.php';
    $dashboard_text = 'Halaman Publik';
    $dashboard_icon = 'fas fa-home';
    
    if (isset($_GET['from_panel'])) {
        $show_back_to_panel = true;
        switch ($_SESSION['role']) {
            case 'admin':
                $back_panel_url = 'admin_panel.php';
                $back_panel_text = 'Kembali ke Dashboard';
                $back_panel_icon = 'fas fa-arrow-left';
                break;
            case 'guru':
                $back_panel_url = 'guru_panel.php';
                $back_panel_text = 'Kembali ke Dashboard';
                $back_panel_icon = 'fas fa-arrow-left';
                break;
            case 'siswa':
                $back_panel_url = 'siswa_panel.php';
                $back_panel_text = 'Kembali ke Dashboard';
                $back_panel_icon = 'fas fa-arrow-left';
                break;
        }
    }
}

// Handle search
$search_query = $_GET['search'] ?? '';
$where_clause = "WHERE a.status = 'published'";
$params = [];

if (!empty($search_query)) {
    $where_clause .= " AND (a.title LIKE ? OR a.content LIKE ? OR a.author LIKE ? OR a.category LIKE ?)";
    $search_param = '%' . $search_query . '%';
    $params = [$search_param, $search_param, $search_param, $search_param];
}

// Ambil artikel dengan search
$stmt = $pdo->prepare("
    SELECT a.*, 
           COUNT(DISTINCT c.id) as comment_count,
           COUNT(DISTINCT l.id) as like_count
    FROM articles a 
    LEFT JOIN comments c ON a.id = c.article_id 
    LEFT JOIN likes l ON a.id = l.article_id 
    $where_clause
    GROUP BY a.id 
    ORDER BY a.created_at DESC 
    LIMIT 12
");
$stmt->execute($params);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil artikel populer (hanya jika tidak ada pencarian)
$popular_articles = [];
if (empty($search_query)) {
    $stmt = $pdo->prepare("
        SELECT a.*, 
               COUNT(DISTINCT c.id) as comment_count,
               COUNT(DISTINCT l.id) as like_count,
               (COUNT(DISTINCT c.id) + COUNT(DISTINCT l.id)) as popularity_score
        FROM articles a 
        LEFT JOIN comments c ON a.id = c.article_id 
        LEFT JOIN likes l ON a.id = l.article_id 
        WHERE a.status = 'published'
        GROUP BY a.id 
        HAVING popularity_score > 0
        ORDER BY popularity_score DESC, a.created_at DESC 
        LIMIT 5
    ");
    $stmt->execute();
    $popular_articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Mading Publik - Baca Artikel Sekolah</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 50%, #e2e8f0 100%);
            background-attachment: fixed;
            line-height: 1.6;
            color: #334155;
            position: relative;
        }
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(circle at 25% 25%, rgba(5,150,105,0.05) 0%, transparent 50%),
                              radial-gradient(circle at 75% 75%, rgba(4,120,87,0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        /* Header */
        .header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
        }
        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: #059669;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .nav {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }
        .nav a {
            color: #64748b;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s;
            font-weight: 500;
        }
        .nav a:hover {
            background: #f0fdf4;
            color: #059669;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #065f46 0%, #047857 50%, #059669 100%);
            color: white;
            padding: 3rem 0;
            text-align: center;
            opacity: 0;
            animation: fadeInHero 0.8s ease-out 0.2s forwards;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: floatDots 20s linear infinite;
        }
        @keyframes floatDots {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(-50px, -50px) rotate(360deg); }
        }
        .hero h2 {
            font-size: clamp(2rem, 5vw, 3rem);
            margin-bottom: 1rem;
            font-weight: 700;
            position: relative;
            z-index: 2;
            animation: titleGlow 3s ease-in-out infinite alternate;
        }
        @keyframes titleGlow {
            0% { text-shadow: 0 0 20px rgba(255,255,255,0.3); }
            100% { text-shadow: 0 0 30px rgba(255,255,255,0.5), 0 0 40px rgba(5,150,105,0.3); }
        }
        .hero p {
            font-size: 1.1rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto 2rem;
        }
        .search-form {
            max-width: 500px;
            margin: 0 auto;
            position: relative;
        }
        .search-input {
            width: 100%;
            padding: 1rem 3rem 1rem 1rem;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            outline: none;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .search-btn {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: #059669;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
        }
        .search-btn:hover {
            background: #047857;
            transform: translateY(-50%) scale(1.15);
            box-shadow: 0 8px 20px rgba(5, 150, 105, 0.3);
        }
        
        /* Main Content */
        .main {
            padding: 3rem 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }
        .section-title h3 {
            font-size: 2rem;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }
        .section-title p {
            color: #64748b;
            font-size: 1.1rem;
        }
        
        /* Main Layout */
        .content-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 3rem;
            align-items: start;
        }
        
        /* Articles Grid */
        .articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        /* Popular Articles Sidebar */
        .popular-sidebar {
            position: sticky;
            top: 100px;
            max-height: calc(100vh - 120px);
            overflow-y: auto;
        }
        .popular-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #e2e8f0;
        }
        .popular-title {
            font-size: 1.5rem;
            color: #1e293b;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .popular-item {
            display: flex;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid #f1f5f9;
            transition: all 0.3s;
        }
        .popular-item:last-child {
            border-bottom: none;
        }
        .popular-item:hover {
            background: #f8fafc;
            margin: 0 -1rem;
            padding: 1rem;
            border-radius: 8px;
            transform: translateY(-2px) scale(1.02);
        }
        .popular-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .popular-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .popular-content {
            flex: 1;
        }
        .popular-item-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: #1e293b;
            line-height: 1.4;
            margin-bottom: 0.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .popular-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 0.8rem;
            color: #64748b;
        }
        .popular-stats {
            display: flex;
            gap: 0.5rem;
        }
        
        .article-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            border: 1px solid #e2e8f0;
            position: relative;
        }
        .article-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(5,150,105,0.02), rgba(4,120,87,0.02));
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: 0;
            pointer-events: none;
        }
        .article-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }
        .article-card:hover::before {
            opacity: 1;
        }
        
        .article-image {
            height: 200px;
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
        }
        .article-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .article-card:hover .article-image img {
            transform: scale(1.05);
        }
        .no-image {
            background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            font-size: 2rem;
        }
        
        .article-content {
            padding: 1.5rem;
        }
        
        .article-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .category-badge {
            background: #059669;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: capitalize;
        }
        .article-date {
            color: #64748b;
            font-size: 0.9rem;
        }
        
        .article-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.75rem;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .article-excerpt {
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .article-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid #f1f5f9;
        }
        
        .article-author {
            color: #64748b;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .article-stats {
            display: flex;
            gap: 1rem;
            color: #64748b;
            font-size: 0.9rem;
        }
        .article-stats span {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: linear-gradient(135deg, #059669, #047857);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        .btn:hover {
            background: linear-gradient(135deg, #047857, #065f46);
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 35px rgba(5, 150, 105, 0.4);
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .empty-state i {
            font-size: 4rem;
            color: #cbd5e1;
            margin-bottom: 1rem;
        }
        .empty-state h4 {
            color: #475569;
            margin-bottom: 0.5rem;
        }
        .empty-state p {
            color: #64748b;
        }
        
        /* Footer */
        .footer {
            background: #1e293b;
            color: #94a3b8;
            text-align: center;
            padding: 2rem 0;
            margin-top: 4rem;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .container { padding: 0 1rem; }
            .header .container { padding: 1rem; }
            .hero { padding: 2rem 0; }
            .hero h2 { font-size: 2rem; }
            .search-form { max-width: 100%; }
            .search-input { padding: 0.875rem 3rem 0.875rem 1rem; }
            .content-layout {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            .articles-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            .article-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            .nav {
                flex-direction: column;
                gap: 0.25rem;
            }
            .popular-sidebar {
                position: static;
                max-height: none;
            }
        }
        
        @media (max-width: 480px) {
            .article-content { padding: 1rem; }
            .article-footer {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInHero {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .article-card {
            opacity: 0;
            animation: fadeInUp 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }
        
        .article-card:nth-child(1) { animation-delay: 0.1s; }
        .article-card:nth-child(2) { animation-delay: 0.15s; }
        .article-card:nth-child(3) { animation-delay: 0.2s; }
        .article-card:nth-child(4) { animation-delay: 0.25s; }
        .article-card:nth-child(5) { animation-delay: 0.3s; }
        .article-card:nth-child(6) { animation-delay: 0.35s; }
        .article-card:nth-child(7) { animation-delay: 0.4s; }
        .article-card:nth-child(8) { animation-delay: 0.45s; }
        .article-card:nth-child(9) { animation-delay: 0.5s; }
        .article-card:nth-child(10) { animation-delay: 0.55s; }
        .article-card:nth-child(11) { animation-delay: 0.6s; }
        .article-card:nth-child(12) { animation-delay: 0.65s; }
    </style>
</head>

<body>
    <header class="header">
        <div class="container">
            <a href="#" class="logo"><i class="fas fa-newspaper"></i> E-Mading Digital</a>
            <nav class="nav">
                <?php if (isset($_SESSION['role'])): ?>
                    <?php if ($show_back_to_panel): ?>
                        <a href="<?= $back_panel_url ?>"><i class="<?= $back_panel_icon ?>"></i> <?= $back_panel_text ?></a>
                    <?php else: ?>
                        <?php
                        switch ($_SESSION['role']) {
                            case 'admin': $panel_url = 'admin_panel.php'; $panel_text = 'Panel Admin'; break;
                            case 'guru': $panel_url = 'guru_panel.php'; $panel_text = 'Panel Guru'; break;
                            case 'siswa': $panel_url = 'siswa_panel.php'; $panel_text = 'Panel Siswa'; break;
                        }
                        ?>
                        <a href="<?= $panel_url ?>"><?= $panel_text ?></a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?= $dashboard_url ?>"><?= $dashboard_text ?></a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <div class="hero">
        <div class="container">
            <h2><i class="fas fa-newspaper"></i> E-Mading Digital</h2>
            <p>Baca artikel dan berita terbaru dari komunitas sekolah</p>
            <form class="search-form" method="GET">
                <input type="text" name="search" class="search-input" placeholder="Cari artikel, penulis, kategori, atau topik..." value="<?= htmlspecialchars($search_query) ?>">
                <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>

    <main class="main">
        <div class="container">
            <div class="section-title">
                <h3><?= !empty($search_query) ? 'Hasil Pencarian' : 'Artikel Terbaru' ?></h3>
                <p><?= !empty($search_query) ? 'Menampilkan hasil untuk "' . htmlspecialchars($search_query) . '"' : 'Temukan cerita menarik dari siswa dan guru' ?></p>
            </div>
            
            <div class="content-layout">
                <div class="main-content-area">
                    <?php if (empty($articles)): ?>
                        <div class="empty-state">
                            <i class="fas fa-<?= !empty($search_query) ? 'search' : 'newspaper' ?>"></i>
                            <h4><?= !empty($search_query) ? 'Tidak Ada Hasil' : 'Belum Ada Artikel' ?></h4>
                            <p><?= !empty($search_query) ? 'Tidak ditemukan artikel yang sesuai dengan pencarian Anda' : 'Artikel akan muncul di sini setelah dipublikasikan' ?></p>
                            <?php if (!empty($search_query)): ?>
                                <a href="public_home.php" class="btn" style="margin-top: 1rem;"><i class="fas fa-arrow-left"></i> Lihat Semua Artikel</a>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="articles-grid">
                            <?php foreach ($articles as $article): ?>
                                <article class="article-card">
                                    <div class="article-image">
                                        <?php 
                                        $image_path = $article['image'];
                                        $show_image = false;
                                        
                                        if (!empty($image_path)) {
                                            if (file_exists($image_path)) {
                                                $show_image = true;
                                            } elseif (file_exists('./' . $image_path)) {
                                                $image_path = './' . $image_path;
                                                $show_image = true;
                                            } elseif (filter_var($image_path, FILTER_VALIDATE_URL)) {
                                                $show_image = true;
                                            }
                                        }
                                        
                                        if ($show_image): ?>
                                            <img src="<?= htmlspecialchars($image_path) ?>" alt="<?= htmlspecialchars($article['title']) ?>" loading="lazy">
                                        <?php else: ?>
                                            <div class="no-image">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="article-content" style="position: relative; z-index: 2;">
                                        <div class="article-meta">
                                            <span class="category-badge"><?= htmlspecialchars($article['category']) ?></span>
                                            <span class="article-date">
                                                <i class="fas fa-calendar-alt"></i>
                                                <?= date('d M Y', strtotime($article['created_at'])) ?>
                                            </span>
                                        </div>
                                        
                                        <h3 class="article-title"><?= htmlspecialchars($article['title']) ?></h3>
                                        <p class="article-excerpt"><?= substr(strip_tags($article['content']), 0, 150) ?>...</p>
                                        
                                        <div class="article-footer">
                                            <div class="article-author">
                                                <i class="fas fa-user-circle"></i>
                                                <?= htmlspecialchars($article['author']) ?>
                                            </div>
                                            
                                            <div class="article-stats">
                                                <span><i class="fas fa-heart"></i> <?= $article['like_count'] ?></span>
                                                <span><i class="fas fa-comment"></i> <?= $article['comment_count'] ?></span>
                                            </div>
                                        </div>
                                        
                                        <a href="read.php?id=<?= $article['id'] ?>" class="btn">
                                            <i class="fas fa-arrow-right"></i>
                                            Baca Artikel
                                        </a>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($popular_articles) && empty($search_query)): ?>
                <aside class="popular-sidebar">
                    <div class="popular-card">
                        <h3 class="popular-title">
                            <i class="fas fa-fire" style="color: #f59e0b;"></i>
                            Artikel Populer
                        </h3>
                        <?php foreach ($popular_articles as $popular): ?>
                            <a href="read.php?id=<?= $popular['id'] ?>" class="popular-item" style="text-decoration: none; color: inherit;">
                                <div class="popular-image">
                                    <?php 
                                    $pop_image_path = $popular['image'];
                                    $pop_show_image = false;
                                    
                                    if (!empty($pop_image_path)) {
                                        if (file_exists($pop_image_path)) {
                                            $pop_show_image = true;
                                        } elseif (file_exists('./' . $pop_image_path)) {
                                            $pop_image_path = './' . $pop_image_path;
                                            $pop_show_image = true;
                                        } elseif (filter_var($pop_image_path, FILTER_VALIDATE_URL)) {
                                            $pop_show_image = true;
                                        }
                                    }
                                    
                                    if ($pop_show_image): ?>
                                        <img src="<?= htmlspecialchars($pop_image_path) ?>" alt="<?= htmlspecialchars($popular['title']) ?>">
                                    <?php else: ?>
                                        <i class="fas fa-image" style="color: #cbd5e1;"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="popular-content">
                                    <h4 class="popular-item-title"><?= htmlspecialchars($popular['title']) ?></h4>
                                    <div class="popular-meta">
                                        <span><?= htmlspecialchars($popular['author']) ?></span>
                                        <div class="popular-stats">
                                            <span><i class="fas fa-heart"></i> <?= $popular['like_count'] ?></span>
                                            <span><i class="fas fa-comment"></i> <?= $popular['comment_count'] ?></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </aside>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 E-Mading Digital Sekolah. Semua hak dilindungi.</p>
        </div>
    </footer>
</body>
</html>