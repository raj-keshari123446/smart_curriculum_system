<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../login.php");
    exit;
}

// Get Teacher ID
$stmt = $pdo->prepare("SELECT id, full_name, subject_specialization FROM teachers WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$teacher = $stmt->fetch();

if (!$teacher) {
    header("Location: ../complete_profile.php");
    exit;
}

// Fetch active tests created by this teacher
$stmt_tests = $pdo->prepare("
    SELECT t.*, c.name as class_name, (SELECT COUNT(*) FROM questions WHERE test_id = t.id) as question_count
    FROM tests t
    JOIN classes c ON t.class_id = c.id
    WHERE t.created_by = ?
    ORDER BY t.created_at DESC
");
$stmt_tests->execute([$_SESSION['user_id']]);
$tests = $stmt_tests->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tests - Teacher Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .test-card {
            background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="brand"><i class="fas fa-chalkboard-teacher"></i> Smart School Teacher</a>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="mark_attendance.php">Mark Attendance</a>
                <a href="add_activity.php">Add Activity</a>
                <a href="view_submissions.php">Submissions</a>
                <a href="manage_tests.php" class="active">Manage Tests</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 40px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="color: var(--accent-color);"><i class="fas fa-file-alt"></i> Manage Tests</h2>
            <a href="add_test.php" class="btn"><i class="fas fa-plus"></i> Add New Test</a>
        </div>

        <?php if (count($tests) > 0): ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px;">
                <?php foreach ($tests as $test): ?>
                    <div class="test-card">
                        <h3 style="color: var(--accent-color); margin-bottom: 10px;"><?php echo htmlspecialchars($test['title']); ?></h3>
                        <div style="color: #666; font-size: 0.9rem; margin-bottom: 15px; display: flex; flex-direction: column; gap: 5px;">
                            <span><strong>Class:</strong> <?php echo htmlspecialchars($test['class_name']); ?></span>
                            <span><strong>Time Limit:</strong> <?php echo htmlspecialchars($test['time_limit']); ?> mins</span>
                            <span><strong>Questions:</strong> <?php echo $test['question_count']; ?></span>
                            <span><strong>Created:</strong> <?php echo date('M d, Y', strtotime($test['created_at'])); ?></span>
                        </div>
                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <a href="add_questions.php?test_id=<?php echo $test['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 0.8rem;"><i class="fas fa-list-ol"></i> Manage Questions</a>
                            <a href="view_test_results.php?test_id=<?php echo $test['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 0.8rem; background: var(--secondary-color);"><i class="fas fa-chart-bar"></i> View Results</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="background: white; padding: 30px; border-radius: 12px; text-align: center; color: #888;">
                <p>You haven't created any tests yet.</p>
                <a href="add_test.php" class="btn" style="margin-top: 15px;">Create Your First Test</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
