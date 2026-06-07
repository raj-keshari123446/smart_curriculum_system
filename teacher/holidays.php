<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../login.php");
    exit;
}

// Fetch all holidays
$holidays = $pdo->query("SELECT * FROM holidays ORDER BY holiday_date ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Holiday Calendar - Teacher</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .holiday-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        .holiday-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-top: 5px solid var(--primary-color);
            transition: transform 0.3s ease;
        }
        .holiday-card:hover {
            transform: translateY(-5px);
        }
        .holiday-card.past {
            opacity: 0.6;
            filter: grayscale(0.5);
        }
        .date-badge {
            display: inline-block;
            background: #f0f7ff;
            color: #007bff;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="brand"><i class="fas fa-chalkboard-teacher"></i> Smart School Teacher</a>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="mark_attendance.php">Attendance</a>
                <a href="add_activity.php">Activities</a>
                <a href="holidays.php" class="active">Holidays</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding: 40px 20px;">
        <div style="text-align: center; margin-bottom: 40px;">
            <h2 style="color: var(--accent-color); font-size: 2.5rem; margin-bottom: 10px;">School Holiday Calendar</h2>
            <p style="color: #666; font-size: 1.1rem;">Plan your curriculum around the upcoming school breaks</p>
        </div>

        <?php if (count($holidays) > 0): ?>
            <div class="holiday-grid">
                <?php foreach ($holidays as $h): ?>
                    <?php $isPast = strtotime($h['holiday_date']) < strtotime(date('Y-m-d')); ?>
                    <div class="holiday-card <?php echo $isPast ? 'past' : ''; ?>">
                        <div class="date-badge">
                            <i class="far fa-calendar-alt"></i> <?php echo date('F j, Y', strtotime($h['holiday_date'])); ?>
                        </div>
                        <h3 style="color: var(--accent-color); margin-bottom: 12px; font-size: 1.4rem;"><?php echo htmlspecialchars($h['name']); ?></h3>
                        <p style="color: #666; line-height: 1.6; margin-bottom: 0;">
                            <?php echo htmlspecialchars($h['description'] ?: 'Official school holiday. No classes scheduled.'); ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="background: white; padding: 60px; border-radius: 20px; text-align: center; color: #999; box-shadow: 0 5px 15px rgba(0,0,0,0.05); max-width: 600px; margin: 0 auto;">
                <i class="fas fa-calendar-day" style="font-size: 4rem; color: #eee; margin-bottom: 20px; display: block;"></i>
                <h3>No Holidays Found</h3>
                <p>There are no holidays currently scheduled in the school calendar.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
