<?php
// database.php
$db_path = __DIR__ . '/budget.db';

try {
    $db = new PDO("sqlite:$db_path");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create transactions table if not exists
    $db->exec("CREATE TABLE IF NOT EXISTS transactions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        type TEXT CHECK(type IN ('income', 'expense')),
        category TEXT NOT NULL,
        amount REAL NOT NULL,
        description TEXT,
        date DATE DEFAULT CURRENT_DATE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Create settings table
    $db->exec("CREATE TABLE IF NOT EXISTS settings (
        key TEXT PRIMARY KEY,
        value TEXT
    )");

    // Default currency
    $db->exec("INSERT OR IGNORE INTO settings (key, value) VALUES ('currency', '$')");
    $db->exec("INSERT OR IGNORE INTO settings (key, value) VALUES ('user_name', 'Пользователь')");

    // Initial categories could be handled in logic, but let's keep it simple.
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
