<?php
session_start();
require_once 'config/db.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = 'student'; // Force role to student
    $full_name = trim($_POST['full_name']);
    $contact = trim($_POST['contact']);

    if (isset($_POST['role']) && $_POST['role'] === 'teacher') {
        $error = "Teacher registration is restricted. Please contact the administrator.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if username exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            $error = "Username already exists.";
        } else {
            try {
                $pdo->beginTransaction();

                // Hash Password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert into users
                $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
                $stmt->execute([$username, $hashed_password, $role]);
                $user_id = $pdo->lastInsertId();

                $roll_number = trim($_POST['roll_number']);
                $class = trim($_POST['class']);

                if (empty($roll_number)) {
                    $roll_number = 'R-' . $user_id . '-' . rand(100, 999);
                }
                if (empty($class)) {
                    $class = 'Not Assigned';
                }

                $stmt_check_class = $pdo->prepare("SELECT id FROM classes WHERE name = ?");
                $stmt_check_class->execute([$class]);
                if ($stmt_check_class->rowCount() == 0) {
                    $stmt_insert_class = $pdo->prepare("INSERT INTO classes (name) VALUES (?)");
                    $stmt_insert_class->execute([$class]);
                }

                $stmt = $pdo->prepare("INSERT INTO students (user_id, full_name, roll_number, class, contact_number) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$user_id, $full_name, $roll_number, $class, $contact]);

                $pdo->commit();
                $message = "Registration successful! You can now <a href='login.php' style='color: var(--primary-color); font-weight:bold;'>Login</a>.";
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Registration failed: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Smart School</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .role-fields {
            display: none;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    <script>
        function validateForm() {
            // Add any other validation if needed
            return true;
        }
    </script>
</head>

<body>
    <nav class="navbar"
        style="position: absolute; width: 100%; top:0; background: transparent; box-shadow: none; z-index: 100;">
        <div class="container">
            <a href="index.php" class="brand"
                style="color: white; text-shadow: 0 2px 4px rgba(0,0,0,0.2);">SmartSchool</a>
            <div class="nav-links">
                <a href="index.php" style="color: white; text-shadow: 0 1px 2px rgba(0,0,0,0.2);">Home</a>
                <a href="login.php" class="btn"
                    style="background: white; color: var(--primary-color); box-shadow: 0 5px 15px rgba(0,0,0,0.2);">Login</a>
            </div>
        </div>
    </nav>

    <div class="login-container" style="padding-top: 100px; padding-bottom: 50px;">
        <div class="login-box" style="max-width: 600px;">
            <div style="margin-bottom: 20px;">
                <i class="fas fa-user-plus" style="font-size: 3rem; color: var(--primary-color);"></i>
            </div>
            <h2>Create Account</h2>

            <?php if ($error): ?>
                <div
                    style="background: #ffebee; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; border: 1px solid #ef5350;">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if ($message): ?>
                <div
                    style="background: #e8f5e9; color: #2e7d32; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; border: 1px solid #66bb6a;">
                    <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                </div>
            <?php else: ?>

                <form method="POST" onsubmit="return validateForm()">
                    <input type="hidden" name="role" value="student">

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>Username</label>
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" name="username" class="form-control" placeholder="Choose username" required>
                        </div>
                        <div class="form-group">
                            <label>Full Name</label>
                            <i class="fas fa-id-card input-icon"></i>
                            <input type="text" name="full_name" class="form-control" placeholder="Your full name" required>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>Password</label>
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" name="confirm_password" class="form-control" placeholder="Confirm"
                                required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Contact Number (Optional)</label>
                        <i class="fas fa-phone input-icon"></i>
                        <input type="text" name="contact" class="form-control" placeholder="Mobile number">
                    </div>

                    <!-- Student Fields -->
                    <div id="student-fields" style="display: block; animation: fadeIn 0.5s ease; margin-top: 15px;">

                        <h4
                            style="color: var(--primary-color); margin-bottom: 15px; border-bottom: 1px dashed #ccc; padding-bottom: 5px;">
                            Student Details</h4>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-group">
                                <label>Roll Number</label>
                                <i class="fas fa-list-ol input-icon"></i>
                                <input type="text" name="roll_number" class="form-control" placeholder="Roll No">
                            </div>
                            <div class="form-group">
                                <label>Class/Grade</label>
                                <i class="fas fa-chalkboard input-icon"></i>
                                <input type="text" name="class" class="form-control" placeholder="Class">
                            </div>
                        </div>
                    </div>

                    <!-- Teacher Fields have been removed as per requirement -->

                    <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">
                        Create Account <i class="fas fa-arrow-right" style="margin-left: 5px;"></i>
                    </button>
                    <p style="margin-top: 15px; font-size: 0.9em;">
                        Already have an account? <a href="login.php"
                            style="color: var(--primary-color); font-weight: 600;">Login here</a>
                    </p>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>