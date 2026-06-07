<?php
require_once 'config/db.php';
try {
    $stmt = $pdo->prepare("SELECT id FROM classes WHERE name = 'General Class'");
    $stmt->execute();
    if ($stmt->rowCount() == 0) {
        $pdo->query("INSERT INTO classes (name) VALUES ('General Class')");
        echo "General Class inserted.";
    } else {
        echo "General Class already exists.";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
