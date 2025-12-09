<?php
require_once 'includes/config.php';

try {
    // Connect to MySQL server (no database selected yet)
    $pdo = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected to MySQL server successfully.<br>";

    // Read the SQL file
    $sqlFile = 'database_v2.sql';
    if (!file_exists($sqlFile)) {
        die("Error: SQL file '$sqlFile' not found.");
    }

    $sql = file_get_contents($sqlFile);

    // Execute the SQL commands
    $pdo->exec($sql);
    
    echo "Database and tables created successfully from $sqlFile.<br>";
    echo "You can now <a href='index.php'>go to the home page</a>.";

} catch(PDOException $e) {
    die("DB Error: " . $e->getMessage());
}
?>
