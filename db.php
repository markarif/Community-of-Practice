<?php
// db.php - Database connection
// Include this file at the top of every PHP page using:
// require_once 'db.php';

$host = 'sql311.infinityfree.com';
$db   = 'if0_41285448_innovations';
$user = 'if0_41285448';
$pass = 'Liverpool1105';
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("
        <div style='font-family:Arial;max-width:600px;margin:60px auto;
                    padding:30px;background:#fff0f0;border-left:5px solid #e74c3c;
                    border-radius:8px;'>
            <h2 style='color:#c0392b;'>Database Connection Error</h2>
            <p style='color:#555;'>" . $e->getMessage() . "</p>
            <p style='color:#888;font-size:13px;'>Please check your database credentials.</p>
        </div>
    ");
}
?>