<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once dirname(__DIR__) . '/config/db.php';

try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'attendance'");
    if (!$stmt->fetch()) {
        die("Table 'attendance' not found.");
    }

    $stmt = $pdo->query("SHOW COLUMNS FROM attendance LIKE 'subject'");
    $column = $stmt->fetch();

    if (!$column) {
        $pdo->exec("ALTER TABLE attendance ADD COLUMN subject VARCHAR(100) NOT NULL DEFAULT 'General' AFTER status");
        echo "Column 'subject' added to 'attendance' table successfully!\n";
    } else {
        echo "Column 'subject' already exists in 'attendance' table.\n";
    }
} catch (PDOException $e) {
    echo "ERROR: Could not execute database update. " . $e->getMessage();
}
?>
