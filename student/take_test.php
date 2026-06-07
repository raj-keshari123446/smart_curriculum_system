<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['test_id'])) {
    header("Location: tests.php");
    exit;
}

$test_id = $_GET['test_id'];

// Get Student details
$stmt_student = $pdo->prepare("SELECT id FROM students WHERE user_id = ?");
$stmt_student->execute([$_SESSION['user_id']]);
$student = $stmt_student->fetch();

// Check if test exists and is available
$stmt = $pdo->prepare("SELECT * FROM tests WHERE id = ?");
$stmt->execute([$test_id]);
$test = $stmt->fetch();

if (!$test) {
    echo "Test not found.";
    exit;
}

// Check if student already attempted
$stmt_check = $pdo->prepare("SELECT status FROM test_attempts WHERE test_id = ? AND student_id = ?");
$stmt_check->execute([$test_id, $student['id']]);
$attempt = $stmt_check->fetch();

if ($attempt && $attempt['status'] == 'completed') {
    header("Location: tests.php");
    exit;
}

// Create an attempt if not exists
if (!$attempt) {
    $stmt_ins = $pdo->prepare("INSERT INTO test_attempts (test_id, student_id) VALUES (?, ?)");
    $stmt_ins->execute([$test_id, $student['id']]);
}

// Render test UI: Timer + Questions
$stmt_q = $pdo->prepare("SELECT * FROM questions WHERE test_id = ?");
$stmt_q->execute([$test_id]);
$questions = $stmt_q->fetchAll();

if (count($questions) == 0) {
    echo "No questions in this test.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attempting: <?php echo htmlspecialchars($test['title']); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f4f6f9; }
        .timer-bar { position: sticky; top: 0; background: var(--secondary-color); color: white; padding: 15px; text-align: center; font-size: 1.2rem; font-weight: bold; z-index: 100; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .question-block { background: white; padding: 25px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .option-label { display: block; padding: 12px; border: 1px solid #ddd; border-radius: 8px; margin-bottom: 10px; cursor: pointer; transition: background 0.2s; }
        .option-label:hover { background: #f0f7ff; }
        input[type="radio"] { margin-right: 10px; }
    </style>
</head>
<body>
    <div class="timer-bar">
        <i class="fas fa-clock"></i> Time Left: <span id="timer">Loading...</span>
    </div>

    <div class="container" style="padding-top: 30px; max-width: 800px; margin: 0 auto;">
        <h2 style="color: var(--accent-color); margin-bottom: 20px;"><?php echo htmlspecialchars($test['title']); ?></h2>
        
        <form id="testForm" action="submit_test.php" method="POST">
            <input type="hidden" name="test_id" value="<?php echo $test['id']; ?>">
            
            <?php foreach($questions as $i => $q): ?>
                <div class="question-block">
                    <h3 style="margin-bottom: 15px; font-size: 1.1rem;">Q<?php echo $i+1; ?>: <?php echo htmlspecialchars($q['question']); ?></h3>
                    
                    <label class="option-label">
                        <input type="radio" name="q_<?php echo $q['id']; ?>" value="A"> <?php echo htmlspecialchars($q['option_a']); ?>
                    </label>
                    <label class="option-label">
                        <input type="radio" name="q_<?php echo $q['id']; ?>" value="B"> <?php echo htmlspecialchars($q['option_b']); ?>
                    </label>
                    <label class="option-label">
                        <input type="radio" name="q_<?php echo $q['id']; ?>" value="C"> <?php echo htmlspecialchars($q['option_c']); ?>
                    </label>
                    <label class="option-label">
                        <input type="radio" name="q_<?php echo $q['id']; ?>" value="D"> <?php echo htmlspecialchars($q['option_d']); ?>
                    </label>
                </div>
            <?php endforeach; ?>
            
            <div style="text-align: center; margin: 30px 0;">
                <button type="submit" class="btn" style="padding: 15px 40px; font-size: 1.1rem;" id="submitBtn"><i class="fas fa-paper-plane"></i> Submit Test</button>
            </div>
        </form>
    </div>

    <script>
        // Total time in seconds
        let timeLeft = <?php echo $test['time_limit'] * 60; ?>;
        
        function updateTimer() {
            let minutes = Math.floor(timeLeft / 60);
            let seconds = timeLeft % 60;
            
            document.getElementById('timer').innerText = 
                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                
            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                document.getElementById('timer').innerText = "00:00 - Time is up!";
                document.getElementById('submitBtn').disabled = true;
                // Auto submit
                document.getElementById('testForm').submit();
            }
            timeLeft--;
        }
        
        updateTimer();
        let timerInterval = setInterval(updateTimer, 1000);
    </script>
</body>
</html>
