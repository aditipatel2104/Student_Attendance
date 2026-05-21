<?php
session_start();
include "../backend/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff'){
    header("location: ../login.php");
    exit;
}

// Handle update
if(isset($_POST['update_parent'])){
    $student_id = intval($_POST['student_id']);
    $parent_name = mysqli_real_escape_string($conn, $_POST['parent_name']);
    $parent_email = mysqli_real_escape_string($conn, $_POST['parent_email']);
    $parent_phone = mysqli_real_escape_string($conn, $_POST['parent_phone']);
    $parent_password = mysqli_real_escape_string($conn, $_POST['parent_password']);
    
    $query = "UPDATE users SET 
              parent_name = '$parent_name',
              parent_email = '$parent_email',
              parent_phone = '$parent_phone',
              parent_password = '$parent_password'
              WHERE id = $student_id AND role = 'student'";
    
    if(mysqli_query($conn, $query)){
        $success = "Parent information updated successfully!";
    } else {
        $error = "Error updating parent information: " . mysqli_error($conn);
    }
}

// Get all students
$students = mysqli_query($conn, "SELECT id, name, email, parent_name, parent_email, parent_phone, parent_password 
                                 FROM users WHERE role = 'student' ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Parent Information - Admin</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    
    <style>
        .student-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            border-left: 4px solid #007bff;
        }
        
        .student-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f1f3f5;
        }
        
        .student-info h3 {
            margin: 0 0 5px 0;
            color: #333;
        }
        
        .student-info p {
            margin: 0;
            color: #6c757d;
            font-size: 14px;
        }
        
        .status-badge {
            padding: 6px 14px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-complete {
            background: #d4edda;
            color: #155724;
        }
        
        .status-incomplete {
            background: #fff3cd;
            color: #856404;
        }
        
        .parent-form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .form-actions {
            grid-column: 1 / -1;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 10px;
        }
        
        .collapsible-content {
            display: none;
            margin-top: 15px;
        }
        
        .collapsible-content.active {
            display: block;
        }
        
        .toggle-btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }
        
        .toggle-btn:hover {
            background: #0056b3;
        }
        
        .stats-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .stat-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        
        .stat-box h2 {
            margin: 0;
            font-size: 36px;
            color: #007bff;
        }
        
        .stat-box p {
            margin: 5px 0 0 0;
            color: #6c757d;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">☰</button>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleMobileMenu()"></div>
    
    <div class="sidebar" id="sidebar">
        <h2>Admin Portal</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_announcements.php">📢 Announcements</a>
        <a href="scan_student_qr.php">📱 Scan Student QR</a>
        <a href="qr_attendance.php">QR Sessions (Old)</a>
        <a href="qr_attendance_logs.php">QR Logs</a>
        <a href="students.php">👥 Manage Students</a>
        <a href="manage_parent_info.php" class="active">👪 Parent Info</a>
        <a href="manage_university_info.php">University Info</a>
        <a href="manage_subjects.php">Manage Subjects</a>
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
        <h1>👪 Manage Parent Information</h1>
        <p style="color: #6c757d; margin-bottom: 25px;">Add or update parent login credentials for students</p>

        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?php
        // Calculate statistics
        $total_students = mysqli_num_rows($students);
        $students_with_parents = 0;
        $students_without_parents = 0;
        
        mysqli_data_seek($students, 0);
        while($s = mysqli_fetch_assoc($students)) {
            if(!empty($s['parent_email']) && !empty($s['parent_password'])) {
                $students_with_parents++;
            } else {
                $students_without_parents++;
            }
        }
        ?>

        <div class="stats-summary">
            <div class="stat-box">
                <h2><?= $total_students ?></h2>
                <p>Total Students</p>
            </div>
            <div class="stat-box">
                <h2 style="color: #28a745;"><?= $students_with_parents ?></h2>
                <p>With Parent Info</p>
            </div>
            <div class="stat-box">
                <h2 style="color: #ffc107;"><?= $students_without_parents ?></h2>
                <p>Without Parent Info</p>
            </div>
        </div>

        <?php 
        mysqli_data_seek($students, 0);
        while($student = mysqli_fetch_assoc($students)): 
            $has_parent_info = !empty($student['parent_email']) && !empty($student['parent_password']);
        ?>
            <div class="student-card">
                <div class="student-header">
                    <div class="student-info">
                        <h3><?= htmlspecialchars($student['name']) ?></h3>
                        <p>📧 <?= htmlspecialchars($student['email']) ?></p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span class="status-badge <?= $has_parent_info ? 'status-complete' : 'status-incomplete' ?>">
                            <?= $has_parent_info ? '✅ Complete' : '⚠️ Incomplete' ?>
                        </span>
                        <button class="toggle-btn" onclick="toggleForm(<?= $student['id'] ?>)">
                            <?= $has_parent_info ? 'Edit' : 'Add' ?> Parent Info
                        </button>
                    </div>
                </div>

                <div class="collapsible-content" id="form-<?= $student['id'] ?>">
                    <form method="POST">
                        <input type="hidden" name="student_id" value="<?= $student['id'] ?>">
                        
                        <div class="parent-form">
                            <div class="form-group">
                                <label>Parent Name *</label>
                                <input type="text" name="parent_name" class="form-control" 
                                       value="<?= htmlspecialchars(isset($student['parent_name']) ? $student['parent_name'] : '') ?>" 
                                       placeholder="Enter parent's full name" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Parent Email * (Login ID)</label>
                                <input type="email" name="parent_email" class="form-control" 
                                       value="<?= htmlspecialchars(isset($student['parent_email']) ? $student['parent_email'] : '') ?>" 
                                       placeholder="parent@example.com" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Parent Phone</label>
                                <input type="text" name="parent_phone" class="form-control" 
                                       value="<?= htmlspecialchars(isset($student['parent_phone']) ? $student['parent_phone'] : '') ?>" 
                                       placeholder="+91 1234567890">
                            </div>
                            
                            <div class="form-group">
                                <label>Parent Password * (Login Password)</label>
                                <input type="text" name="parent_password" class="form-control" 
                                       value="<?= htmlspecialchars(isset($student['parent_password']) ? $student['parent_password'] : '') ?>" 
                                       placeholder="Create a password" required>
                                <small style="color: #6c757d; font-size: 12px;">
                                    Parent will use this password to login
                                </small>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary" onclick="toggleForm(<?= $student['id'] ?>)">
                                Cancel
                            </button>
                            <button type="submit" name="update_parent" class="btn btn-success">
                                💾 Save Parent Information
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <script>
        function toggleMobileMenu() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }
        
        document.querySelectorAll('.sidebar a').forEach(link => {
            link.addEventListener('click', function() {
                if(window.innerWidth <= 768) {
                    toggleMobileMenu();
                }
            });
        });
        
        function toggleForm(studentId) {
            const form = document.getElementById('form-' + studentId);
            form.classList.toggle('active');
        }
    </script>
</body>
</html>
