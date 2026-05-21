<?php
include "../backend/db.php";

// Check if subjects table exists
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'subjects'");
$subjects_exists = mysqli_num_rows($table_check) > 0;

// Get all students
$students_query = "SELECT id, name FROM users WHERE role='student' ORDER BY name";
$students = mysqli_query($conn, $students_query);

// Get all subjects if table exists
$subjects = [];
if($subjects_exists) {
    $subjects_query = mysqli_query($conn, "SELECT * FROM subjects ORDER BY subject_name");
    while($sub = mysqli_fetch_assoc($subjects_query)) {
        $subjects[] = $sub;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Percentage - Admin Portal</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    
    <style>
        .percentage-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            overflow: hidden;
        }
        
        .percentage-header {
            background: #007bff;
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .percentage-header h1 {
            margin: 0 0 8px 0;
            font-size: 24px;
            color: white;
        }
        
        .percentage-header p {
            margin: 0;
            color: rgba(255,255,255,0.9);
            font-size: 14px;
        }
        
        .percentage-content {
            padding: 30px;
        }
        
        .percentage-cell {
            font-weight: 600;
            font-size: 15px;
        }
        
        .high-percentage {
            color: #28a745;
        }
        
        .medium-percentage {
            color: #ffc107;
        }
        
        .low-percentage {
            color: #dc3545;
        }
        
        .subject-breakdown {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
            font-size: 13px;
        }
        
        .subject-item {
            display: inline-block;
            margin: 5px 10px 5px 0;
            padding: 5px 10px;
            background: white;
            border-radius: 12px;
            border: 1px solid #dee2e6;
        }
        
        .subject-name {
            font-weight: 600;
            color: #495057;
        }
        
        .expandable-row {
            cursor: pointer;
            transition: background 0.2s;
        }
        
        .expandable-row:hover {
            background: #f8f9fa;
        }
        
        .expand-icon {
            font-size: 12px;
            margin-left: 5px;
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
        <a href="manage_subjects.php">Manage Subjects</a>
        <a href="mark_attendance.php">Mark Attendance</a>
        <a href="student_percentage.php" class="active">Student Percentage</a>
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
        <div class="percentage-container">
            <div class="percentage-header">
                <h1>Student-Wise Attendance Percentage</h1>
                <p>Individual student attendance performance analysis</p>
            </div>
            
            <div class="percentage-content">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Total Classes</th>
                            <th>Present</th>
                            <th>Overall %</th>
                            <?php if($subjects_exists && count($subjects) > 0): ?>
                            <th>Subject-wise Details</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        mysqli_data_seek($students, 0);
                        while($student = mysqli_fetch_assoc($students)):
                            $student_id = $student['id'];
                            
                            // Get overall attendance
                            $overall_query = mysqli_query($conn, "
                                SELECT 
                                    COUNT(*) as total,
                                    SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present
                                FROM attendance 
                                WHERE user_id = $student_id
                            ");
                            $overall = mysqli_fetch_assoc($overall_query);
                            $total = $overall['total'];
                            $present = $overall['present'];
                            $percentage = ($total > 0) ? round(($present/$total)*100,2) : 0;
                            
                            // Determine color class
                            $colorClass = 'low-percentage';
                            if($percentage >= 75) {
                                $colorClass = 'high-percentage';
                            } elseif($percentage >= 50) {
                                $colorClass = 'medium-percentage';
                            }
                        ?>
                        <tr class="expandable-row">
                            <td><strong><?= htmlspecialchars($student['name']) ?></strong></td>
                            <td><?= $total ?></td>
                            <td><?= $present ?></td>
                            <td class="percentage-cell <?= $colorClass ?>">
                                <?= $percentage ?>%
                            </td>
                            <?php if($subjects_exists && count($subjects) > 0): ?>
                            <td>
                                <div class="subject-breakdown">
                                    <?php foreach($subjects as $subject):
                                        $subject_id = $subject['id'];
                                        $sub_query = mysqli_query($conn, "
                                            SELECT 
                                                COUNT(*) as total,
                                                SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present
                                            FROM attendance 
                                            WHERE user_id = {$student['id']} AND subject_id = $subject_id
                                        ");
                                        $sub_data = mysqli_fetch_assoc($sub_query);
                                        $sub_total = $sub_data['total'];
                                        $sub_present = $sub_data['present'];
                                        $sub_percentage = ($sub_total > 0) ? round(($sub_present/$sub_total)*100,1) : 0;
                                        
                                        if($sub_total > 0):
                                            $sub_color = $sub_percentage >= 75 ? '#28a745' : ($sub_percentage >= 50 ? '#ffc107' : '#dc3545');
                                    ?>
                                        <span class="subject-item">
                                            <span class="subject-name"><?= htmlspecialchars($subject['subject_code']) ?>:</span>
                                            <span style="color: <?= $sub_color ?>; font-weight: 600;"><?= $sub_percentage ?>%</span>
                                            <span style="color: #6c757d; font-size: 11px;">(<?= $sub_present ?>/<?= $sub_total ?>)</span>
                                        </span>
                                    <?php 
                                        endif;
                                    endforeach; ?>
                                </div>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
                <div style="background: #fff3cd; padding: 15px; border-radius: 8px; margin-top: 20px; border-left: 4px solid #ffc107;">
                    <strong>📊 Legend:</strong>
                    <span style="color: #28a745; font-weight: 600; margin-left: 15px;">● ≥75% - Good</span>
                    <span style="color: #ffc107; font-weight: 600; margin-left: 15px;">● 50-74% - Average</span>
                    <span style="color: #dc3545; font-weight: 600; margin-left: 15px;">● <50% - Low</span>
                </div>
                
                <div class="text-center mt-4">
                    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                    <a href="subject_wise_report.php" class="btn btn-primary">Detailed Subject Report</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
