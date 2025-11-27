<?php
require_once 'config.php';

echo "<h2>Debug Login System</h2>";

// Test database connection
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
    $total = $stmt->fetch()['total'];
    echo "✅ Database connected - Total users: " . $total . "<br>";
} catch(Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
    exit;
}

// Show all users
echo "<h3>Users in database:</h3>";
$stmt = $pdo->query("SELECT id, username, role, full_name FROM users");
while($user = $stmt->fetch()) {
    echo "ID: {$user['id']} | Username: {$user['username']} | Role: {$user['role']} | Name: {$user['full_name']}<br>";
}

// Test login form
if ($_POST) {
    echo "<h3>Login Test Result:</h3>";
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    echo "Trying username: " . htmlspecialchars($username) . "<br>";
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user) {
        echo "✅ User found in database<br>";
        echo "Stored password hash: " . substr($user['password'], 0, 20) . "...<br>";
        
        if (password_verify($password, $user['password'])) {
            echo "✅ Password verification SUCCESS<br>";
            echo "User role: " . $user['role'] . "<br>";
        } else {
            echo "❌ Password verification FAILED<br>";
            echo "Input password: " . htmlspecialchars($password) . "<br>";
        }
    } else {
        echo "❌ User NOT found in database<br>";
    }
}
?>

<h3>Test Login:</h3>
<form method="POST" style="border: 1px solid #ccc; padding: 20px; max-width: 400px;">
    <div style="margin-bottom: 10px;">
        <label>Username:</label><br>
        <input type="text" name="username" required style="width: 100%; padding: 5px;">
    </div>
    <div style="margin-bottom: 10px;">
        <label>Password:</label><br>
        <input type="password" name="password" required style="width: 100%; padding: 5px;">
    </div>
    <button type="submit" style="background: #007cba; color: white; padding: 10px 20px; border: none;">Test Login</button>
</form>

<h3>Create Test User:</h3>
<form method="POST" action="create_test_user.php" style="border: 1px solid #ccc; padding: 20px; max-width: 400px;">
    <p>Username: <strong>admin</strong> | Password: <strong>admin123</strong></p>
    <button type="submit" style="background: #28a745; color: white; padding: 10px 20px; border: none;">Create Test User</button>
</form>

<p><a href="auth_login.php">← Back to Login</a></p>