<?php
// Test database connection
try {
    $pdo = new PDO("mysql:host=localhost;dbname=project;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Database connection successful!<br><br>";
    
    // Check if tables exist
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables found: " . implode(", ", $tables) . "<br><br>";
    
    // Check words count
    $count = $pdo->query("SELECT COUNT(*) FROM words")->fetchColumn();
    echo "Words in database: $count";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
    echo "<br><br>Make sure you have:1. Created the database (run schema.sql in phpMyAdmin)2. Started MySQL in XAMPP";
}
?>
