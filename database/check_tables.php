<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once '../config/db.php';
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'tests'");
    if($stmt->rowCount() > 0) {
        echo "YES: tests table exists.";
    } else {
        echo "NO: tests table does not exist.";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>
