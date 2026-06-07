<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../login.php");
    exit;
}

// Fetch classes for dropdown
$stmt_classes = $pdo->query("SELECT id, name FROM classes ORDER BY name");
$classes = $stmt_classes->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $class_id = $_POST['class_id'];
    $time_limit = $_POST['time_limit'];
    
    if (!empty($title) && !empty($class_id) && !empty($time_limit)) {
        $stmt = $pdo->prepare("INSERT INTO tests (title, class_id, time_limit, created_by) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$title, $class_id, $time_limit, $_SESSION['user_id']])) {
            header("Location: manage_tests.php");
            exit;
        } else {
            $error = "Failed to add test.";
        }
    } else {
        $error = "Please fill all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Test</title>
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
                <a href="add_activity.php">Add Activity</a>
                <a href="view_submissions.php">Submissions</a>
                <a href="manage_tests.php" class="active">Manage Tests</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container" style="padding-top: 40px;">
        <div style="max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
            <h2 style="color: var(--accent-color); margin-bottom: 20px;"><i class="fas fa-plus"></i> Add New Test</h2>
            <?php if (isset($error)) echo '<div style="color: red; margin-bottom: 15px;">'.$error.'</div>'; ?>
            <form method="POST">
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px;">Test Title</label>
                    <input type="text" name="title" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px;">Select Class</label>
                    <select name="class_id" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                        <option value="">-- Select Class --</option>
                        <?php foreach($classes as $c): ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 5px;">Time Limit (in minutes)</label>
                    <input type="number" name="time_limit" min="1" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <button type="submit" class="btn" style="width: 100%;"><i class="fas fa-save"></i> Save Test</button>
            </form>
        </div>
    </div>
</body>
</html>
