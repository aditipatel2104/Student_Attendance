<?php
session_start();
include "../backend/db.php";

if($_SESSION['role'] != 'staff'){
    header("Location: ../login.php");
    exit;
}

// Handle add subject
if(isset($_POST['add_subject'])){
    $subject_name = mysqli_real_escape_string($conn, $_POST['subject_name']);
    $subject_code = mysqli_real_escape_string($conn, $_POST['subject_code']);
    
    mysqli_query($conn, "INSERT INTO subjects (subject_name, subject_code) VALUES ('$subject_name', '$subject_code')");
    $success = "Subject added successfully!";
}

// Handle delete subject
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM subjects WHERE id = $id");
    header("Location: manage_subjects.php");
    exit;
}

$subjects = mysqli_query($conn, "SELECT * FROM subjects ORDER BY subject_name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📚 Manage Subjects - Admin Portal</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    
    <style>
        .subjects-container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .add-subject-card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        
        .add-subject-card h2 {
            margin: 0 0 20px 0;
            color: #333;
            font-size: 20px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 15px;
            align-items: end;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .form-group label {
            margin-bottom: 5px;
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }
        
        .form-group input {
            padding: 10px 15px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .btn-add {
            padding: 10px 25px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-add:hover {
            background: #218838;
            transform: translateY(-1px);
        }
        
        .subjects-list {
            background: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        
        .subjects-list h2 {
            margin: 0 0 20px 0;
            color: #333;
            font-size: 20px;
        }
        
        .subject-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border: 1px solid #e9ecef;
            border-radius: 5px;
            margin-bottom: 10px;
            transition: all 0.3s ease;
        }
        
        .subject-item:hover {
            background: #f8f9fa;
            border-color: #dee2e6;
        }
        
        .subject-info {
            flex: 1;
        }
        
        .subject-name {
            font-weight: 600;
            color: #333;
            font-size: 16px;
            margin-bottom: 3px;
        }
        
        .subject-code {
            color: #6c757d;
            font-size: 13px;
        }
        
        .btn-delete {
            padding: 8px 15px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .btn-delete:hover {
            background: #c82333;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <h2>Admin Portal</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_announcements.php">📢 Announcements</a>
        <a href="scan_student_qr.php">📱 Scan Student QR</a>
        <a href="qr_attendance.php">QR Sessions (Old)</a>
        <a href="qr_attendance_logs.php">QR Logs</a>
        <a href="students.php">👥 Manage Students</a>
        <a href="manage_parent_info.php">👪 Parent Info</a>
        <a href="manage_university_info.php">University Info</a>
        <a href="manage_subjects.php" class="active">Manage Subjects</a>
        <a href="mark_attendance.php">Mark Attendance</a>
        <a href="student_percentage.php">Student Percentage</a>
        <a href="subject_wise_report.php">Subject-wise Report</a>
        <a href="print_attendance.php">Print Attendance</a>
        <a href="attendance_report.php">Attendance Report</a>
        <a href="monthly_report.php">Monthly Report</a>
        <a href="print_leaves.php">Print Leave Report</a>
        <a href="manage_leaves.php">Manage Leaves</a>
        <a href="database_backup.php">💾 Database Backup</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="subjects-container">
            <h1 style="margin-bottom: 25px; color: #333;">📚 Manage Subjects</h1>
            
            <?php if(isset($success)): ?>
                <div class="alert alert-success">✅ <?= $success ?></div>
            <?php endif; ?>
            
            <div class="add-subject-card">
                <h2>➕ Add New Subject</h2>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Subject Name</label>
                            <input type="text" name="subject_name" placeholder="e.g., Mathematics" required>
                        </div>
                        <div class="form-group">
                            <label>Subject Code</label>
                            <input type="text" name="subject_code" placeholder="e.g., MATH101" required>
                        </div>
                        <button type="submit" name="add_subject" class="btn-add">Add Subject</button>
                    </div>
                </form>
            </div>
            
            <div class="subjects-list">
                <h2>📋 All Subjects</h2>
                
                <?php if(mysqli_num_rows($subjects) > 0): ?>
                    <?php while($subject = mysqli_fetch_assoc($subjects)): ?>
                        <div class="subject-item">
                            <div class="subject-info">
                                <div class="subject-name"><?= htmlspecialchars($subject['subject_name']) ?></div>
                                <div class="subject-code">Code: <?= htmlspecialchars($subject['subject_code']) ?></div>
                            </div>
                            <a href="?delete=<?= $subject['id'] ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this subject?')">🗑️ Delete</a>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <p>📚 No subjects added yet. Add your first subject above!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
