<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../login.php");
    exit;
}

$message = '';
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $file_type = $_POST['file_type'];
    $class_id = $_POST['class_id'];
    $teacher_id = $_SESSION['user_id'];

    if (empty($title) || empty($file_type) || empty($class_id) || empty($_FILES['material_file']['name'])) {
        $message = "Please fill in all required fields and select a file.";
        $messageType = 'error';
    } else {
        $file = $_FILES['material_file'];
        $fileName = time() . '_' . basename($file['name']);
        $targetDir = "../uploads/materials/";
        
        // Create directory if not exists
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        
        $targetFilePath = $targetDir . $fileName;
        $fileExtension = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        
        // Allowed extensions based on type
        $allowedExtensions = [];
        if ($file_type == 'video') {
            $allowedExtensions = ['mp4', 'webm', 'ogg', 'mov'];
        } elseif ($file_type == 'notes') {
            $allowedExtensions = ['pdf', 'doc', 'docx', 'txt'];
        } elseif ($file_type == 'ppt') {
            $allowedExtensions = ['ppt', 'pptx'];
        }

        if (!in_array($fileExtension, $allowedExtensions)) {
            $message = "Invalid file extension for the selected material type.";
            $messageType = 'error';
        } else {
            if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
                $dbPath = "uploads/materials/" . $fileName;
                $stmt = $pdo->prepare("INSERT INTO study_materials (title, description, file_type, file_path, class_id, teacher_id) VALUES (?, ?, ?, ?, ?, ?)");
                if ($stmt->execute([$title, $description, $file_type, $dbPath, $class_id, $teacher_id])) {
                    $message = "Study material uploaded successfully!";
                    $messageType = 'success';
                } else {
                    $message = "Database error: Could not save material info.";
                    $messageType = 'error';
                }
            } else {
                $message = "Error uploading file. Please check file size and permissions.";
                $messageType = 'error';
            }
        }
    }
}

$classes = $pdo->query("SELECT id, name FROM classes ORDER BY name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Study Material - Teacher</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .upload-form {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            max-width: 800px;
            margin: 0 auto;
        }
        .file-upload-wrapper {
            border: 2px dashed #ddd;
            padding: 40px;
            text-align: center;
            border-radius: 15px;
            margin: 20px 0;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
        }
        .file-upload-wrapper:hover {
            border-color: var(--primary-color);
            background: rgba(74, 144, 226, 0.05);
        }
        .file-upload-wrapper i {
            font-size: 3rem;
            color: #ccc;
            margin-bottom: 15px;
        }
        .file-upload-wrapper input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        .file-name {
            margin-top: 10px;
            font-weight: 600;
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="brand"><i class="fas fa-chalkboard-teacher"></i> Smart School Teacher</a>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="mark_attendance.php">Attendance</a>
                <a href="add_activity.php">Activities</a>
                <a href="add_material.php" class="active">Upload Materials</a>
                <a href="../logout.php" class="btn" style="background: #ff6b6b; color: white;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding: 40px 20px;">
        <div class="upload-form">
            <div style="text-align: center; margin-bottom: 30px;">
                <h2 style="color: var(--accent-color); font-size: 2rem;"><i class="fas fa-cloud-upload-alt" style="color: var(--primary-color);"></i> Share Study Material</h2>
                <p style="color: #666;">Upload video lectures, PDF notes, or PPT presentations for your students.</p>
            </div>

            <?php if ($message): ?>
                <div style="background: <?php echo $messageType == 'success' ? '#e8f5e9' : '#ffebee'; ?>; 
                            color: <?php echo $messageType == 'success' ? '#2e7d32' : '#c62828'; ?>; 
                            padding: 15px; border-radius: 12px; margin-bottom: 30px; display: flex; align-items: center;">
                    <i class="fas <?php echo $messageType == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>" style="margin-right: 12px; font-size: 1.2rem;"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" id="materialForm">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px;">
                    <div class="form-group">
                        <label><i class="fas fa-file-alt"></i> Material Type</label>
                        <select name="file_type" class="form-control" required style="appearance: none;">
                            <option value="">-- Choose Type --</option>
                            <option value="video">Video Lecture (MP4, WebM)</option>
                            <option value="notes">Digital Notes (PDF, DOCX, TXT)</option>
                            <option value="ppt">Presentation (PPT, PPTX)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-users"></i> Target Class</label>
                        <select name="class_id" class="form-control" required style="appearance: none;">
                            <option value="">-- Select Class --</option>
                            <?php foreach ($classes as $cls): ?>
                                <option value="<?php echo $cls['id']; ?>"><?php echo htmlspecialchars($cls['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-heading"></i> Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Introduction to Quantum Physics" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-align-left"></i> Description (Optional)</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Explain what this material is about..."></textarea>
                </div>

                <div class="file-upload-wrapper" id="dropZone">
                    <i class="fas fa-file-upload"></i>
                    <p>Click or Drag and Drop your file here</p>
                    <p style="font-size: 0.8rem; color: #999;">Supported formats: MP4, PDF, DOCX, PPTX</p>
                    <input type="file" name="material_file" id="fileInput" required>
                    <div class="file-name" id="fileName">No file chosen</div>
                </div>

                <button type="submit" class="btn" style="width: 100%; padding: 18px; font-size: 1.1rem; margin-top: 10px;">
                    <i class="fas fa-share-square"></i> Upload & Share Material
                </button>
            </form>
        </div>
    </div>

    <script>
        const fileInput = document.getElementById('fileInput');
        const fileNameDisplay = document.getElementById('fileName');
        const dropZone = document.getElementById('dropZone');

        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                fileNameDisplay.textContent = e.target.files[0].name;
                dropZone.style.borderColor = 'var(--primary-color)';
                dropZone.style.background = 'rgba(74, 144, 226, 0.05)';
            }
        });

        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.style.borderColor = 'var(--primary-color)';
        });

        dropZone.addEventListener('dragleave', () => {
            if (fileInput.files.length === 0) {
                dropZone.style.borderColor = '#ddd';
            }
        });
    </script>
</body>
</html>
