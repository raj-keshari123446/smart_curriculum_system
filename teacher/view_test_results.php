<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['test_id'])) {
    header("Location: manage_tests.php");
    exit;
}

$test_id = $_GET['test_id'];

// Verify teacher owns the test
$stmt = $pdo->prepare("SELECT * FROM tests WHERE id = ? AND created_by = ?");
$stmt->execute([$test_id, $_SESSION['user_id']]);
$test = $stmt->fetch();

if (!$test) {
    echo "Test not found or access denied.";
    exit;
}

// Get results
$stmt_res = $pdo->prepare("
    SELECT ta.*, s.full_name, s.roll_number 
    FROM test_attempts ta
    JOIN students s ON ta.student_id = s.id
    WHERE ta.test_id = ? AND ta.status = 'completed'
    ORDER BY ta.score DESC, ta.end_time ASC
");
$stmt_res->execute([$test_id]);
$results = $stmt_res->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Results</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .result-table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .result-table th, .result-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .result-table th { background: var(--primary-color); color: white; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="brand"><i class="fas fa-chalkboard-teacher"></i> Smart School Teacher</a>
            <div class="nav-links">
                <a href="manage_tests.php" class="active">Back to Tests</a>
            </div>
        </div>
    </nav>
    <div class="container" style="padding-top: 40px;">
        <h2 style="color: var(--accent-color); margin-bottom: 20px;"><i class="fas fa-trophy"></i> Results for: <?php echo htmlspecialchars($test['title']); ?></h2>
        
        <?php if (count($results) > 0): ?>
            <table class="result-table">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Student Name</th>
                        <th>Roll Number</th>
                        <th>Score</th>
                        <th>Completed At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($results as $i => $r): ?>
                        <tr>
                            <td>#<?php echo $i + 1; ?></td>
                            <td><?php echo htmlspecialchars($r['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($r['roll_number']); ?></td>
                            <td style="font-weight: bold; color: <?php echo ($r['score'] > 0) ? 'green' : 'red'; ?>;">
                                <?php echo $r['score']; ?> / <?php echo $r['total_questions']; ?>
                            </td>
                            <td><?php echo date('M d, Y h:i A', strtotime($r['end_time'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="background: white; padding: 30px; border-radius: 12px; text-align: center; color: #888;">
                <p>No student has completed this test yet.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
