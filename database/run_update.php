<?php
require_once '../config/db.php';

$sql = file_get_contents('update_tests.sql');

try {
    $pdo->exec($sql);
    echo "Tests tables created successfully!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
