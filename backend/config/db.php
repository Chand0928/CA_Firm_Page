<?php
// backend/config/db.php

// Temporary SQLite Database Fallback to bypass your locked MySQL Password!
try {
    $db_file = __DIR__ . '/database.sqlite';
    $pdo = new PDO("sqlite:" . $db_file);
    
    // Set PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Fetch objects by default
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Auto-create tables for you so it magically starts working immediately
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );");

    $pdo->exec("CREATE TABLE IF NOT EXISTS inquiries (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        mobile VARCHAR(20) NOT NULL,
        city VARCHAR(100) NOT NULL,
        service VARCHAR(100) NOT NULL,
        message TEXT,
        status VARCHAR(20) DEFAULT 'New',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );");

    // Seed the Admin Login if it doesn't exist
    $pdo->exec("INSERT OR IGNORE INTO admins (id, name, email, password) VALUES (1, 'Super Admin', 'admin@example.com', '\$2y\$10\$tZ2.9/5G5n.u0R/e1L1/MOKg8zW9sHYTjFpS1f2R5HkE1r5W/B7u6');");

} catch(PDOException $e) {
    die(json_encode(["success" => false, "message" => "Database Connection failed: " . $e->getMessage()]));
}
?>
