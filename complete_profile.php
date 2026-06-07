<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$username = $_SESSION['username'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $contact = trim($_POST['contact']);

    try {
        $pdo->beginTransaction();

        if ($role == 'student') {
            $roll_number = $_POST['roll_number'];
            $class = $_POST['class'];

            // Check duplicate roll number
            $stmt = $pdo->prepare("SELECT id FROM students WHERE roll_number = ?");
            $stmt->execute([$roll_number]);
            if ($stmt->rowCount() > 0) {
                throw new Exception("Roll number already exists.");
            }

            $stmt = $pdo->prepare("INSERT INTO students (user_id, full_name, roll_number, class, contact_number) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $full_name, $roll_number, $class, $contact]);

            $pdo->commit();
            header("Location: student/dashboard.php");
            exit;

        } elseif ($role == 'teacher') {
            $subject = $_POST['subject'];

            $stmt = $pdo->prepare("INSERT INTO teachers (user_id, full_name, subject_specialization, contact_number) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user_id, $full_name, $subject, $contact]);

            $pdo->commit();
            header("Location: teacher/dashboard.php");
            exit;
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Complete Profile</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="container" style="padding-top: 50px;">
        <div class="login-box" style="max-width: 600px; margin: 0 auto;">
            <div style="text-align: center; margin-bottom: 20px;">
                <i class="fas fa-user-edit" style="font-size: 3rem; color: var(--primary-color);"></i>
            </div>
            <h2>Complete Your Profile</h2>
            <p style="color: #666; margin-bottom: 20px;">
                Hello <strong>
                    <?php echo htmlspecialchars($username); ?>
                </strong>!<br>
                We noticed your
                <?php echo ucfirst($role); ?> profile details are missing.<br>
                Please provide them below to continue to your dashboard.
            </p>

            <?php if ($message): ?>
                <div style="background: #ffebee; color: #c62828; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>

                <?php if ($role == 'student'): ?>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>Roll Number</label>
                            <input type="text" name="roll_number" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Class/Grade</label>
                            <input type="text" name="class" class="form-control" required>
                        </div>
                    </div>
                <?php elseif ($role == 'teacher'): ?>
                    <div class="form-group">
                        <label>Subject Specialization</label>
                        <input type="text" name="subject" class="form-control" required>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label>Contact Number</label>
                    <input type="text" name="contact" class="form-control">
                </div>

                <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">
                    Save & Continue <i class="fas fa-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</body>

</html>