<?php
echo "<h2>Debug Info</h2>";

// Test file exists
echo "✅ File read.php exists: " . (file_exists('read.php') ? 'YES' : 'NO') . "<br>";

// Test database connection
try {
    require_once 'config.php';
    echo "✅ Database connection: SUCCESS<br>";
    
    // Check articles
    $stmt = $pdo->query("SELECT id, title, status FROM articles ORDER BY id");
    $articles = $stmt->fetchAll();
    
    echo "<br><strong>Available Articles:</strong><br>";
    foreach($articles as $article) {
        echo "- ID: {$article['id']}, Title: {$article['title']}, Status: {$article['status']}<br>";
    }
    
    // Test specific article
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = 6");
    $stmt->execute();
    $article = $stmt->fetch();
    
    echo "<br><strong>Article ID 6:</strong><br>";
    if ($article) {
        echo "✅ Found: " . $article['title'] . " (Status: " . $article['status'] . ")<br>";
    } else {
        echo "❌ Not found<br>";
    }
    
} catch(Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

echo "<br><a href='read.php?id=1'>Test read.php?id=1</a><br>";
echo "<a href='read.php?id=2'>Test read.php?id=2</a><br>";
echo "<a href='read.php?id=3'>Test read.php?id=3</a><br>";
?>