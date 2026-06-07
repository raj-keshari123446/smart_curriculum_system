<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}

// Fetch Teachers
$stmt = $pdo->query("SELECT * FROM teachers ORDER BY full_name");
$teachers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Teachers</title>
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
                <a href="view_activity.php">Activities</a>
                <a href="teachers.php" class="active">My Teachers</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 40px;">
        <div style="text-align: center; margin-bottom: 40px;">
            <h2 style="font-size: 2.5rem; color: var(--accent-color); margin-bottom: 10px;">Meet Your Teachers</h2>
            <p style="color: #666; font-size: 1.1rem;">Dedicated educators shaping your future</p>
        </div>

        <?php if (count($teachers) > 0): ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px;">
                <?php foreach ($teachers as $teacher): ?>
                    <div
                        style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center; padding: 30px; transition: transform 0.3s ease;">
                        <div
                            style="width: 100px; height: 100px; background: #f0f0f0; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user-tie" style="font-size: 3rem; color: var(--primary-color);"></i>
                        </div>
                        <h3 style="color: var(--accent-color); margin-bottom: 5px;">
                            <?php echo htmlspecialchars($teacher['full_name']); ?>
                        </h3>
                        <div
                            style="display: inline-block; background: rgba(108, 99, 255, 0.1); color: var(--primary-color); padding: 5px 15px; border-radius: 20px; font-size: 0.9rem; font-weight: 500; margin-bottom: 15px;">
                            <?php echo htmlspecialchars($teacher['subject_specialization']); ?>
                        </div>
                        <?php if (!empty($teacher['contact_number'])): ?>
                            <p style="color: #666; font-size: 0.9rem;">
                                <i class="fas fa-phone-alt" style="margin-right: 5px; color: var(--secondary-color);"></i>
                                <?php echo htmlspecialchars($teacher['contact_number']); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 40px; color: #999;">
                <i class="fas fa-users-slash" style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
                <p>No teacher profiles available.</p>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>