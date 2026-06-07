<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: view_activity.php");
    exit;
}

$activity_id = $_GET['id'];
$student_id = $_SESSION['user_id'];

// Get Student Table ID
$stmt = $pdo->prepare("SELECT id FROM students WHERE user_id = ?");
$stmt->execute([$student_id]);
$student_table_id = $stmt->fetchColumn();

// Fetch Activity Details
$stmt = $pdo->prepare("SELECT * FROM activities WHERE id = ?");
$stmt->execute([$activity_id]);
$activity = $stmt->fetch();

if (!$activity || ($activity['type'] != 'assignment' && $activity['type'] != 'project')) {
    header("Location: view_activity.php");
    exit;
}

// Check if already submitted
$stmt = $pdo->prepare("SELECT * FROM submissions WHERE activity_id = ? AND student_id = ?");
$stmt->execute([$activity_id, $student_table_id]);
$existing_submission = $stmt->fetch();

if ($existing_submission) {
    header("Location: view_activity.php"); // Or could show a 'Already Submitted' page
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $content = trim($_POST['content']);

    if (empty($content)) {
        $error = "Please provide your submission text or link.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO submissions (activity_id, student_id, content) VALUES (?, ?, ?)");
        if ($stmt->execute([$activity_id, $student_table_id, $content])) {
            $_SESSION['success_msg'] = "Assignment submitted successfully!";
            header("Location: view_activity.php");
            exit;
        } else {
            $error = "Error submitting assignment.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Assignment</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="brand"><i class="fas fa-user-graduate"></i> Smart School Student</a>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="view_attendance.php">My Attendance</a>
                <a href="view_activity.php" class="active">Activities</a>
                <a href="teachers.php">My Teachers</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 40px;">
        <div class="login-box" style="max-width: 800px; margin: 0 auto; text-align: left;">
            <a href="view_activity.php"
                style="color: var(--primary-color); text-decoration: none; font-weight: 500; display: inline-block; margin-bottom: 20px;">
                <i class="fas fa-arrow-left"></i> Back to Activities
            </a>

            <div
                style="background: #f8f9fa; padding: 25px; border-radius: 10px; margin-bottom: 30px; border-left: 5px solid var(--secondary-color);">
                <span
                    style="background: var(--primary-color); color: white; padding: 3px 10px; border-radius: 12px; font-size: 0.8rem; text-transform: uppercase;">
                    <?php echo htmlspecialchars($activity['type']); ?>
                </span>
                <h2 style="margin-top: 15px; color: var(--accent-color); font-size: 1.8rem;">
                    <?php echo htmlspecialchars($activity['title']); ?>
                </h2>
                <div style="margin-top: 15px; color: #555; line-height: 1.6;">
                    <?php echo nl2br(htmlspecialchars($activity['description'])); ?>
                </div>
            </div>

            <h3 style="color: var(--accent-color); margin-bottom: 20px;"><i class="fas fa-file-upload"
                    style="color: var(--primary-color);"></i> Your Submission</h3>

            <?php if ($error): ?>
                <div
                    style="background: #ffebee; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #ef5350;">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Assignment Text / Drive URL</label>
                    <textarea name="content" class="form-control" style="padding: 15px; height: 150px;" required
                        placeholder="Type your answers here, or paste a link to your Google Drive/Dropbox document..."></textarea>
                    <small style="color: #888; display: block; margin-top: 5px;">* Include all necessary information for
                        the teacher to review your work.</small>
                </div>

                <div
                    style="display: flex; justify-content: space-between; align-items: center; margin-top: 25px; padding-top: 20px; border-top: 1px dashed #eee;">
                    <a href="view_activity.php" style="color: #888; text-decoration: none;">Cancel</a>
                    <button type="submit" class="btn" style="padding: 12px 30px; font-size: 1.1rem;">
                        <i class="fas fa-paper-plane"></i> Submit Work
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>