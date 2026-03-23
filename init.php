<?php
/**
 * Database initializaton script
 * Creates SQLite database and initializes the interests table
 */

try {
    // Connect to SQLite database (creates it if it doesn't exist)
    $db = new PDO("sqlite:profile.db");
    
    // Set error mode to throw exceptions
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create interests table if it doesn't exist
    $db->exec("
        CREATE TABLE IF NOT EXISTS interests (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL UNIQUE
        )
    ");
    
    echo "Database initialized successfully!";
    
} catch (PDOException $e) {
    echo "Error initializing database: " . htmlspecialchars($e->getMessage());
}
?>
