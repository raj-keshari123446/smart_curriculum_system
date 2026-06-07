<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}

// Get Student details
$stmt = $pdo->prepare("SELECT id, class FROM students WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch();

if (!$student) {
    header("Location: ../complete_profile.php");
    exit;
}

// Get class ID from class name
$stmt_c = $pdo->prepare("SELECT id FROM classes WHERE name = ? OR name = 'General Class'");
$stmt_c->execute([$student['class']]);
$classes = $stmt_c->fetchAll(PDO::FETCH_COLUMN);
$class_ids = implode(',', $classes);

if (empty($class_ids)) $class_ids = "0";

// Fetch tests for this student's classes
$stmt_tests = $pdo->query("
    SELECT t.*, u.username as teacher_name, 
           (SELECT COUNT(*) FROM questions WHERE test_id = t.id) as question_count,
           (SELECT status FROM test_attempts WHERE test_id = t.id AND student_id = {$student['id']} LIMIT 1) as attempt_status,
           (SELECT score FROM test_attempts WHERE test_id = t.id AND student_id = {$student['id']} LIMIT 1) as attempt_score
    FROM tests t
    JOIN users u ON t.created_by = u.id
    WHERE t.class_id IN ($class_ids)
    ORDER BY t.created_at DESC
");
$tests = $stmt_tests->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Tests - Student Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .test-card {
            background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 20px; border-left: 4px solid var(--primary-color);
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="brand"><i class="fas fa-user-graduate"></i> Smart School Student</a>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="view_attendance.php">My Attendance</a>
                <a href="view_activity.php">Activities</a>
                <a href="teachers.php">My Teachers</a>
                <a href="tests.php" class="active">Online Tests</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 40px;">
        <h2 style="color: var(--accent-color); margin-bottom: 20px;"><i class="fas fa-laptop-code"></i> Available Online Tests</h2>

        <?php if (count($tests) > 0): ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px;">
                <?php foreach ($tests as $test): ?>
                    <div class="test-card">
                        <h3 style="color: var(--accent-color); margin-bottom: 10px;"><?php echo htmlspecialchars($test['title']); ?></h3>
                        <div style="color: #666; font-size: 0.9rem; margin-bottom: 15px; display: flex; flex-direction: column; gap: 5px;">
                            <span><strong>Teacher:</strong> <?php echo htmlspecialchars($test['teacher_name']); ?></span>
                            <span><strong>Time Limit:</strong> <?php echo htmlspecialchars($test['time_limit']); ?> mins</span>
                            <span><strong>Questions:</strong> <?php echo $test['question_count']; ?></span>
                        </div>
                        
                        <?php if ($test['attempt_status'] == 'completed'): ?>
                            <div style="padding: 10px; background: #e8f5e9; color: #2e7d32; border-radius: 5px; font-weight: bold; text-align: center;">
                                Completed - Score: <?php echo $test['attempt_score']; ?> / <?php echo $test['question_count']; ?>
                            </div>
                        <?php elseif ($test['question_count'] > 0): ?>
                            <a href="take_test.php?test_id=<?php echo $test['id']; ?>" class="btn" style="display: block; text-align: center; width: 100%; box-sizing: border-box;">Start Test</a>
                        <?php else: ?>
                            <div style="padding: 10px; background: #fff3e0; color: #ef6c00; border-radius: 5px; text-align: center;">
                                No questions added yet.
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="background: white; padding: 30px; border-radius: 12px; text-align: center; color: #888;">
                <p>There are no online tests available for your class at the moment.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
