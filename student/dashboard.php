<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}

// Get Student ID
$stmt = $pdo->prepare("SELECT id, full_name, roll_number, class FROM students WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch();

if (!$student) {
    // Redirect to profile completion page
    header("Location: ../complete_profile.php");
    exit;
}

$student_id = $student['id'];

// Stats
$total_classes = $pdo->query("SELECT COUNT(*) FROM attendance WHERE student_id = $student_id")->fetchColumn();
$present_count = $pdo->query("SELECT COUNT(*) FROM attendance WHERE student_id = $student_id AND status = 'Present'")->fetchColumn();
$attendance_percentage = $total_classes > 0 ? round(($present_count / $total_classes) * 100, 2) : 0;

// Fetch top 3 recent activities
$stmt_act = $pdo->prepare("
    SELECT a.*, c.name as class_name 
    FROM activities a 
    JOIN classes c ON a.class_id = c.id 
    WHERE c.name = ? OR c.name = 'General Class'
    ORDER BY a.date DESC LIMIT 3
");
$stmt_act->execute([$student['class']]);
$recent_activities = $stmt_act->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/chat.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="brand"><i class="fas fa-user-graduate"></i> Smart School Student</a>
            <div class="nav-links">
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="view_attendance.php">My Attendance</a>
                <a href="view_activity.php">Activities</a>
                <a href="teachers.php">My Teachers</a>
                <a href="tests.php">Online Tests</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 40px;">
        <div class="dashboard-header"
            style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2 style="margin-bottom: 5px; color: var(--accent-color);">Welcome,
                    <?php echo htmlspecialchars($student['full_name']); ?>
                </h2>
                <div style="color: #666; display: flex; gap: 20px;">
                    <span><i class="fas fa-layer-group" style="color: var(--primary-color);"></i> Class:
                        <?php echo htmlspecialchars($student['class']); ?></span>
                    <span><i class="fas fa-id-badge" style="color: var(--secondary-color);"></i> Roll No:
                        <?php echo htmlspecialchars($student['roll_number']); ?></span>
                </div>
            </div>
            <div style="text-align: right;">
                <p style="font-size: 0.9rem; color: #999;">Date</p>
                <p style="font-size: 1.2rem; font-weight: 600; color: var(--accent-color);">
                    <?php echo date('F j, Y'); ?>
                </p>
            </div>
        </div>

        <div class="stats-grid"
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
            <div class="stat-card"
                style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s ease;">
                <div
                    style="width: 60px; height: 60px; background: rgba(80, 227, 194, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                    <i class="fas fa-clipboard-check" style="font-size: 1.5rem; color: var(--secondary-color);"></i>
                </div>
                <h3 style="font-size: 2.5rem; margin-bottom: 5px; color: var(--accent-color);">
                    <?php echo $attendance_percentage; ?>%
                </h3>
                <p style="color: #666;">Attendance Rate</p>
            </div>

            <div class="stat-card"
                style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s ease;">
                <div
                    style="width: 60px; height: 60px; background: rgba(74, 144, 226, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                    <i class="fas fa-calendar-check" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                </div>
                <h3 style="font-size: 2.5rem; margin-bottom: 5px; color: var(--accent-color);">
                    <?php echo $present_count; ?> / <?php echo $total_classes; ?>
                </h3>
                <p style="color: #666;">Days Present / Total Days</p>
            </div>

            <a href="view_activity.php" class="stat-card"
                style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; color: var(--accent-color); text-decoration: none; transition: transform 0.3s ease; display: block;">
                <div
                    style="width: 60px; height: 60px; background: rgba(74, 144, 226, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                    <i class="fas fa-running" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                </div>
                <h3 style="font-size: 1.2rem; margin-bottom: 5px;">Activities</h3>
                <p style="color: #666; font-size: 0.9rem;">Events & Tasks</p>
            </a>

            <!-- Added Study Materials Card -->
            <a href="view_materials.php" class="stat-card"
                style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; color: var(--accent-color); text-decoration: none; transition: transform 0.3s ease; display: block;">
                <div
                    style="width: 60px; height: 60px; background: rgba(80, 227, 194, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                    <i class="fas fa-book-reader" style="font-size: 1.5rem; color: var(--secondary-color);"></i>
                </div>
                <h3 style="font-size: 1.2rem; margin-bottom: 5px;">Study Materials</h3>
                <p style="color: #666; font-size: 0.9rem;">Video, Notes & PPT</p>
            </a>

            <!-- Added Holiday Calendar Card -->
            <a href="holidays.php" class="stat-card"
                style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; color: var(--accent-color); text-decoration: none; transition: transform 0.3s ease; display: block;">
                <div
                    style="width: 60px; height: 60px; background: rgba(255, 107, 107, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                    <i class="fas fa-umbrella-beach" style="font-size: 1.5rem; color: #ff6b6b;"></i>
                </div>
                <h3 style="font-size: 1.2rem; margin-bottom: 5px;">Holidays</h3>
                <p style="color: #666; font-size: 0.9rem;">School Breaks</p>
            </a>
        </div>

        <div style="margin-top: 40px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="color: var(--accent-color); font-size: 1.5rem;"><i class="fas fa-bell"></i> Recent Activities</h3>
                <a href="view_activity.php" class="btn" style="padding: 8px 15px; font-size: 0.9rem;">View All</a>
            </div>
            
            <?php if (count($recent_activities) > 0): ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
                    <?php foreach ($recent_activities as $act): ?>
                        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border-left: 4px solid var(--primary-color);">
                            <div style="font-size: 0.8rem; color: #888; margin-bottom: 8px; text-transform: uppercase;">
                                <?php echo date('M d, Y', strtotime($act['date'])); ?> • <?php echo htmlspecialchars($act['type']); ?>
                            </div>
                            <h4 style="color: var(--accent-color); margin-bottom: 10px; font-size: 1.1rem;"><?php echo htmlspecialchars($act['title']); ?></h4>
                            <p style="color: #666; font-size: 0.9rem; margin-bottom: 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?php echo htmlspecialchars($act['description']); ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="background: white; padding: 30px; border-radius: 12px; text-align: center; color: #888; border: 1px dashed #ddd;">
                    No new activities assigned to your class at the moment.
                </div>
            <?php endif; ?>
        </div>
    </div>
    <!-- AI Chatbot Widget -->
    <div class="chat-widget">
        <div class="chat-button" id="chatButton">
            <i class="fas fa-robot"></i>
        </div>
        <div class="chat-window" id="chatWindow">
            <div class="chat-header">
                <h4><i class="fas fa-robot"></i> Smart AI Assistant</h4>
                <div class="chat-close" id="chatClose"><i class="fas fa-times"></i></div>
            </div>
            <div class="chat-messages" id="chatMessages">
                <div class="message ai">
                    Hello! I'm your Smart School Assistant. How can I help you today?
                </div>
            </div>
            <div class="chat-input-area">
                <input type="text" class="chat-input" id="chatInput" placeholder="Type your query...">
                <button class="chat-send" id="chatSend"><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chatButton = document.getElementById('chatButton');
            const chatWindow = document.getElementById('chatWindow');
            const chatClose = document.getElementById('chatClose');
            const chatInput = document.getElementById('chatInput');
            const chatSend = document.getElementById('chatSend');
            const chatMessages = document.getElementById('chatMessages');

            // Toggle Chat Window
            chatButton.addEventListener('click', () => {
                chatWindow.classList.toggle('active');
            });

            chatClose.addEventListener('click', () => {
                chatWindow.classList.remove('active');
            });

            // Send Message
            async function sendMessage() {
                const message = chatInput.value.trim();
                if (!message) return;

                // Add user message to UI
                appendMessage(message, 'user');
                chatInput.value = '';

                try {
                    const response = await fetch('chat_handler.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ message: message })
                    });

                    const data = await response.json();
                    if (data.status === 'success') {
                        appendMessage(data.response, 'ai');
                    } else {
                        appendMessage("Sorry, I'm having trouble connecting. Please try again later.", 'ai');
                    }
                } catch (error) {
                    appendMessage("Error communicating with the server.", 'ai');
                }
            }

            function appendMessage(text, type) {
                const msgDiv = document.createElement('div');
                msgDiv.className = `message ${type}`;
                msgDiv.textContent = text;
                chatMessages.appendChild(msgDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            chatSend.addEventListener('click', sendMessage);
            chatInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') sendMessage();
            });
        });
    </script>
</body>


</html>