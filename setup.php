<?php
/**
 * Setup Script — Run once to create DB and seed data
 * Access: http://localhost/maruhubi%20villas/setup.php
 * DELETE THIS FILE after first run!
 */

$host    = 'localhost';
$user    = 'root';
$pass    = '';
$dbname  = 'maruhubi_villas';

try {
    // Connect without DB first
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    // Create DB
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname`");

    // Read and execute schema
    $sql = file_get_contents(__DIR__ . '/database.sql');
    // Strip USE and CREATE DATABASE lines since we already handled those
    $sql = preg_replace('/^CREATE DATABASE.*?;/ms', '', $sql);
    $sql = preg_replace('/^USE .*?;/ms', '', $sql);

    // Split and execute each statement
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    foreach ($statements as $stmt) {
        if (!empty($stmt)) {
            $pdo->exec($stmt);
        }
    }

    // Fix admin password hash (the seed uses a placeholder)
    $hash = password_hash('Admin@2024', PASSWORD_BCRYPT, ['cost' => 12]);
    $pdo->exec("USE `$dbname`");
    $upd = $pdo->prepare("UPDATE admins SET password_hash = ? WHERE username = 'admin'");
    $upd->execute([$hash]);

    echo "<div style='font-family:sans-serif;padding:40px;background:#0a1628;color:#fff;min-height:100vh'>";
    echo "<h1 style='color:#c9a84c'>✅ Maruhubi Villas — Setup Complete!</h1>";
    echo "<p>Database <strong>$dbname</strong> created and seeded successfully.</p>";
    echo "<hr style='border-color:#c9a84c33'>";
    echo "<h3>Admin Login Credentials:</h3>";
    echo "<p>URL: <a href='/maruhubi%20villas/admin/login.php' style='color:#00b4d8'>/admin/login.php</a></p>";
    echo "<p>Username: <strong>admin</strong></p>";
    echo "<p>Password: <strong>Admin@2024</strong></p>";
    echo "<hr style='border-color:#c9a84c33'>";
    echo "<p style='color:#ff6b6b;font-weight:bold'>⚠️ IMPORTANT: Delete this file (setup.php) from your server immediately!</p>";
    echo "<a href='/maruhubi%20villas/' style='color:#c9a84c;font-size:1.2em'>→ Go to Website</a>";
    echo "</div>";

} catch (PDOException $e) {
    echo "<div style='font-family:sans-serif;padding:40px;background:#1a0000;color:#fff'>";
    echo "<h1>❌ Setup Failed</h1>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Please check your MySQL credentials in this file and try again.</p>";
    echo "</div>";
}
