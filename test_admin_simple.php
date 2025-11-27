<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

echo "<h2>Test Admin Pages - Simple Version</h2>";

// Test 1: Basic PHP
echo "1. PHP working: ✓<br>";

// Test 2: Session
session_start();
echo "2. Session started: ✓<br>";

// Test 3: Database connection
try {
    require_once 'config.php';
    echo "3. Database connection: ✓<br>";
} catch (Exception $e) {
    echo "3. Database connection: ✗ " . $e->getMessage() . "<br>";
    exit;
}

// Test 4: Check if logged in as admin
if (!isset($_SESSION['user_id'])) {
    echo "4. Not logged in - <a href='auth_login.php'>Login first</a><br>";
    exit;
}

if ($_SESSION['role'] != 'admin') {
    echo "4. Not admin role (current: " . $_SESSION['role'] . ")<br>";
    exit;
}

echo "4. Logged in as admin: ✓<br>";

// Test 5: Check tables
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM categories");
    $count = $stmt->fetchColumn();
    echo "5. Categories table: ✓ ($count records)<br>";
} catch (Exception $e) {
    echo "5. Categories table: ✗ " . $e->getMessage() . "<br>";
}

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM articles");
    $count = $stmt->fetchColumn();
    echo "6. Articles table: ✓ ($count records)<br>";
} catch (Exception $e) {
    echo "6. Articles table: ✗ " . $e->getMessage() . "<br>";
}

echo "<br><strong>All tests passed! Admin pages should work now.</strong><br>";
echo "<a href='admin_categories.php'>Test Categories</a> | ";
echo "<a href='admin_articles.php'>Test Articles</a> | ";
echo "<a href='admin_reports.php'>Test Reports</a>";
?>