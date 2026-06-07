<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}

$student_id = $_SESSION['user_id']; // This is users.id
// Get the actual student table ID and class
$stmt = $pdo->prepare("SELECT id, class FROM students WHERE user_id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();
$student_table_id = $student['id'];
$student_class = $student['class'];

// Fetch Activities for this student's class
$stmt = $pdo->prepare("
    SELECT a.*, c.name as class_name, 
           s.id as submission_id, s.status as submission_status, s.remark 
    FROM activities a 
    JOIN classes c ON a.class_id = c.id 
    LEFT JOIN submissions s ON a.id = s.activity_id AND s.student_id = ?
    WHERE c.name = ? OR c.name = 'General Class'
    ORDER BY a.date DESC
");
$stmt->execute([$student_table_id, $student_class]);
$activities = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Activities</title>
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
        <div style="text-align: center; margin-bottom: 40px;">
            <h2 style="font-size: 2.5rem; color: var(--accent-color); margin-bottom: 10px;">School Curriculum</h2>
            <p style="color: #666; font-size: 1.1rem;">Stay updated with upcoming events and activities</p>
        </div>

        <?php if (count($activities) > 0): ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 30px;">
                <?php foreach ($activities as $activity): ?>
                    <div class="glass-panel"
                        style="background: white; border-radius: 15px; overflow: hidden; transition: transform 0.3s ease; box-shadow: 0 10px 30px rgba(0,0,0,0.05); display: flex; flex-direction: column;">
                        <div
                            style="background: var(--primary-color); padding: 15px 25px; color: white; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 600;"><i class="far fa-calendar-alt"></i>
                                <?php echo date('M d, Y', strtotime($activity['date'])); ?></span>
                            
                            <span style="background: rgba(255,255,255,0.2); padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; text-transform: uppercase;">
                                <?php echo htmlspecialchars($activity['type']); ?>
                            </span>
                        </div>
                        <div style="padding: 25px; flex-grow: 1; display: flex; flex-direction: column;">
                            <h3 style="color: var(--accent-color); margin-bottom: 15px; font-size: 1.4rem;">
                                <?php echo htmlspecialchars($activity['title']); ?></h3>
                            <p style="color: #666; line-height: 1.6; margin-bottom: 20px; flex-grow: 1;">
                                <?php echo nl2br(htmlspecialchars($activity['description'])); ?>
                            </p>
                            
                            <?php if ($activity['type'] == 'assignment' || $activity['type'] == 'project'): ?>
                                <div style="margin-top: 15px; margin-bottom: 15px;">
                                    <?php if ($activity['submission_id']): ?>
                                        <div style="padding: 10px; background: <?php echo $activity['submission_status'] == 'reviewed' ? '#e8f5e9' : '#fff3e0'; ?>; border-radius: 8px; text-align: center;">
                                            <span style="color: <?php echo $activity['submission_status'] == 'reviewed' ? '#2e7d32' : '#e65100'; ?>; font-weight: bold;">
                                                <i class="fas <?php echo $activity['submission_status'] == 'reviewed' ? 'fa-check-double' : 'fa-clock'; ?>"></i> 
                                                <?php echo ucfirst($activity['submission_status']); ?>
                                            </span>
                                            <?php if ($activity['remark']): ?>
                                                <div style="margin-top: 10px; padding-top: 10px; border-top: 1px dashed #ccc; text-align: left; font-size: 0.9rem;">
                                                    <strong>Teacher's Remark:</strong><br>
                                                    <span style="color: #555;"><?php echo nl2br(htmlspecialchars($activity['remark'])); ?></span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <a href="submit_assignment.php?id=<?php echo $activity['id']; ?>" class="btn" style="display: block; text-align: center; width: 100%; box-sizing: border-box;">
                                            <i class="fas fa-upload"></i> Submit Work
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <div
                                style="padding-top: 20px; border-top: 1px dashed #eee; color: #999; font-size: 0.9rem; text-align: right;">
                                <i class="far fa-clock"></i> Posted on
                                <?php echo date('M d', strtotime($activity['created_at'])); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div
                style="background: white; padding: 50px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.05); max-width: 600px; margin: 0 auto;">
                <i class="fas fa-comments" style="font-size: 4rem; color: #ddd; margin-bottom: 20px;"></i>
                <h3 style="color: var(--accent-color);">No Activities Yet</h3>
                <p style="color: #666; margin-top: 10px;">Check back later for new curriculum updates.</p>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>