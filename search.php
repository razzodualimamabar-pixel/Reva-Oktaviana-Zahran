<?php
session_start();
require_once 'config.php';

$search_query = $_GET['q'] ?? '';
$category = $_GET['category'] ?? '';
$sort = $_GET['sort'] ?? 'newest';

$where_clause = "WHERE a.status = 'published'";
$params = [];

if (!empty($search_query)) {
    $where_clause .= " AND (a.title LIKE ? OR a.content LIKE ? OR a.author LIKE ?)";
    $search_param = '%' . $search_query . '%';
    $params = [$search_param, $search_param, $search_param];
}

if (!empty($category)) {
    $where_clause .= " AND a.category = ?";
    $params[] = $category;
}

switch($sort) {
    case 'oldest':
        $order_clause = 'ORDER BY a.created_at ASC';
        break;
    case 'popular':
        $order_clause = 'ORDER BY like_count DESC, a.created_at DESC';
        break;
    case 'title':
        $order_clause = 'ORDER BY a.title ASC';
        break;
    default:
        $order_clause = 'ORDER BY a.created_at DESC';
        break;
}

$stmt = $pdo->prepare("
    SELECT a.*, 
           COUNT(DISTINCT c.id) as comment_count,
           COUNT(DISTINCT l.id) as like_count
    FROM articles a 
    LEFT JOIN comments c ON a.id = c.article_id 
    LEFT JOIN likes l ON a.id = l.article_id 
    $where_clause
    GROUP BY a.id 
    $order_clause
");
$stmt->execute($params);
$articles = $stmt->fetchAll();

// Get categories
$stmt = $pdo->query("SELECT DISTINCT category FROM articles WHERE status = 'published'");
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Artikel - E-Mading</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <h1 class="logo"><i class="fas fa-search"></i> Pencarian Artikel</h1>
            <nav class="nav">
                <a href="public_home.php">Beranda</a>
                <a href="public_view.php">Semua Artikel</a>
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container" style="padding: 2rem 20px;">
            <!-- Advanced Search Form -->
            <div style="background: white; padding: 2rem; border-radius: 15px; margin-bottom: 2rem; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <h3 style="margin-bottom: 1.5rem;"><i class="fas fa-filter"></i> Pencarian Lanjutan</h3>
                
                <form method="GET" style="display: grid; gap: 1rem;">
                    <div style="display: grid; grid-template-columns: 1fr auto auto; gap: 1rem; align-items: end;">
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Kata Kunci</label>
                            <input type="text" name="q" value="<?= htmlspecialchars($search_query) ?>" 
                                   placeholder="Cari judul, konten, atau penulis..." 
                                   style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Kategori</label>
                            <select name="category" style="padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px;">
                                <option value="">Semua Kategori</option>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?= $cat['category'] ?>" <?= $category === $cat['category'] ? 'selected' : '' ?>>
                                        <?= ucfirst($cat['category']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Urutkan</label>
                            <select name="sort" style="padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px;">
                                <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Terbaru</option>
                                <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>Terlama</option>
                                <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Terpopuler</option>
                                <option value="title" <?= $sort === 'title' ? 'selected' : '' ?>>Judul A-Z</option>
                            </select>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 1rem;">
                        <button type="submit" class="btn"><i class="fas fa-search"></i> Cari</button>
                        <a href="search.php" class="btn" style="background: #6b7280;"><i class="fas fa-refresh"></i> Reset</a>
                    </div>
                </form>
            </div>

            <!-- Search Results -->
            <?php if (!empty($search_query) || !empty($category)): ?>
                <div style="margin-bottom: 2rem; text-align: center; color: #6b7280;">
                    <h3>Hasil Pencarian (<?= count($articles) ?> artikel)</h3>
                    <?php if (!empty($search_query)): ?>
                        <p>Kata kunci: "<?= htmlspecialchars($search_query) ?>"</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if (empty($articles)): ?>
                <div style="text-align: center; padding: 3rem; background: #f8fafc; border-radius: 15px;">
                    <h4 style="color: #6b7280; margin-bottom: 1rem;"><i class="fas fa-search"></i> Tidak Ada Hasil</h4>
                    <p style="color: #9ca3af;">Coba gunakan kata kunci yang berbeda atau ubah filter pencarian.</p>
                </div>
            <?php else: ?>
                <div class="grid">
                    <?php foreach($articles as $article): ?>
                    <article class="card">
                        <?php if ($article['image']): ?>
                        <div class="card-image">
                            <img src="<?= $article['image'] ?>" alt="<?= htmlspecialchars($article['title']) ?>">
                        </div>
                        <?php endif; ?>
                        
                        <div class="card-content">
                            <div style="margin-bottom: 0.5rem;">
                                <span style="background: #1e40af; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">
                                    <?= ucfirst($article['category']) ?>
                                </span>
                            </div>
                            <h4><?= htmlspecialchars($article['title']) ?></h4>
                            <p><?= substr(htmlspecialchars($article['content']), 0, 150) ?>...</p>
                            <div class="card-meta">
                                <span>Oleh: <?= htmlspecialchars($article['author']) ?></span>
                                <span><?= date('d M Y', strtotime($article['created_at'])) ?></span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                                <div style="display: flex; gap: 1rem; color: #6b7280; font-size: 0.9rem;">
                                    <span><i class="fas fa-heart"></i> <?= $article['like_count'] ?></span>
                                    <span><i class="fas fa-comment"></i> <?= $article['comment_count'] ?></span>
                                </div>
                                <a href="read.php?id=<?= $article['id'] ?>" class="btn-read">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 E-Mading Sekolah</p>
        </div>
    </footer>
</body>
</html>