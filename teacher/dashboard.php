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
    // Redirect to profile completion page
    header("Location: ../complete_profile.php");
    exit;
}

// Stats
$today = date('Y-m-d');
$attendance_marked = $pdo->query("SELECT COUNT(DISTINCT s.class) FROM attendance a JOIN students s ON a.student_id = s.id WHERE a.date = '$today' AND a.marked_by = {$teacher['id']}")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="brand"><i class="fas fa-chalkboard-teacher"></i> Smart School Teacher</a>
            <div class="nav-links">
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="mark_attendance.php">Mark Attendance</a>
                <a href="add_activity.php">Add Activity</a>
                <a href="view_submissions.php">Submissions</a>
                <a href="add_material.php">Materials</a>
                <a href="manage_tests.php">Manage Tests</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 40px;">
        <div class="dashboard-header"
            style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2 style="margin-bottom: 5px; color: var(--accent-color);">Welcome,
                    <?php echo htmlspecialchars($teacher['full_name']); ?>
                </h2>
                <p style="color: #666;"><i class="fas fa-book-open" style="color: var(--primary-color);"></i> Subject:
                    <?php echo htmlspecialchars($teacher['subject_specialization']); ?>
                </p>
            </div>
            <div style="text-align: right;">
                <p style="font-size: 0.9rem; color: #999;">Date</p>
                <p style="font-size: 1.2rem; font-weight: 600; color: var(--accent-color);">
                    <?php echo date('F j, Y'); ?>
                </p>
            </div>
        </div>

        <div class="stats-grid"
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
            <div class="stat-card"
                style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s ease;">
                <div
                    style="width: 60px; height: 60px; background: rgba(80, 227, 194, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                    <i class="fas fa-check-circle" style="font-size: 1.5rem; color: var(--secondary-color);"></i>
                </div>
                <!-- Fix: Removed class count for now as it causes errors if column doesn't exist. Can be re-added once schema is verified. -->
                <h3 style="font-size: 2rem; margin-bottom: 5px; color: var(--accent-color);">
                    <?php
                    // Simplified query to avoid 'class' column error until schema allows
                    $attendance_count = $pdo->query("SELECT COUNT(*) FROM attendance WHERE date = '$today' AND marked_by = {$teacher['id']}")->fetchColumn();
                    echo $attendance_count;
                    ?>
                </h3>
                <p style="color: #666;">Attendance Records Today</p>
                <a href="mark_attendance.php" class="btn" style="margin-top: 15px; font-size: 0.8em;">Mark Now</a>
            </div>

            <div class="stat-card"
                style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s ease;">
                <div
                    style="width: 60px; height: 60px; background: rgba(80, 227, 194, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                    <i class="fas fa-cloud-upload-alt" style="font-size: 1.5rem; color: var(--secondary-color);"></i>
                </div>
                <h3 style="font-size: 2rem; margin-bottom: 5px; color: var(--accent-color);">Materials</h3>
                <p style="color: #666;">Video, Notes & PPT</p>
                <a href="add_material.php" class="btn" style="margin-top: 15px; font-size: 0.8em;">Upload New</a>
            </div>

            <div class="stat-card"
                style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s ease;">
                <div
                    style="width: 60px; height: 60px; background: rgba(255, 107, 107, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                    <i class="fas fa-umbrella-beach" style="font-size: 1.5rem; color: #ff6b6b;"></i>
                </div>
                <h3 style="font-size: 2rem; margin-bottom: 5px; color: var(--accent-color);">Holidays</h3>
                <p style="color: #666;">School Breaks</p>
                <a href="holidays.php" class="btn" style="margin-top: 15px; font-size: 0.8em;">View Calendar</a>
            </div>

            <div class="stat-card"
                style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s ease;">
                <div
                    style="width: 60px; height: 60px; background: rgba(74, 144, 226, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                    <i class="fas fa-tasks" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                </div>
                <h3 style="font-size: 2rem; margin-bottom: 5px; color: var(--accent-color);">Action</h3>
                <p style="color: #666;">Curriculum Activities</p>
                <a href="add_activity.php" class="btn" style="margin-top: 15px; font-size: 0.8em;">Add New</a>
            </div>
        </div>
    </div>
</body>

</html>