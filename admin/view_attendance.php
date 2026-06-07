<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Simple filter by date
$date_filter = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

$sql = "SELECT a.*, s.full_name as student_name, s.roll_number, s.class 
        FROM attendance a 
        JOIN students s ON a.student_id = s.id 
        WHERE a.date = :date 
        ORDER BY s.class, s.roll_number";
$stmt = $pdo->prepare($sql);
$stmt->execute(['date' => $date_filter]);
$attendance_records = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Attendance</title>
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
                <a href="add_activity.php">Activities</a>
                <a href="view_attendance.php" class="active">Attendance</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 40px;">
        <div class="card"
            style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
            <div
                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; border-bottom: 1px solid #eee; padding-bottom: 15px;">
                <h2 style="color: var(--accent-color); margin: 0;"><i class="fas fa-clipboard-list"
                        style="color: var(--primary-color);"></i> Attendance Records</h2>
                <form method="GET" style="display: flex; gap: 10px; align-items: center;">
                    <label style="font-weight: 600; color: #666;">Filter Date:</label>
                    <input type="date" name="date" class="form-control" value="<?php echo $date_filter; ?>"
                        style="padding: 8px 12px; height: auto;">
                    <button type="submit" class="btn" style="padding: 8px 15px; font-size: 0.9rem;"><i
                            class="fas fa-filter"></i> Apply</button>
                </form>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="background: var(--primary-color); color: white;">
                        <tr>
                            <th style="padding: 15px; text-align: left; border-radius: 10px 0 0 0;">Date</th>
                            <th style="padding: 15px; text-align: left;">Student Name</th>
                            <th style="padding: 15px; text-align: left;">Roll Number</th>
                            <th style="padding: 15px; text-align: left;">Class</th>
                            <th style="padding: 15px; text-align: left; border-radius: 0 10px 0 0;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($attendance_records) > 0): ?>
                            <?php foreach ($attendance_records as $record): ?>
                                <tr style="border-bottom: 1px solid #f5f5f5; transition: background 0.2s;">
                                    <td style="padding: 12px 15px; color: #555;">
                                        <?php echo date('M d, Y', strtotime($record['date'])); ?>
                                    </td>
                                    <td style="padding: 12px 15px; font-weight: 500;">
                                        <?php echo htmlspecialchars($record['student_name']); ?>
                                    </td>
                                    <td style="padding: 12px 15px; color: #666;">
                                        <span
                                            style="background: #f0f0f0; padding: 3px 8px; border-radius: 10px; font-size: 0.85rem;"><?php echo htmlspecialchars($record['roll_number']); ?></span>
                                    </td>
                                    <td style="padding: 12px 15px; color: #666;">
                                        <?php echo htmlspecialchars($record['class']); ?>
                                    </td>
                                    <td style="padding: 12px 15px;">
                                        <?php
                                        $statusColor = $record['status'] == 'Present' ? '#2ecc71' : ($record['status'] == 'Absent' ? '#e74c3c' : '#f1c40f');
                                        $statusIcon = $record['status'] == 'Present' ? 'fa-check' : ($record['status'] == 'Absent' ? 'fa-times' : 'fa-clock');
                                        ?>
                                        <span
                                            style="padding: 5px 12px; border-radius: 20px; color: white; background-color: <?php echo $statusColor; ?>; font-size: 0.85rem; font-weight: 500; display: inline-flex; align-items: center;">
                                            <i class="fas <?php echo $statusIcon; ?>" style="margin-right: 5px;"></i>
                                            <?php echo $record['status']; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 40px; color: #999;">
                                    <i class="fas fa-folder-open"
                                        style="font-size: 3rem; margin-bottom: 10px; display: block; opacity: 0.5;"></i>
                                    No attendance records found for this date.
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