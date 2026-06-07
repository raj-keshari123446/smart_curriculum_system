<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../login.php");
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $type = $_POST['type'];
    $class_id = $_POST['class_id'];
    $created_by = $_SESSION['user_id'];

    if (empty($title) || empty($date) || empty($type) || empty($class_id)) {
        $message = "Please fill in all required fields.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO activities (title, type, class_id, description, date, created_by) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $type, $class_id, $description, $date, $created_by])) {
            $message = "Activity added successfully!";
        } else {
            $message = "Error adding activity.";
        }
    }
}

// Fetch all classes for dropdown
$classes = $pdo->query("SELECT id, name FROM classes ORDER BY name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Activity - Teacher</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="brand"><i class="fas fa-chalkboard-teacher"></i> Smart School Teacher</a>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="mark_attendance.php">Mark Attendance</a>
                <a href="add_activity.php" class="active">Add Activity</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 40px;">
        <div class="login-box" style="max-width: 700px; margin: 0 auto; text-align: left;">
            <div style="text-align: center; margin-bottom: 30px;">
                <i class="fas fa-plus-circle" style="font-size: 3rem; color: var(--primary-color);"></i>
                <h2 style="margin-top: 10px; color: var(--accent-color);">Add Curriculum Activity</h2>
            </div>

            <?php if ($message): ?>
                <div
                    style="background: <?php echo strpos($message, 'Error') !== false ? '#ffebee' : '#e8f5e9'; ?>; color: <?php echo strpos($message, 'Error') !== false ? '#c62828' : '#2e7d32'; ?>; padding: 15px; border-radius: 8px; margin-bottom: 25px; display: flex; align-items: center;">
                    <i class="fas fa-info-circle" style="margin-right: 10px;"></i> <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Activity Type</label>
                        <i class="fas fa-tags input-icon"></i>
                        <select name="type" class="form-control" required style="appearance: none;">
                            <option value="">-- Select Type --</option>
                            <option value="assignment">Assignment</option>
                            <option value="project">Project</option>
                            <option value="syllabus">Syllabus Update</option>
                        </select>
                        <i class="fas fa-chevron-down" style="position: absolute; right: 15px; top: 42px; color: #aaa; pointer-events: none;"></i>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Target Class</label>
                        <i class="fas fa-chalkboard input-icon"></i>
                        <select name="class_id" class="form-control" required style="appearance: none;">
                            <option value="">-- Select Class --</option>
                            <?php foreach ($classes as $cls): ?>
                                <option value="<?php echo $cls['id']; ?>"><?php echo htmlspecialchars($cls['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <i class="fas fa-chevron-down" style="position: absolute; right: 15px; top: 42px; color: #aaa; pointer-events: none;"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label>Activity Title</label>
                    <i class="fas fa-heading input-icon"></i>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Science Fair Project"
                        required>
                </div>

                <div class="form-group">
                    <label>Description & Instructions</label>
                    <textarea name="description" class="form-control" rows="5"
                        placeholder="Enter activity details, instructions, or notes..."
                        style="padding-left: 15px;"></textarea>
                </div>

                <div class="form-group">
                    <label>Date</label>
                    <i class="fas fa-calendar-day input-icon"></i>
                    <input type="date" name="date" class="form-control" required>
                </div>

                <button type="submit" class="btn"
                    style="width: 100%; margin-top: 15px; padding: 15px; font-size: 1.1rem;">
                    <i class="fas fa-paper-plane"></i> Publish Activity
                </button>
            </form>
        </div>
    </div>
</body>

</html>