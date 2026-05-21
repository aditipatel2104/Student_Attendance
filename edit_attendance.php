<?php
include "../backend/db.php";

/* 1. Check if id exists */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid request. No record selected.");
}

$id = intval($_GET['id']);

/* 2. Fetch attendance record */
$result = mysqli_query($conn, "SELECT * FROM attendance WHERE id = $id");

if (!$result || mysqli_num_rows($result) == 0) {
    die("Attendance record not found.");
}

$r = mysqli_fetch_assoc($result);

/* 3. Update record */
if (isset($_POST['status'])) {
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE attendance SET status = '$status' WHERE id = $id");
    header("Location: attendance_report.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Attendance - Admin Portal</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    <style>
        .edit-container {
            max-width: 600px;
            margin: 0 auto;
        }
        
        .edit-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            margin-bottom: 20px;
        }
        
        .edit-card h2 {
            margin: 0 0 20px 0;
            color: #333;
            font-size: 24px;
        }
        
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #007bff;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        
        .info-box p {
            margin: 8px 0;
            color: #495057;
            font-size: 15px;
        }
        
        .info-box strong {
            color: #333;
            font-weight: 600;
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }
        
        .status-btn {
            flex: 1;
            padding: 15px 25px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
        }
        
        .present-btn {
            background: #28a745;
            color: white;
        }
        
        .present-btn:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }
        
        .absent-btn {
            background: #dc3545;
            color: white;
        }
        
        .absent-btn:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-link a {
            color: #007bff;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
        }
        
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <!-- Mobile Menu Toggle -->
    <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">☰</button>
    
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" onclick="toggleMobileMenu()"></div>
    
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
        <a href="manage_subjects.php">Manage Subjects</a>
        <a href="mark_attendance.php">Mark Attendance</a>
        <a href="student_percentage.php">Student Percentage</a>
        <a href="subject_wise_report.php">Subject-wise Report</a>
        <a href="print_attendance.php">Print Attendance</a>
        <a href="attendance_report.php" class="active">Attendance Report</a>
        <a href="monthly_report.php">Monthly Report</a>
        <a href="print_leaves.php">Print Leave Report</a>
        <a href="manage_leaves.php">Manage Leaves</a>
        <a href="database_backup.php">💾 Database Backup</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="edit-container">
            <h1>Edit Attendance Record</h1>
            
            <div class="edit-card">
                <h2>📝 Update Attendance Status</h2>
                
                <div class="info-box">
                    <p><strong>📅 Date:</strong> <?= date('F d, Y', strtotime($r['date'])) ?></p>
                    <p><strong>📊 Current Status:</strong> <span style="color: <?= $r['status'] == 'Present' ? '#28a745' : '#dc3545' ?>; font-weight: 600;"><?= $r['status'] ?></span></p>
                </div>
                
                <p style="color: #6c757d; margin-bottom: 20px;">
                    Select the new attendance status for this record:
                </p>
                
                <form method="post">
                    <div class="button-group">
                        <button type="submit" name="status" value="Present" class="status-btn present-btn">
                            ✅ PRESENT
                        </button>
                        <button type="submit" name="status" value="Absent" class="status-btn absent-btn">
                            ❌ ABSENT
                        </button>
                    </div>
                </form>
                
                <div class="back-link">
                    <a href="attendance_report.php">← Back to Attendance Report</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleMobileMenu() {
            document.querySelector('.sidebar').classList.toggle('active');
            document.querySelector('.sidebar-overlay').classList.toggle('active');
        }
    </script>
</body>
</html>
