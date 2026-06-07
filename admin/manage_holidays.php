<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$message = '';
$messageType = 'success';

// Handle Add Holiday
if (isset($_POST['add_holiday'])) {
    $name = $_POST['name'];
    $holiday_date = $_POST['holiday_date'];
    $description = $_POST['description'];

    if (empty($name) || empty($holiday_date)) {
        $message = "Please fill in all required fields.";
        $messageType = 'error';
    } else {
        $stmt = $pdo->prepare("INSERT INTO holidays (name, holiday_date, description) VALUES (?, ?, ?)");
        if ($stmt->execute([$name, $holiday_date, $description])) {
            $message = "Holiday added successfully!";
            $messageType = 'success';
        } else {
            $message = "Error adding holiday.";
            $messageType = 'error';
        }
    }
}

// Handle Delete Holiday
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM holidays WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = "Holiday deleted successfully!";
        $messageType = 'success';
    } else {
        $message = "Error deleting holiday.";
        $messageType = 'error';
    }
}

// Fetch all holidays
$holidays = $pdo->query("SELECT * FROM holidays ORDER BY holiday_date ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Holidays - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .holiday-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .holiday-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-left: 5px solid var(--secondary-color);
            position: relative;
        }
        .holiday-card.past {
            opacity: 0.7;
            border-left-color: #ccc;
        }
        .delete-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            color: #ff6b6b;
            cursor: pointer;
            transition: color 0.3s;
        }
        .delete-btn:hover {
            color: #e63946;
        }
        .date-badge {
            background: #f0f7ff;
            color: #007bff;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="brand"><i class="fas fa-user-shield"></i> Smart School Admin</a>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="add_student.php">Add Student</a>
                <a href="add_teacher.php">Add Teacher</a>
                <a href="manage_holidays.php" class="active">Holidays</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding: 40px 20px;">
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 40px;">
            <!-- Add Holiday Form -->
            <div class="login-box" style="margin: 0; text-align: left; height: fit-content;">
                <h2 style="color: var(--accent-color); margin-bottom: 25px;"><i class="fas fa-calendar-plus" style="color: var(--primary-color);"></i> Add Holiday</h2>
                
                <?php if ($message): ?>
                    <div style="background: <?php echo $messageType == 'success' ? '#e8f5e9' : '#ffebee'; ?>; 
                                color: <?php echo $messageType == 'success' ? '#2e7d32' : '#c62828'; ?>; 
                                padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
                        <i class="fas <?php echo $messageType == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label>Holiday Name</label>
                        <i class="fas fa-umbrella-beach input-icon"></i>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Independence Day" required>
                    </div>
                    <div class="form-group">
                        <label>Date</label>
                        <i class="fas fa-calendar-day input-icon"></i>
                        <input type="date" name="holiday_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Description (Optional)</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Additional details..." style="padding-left: 15px;"></textarea>
                    </div>
                    <button type="submit" name="add_holiday" class="btn" style="width: 100%; padding: 12px;">
                        <i class="fas fa-plus"></i> Add Holiday
                    </button>
                </form>
            </div>

            <!-- List Holidays -->
            <div>
                <h2 style="color: var(--accent-color);"><i class="fas fa-clipboard-list" style="color: var(--secondary-color);"></i> Holiday List</h2>
                
                <?php if (count($holidays) > 0): ?>
                    <div class="holiday-grid">
                        <?php foreach ($holidays as $h): ?>
                            <?php $isPast = strtotime($h['holiday_date']) < strtotime(date('Y-m-d')); ?>
                            <div class="holiday-card <?php echo $isPast ? 'past' : ''; ?>">
                                <a href="?delete=<?php echo $h['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this holiday?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                                <div class="date-badge">
                                    <i class="far fa-calendar-alt"></i> <?php echo date('M d, Y', strtotime($h['holiday_date'])); ?>
                                </div>
                                <h3 style="color: var(--accent-color); margin-bottom: 8px; font-size: 1.2rem;"><?php echo htmlspecialchars($h['name']); ?></h3>
                                <p style="color: #666; font-size: 0.9rem; margin-bottom: 0;">
                                    <?php echo htmlspecialchars($h['description'] ?: 'Scheduled school holiday.'); ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div style="background: white; padding: 40px; border-radius: 12px; text-align: center; color: #999; margin-top: 30px; border: 1px dashed #ddd;">
                        <i class="fas fa-calendar-times" style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
                        <p>No holidays scheduled yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
