<?php
require_once 'config.php';

if ($_POST) {
    $article_id = 1;
    $name = $_POST['name'];
    $email = $_POST['email'];
    $comment = $_POST['comment'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO comments (article_id, name, email, comment) VALUES (?, ?, ?, ?)");
        $result = $stmt->execute([$article_id, $name, $email, $comment]);
        
        if ($result) {
            echo "✅ Komentar berhasil ditambahkan!<br>";
        } else {
            echo "❌ Gagal menambahkan komentar<br>";
        }
    } catch(PDOException $e) {
        echo "❌ Error: " . $e->getMessage() . "<br>";
    }
}

// Show existing comments
try {
    $stmt = $pdo->query("SELECT * FROM comments ORDER BY created_at DESC");
    $comments = $stmt->fetchAll();
    
    echo "<h3>Komentar yang ada (" . count($comments) . "):</h3>";
    foreach($comments as $comment) {
        echo "<div style='border: 1px solid #ddd; padding: 10px; margin: 10px 0;'>";
        echo "<strong>" . htmlspecialchars($comment['name']) . "</strong><br>";
        echo htmlspecialchars($comment['comment']) . "<br>";
        echo "<small>" . $comment['created_at'] . "</small>";
        echo "</div>";
    }
} catch(PDOException $e) {
    echo "❌ Error loading comments: " . $e->getMessage();
}
?>

<h2>Test Form Komentar</h2>
<form method="POST">
    <div>
        <label>Nama:</label><br>
        <input type="text" name="name" required>
    </div>
    <div>
        <label>Email:</label><br>
        <input type="email" name="email">
    </div>
    <div>
        <label>Komentar:</label><br>
        <textarea name="comment" required></textarea>
    </div>
    <button type="submit">Kirim</button>
</form>

<br><a href="read.php?id=1">Test di halaman read</a>