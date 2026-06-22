<?php
/**
 * Direct SQLite Database Setup for PBJ End-to-End
 * Run: php database/setup.php
 */

$dbPath = __DIR__ . '/database.sqlite';

echo "Creating SQLite database at: $dbPath\n";

$pdo = new PDO("sqlite:$dbPath");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Read and execute schema
$schema = file_get_contents(__DIR__ . '/schema.sql');

// Split by semicolons and execute each statement
$statements = array_filter(array_map('trim', explode(';', $schema)));

foreach ($statements as $statement) {
    if (empty($statement)) continue;
    try {
        $pdo->exec($statement);
        echo "OK: " . substr($statement, 0, 60) . "...\n";
    } catch (PDOException $e) {
        echo "SKIP: " . substr($statement, 0, 60) . "... (" . $e->getMessage() . ")\n";
    }
}

// Create admin user
$stmt = $pdo->prepare("INSERT OR IGNORE INTO users (name, email, password, is_active, created_at, updated_at) VALUES (?, ?, ?, 1, datetime('now'), datetime('now'))");
$stmt->execute(['Administrator', 'admin@pbj.id', password_hash('password', PASSWORD_DEFAULT)]);

echo "\nDatabase setup complete!\n";
echo "Login: admin@pbj.id / password\n";
