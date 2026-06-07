<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../login.php");
    exit;
}

$teacher_id = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submission_id'])) {
    $submission_id = $_POST['submission_id'];
    $remark = $_POST['remark'];

    $stmt = $pdo->prepare("UPDATE submissions SET remark = ?, status = 'reviewed' WHERE id = ?");
    if ($stmt->execute([$remark, $submission_id])) {
        $message = "Remark saved successfully!";
    } else {
        $message = "Error saving remark.";
    }
}

// Fetch activities created by this teacher that have submissions
$activities_stmt = $pdo->prepare("SELECT DISTINCT a.id, a.title, c.name as class_name 
                                  FROM activities a 
                                  JOIN submissions s ON a.id = s.activity_id
                                  JOIN classes c ON a.class_id = c.id
                                  WHERE a.created_by = ?");
$activities_stmt->execute([$teacher_id]);
$activities = $activities_stmt->fetchAll();

$selected_activity = isset($_GET['activity']) ? $_GET['activity'] : '';
$submissions = [];

if ($selected_activity) {
    $stmt = $pdo->prepare("SELECT s.*, st.full_name, st.roll_number 
                           FROM submissions s 
                           JOIN students st ON s.student_id = st.id 
                           WHERE s.activity_id = ? 
                           ORDER BY s.created_at DESC");
    $stmt->execute([$selected_activity]);
    $submissions = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Submissions - Teacher</title>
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
                <a href="view_submissions.php" class="active">Submissions</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 40px;">
        <div class="dashboard-header"
            style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px;">
            <h2 style="margin-bottom: 10px; color: var(--accent-color);"><i class="fas fa-inbox"
                    style="color: var(--secondary-color);"></i> Student Submissions</h2>
            <p style="color: #666;">Review assignments and provide feedback to your students.</p>
        </div>

        <?php if ($message): ?>
            <div
                style="background: <?php echo strpos($message, 'Error') !== false ? '#ffebee' : '#e8f5e9'; ?>; color: <?php echo strpos($message, 'Error') !== false ? '#c62828' : '#2e7d32'; ?>; padding: 15px; border-radius: 8px; margin-bottom: 25px;">
                <i class="fas fa-info-circle"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 300px 1fr; gap: 30px;">
            <div
                style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); align-self: start;">
                <h3
                    style="color: var(--accent-color); margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px;">
                    Filter by Assignment</h3>
                <form method="GET">
                    <div class="form-group">
                        <label>Select Activity</label>
                        <select name="activity" class="form-control" onchange="this.form.submit()"
                            style="padding: 12px; margin-top: 5px;">
                            <option value="">-- Choose Assignment --</option>
                            <?php foreach ($activities as $act): ?>
                                <option value="<?php echo $act['id']; ?>" <?php echo $act['id'] == $selected_activity ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($act['title'] . ' (' . $act['class_name'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>
            </div>

            <div
                style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <h3
                    style="color: var(--accent-color); margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px;">
                    Submissions</h3>

                <?php if ($selected_activity && count($submissions) > 0): ?>
                    <?php foreach ($submissions as $sub): ?>
                        <div style="border: 1px solid #eee; border-radius: 10px; padding: 20px; margin-bottom: 20px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                                <div>
                                    <h4 style="margin: 0; color: var(--primary-color);">
                                        <?php echo htmlspecialchars($sub['full_name']); ?> <span
                                            style="color:#999;font-size:0.9em;">(Roll:
                                            <?php echo htmlspecialchars($sub['roll_number']); ?>)
                                        </span>
                                    </h4>
                                    <p style="font-size: 0.85rem; color: #888; margin-top: 5px;"><i class="far fa-clock"></i>
                                        Submitted:
                                        <?php echo date('M d, Y h:i A', strtotime($sub['created_at'])); ?>
                                    </p>
                                </div>
                                <div>
                                    <span
                                        style="padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; background: <?php echo $sub['status'] == 'reviewed' ? '#e8f5e9' : '#fff3e0'; ?>; color: <?php echo $sub['status'] == 'reviewed' ? '#2e7d32' : '#e65100'; ?>;">
                                        <?php echo ucfirst($sub['status']); ?>
                                    </span>
                                </div>
                            </div>

                            <div
                                style="background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 15px; border-left: 4px solid var(--secondary-color);">
                                <h5 style="margin-top:0; color:#555;">Student Work:</h5>
                                <p style="white-space: pre-wrap; font-family: monospace; color: #333; margin: 0;">
                                    <?php echo htmlspecialchars($sub['content']); ?>
                                </p>
                            </div>

                            <form method="POST" style="margin-top: 15px;">
                                <input type="hidden" name="submission_id" value="<?php echo $sub['id']; ?>">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label>Teacher's Remark / Feedback</label>
                                    <textarea name="remark" class="form-control" rows="3"
                                        placeholder="Enter your feedback here..."
                                        required><?php echo htmlspecialchars($sub['remark']); ?></textarea>
                                </div>
                                <button type="submit" class="btn" style="padding: 10px 20px; font-size: 0.9rem;"><i
                                        class="fas fa-check"></i> Save Remark</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php elseif ($selected_activity): ?>
                    <p style="color: #666; text-align: center; padding: 30px;"><i class="fas fa-folder-open"
                            style="font-size: 3rem; color: #eee; display: block; margin-bottom: 15px;"></i> No submissions
                        yet for this assignment.</p>
                <?php else: ?>
                    <p style="color: #666; text-align: center; padding: 30px;"><i class="fas fa-hand-pointer"
                            style="font-size: 3rem; color: #eee; display: block; margin-bottom: 15px;"></i> Select an
                        assignment from the left to view submissions.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>