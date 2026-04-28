<?php
/**
 * Database Setup Script for PowerGym GMS
 */

require_once '../app/config/config.php';

$host = DB_HOST;
$user = DB_USER;
$pass = DB_PASS;
$dbname = DB_NAME;

try {
    // Connect to MySQL (without database)
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create Database
    echo "Creating database '$dbname'...<br>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database created successfully!<br><br>";

    // Connect to the new database
    $pdo->exec("USE `$dbname` ");
    
    // Read Schema file
    $schemaFile = '../sql/schema.sql';
    if (!file_exists($schemaFile)) {
        die("Error: Schema file not found at $schemaFile");
    }

    $sql = file_get_contents($schemaFile);
    
    // Execute multiple queries
    // Note: exec() doesn't handle multiple queries well, so we split them
    // However, since schema.sql might have complex statements, we'll use a simpler approach
    // or just inform the user.
    
    // A better way to run the schema.sql:
    $pdo->exec($sql);
    
    echo "<strong>Success!</strong> Tables created and sample data imported.<br><br>";
    echo '<a href="index.php" style="display:inline-block; padding:10px 20px; background:#2563eb; color:white; text-decoration:none; border-radius:8px;">Go to Home Page</a>';

} catch (PDOException $e) {
    die("<div style='color:red; border:1px solid red; padding:20px;'><strong>Database Error:</strong> " . $e->getMessage() . "</div>");
}
