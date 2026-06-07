<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $class_name = trim($_POST['class_name']);

    if (empty($class_name)) {
        $error = "Class name is required.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO classes (name) VALUES (?)");
            $stmt->execute([$class_name]);
            $message = "Class added successfully.";
        } catch (PDOException $e) {
            // Error 23000 is for unique constraint violation
            if ($e->getCode() == 23000) {
                $error = "This class already exists.";
            } else {
                $error = "System error: " . $e->getMessage();
            }
        }
    }
}

// Fetch all classes for display
$classes = $pdo->query("SELECT * FROM classes ORDER BY name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Class - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="brand"><i class="fas fa-user-shield"></i> Smart School Admin</a>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="add_class.php" class="active">Add Class</a>
                <a href="add_student.php">Add Student</a>
                <a href="add_teacher.php">Add Teacher</a>
                <a href="add_activity.php">Activities</a>
                <a href="view_attendance.php">Attendance</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 40px; display: grid; grid-template-columns: 1fr 2fr; gap: 30px;">
        <div class="form-card"
            style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); align-self: start;">
            <h2
                style="margin-bottom: 20px; color: var(--accent-color); border-bottom: 2px solid #eee; padding-bottom: 10px;">
                <i class="fas fa-plus-circle" style="color: var(--primary-color);"></i> Add New Class
            </h2>

            <?php if ($error): ?>
                <div
                    style="background: #ffebee; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; border: 1px solid #ef5350;">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if ($message): ?>
                <div
                    style="background: #e8f5e9; color: #2e7d32; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; border: 1px solid #66bb6a;">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Class Name</label>
                    <i class="fas fa-chalkboard input-icon"></i>
                    <input type="text" name="class_name" class="form-control" placeholder="e.g. Class 10A" required>
                </div>
                <button type="submit" class="btn" style="width: 100%;"><i class="fas fa-save"></i> Save Class</button>
            </form>
        </div>

        <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
            <h2
                style="margin-bottom: 20px; color: var(--accent-color); border-bottom: 2px solid #eee; padding-bottom: 10px;">
                <i class="fas fa-list" style="color: var(--secondary-color);"></i> Existing Classes
            </h2>

            <?php if (count($classes) > 0): ?>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8f9fa; border-bottom: 2px solid #eee;">
                                <th style="padding: 12px; text-align: left; color: #444;">ID</th>
                                <th style="padding: 12px; text-align: left; color: #444;">Class Name</th>
                                <th style="padding: 12px; text-align: left; color: #444;">Created At</th>
                                <th style="padding: 12px; text-align: left; color: #444;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($classes as $class): ?>
                                <tr style="border-bottom: 1px solid #eee;">
                                    <td style="padding: 12px; color: #666;">
                                        <?php echo htmlspecialchars($class['id']); ?>
                                    </td>
                                    <td style="padding: 12px; font-weight: 500; color: var(--accent-color);">
                                        <?php echo htmlspecialchars($class['name']); ?>
                                    </td>
                                    <td style="padding: 12px; color: #666; font-size: 0.9rem;">
                                        <?php echo date('M d, Y', strtotime($class['created_at'])); ?>
                                    </td>
                                    <td style="padding: 12px;">
                                        <a href="delete_entity.php?type=class&id=<?php echo $class['id']; ?>" 
                                           onclick="return confirm('Are you sure you want to delete this class?')"
                                           style="color: #ff6b6b; text-decoration: none; font-size: 1.1rem;" title="Delete">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="color: #666; text-align: center; padding: 20px; background: #f8f9fa; border-radius: 8px;">No
                    classes found. Add your first class!</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>