<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../login.php");
    exit;
}

// Get Teacher ID and specialization
$stmt = $pdo->prepare("SELECT id, subject_specialization FROM teachers WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$teacher = $stmt->fetch();
$teacher_id = $teacher['id'];
$default_subject = $teacher['subject_specialization'] ?? '';

$message = '';

// Handle Attendance Submission
if (isset($_POST['submit_attendance'])) {
    $date = date('Y-m-d');
    $students = $_POST['attendance']; // Array of student_id => status
    $subject = isset($_POST['subject']) ? trim($_POST['subject']) : $default_subject;

    if (empty($subject)) {
        $message = "Error: Subject name is required.";
    } else {
        try {
            $pdo->beginTransaction();

            $insert_stmt = $pdo->prepare("INSERT INTO attendance (student_id, date, status, subject, marked_by) VALUES (?, ?, ?, ?, ?)");

            foreach ($students as $student_id => $status) {
                // Check if already marked for today for this subject
                $check = $pdo->prepare("SELECT id FROM attendance WHERE student_id = ? AND date = ? AND subject = ?");
                $check->execute([$student_id, $date, $subject]);

                if ($check->rowCount() == 0) {
                    $insert_stmt->execute([$student_id, $date, $status, $subject, $teacher_id]);
                }
            }

            $pdo->commit();
            $message = "Attendance marked successfully for " . htmlspecialchars($subject) . "!";
        } catch (Exception $e) {
            $pdo->rollBack();
            $message = "Error: " . $e->getMessage();
        }
    }
}

// Fetch Students by Class if selected
$class_filter = isset($_GET['class']) ? $_GET['class'] : '';
$students_list = [];
if ($class_filter) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE class = ? ORDER BY roll_number");
    $stmt->execute([$class_filter]);
    $students_list = $stmt->fetchAll();
}

// Get all unique classes to populate dropdown
$classes = $pdo->query("SELECT DISTINCT class FROM students ORDER BY class")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="brand"><i class="fas fa-chalkboard-teacher"></i> Smart School Teacher</a>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="mark_attendance.php" class="active">Mark Attendance</a>
                <a href="add_activity.php">Add Activity</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 40px;">
        <div class="login-box" style="max-width: 900px; margin: 0 auto; text-align: left;">
            <div
                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px;">
                <h2 style="color: var(--accent-color); margin: 0;"><i class="fas fa-user-check"
                        style="color: var(--secondary-color);"></i> Mark Attendance</h2>
                <span
                    style="background: var(--light-bg); padding: 5px 15px; border-radius: 20px; color: #666; font-size: 0.9rem;">
                    <i class="far fa-calendar-alt"></i> <?php echo date('d M Y'); ?>
                </span>
            </div>

            <?php if ($message): ?>
                <div
                    style="background: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center;">
                    <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 1.2rem;"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="GET" style="margin-bottom: 30px; background: #f9f9f9; padding: 20px; border-radius: 10px;">
                <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 10px; flex-grow: 1;">
                        <label style="font-weight: 600; color: var(--accent-color); white-space: nowrap;"><i
                                class="fas fa-filter"></i> Select Class:</label>
                        <div style="position: relative; flex-grow: 1; max-width: 300px;">
                            <select name="class" class="form-control" style="appearance: none; background: white;"
                                onchange="this.form.submit()">
                                <option value="">-- Choose Class --</option>
                                <?php foreach ($classes as $cls): ?>
                                    <option value="<?php echo $cls; ?>" <?php echo $cls == $class_filter ? 'selected' : ''; ?>>
                                        <?php echo $cls; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <i class="fas fa-chevron-down"
                                style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #aaa; pointer-events: none;"></i>
                        </div>
                    </div>
                </div>
            </form>

            <?php if ($class_filter && count($students_list) > 0): ?>
                <form method="POST">
                    <div style="margin-bottom: 20px; background: #fff8f1; padding: 20px; border-radius: 10px; border: 1px solid #ffd8b1;">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <label style="font-weight: 600; color: var(--accent-color); white-space: nowrap;"><i class="fas fa-book"></i> Marking Attendance for Subject:</label>
                            <input type="text" name="subject" value="<?php echo htmlspecialchars($default_subject); ?>" class="form-control" placeholder="Enter Subject Name" required style="max-width: 300px;">
                        </div>
                    </div>
                    <div
                        style="overflow-x: auto; background: white; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead style="background: var(--primary-color); color: white;">
                                <tr>
                                    <th style="padding: 15px; text-align: left; border-radius: 10px 0 0 0;">Roll No</th>
                                    <th style="padding: 15px; text-align: left;">Student Name</th>
                                    <th style="padding: 15px; text-align: left; border-radius: 0 10px 0 0;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students_list as $student): ?>
                                    <tr style="border-bottom: 1px solid #eee; transition: background 0.2s;">
                                        <td style="padding: 12px 15px; color: #555; background: rgba(255,255,255,0.8);">
                                            <?php echo htmlspecialchars($student['roll_number']); ?></td>
                                        <td style="padding: 12px 15px; font-weight: 500; background: rgba(255,255,255,0.8);">
                                            <?php echo htmlspecialchars($student['full_name']); ?></td>
                                        <td style="padding: 12px 15px; background: rgba(255,255,255,0.8);">
                                            <div style="position: relative;">
                                                <select name="attendance[<?php echo $student['id']; ?>]" class="form-control"
                                                    style="padding: 8px 12px; font-size: 0.9rem;">
                                                    <option value="Present">Present</option>
                                                    <option value="Absent">Absent</option>
                                                    <option value="Late">Late</option>
                                                </select>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <button type="submit" name="submit_attendance" class="btn"
                        style="margin-top: 25px; width: 100%; font-size: 1.1rem; padding: 15px;">
                        <i class="fas fa-save"></i> Submit Attendance
                    </button>
                </form>
            <?php elseif ($class_filter): ?>
                <div style="text-align: center; padding: 40px; color: #999;">
                    <i class="fas fa-user-slash" style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
                    <p>No students found in this class.</p>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 40px; color: #999;">
                    <i class="fas fa-hand-pointer" style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
                    <p>Please select a class to load students.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>