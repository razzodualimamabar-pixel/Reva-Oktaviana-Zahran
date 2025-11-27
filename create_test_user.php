<?php
require_once 'config.php';

try {
    // Create test admin user
    $username = 'admin';
    $password = 'admin123';
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Check if user already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    
    if ($stmt->fetch()) {
        echo "❌ User 'admin' already exists<br>";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, email, role) VALUES (?, ?, ?, ?, ?)");
        $result = $stmt->execute([$username, $hashed_password, 'Administrator', 'admin@school.com', 'admin']);
        
        if ($result) {
            echo "✅ Test user created successfully!<br>";
            echo "Username: <strong>admin</strong><br>";
            echo "Password: <strong>admin123</strong><br>";
        } else {
            echo "❌ Failed to create user<br>";
        }
    }
    
    // Also create test siswa
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute(['siswa']);
    
    if (!$stmt->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, email, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute(['siswa', password_hash('siswa123', PASSWORD_DEFAULT), 'Test Siswa', 'siswa@school.com', 'siswa']);
        echo "✅ Test siswa created: username=siswa, password=siswa123<br>";
    }
    
    // Create test guru
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute(['guru']);
    
    if (!$stmt->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, email, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute(['guru', password_hash('guru123', PASSWORD_DEFAULT), 'Test Guru', 'guru@school.com', 'guru']);
        echo "✅ Test guru created: username=guru, password=guru123<br>";
    }
    
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>

<p><a href="debug_login.php">← Back to Debug</a></p>
<p><a href="auth_login.php">← Try Login</a></p>