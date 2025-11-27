<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== DEBUG ADMIN PAGES ===<br>";

// Test database connection
echo "1. Testing database connection...<br>";
try {
    require_once 'config.php';
    echo "✓ Database connection successful<br>";
} catch(Exception $e) {
    echo "✗ Database error: " . $e->getMessage() . "<br>";
}

// Test session
echo "<br>2. Testing session...<br>";
session_start();
if (isset($_SESSION['user_id'])) {
    echo "✓ Session active - User ID: " . $_SESSION['user_id'] . "<br>";
    echo "✓ Role: " . ($_SESSION['role'] ?? 'not set') . "<br>";
} else {
    echo "✗ No active session<br>";
}

// Test table existence
echo "<br>3. Testing table existence...<br>";
try {
    $tables = ['categories', 'articles', 'users'];
    foreach($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✓ Table '$table' exists<br>";
        } else {
            echo "✗ Table '$table' missing<br>";
        }
    }
} catch(Exception $e) {
    echo "✗ Table check error: " . $e->getMessage() . "<br>";
}

// Test categories table structure
echo "<br>4. Testing categories table structure...<br>";
try {
    $stmt = $pdo->query("DESCRIBE categories");
    $columns = $stmt->fetchAll();
    echo "Categories table columns:<br>";
    foreach($columns as $col) {
        echo "- " . $col['Field'] . " (" . $col['Type'] . ")<br>";
    }
} catch(Exception $e) {
    echo "✗ Categories table error: " . $e->getMessage() . "<br>";
}

echo "<br><a href='admin_categories.php'>Test Categories Page</a><br>";
echo "<a href='admin_articles.php'>Test Articles Page</a><br>";
echo "<a href='admin_reports.php'>Test Reports Page</a><br>";
?>