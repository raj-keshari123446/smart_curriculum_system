<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get Student ID
$stmt = $pdo->prepare("SELECT id, full_name, class FROM students WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch();

if (!$student) {
    echo json_encode(['error' => 'Student not found']);
    exit;
}

$student_id = $student['id'];
$student_name = $student['full_name'];
$student_class = $student['class'];

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);
$message = isset($data['message']) ? trim($data['message']) : '';

if (empty($message)) {
    echo json_encode(['error' => 'Empty message']);
    exit;
}

// Simple AI Logic (Keyword based)
$response = "";
$message_lower = strtolower($message);

if (strpos($message_lower, 'hello') !== false || strpos($message_lower, 'hi') !== false) {
    $response = "Hello " . $student_name . "! How can I help you today?";
} elseif (strpos($message_lower, 'attendance') !== false) {
    $total_classes = $pdo->query("SELECT COUNT(*) FROM attendance WHERE student_id = $student_id")->fetchColumn();
    $present_count = $pdo->query("SELECT COUNT(*) FROM attendance WHERE student_id = $student_id AND status = 'Present'")->fetchColumn();
    $percentage = $total_classes > 0 ? round(($present_count / $total_classes) * 100, 2) : 0;
    $response = "Your attendance rate is " . $percentage . "%. You have been present for " . $present_count . " out of " . $total_classes . " classes.";
} elseif (strpos($message_lower, 'activity') !== false || strpos($message_lower, 'activities') !== false || strpos($message_lower, 'event') !== false) {
    $stmt_act = $pdo->prepare("
        SELECT title, date FROM activities 
        WHERE class_id = (SELECT id FROM classes WHERE name = ? OR name = 'General Class') 
        ORDER BY date DESC LIMIT 2
    ");
    $stmt_act->execute([$student_class]);
    $activities = $stmt_act->fetchAll();
    
    if ($activities) {
        $act_list = [];
        foreach ($activities as $act) {
            $act_list[] = $act['title'] . " on " . date('M d', strtotime($act['date']));
        }
        $response = "Recent activities for your class: " . implode(", ", $act_list) . ".";
    } else {
        $response = "There are no recent activities listed for your class.";
    }
} elseif (strpos($message_lower, 'test') !== false || strpos($message_lower, 'exam') !== false || strpos($message_lower, 'pending') !== false || strpos($message_lower, 'work') !== false || strpos($message_lower, 'task') !== false) {
    // Check for pending tests
    $stmt_c = $pdo->prepare("SELECT id FROM classes WHERE name = ? OR name = 'General Class'");
    $stmt_c->execute([$student_class]);
    $classes = $stmt_c->fetchAll(PDO::FETCH_COLUMN);
    $class_ids = implode(',', $classes);
    
    if (empty($class_ids)) $class_ids = "0";

    $stmt_pending = $pdo->prepare("
        SELECT t.title 
        FROM tests t
        LEFT JOIN test_attempts ta ON t.id = ta.test_id AND ta.student_id = ?
        WHERE t.class_id IN ($class_ids)
        AND (SELECT COUNT(*) FROM questions WHERE test_id = t.id) > 0
        AND (ta.status IS NULL OR ta.status != 'completed')
    ");
    $stmt_pending->execute([$student_id]);
    $pending_tests = $stmt_pending->fetchAll(PDO::FETCH_COLUMN);

    if ($pending_tests) {
        $response = "You have " . count($pending_tests) . " pending test(s): " . implode(", ", $pending_tests) . ". You should complete them soon!";
    } else {
        if (strpos($message_lower, 'pending') !== false || strpos($message_lower, 'work') !== false) {
            $response = "Great news! You have no pending tests or assignments at the moment.";
        } else {
            $response = "You can check your upcoming and past tests in the 'Online Tests' section of your dashboard.";
        }
    }
} elseif (strpos($message_lower, 'teacher') !== false) {
    $response = "You can view your teachers in the 'My Teachers' section.";
} elseif (strpos($message_lower, 'help') !== false) {
    $response = "I can help you with your attendance, activities, and general dashboard navigation. Just ask!";
} else {
    $response = "I'm not sure I understand. I can help with attendance, activities, and general queries. Could you please rephrase?";
}

// Save to Database
try {
    $stmt_save = $pdo->prepare("INSERT INTO chat_messages (student_id, message, response) VALUES (?, ?, ?)");
    $stmt_save->execute([$student_id, $message, $response]);
} catch (PDOException $e) {
    // Log error but don't stop response
}

echo json_encode([
    'status' => 'success',
    'message' => $message,
    'response' => $response,
    'time' => date('H:i')
]);
?>
