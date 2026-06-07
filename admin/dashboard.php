<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Fetch stats
$student_count = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$teacher_count = $pdo->query("SELECT COUNT(*) FROM teachers")->fetchColumn();
$activity_count = $pdo->query("SELECT COUNT(*) FROM activities")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="brand"><i class="fas fa-user-shield"></i> Smart School Admin</a>
            <div class="nav-links">
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="add_class.php">Add Class</a>
                <a href="add_student.php">Add Student</a>
                <a href="add_teacher.php">Add Teacher</a>
                <a href="add_activity.php">Activities</a>
                <a href="view_attendance.php">Attendance</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 40px;">
        <?php if (isset($_GET['err'])): ?>
            <div style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #ef5350; display: flex; align-items: center;">
                <i class="fas fa-exclamation-triangle" style="margin-right: 12px; font-size: 1.2rem;"></i>
                <div>
                    <strong>Action Failed:</strong> <?php echo htmlspecialchars($_GET['err']); ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="dashboard-header"
            style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2 style="margin-bottom: 5px; color: var(--accent-color);">Welcome, Administrator</h2>
                <p style="color: #666;"><i class="fas fa-cogs" style="color: var(--primary-color);"></i> System Overview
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
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
            <div class="stat-card"
                style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s ease; position: relative; overflow: hidden;">
                <div
                    style="position: absolute; top: -20px; right: -20px; font-size: 100px; color: rgba(80, 227, 194, 0.1);">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div
                    style="width: 70px; height: 70px; background: rgba(80, 227, 194, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i class="fas fa-user-graduate" style="font-size: 2rem; color: var(--secondary-color);"></i>
                </div>
                <h3 style="font-size: 2.5rem; margin-bottom: 10px; color: var(--accent-color);">
                    <?php echo $student_count; ?>
                </h3>
                <p style="color: #666; font-size: 1.1rem;">Total Students</p>
                <a href="add_student.php" class="btn"
                    style="margin-top: 15px; font-size: 0.9rem; padding: 10px 20px;">Add New</a>
            </div>

            <div class="stat-card"
                style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s ease; position: relative; overflow: hidden;">
                <div
                    style="position: absolute; top: -20px; right: -20px; font-size: 100px; color: rgba(74, 144, 226, 0.1);">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div
                    style="width: 70px; height: 70px; background: rgba(74, 144, 226, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i class="fas fa-chalkboard-teacher" style="font-size: 2rem; color: var(--primary-color);"></i>
                </div>
                <h3 style="font-size: 2.5rem; margin-bottom: 10px; color: var(--accent-color);">
                    <?php echo $teacher_count; ?>
                </h3>
                <p style="color: #666; font-size: 1.1rem;">Total Teachers</p>
                <a href="add_teacher.php" class="btn"
                    style="margin-top: 15px; font-size: 0.9rem; padding: 10px 20px;">Add New</a>
            </div>

            <div class="stat-card"
                style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s ease; position: relative; overflow: hidden;">
                <div
                    style="position: absolute; top: -20px; right: -20px; font-size: 100px; color: rgba(255, 107, 107, 0.1);">
                    <i class="fas fa-tasks"></i>
                </div>
                <div
                    style="width: 70px; height: 70px; background: rgba(255, 107, 107, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i class="fas fa-tasks" style="font-size: 2rem; color: #ff6b6b;"></i>
                </div>
                <h3 style="font-size: 2.5rem; margin-bottom: 10px; color: var(--accent-color);">
                    <?php echo $activity_count; ?>
                </h3>
                <p style="color: #666; font-size: 1.1rem;">Total Activities</p>
                <a href="add_activity.php" class="btn"
                    style="margin-top: 15px; font-size: 0.9rem; padding: 10px 20px;">Add New</a>
            </div>

            <!-- Added Holiday Manager Card -->
            <div class="stat-card"
                style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s ease; position: relative; overflow: hidden;">
                <div
                    style="position: absolute; top: -20px; right: -20px; font-size: 100px; color: rgba(74, 144, 226, 0.1);">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div
                    style="width: 70px; height: 70px; background: rgba(74, 144, 226, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i class="fas fa-umbrella-beach" style="font-size: 2rem; color: var(--primary-color);"></i>
                </div>
                <h3 style="font-size: 2.5rem; margin-bottom: 10px; color: var(--accent-color);">
                    <?php echo $pdo->query("SELECT COUNT(*) FROM holidays")->fetchColumn(); ?>
                </h3>
                <p style="color: #666; font-size: 1.1rem;">School Holidays</p>
                <a href="manage_holidays.php" class="btn"
                    style="margin-top: 15px; font-size: 0.9rem; padding: 10px 20px;">Manage</a>
            </div>
        </div>
    </div>
</body>

</html>