<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $created_by = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO activities (title, description, date, created_by) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$title, $description, $date, $created_by])) {
        $message = "Activity added successfully!";
    } else {
        $message = "Error adding activity.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Activity</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="brand"><i class="fas fa-user-shield"></i> Smart School Admin</a>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="add_student.php">Add Student</a>
                <a href="add_teacher.php">Add Teacher</a>
                <a href="add_activity.php" class="active">Activities</a>
                <a href="view_attendance.php">Attendance</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 40px;">
        <div class="login-box" style="max-width: 700px; margin: 0 auto; text-align: left;">
            <div style="text-align: center; margin-bottom: 30px;">
                <div
                    style="width: 80px; height: 80px; background: rgba(255, 107, 107, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                    <i class="fas fa-calendar-plus" style="font-size: 2.5rem; color: #ff6b6b;"></i>
                </div>
                <h2 style="color: var(--accent-color);">Add Curriculum Activity</h2>
                <p style="color: #666;">Publish new activities and events for the school</p>
            </div>

            <?php if ($message): ?>
                <div
                    style="background: <?php echo strpos($message, 'Error') !== false ? '#ffebee' : '#e8f5e9'; ?>; color: <?php echo strpos($message, 'Error') !== false ? '#c62828' : '#2e7d32'; ?>; padding: 15px; border-radius: 8px; margin-bottom: 25px; display: flex; align-items: center;">
                    <i class="fas <?php echo strpos($message, 'Error') !== false ? 'fa-exclamation-circle' : 'fa-check-circle'; ?>"
                        style="margin-right: 10px;"></i> <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Activity Title</label>
                    <i class="fas fa-heading input-icon"></i>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Annual Sports Day" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="5"
                        placeholder="Enter full details about the activity..." style="padding-left: 15px;"></textarea>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <i class="fas fa-calendar-day input-icon"></i>
                    <input type="date" name="date" class="form-control" required>
                </div>
                <button type="submit" class="btn"
                    style="width: 100%; padding: 15px; margin-top: 15px; font-size: 1.1rem;">
                    <i class="fas fa-paper-plane"></i> Publish Activity
                </button>
            </form>
        </div>
    </div>
</body>

</html>