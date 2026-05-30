<?php
require_once __DIR__ . '/../config/config.php';

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
    ]);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
    $pdo->exec("USE " . DB_NAME);

    $sqlFile = __DIR__ . '/../database/schema.sql';
    $sql = file_get_contents($sqlFile);
    
    $queries = explode(';', $sql);
    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query)) {
            $pdo->exec($query);
        }
    }

    echo "<div style='font-family: sans-serif; text-align: center; margin-top: 50px;'>";
    echo "<h2 style='color: #10b981;'>✓ Database Rectified Successfully!</h2>";
    echo "<p>All tables and demo users have been created.</p>";
    echo "<a href='index.php' style='display: inline-block; background: #1d4ed8; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Launch System Now</a>";
    echo "</div>";
    
    unlink(__FILE__);
} catch (Exception $e) {
    echo "<h2 style='color: #ef4444;'>Import Error</h2>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}
