<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $full_name = $_POST['full_name'];
    $roll_number = $_POST['roll_number'];
    $class = $_POST['class'];
    $contact = $_POST['contact'];

    try {
        $pdo->beginTransaction();

        // Create User
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'student')");
        $stmt->execute([$username, $password]);
        $user_id = $pdo->lastInsertId();

        // Create Student Profile
        $stmt = $pdo->prepare("INSERT INTO students (user_id, full_name, roll_number, class, contact_number) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $full_name, $roll_number, $class, $contact]);

        $pdo->commit();
        $message = "Student added successfully!";
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = "Error: " . $e->getMessage();
    }
}

// Fetch all students
$students = $pdo->query("SELECT * FROM students ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="brand"><i class="fas fa-user-shield"></i> Smart School Admin</a>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="add_student.php" class="active">Add Student</a>
                <a href="add_teacher.php">Add Teacher</a>
                <a href="add_activity.php">Activities</a>
                <a href="view_attendance.php">Attendance</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 40px;">
        <div class="login-box" style="max-width: 800px; margin: 0 auto; text-align: left;">
            <div style="text-align: center; margin-bottom: 30px;">
                <div
                    style="width: 80px; height: 80px; background: rgba(80, 227, 194, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                    <i class="fas fa-user-plus" style="font-size: 2.5rem; color: var(--secondary-color);"></i>
                </div>
                <h2 style="color: var(--accent-color);">Add New Student</h2>
                <p style="color: #666;">Create a new student profile and login credentials</p>
            </div>

            <?php if ($message || isset($_GET['msg'])): ?>
                <?php $display_msg = $message ?: $_GET['msg']; ?>
                <div
                    style="background: <?php echo strpos($display_msg, 'Error') !== false ? '#ffebee' : '#e8f5e9'; ?>; color: <?php echo strpos($display_msg, 'Error') !== false ? '#c62828' : '#2e7d32'; ?>; padding: 15px; border-radius: 8px; margin-bottom: 25px; display: flex; align-items: center;">
                    <i class="fas <?php echo strpos($display_msg, 'Error') !== false ? 'fa-exclamation-circle' : 'fa-check-circle'; ?>"
                        style="margin-right: 10px;"></i> <?php echo $display_msg; ?>
                </div>
            <?php endif; ?>

            <form method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div style="grid-column: 1 / -1;">
                    <h4
                        style="margin-bottom: 15px; border-bottom: 1px dashed #eee; padding-bottom: 10px; color: var(--primary-color);">
                        <i class="fas fa-lock"></i> Login Details
                    </h4>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" name="username" class="form-control" placeholder="e.g. john.doe" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <i class="fas fa-key input-icon"></i>
                    <input type="text" name="password" class="form-control" value="student123" required>
                    <small style="display: block; margin-top: 5px; color: #999;">Default: student123</small>
                </div>

                <div style="grid-column: 1 / -1; margin-top: 10px;">
                    <h4
                        style="margin-bottom: 15px; border-bottom: 1px dashed #eee; padding-bottom: 10px; color: var(--primary-color);">
                        <i class="fas fa-id-card"></i> Profile Details
                    </h4>
                </div>

                <div class="form-group">
                    <label>Full Name</label>
                    <i class="fas fa-signature input-icon"></i>
                    <input type="text" name="full_name" class="form-control" placeholder="e.g. John Doe" required>
                </div>
                <div class="form-group">
                    <label>Roll Number</label>
                    <i class="fas fa-list-ol input-icon"></i>
                    <input type="text" name="roll_number" class="form-control" placeholder="e.g. 2023-001" required>
                </div>
                <div class="form-group">
                    <label>Class/Grade</label>
                    <i class="fas fa-layer-group input-icon"></i>
                    <input type="text" name="class" class="form-control" placeholder="e.g. 10-A" required>
                </div>
                <div class="form-group">
                    <label>Contact Number</label>
                    <i class="fas fa-phone input-icon"></i>
                    <input type="text" name="contact" class="form-control" placeholder="e.g. +1 234 567 890">
                </div>

                <div style="grid-column: 1 / -1; margin-top: 20px;">
                    <button type="submit" class="btn" style="width: 100%; padding: 15px; font-size: 1.1rem;">
                        <i class="fas fa-save"></i> Create Student Account
                    </button>
                </div>
            </form>
        </div>
    </div>
    <!-- Student List -->
    <div style="margin-top: 50px; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 50px;">
        <h2 style="margin-bottom: 20px; color: var(--accent-color); border-bottom: 2px solid #eee; padding-bottom: 10px;">
            <i class="fas fa-users" style="color: var(--secondary-color);"></i> Existing Students
        </h2>

        <?php if (count($students) > 0): ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8f9fa; border-bottom: 2px solid #eee;">
                            <th style="padding: 12px; text-align: left; color: #444;">Roll No</th>
                            <th style="padding: 12px; text-align: left; color: #444;">Full Name</th>
                            <th style="padding: 12px; text-align: left; color: #444;">Class</th>
                            <th style="padding: 12px; text-align: left; color: #444;">Contact</th>
                            <th style="padding: 12px; text-align: center; color: #444;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 12px; color: #666;"><?php echo htmlspecialchars($student['roll_number']); ?></td>
                                <td style="padding: 12px; font-weight: 500; color: var(--accent-color);"><?php echo htmlspecialchars($student['full_name']); ?></td>
                                <td style="padding: 12px; color: #666;"><?php echo htmlspecialchars($student['class']); ?></td>
                                <td style="padding: 12px; color: #666;"><?php echo htmlspecialchars($student['contact_number']); ?></td>
                                <td style="padding: 12px; text-align: center;">
                                    <a href="delete_entity.php?type=student&id=<?php echo $student['id']; ?>" 
                                       onclick="return confirm('Are you sure you want to delete this student and their account?')"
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
            <p style="color: #666; text-align: center; padding: 20px; background: #f8f9fa; border-radius: 8px;">No students found.</p>
        <?php endif; ?>
    </div>
</body>


</html>