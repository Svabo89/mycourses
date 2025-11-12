<?php
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');

require APP_PATH . '/Config.php';

$config = App\Config::get('database');
$dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";

try {
    $pdo = new PDO($dsn, $config['user'], $config['pass']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $password = 'password123';
    $hash = password_hash($password, PASSWORD_DEFAULT);

    echo "<h1>Password Update Script</h1>";
    echo "<p><strong>Generated hash for 'password123':</strong> $hash</p>";

    $sql = "UPDATE attendee SET password = :password";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':password', $hash);

    if ($stmt->execute()) {
        echo "<p style='color: green;'><strong>✓ Successfully updated passwords for all users!</strong></p>";
        echo "<h2>You can now login with:</h2>";
        echo "<ul>";
        echo "<li>admin@rit.edu / password123</li>";
        echo "<li>schwabo@rit.edu / password123</li>";
        echo "<li>jordan@rit.edu / password123</li>";
        echo "<li>alex@rit.edu / password123</li>";
        echo "<li>sam@rit.edu / password123</li>";
        echo "<li>morgan@rit.edu / password123</li>";
        echo "</ul>";
        echo "<p><a href='/signin'>Go to Sign In</a></p>";
        echo "<hr>";
        echo "<p style='color: red;'><strong>IMPORTANT: Delete this file (public/update_passwords.php) after use for security!</strong></p>";
    } else {
        echo "<p style='color: red;'>Failed to update passwords.</p>";
    }

} catch (PDOException $e) {
    echo "<p style='color: red;'>Database error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
