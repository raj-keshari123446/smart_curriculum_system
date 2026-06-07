<?php
// verify_system.php
session_start();
require_once 'config/db.php';

$message = '';

// Handle manual fix actions
if (isset($_POST['fix_user_id'])) {
    $uid = $_POST['fix_user_id'];
    $role = $_POST['role'];
    $username = $_POST['username'];

    try {
        if ($role == 'teacher') {
            $stmt = $pdo->prepare("INSERT INTO teachers (user_id, full_name, subject_specialization, contact_number) VALUES (?, ?, 'General', '0000000000')");
            $stmt->execute([$uid, ucfirst($username)]);
            $message = "Fixed profile for Teacher: $username";
        } elseif ($role == 'student') {
            $stmt = $pdo->prepare("INSERT INTO students (user_id, full_name, roll_number, class, contact_number) VALUES (?, ?, ?, '10-A', '0000000000')");
            $roll = 'R-' . $uid . '-' . rand(100, 999);
            $stmt->execute([$uid, ucfirst($username), $roll]);
            $message = "Fixed profile for Student: $username";
        }
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// Fetch all users
$users = $pdo->query("SELECT * FROM users ORDER BY role, username")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>System Verification</title>
    <style>
        body {
            font-family: sans-serif;
            padding: 20px;
            background: #f4f6f9;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f9fa;
        }

        .status-ok {
            color: green;
            font-weight: bold;
        }

        .status-err {
            color: red;
            font-weight: bold;
        }

        .btn {
            padding: 5px 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }

        .msg {
            padding: 10px;
            background: #d4edda;
            color: #155724;
            border-radius: 4px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>System Health Check</h2>
        <p>This tool verifies that every user account has a corresponding profile in the database.</p>

        <?php if ($message): ?>
            <div class="msg">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Profile Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <?php
                    $status = 'OK';
                    $missing = false;

                    if ($user['role'] == 'teacher') {
                        $check = $pdo->prepare("SELECT id FROM teachers WHERE user_id = ?");
                        $check->execute([$user['id']]);
                        if (!$check->fetch()) {
                            $status = 'MISSING PROFILE';
                            $missing = true;
                        }
                    } elseif ($user['role'] == 'student') {
                        $check = $pdo->prepare("SELECT id FROM students WHERE user_id = ?");
                        $check->execute([$user['id']]);
                        if (!$check->fetch()) {
                            $status = 'MISSING PROFILE';
                            $missing = true;
                        }
                    }
                    ?>
                    <tr>
                        <td>
                            <?php echo $user['id']; ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($user['username']); ?>
                        </td>
                        <td>
                            <?php echo $user['role']; ?>
                        </td>
                        <td class="<?php echo $missing ? 'status-err' : 'status-ok'; ?>">
                            <?php echo $status; ?>
                        </td>
                        <td>
                            <?php if ($missing): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="fix_user_id" value="<?php echo $user['id']; ?>">
                                    <input type="hidden" name="role" value="<?php echo $user['role']; ?>">
                                    <input type="hidden" name="username" value="<?php echo $user['username']; ?>">
                                    <button type="submit" class="btn">FIX NOW</button>
                                </form>
                            <?php else: ?>
                                <span style="color: #ccc;">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="margin-top: 30px; text-align: center;">
            <a href="login.php" class="btn" style="padding: 10px 20px; font-size: 1.1em; background: #28a745;">Go to
                Login Page</a>
        </div>
    </div>
</body>

</html>