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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $question_text = trim($_POST['question']);
    $opt_a = trim($_POST['option_a']);
    $opt_b = trim($_POST['option_b']);
    $opt_c = trim($_POST['option_c']);
    $opt_d = trim($_POST['option_d']);
    $correct = $_POST['correct_option'];

    $stmt_ins = $pdo->prepare("INSERT INTO questions (test_id, question, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($stmt_ins->execute([$test_id, $question_text, $opt_a, $opt_b, $opt_c, $opt_d, $correct])) {
        $success = "Question added successfully!";
    } else {
        $error = "Failed to add question.";
    }
}

// Load existing questions
$stmt_q = $pdo->prepare("SELECT * FROM questions WHERE test_id = ?");
$stmt_q->execute([$test_id]);
$questions = $stmt_q->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Questions</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .form-group { margin-bottom: 15px; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .question-card { background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 10px; border: 1px solid #eee; }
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
        <h2 style="color: var(--accent-color); margin-bottom: 20px;">Questions for test: <?php echo htmlspecialchars($test['title']); ?></h2>
        
        <div style="display: flex; gap: 30px; flex-wrap: wrap;">
            <!-- Add Question Form -->
            <div style="flex: 1; min-width: 300px; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); align-self: flex-start;">
                <h3><i class="fas fa-plus-circle"></i> Add New Question</h3>
                <?php if (isset($success)) echo '<div style="color: green; margin: 10px 0;">'.$success.'</div>'; ?>
                <?php if (isset($error)) echo '<div style="color: red; margin: 10px 0;">'.$error.'</div>'; ?>
                <form method="POST" style="margin-top: 15px;">
                    <div class="form-group">
                        <label>Question Text</label>
                        <textarea name="question" required class="form-control" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Option A</label>
                        <input type="text" name="option_a" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Option B</label>
                        <input type="text" name="option_b" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Option C</label>
                        <input type="text" name="option_c" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Option D</label>
                        <input type="text" name="option_d" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Correct Option</label>
                        <select name="correct_option" required class="form-control">
                            <option value="A">Option A</option>
                            <option value="B">Option B</option>
                            <option value="C">Option C</option>
                            <option value="D">Option D</option>
                        </select>
                    </div>
                    <button type="submit" class="btn" style="width: 100%;">Add Question</button>
                </form>
            </div>
            
            <!-- Existing Questions -->
            <div style="flex: 1.5; min-width: 300px;">
                <h3><i class="fas fa-list"></i> Existing Questions (<?php echo count($questions); ?>)</h3>
                <div style="margin-top: 15px;">
                    <?php if(count($questions) == 0): ?>
                        <p style="color: #888;">No questions added yet.</p>
                    <?php else: ?>
                        <?php foreach($questions as $i => $q): ?>
                            <div class="question-card">
                                <strong>Q<?php echo $i+1; ?>: <?php echo htmlspecialchars($q['question']); ?></strong>
                                <ul style="list-style-type: none; padding-left: 0; margin-top: 10px;">
                                    <li style="<?php echo $q['correct_option'] == 'A' ? 'color: green; font-weight: bold;' : ''; ?>">A: <?php echo htmlspecialchars($q['option_a']); ?></li>
                                    <li style="<?php echo $q['correct_option'] == 'B' ? 'color: green; font-weight: bold;' : ''; ?>">B: <?php echo htmlspecialchars($q['option_b']); ?></li>
                                    <li style="<?php echo $q['correct_option'] == 'C' ? 'color: green; font-weight: bold;' : ''; ?>">C: <?php echo htmlspecialchars($q['option_c']); ?></li>
                                    <li style="<?php echo $q['correct_option'] == 'D' ? 'color: green; font-weight: bold;' : ''; ?>">D: <?php echo htmlspecialchars($q['option_d']); ?></li>
                                </ul>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
