<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}

// Get Student ID
$stmt = $pdo->prepare("SELECT id FROM students WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch();
$student_id = $student['id'];

// Fetch Attendance
$stmt = $pdo->prepare("SELECT * FROM attendance WHERE student_id = ? ORDER BY date DESC");
$stmt->execute([$student_id]);
$attendance_records = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Attendance</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="brand"><i class="fas fa-user-graduate"></i> Smart School Student</a>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="view_attendance.php" class="active">My Attendance</a>
                <a href="view_activity.php">Activities</a>
                <a href="teachers.php">My Teachers</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 40px;">
        <div class="card"
            style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
            <div
                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; border-bottom: 1px solid #eee; padding-bottom: 15px;">
                <h2 style="color: var(--accent-color); margin: 0;"><i class="fas fa-calendar-alt"
                        style="color: var(--primary-color);"></i> Attendance History</h2>
                <div style="background: var(--light-bg); padding: 5px 15px; border-radius: 20px; font-weight: 500;">
                    Total Records: <?php echo count($attendance_records); ?>
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="background: var(--primary-color); color: white;">
                        <tr>
                            <th style="padding: 15px; text-align: left; border-radius: 10px 0 0 0;">Date</th>
                            <th style="padding: 15px; text-align: left;">Subject</th>
                            <th style="padding: 15px; text-align: left; border-radius: 0 10px 0 0;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($attendance_records) > 0): ?>
                            <?php foreach ($attendance_records as $record): ?>
                                <tr style="border-bottom: 1px solid #f5f5f5; transition: background 0.2s;">
                                    <td style="padding: 15px; color: #555;">
                                        <i class="far fa-calendar" style="margin-right: 8px; color: #999;"></i>
                                        <?php echo date('F j, Y', strtotime($record['date'])); ?>
                                    </td>
                                    <td style="padding: 15px; color: #555; font-weight: 500;">
                                        <?php echo htmlspecialchars($record['subject']); ?>
                                    </td>
                                    <td style="padding: 15px;">
                                        <?php
                                        $statusColor = $record['status'] == 'Present' ? '#2ecc71' : ($record['status'] == 'Absent' ? '#e74c3c' : '#f1c40f');
                                        $statusIcon = $record['status'] == 'Present' ? 'fa-check' : ($record['status'] == 'Absent' ? 'fa-times' : 'fa-clock');
                                        ?>
                                        <span
                                            style="padding: 6px 14px; border-radius: 20px; color: white; background-color: <?php echo $statusColor; ?>; font-size: 0.9rem; font-weight: 500; display: inline-flex; align-items: center;">
                                            <i class="fas <?php echo $statusIcon; ?>" style="margin-right: 6px;"></i>
                                            <?php echo $record['status']; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" style="text-align: center; padding: 40px; color: #999;">
                                    <i class="fas fa-folder-open"
                                        style="font-size: 3rem; margin-bottom: 10px; display: block; opacity: 0.5;"></i>
                                    No attendance records found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>