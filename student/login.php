<?php
// Fix: Ensure session isn't already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/db.php';

// Fix: Check connection
if (!isset($pdo)) {
    die("Database connection failed. Please check config/db.php");
}

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin')
        header("Location: admin/dashboard.php");
    elseif ($_SESSION['role'] == 'teacher')
        header("Location: teacher/dashboard.php");
    elseif ($_SESSION['role'] == 'student')
        header("Location: student/dashboard.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, password, role FROM users WHERE username = :username");
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true); // Fix: Prevent session fixation
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['username'] = $username;

                if ($user['role'] == 'admin')
                    header("Location: admin/dashboard.php");
                elseif ($user['role'] == 'teacher')
                    header("Location: teacher/dashboard.php");
                elseif ($user['role'] == 'student')
                    header("Location: student/dashboard.php");
                exit;
            } else {
                $error = "Invalid username or password.";
            }
        } catch (PDOException $e) {
            $error = "System error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart School</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <!-- Navbar (Optional for Login page, but keeps consistency) -->
    <nav class="navbar" style="position: absolute; width: 100%; top:0; background: transparent; box-shadow: none;">
        <div class="container">
            <a href="index.php" class="brand" style="color: white; text-shadow: 0 2px 4px rgba(0,0,0,0.2);">SmartSchool</a>
            <div class="nav-links">
                <a href="index.php" style="color: white; text-shadow: 0 1px 2px rgba(0,0,0,0.2);">Home</a>
            </div>
        </div>
    </nav>

    <div class="login-container">
        <div class="login-box">
            <div style="margin-bottom: 20px;">
                <i class="fas fa-graduation-cap" style="font-size: 3rem; color: var(--primary-color);"></i>
            </div>
            <h2>Welcome Back</h2>
            
            <?php if ($error): ?>
                <div style="background: #ffebee; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; border: 1px solid #ef5350;">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Username</label>
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">
                    Login <i class="fas fa-arrow-right" style="margin-left: 5px;"></i>
                </button>
            </form>
            
            <p style="margin-top: 25px; font-size: 0.9em; color: #666;">
                Don't have an account? <a href="signup.php" style="color: var(--primary-color); font-weight: 600;">Sign up</a>
            </p>
            <div style="margin-top: 15px; font-size: 0.85em; color: #999; border-top: 1px solid #eee; padding-top: 10px;">
                <p>Admin Demo: admin / admin123</p>
            </div>
        </div>
    </div>
</body>

</html>