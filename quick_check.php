<?php
require_once 'config.php';
$stmt = $pdo->query("SELECT id, title, image FROM articles WHERE status = 'published' ORDER BY created_at DESC LIMIT 5");
while($row = $stmt->fetch()) {
    echo "ID: " . $row['id'] . " | Title: " . substr($row['title'], 0, 20) . " | Image: " . $row['image'] . "\n";
}
?>