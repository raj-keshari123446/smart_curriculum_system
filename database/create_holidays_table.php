<?php
require_once dirname(__DIR__) . '/config/db.php';

try {
    $sql = "CREATE TABLE IF NOT EXISTS holidays (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        holiday_date DATE NOT NULL,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

    $pdo->exec($sql);
    echo "Table 'holidays' created successfully.\n";
} catch (PDOException $e) {
    die("Error creating table: " . $e->getMessage());
}
?>
