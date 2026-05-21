<?php
session_start();
include "../backend/db.php";

if($_SESSION['role'] != 'staff'){
    header("Location: ../login.php");
    exit;
}

$students = mysqli_query($conn,"SELECT * FROM users WHERE role='student'");
$subjects = mysqli_query($conn,"SELECT * FROM subjects ORDER BY subject_name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance - Admin Portal</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    
    <style>
        .attendance-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            overflow: hidden;
        }
        
        .attendance-header {
            background: #dc3545;
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .attendance-header h1 {
            margin: 0 0 8px 0;
            font-size: 24px;
            color: white;
        }
        
        .attendance-header p {
            margin: 0;
            color: rgba(255,255,255,0.9);
            font-size: 14px;
        }
        
        .attendance-content {
            padding: 30px;
        }
        
        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
        }
        
        .date-input {
            padding: 10px 15px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .save-btn {
            padding: 10px 25px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .save-btn:hover {
            background: #218838;
            transform: translateY(-1px);
        }
        
        .status-select {
            padding: 8px 12px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-weight: 500;
            font-size: 14px;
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
        <a href="manage_subjects.php">Manage Subjects</a>
        <a href="mark_attendance.php" class="active">Mark Attendance</a>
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
        <div class="attendance-container">
            <div class="attendance-header">
                <h1>📋 Mark Attendance</h1>
                <p>Record subject-wise attendance for all students</p>
            </div>
            
            <div class="attendance-content">
                <form method="post" action="../backend/save_attendance.php">
                    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 25px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div>
                                <label for="date" style="display: block; margin-bottom: 8px; font-weight: 600; color: #555;">📅 Select Date:</label>
                                <input type="date" id="date" name="date" class="date-input" style="width: 100%;" required>
                            </div>
                            <div>
                                <label for="subject" style="display: block; margin-bottom: 8px; font-weight: 600; color: #555;">📚 Select Subject:</label>
                                <select name="subject_id" id="subject" class="status-select" style="width: 100%; padding: 10px 15px;" required>
                                    <option value="">-- Choose Subject --</option>
                                    <?php 
                                    mysqli_data_seek($subjects, 0);
                                    while($subject = mysqli_fetch_assoc($subjects)): 
                                    ?>
                                        <option value="<?= $subject['id'] ?>">
                                            <?= htmlspecialchars($subject['subject_name']) ?> (<?= htmlspecialchars($subject['subject_code']) ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Roll No</th>
                                <th>Student Name</th>
                                <th>Attendance Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($students, 0);
                            while($row=mysqli_fetch_assoc($students)){ 
                            ?>
                            <tr>
                                <td><strong><?= isset($row['roll']) ? htmlspecialchars($row['roll']) : 'N/A'; ?></strong></td>
                                <td><?= htmlspecialchars($row['name']); ?></td>
                                <td>
                                    <select name="status[<?= $row['id']; ?>]" class="status-select">
                                        <option value="Present">✅ Present</option>
                                        <option value="Absent">❌ Absent</option>
                                    </select>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>

                    <div class="actions">
                        <div style="color: #6c757d; font-size: 14px;">
                            <strong>Note:</strong> Attendance will be marked for the selected subject and date
                        </div>
                        <button type="submit" class="save-btn">💾 Save Attendance</button>
                    </div>
                </form>
                
                <div class="text-center mt-4">
                    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
