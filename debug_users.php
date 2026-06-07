<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Starting debug...\n";

require_once 'config/db.php';

echo "Connected to DB.\n";

$users = $pdo->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);

echo "Found " . count($users) . " users.\n";

foreach ($users as $user) {
    echo "User: [{$user['id']}] {$user['username']} ({$user['role']}) - ";

    if ($user['role'] == 'teacher') {
        $teacher = $pdo->prepare("SELECT * FROM teachers WHERE user_id = ?");
        $teacher->execute([$user['id']]);
        $t = $teacher->fetch();
        if ($t) {
            echo "Profile FOUND (ID: {$t['id']})\n";
        } else {
            echo "Profile NOT FOUND!\n";
        }
    } elseif ($user['role'] == 'student') {
        $student = $pdo->prepare("SELECT * FROM students WHERE user_id = ?");
        $student->execute([$user['id']]);
        $s = $student->fetch();
        if ($s) {
            echo "Profile FOUND (ID: {$s['id']})\n";
        } else {
            echo "Profile NOT FOUND!\n";
        }
    } else {
        echo "Admin or other.\n";
    }
}
?>