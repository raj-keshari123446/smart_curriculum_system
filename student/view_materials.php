<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}

// Get Student Data
$stmt = $pdo->prepare("SELECT id, class FROM students WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch();

if (!$student) {
    header("Location: ../complete_profile.php");
    exit;
}

$class_id_query = $pdo->prepare("SELECT id FROM classes WHERE name = ?");
$class_id_query->execute([$student['class']]);
$class_id = $class_id_query->fetchColumn();

// Fetch Materials
$type_filter = isset($_GET['type']) ? $_GET['type'] : '';
$query = "SELECT m.*, t.full_name as teacher_name 
          FROM study_materials m 
          JOIN teachers t ON m.teacher_id = t.user_id 
          WHERE m.class_id = ?";
$params = [$class_id];

if ($type_filter) {
    $query .= " AND m.file_type = ?";
    $params[] = $type_filter;
}

$query .= " ORDER BY m.created_at DESC";
$stmt_m = $pdo->prepare($query);
$stmt_m->execute($params);
$materials = $stmt_m->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Materials - Student</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .material-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .material-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .material-icon {
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
        }
        .type-video { background: #E3F2FD; color: #1976D2; }
        .type-notes { background: #E8F5E9; color: #2E7D32; }
        .type-ppt { background: #FFF3E0; color: #EF6C00; }
        
        .material-content {
            padding: 20px;
            flex-grow: 1;
        }
        .material-footer {
            padding: 15px 20px;
            background: #f9f9f9;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .filter-btn {
            padding: 8px 18px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s;
            border: 1px solid #ddd;
            color: #666;
            background: white;
        }
        .filter-btn.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="brand"><i class="fas fa-user-graduate"></i> Smart School Student</a>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="view_attendance.php">My Attendance</a>
                <a href="view_activity.php">Activities</a>
                <a href="view_materials.php" class="active">Study Materials</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding: 40px 20px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px;">
            <div>
                <h2 style="color: var(--accent-color); font-size: 2rem;"><i class="fas fa-book-reader" style="color: var(--secondary-color);"></i> Study Materials</h2>
                <p style="color: #666;">Access video lectures, notes, and presentations for your class: <strong><?php echo htmlspecialchars($student['class']); ?></strong></p>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="view_materials.php" class="filter-btn <?php echo !$type_filter ? 'active' : ''; ?>">All</a>
                <a href="view_materials.php?type=video" class="filter-btn <?php echo $type_filter == 'video' ? 'active' : ''; ?>"><i class="fas fa-video"></i> Videos</a>
                <a href="view_materials.php?type=notes" class="filter-btn <?php echo $type_filter == 'notes' ? 'active' : ''; ?>"><i class="fas fa-file-alt"></i> Notes</a>
                <a href="view_materials.php?type=ppt" class="filter-btn <?php echo $type_filter == 'ppt' ? 'active' : ''; ?>"><i class="fas fa-file-powerpoint"></i> PPT</a>
            </div>
        </div>

        <?php if (count($materials) > 0): ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px;">
                <?php foreach ($materials as $m): ?>
                    <div class="material-card">
                        <?php 
                        $iconClass = 'fa-file-alt';
                        $colorClass = 'type-notes';
                        if ($m['file_type'] == 'video') { $iconClass = 'fa-play-circle'; $colorClass = 'type-video'; }
                        if ($m['file_type'] == 'ppt') { $iconClass = 'fa-file-powerpoint'; $colorClass = 'type-ppt'; }
                        ?>
                        <div class="material-icon <?php echo $colorClass; ?>">
                            <i class="fas <?php echo $iconClass; ?>"></i>
                        </div>
                        <div class="material-content">
                            <span style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: #999; font-weight: 700;">
                                <?php echo date('M d, Y', strtotime($m['created_at'])); ?>
                            </span>
                            <h3 style="margin: 10px 0; color: var(--accent-color); font-size: 1.25rem;"><?php echo htmlspecialchars($m['title']); ?></h3>
                            <p style="color: #666; font-size: 0.9rem; margin-bottom: 0;">
                                <?php echo htmlspecialchars($m['description'] ?: 'No description provided.'); ?>
                            </p>
                            <p style="margin-top: 15px; font-size: 0.85rem; color: #888;">
                                <i class="fas fa-user-tie"></i> By <?php echo htmlspecialchars($m['teacher_name']); ?>
                            </p>
                        </div>
                        <div class="material-footer">
                            <a href="../<?php echo htmlspecialchars($m['file_path']); ?>" target="_blank" class="btn" style="padding: 8px 15px; font-size: 0.85rem; width: 100%; text-align: center;">
                                <i class="fas <?php echo $m['file_type'] == 'video' ? 'fa-play' : 'fa-download'; ?>"></i> 
                                <?php echo $m['file_type'] == 'video' ? 'Watch Lecture' : 'Download Now'; ?>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 100px 20px; background: white; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <i class="fas fa-folder-open" style="font-size: 4rem; color: #eee; margin-bottom: 20px;"></i>
                <h3 style="color: #999;">No study materials found.</h3>
                <p style="color: #ccc;">Check back later or try a different filter.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
