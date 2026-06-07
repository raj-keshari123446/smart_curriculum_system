<?php
require_once 'config/db.php';

try {
    $pdo->beginTransaction();

    // 1. Create classes table
    $pdo->exec("CREATE TABLE IF NOT EXISTS classes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // 2. Alter activities table (add type and class_id)
    // Check if columns exist first to avoid altering if already run
    $stmt = $pdo->query("SHOW COLUMNS FROM activities LIKE 'type'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE activities 
            ADD COLUMN type ENUM('assignment', 'project', 'syllabus') NOT NULL AFTER title,
            ADD COLUMN class_id INT NOT NULL AFTER type,
            ADD CONSTRAINT fk_activities_class FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE");
    }

    // 3. Create submissions table
    $pdo->exec("CREATE TABLE IF NOT EXISTS submissions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        activity_id INT NOT NULL,
        student_id INT NOT NULL,
        content TEXT,
        file_path VARCHAR(255) DEFAULT NULL,
        remark TEXT DEFAULT NULL,
        status ENUM('submitted', 'reviewed') DEFAULT 'submitted',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE,
        FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
    )");

    // Let's add an initial 'general' class if none exists so we don't break existing dependencies immediately
    $stmt = $pdo->query("SELECT COUNT(*) FROM classes");
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO classes (name) VALUES ('General Class')");
        // Update any existing activities to this general class
        $pdo->exec("UPDATE activities SET class_id = 1 WHERE class_id = 0 OR class_id IS NULL");
    }

    $pdo->commit();
    echo "Database updated successfully.\n";

} catch (Exception $e) {
    $pdo->rollBack();
    echo "Error updating database: " . $e->getMessage() . "\n";
}
?>