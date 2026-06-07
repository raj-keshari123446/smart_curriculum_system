<?php
require_once dirname(__DIR__) . '/config/db.php';

echo "Starting database schema fix for cascading deletes...\n";

try {
    $pdo->beginTransaction();

    // 1. Fix 'attendance' table: student_id
    // First, let's identify the constraint name if possible (usually MySQL generates it or we use the column name)
    // To be safe, we'll try to drop common constraint names or just use ALTER TABLE if we know them.
    // However, a more robust way is to drop and recreate the FK if we have the name.
    // If we don't know the name, we can try to find it.
    
    echo "Updating 'attendance' table...\n";
    // Drop existing FKs (if they follow standard naming or we can try to catch errors)
    try {
        $pdo->exec("ALTER TABLE attendance DROP FOREIGN KEY attendance_ibfk_1");
    } catch (Exception $e) {}
    try {
        $pdo->exec("ALTER TABLE attendance DROP FOREIGN KEY attendance_ibfk_2");
    } catch (Exception $e) {}
    try {
        $pdo->exec("ALTER TABLE attendance DROP FOREIGN KEY fk_attendance_student");
    } catch (Exception $e) {}
    try {
        $pdo->exec("ALTER TABLE attendance DROP FOREIGN KEY fk_attendance_marked_by");
    } catch (Exception $e) {}

    // Add them back with ON DELETE CASCADE
    // NOTE: marked_by should reference teachers(id) because the code uses Teacher ID, not User ID.
    $pdo->exec("ALTER TABLE attendance 
        ADD CONSTRAINT fk_attendance_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
        ADD CONSTRAINT fk_attendance_marked_by FOREIGN KEY (marked_by) REFERENCES teachers(id) ON DELETE CASCADE");

    // 2. Fix 'activities' table: created_by
    echo "Updating 'activities' table...\n";
    try {
        $pdo->exec("ALTER TABLE activities DROP FOREIGN KEY activities_ibfk_2");
    } catch (Exception $e) {}
    try {
        // Also check for the one from update_db.php if it exists
        $pdo->exec("ALTER TABLE activities DROP FOREIGN KEY activities_ibfk_3");
    } catch (Exception $e) {}

    $pdo->exec("ALTER TABLE activities 
        ADD CONSTRAINT fk_activities_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE");

    $pdo->commit();
    echo "Database schema updated successfully with cascading deletes.\n";

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    die("Error updating database: " . $e->getMessage() . "\n");
}
?>
