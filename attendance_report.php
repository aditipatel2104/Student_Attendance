<?php
include "../backend/db.php";

// Check if subjects table exists
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'subjects'");
$subjects_exists = mysqli_num_rows($table_check) > 0;

if($subjects_exists) {
    $q = mysqli_query($conn,"
    SELECT attendance.*, users.name, subjects.subject_name, subjects.subject_code
    FROM attendance 
    JOIN users ON users.id = attendance.user_id
    LEFT JOIN subjects ON subjects.id = attendance.subject_id
    ORDER BY date DESC
    ");
} else {
    $q = mysqli_query($conn,"
    SELECT attendance.*, users.name 
    FROM attendance 
    JOIN users ON users.id = attendance.user_id
    ORDER BY date DESC
    ");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Report - Admin Portal</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    
    <style>
        .report-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            overflow: hidden;
        }
        
        .report-header {
            background: #17a2b8;
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .report-header h1 {
            margin: 0 0 8px 0;
            font-size: 24px;
            color: white;
        }
        
        .report-header p {
            margin: 0;
            color: rgba(255,255,255,0.9);
            font-size: 14px;
        }
        
        .report-content {
            padding: 30px;
        }
        
        .status-present {
            color: #28a745;
            font-weight: 600;
        }
        
        .status-absent {
            color: #dc3545;
            font-weight: 600;
        }
        
        .edit-link {
            color: #007bff;
            text-decoration: none;
            font-weight: 500;
        }
        
        .edit-link:hover {
            color: #0056b3;
            text-decoration: underline;
        }
        
        .subject-badge {
            display: inline-block;
            padding: 4px 10px;
            background: #e9ecef;
            border-radius: 12px;
            font-size: 12px;
            color: #495057;
            font-weight: 500;
        }
        
        .filter-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        
        .filter-section h3 {
            margin: 0 0 15px 0;
            font-size: 16px;
            color: #333;
        }
        
        .filter-row {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 15px;
            align-items: end;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
        }
        
        .filter-group label {
            margin-bottom: 5px;
            font-weight: 600;
            font-size: 14px;
            color: #555;
        }
        
        .filter-group select {
            padding: 8px 12px;
            border: 1px solid #ced4da;
            border-radius: 5px;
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
        <div class="report-container">
            <div class="report-header">
                <h1>Attendance Report</h1>
                <p>Complete attendance records with edit functionality</p>
            </div>
            
            <div class="report-content">
                <?php if($subjects_exists): ?>
                <div class="filter-section">
                    <h3>🔍 Filter Records</h3>
                    <form method="GET">
                        <div class="filter-row">
                            <div class="filter-group">
                                <label>Subject</label>
                                <select name="subject_filter">
                                    <option value="">All Subjects</option>
                                    <?php
                                    $subjects = mysqli_query($conn, "SELECT * FROM subjects ORDER BY subject_name");
                                    while($sub = mysqli_fetch_assoc($subjects)) {
                                        $selected = (isset($_GET['subject_filter']) && $_GET['subject_filter'] == $sub['id']) ? 'selected' : '';
                                        echo "<option value='{$sub['id']}' $selected>{$sub['subject_name']} ({$sub['subject_code']})</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Status</label>
                                <select name="status_filter">
                                    <option value="">All Status</option>
                                    <option value="Present" <?= (isset($_GET['status_filter']) && $_GET['status_filter'] == 'Present') ? 'selected' : '' ?>>Present</option>
                                    <option value="Absent" <?= (isset($_GET['status_filter']) && $_GET['status_filter'] == 'Absent') ? 'selected' : '' ?>>Absent</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Apply Filter</button>
                        </div>
                    </form>
                </div>
                <?php endif; ?>
                
                <table class="table">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Date</th>
                            <?php if($subjects_exists): ?>
                            <th>Subject</th>
                            <?php endif; ?>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Apply filters if set
                        mysqli_data_seek($q, 0);
                        $has_records = false;
                        while($r=mysqli_fetch_assoc($q)){ 
                            // Filter by subject if set
                            if(isset($_GET['subject_filter']) && $_GET['subject_filter'] != '' && $r['subject_id'] != $_GET['subject_filter']) {
                                continue;
                            }
                            // Filter by status if set
                            if(isset($_GET['status_filter']) && $_GET['status_filter'] != '' && $r['status'] != $_GET['status_filter']) {
                                continue;
                            }
                            $has_records = true;
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($r['name']) ?></td>
                            <td><?= date('M d, Y', strtotime($r['date'])) ?></td>
                            <?php if($subjects_exists): ?>
                            <td>
                                <?php if(isset($r['subject_name']) && $r['subject_name']): ?>
                                    <span class="subject-badge">
                                        <?= htmlspecialchars($r['subject_name']) ?> (<?= htmlspecialchars($r['subject_code']) ?>)
                                    </span>
                                <?php else: ?>
                                    <span style="color: #6c757d; font-size: 13px;">No subject</span>
                                <?php endif; ?>
                            </td>
                            <?php endif; ?>
                            <td class="status-<?= strtolower($r['status']) ?>">
                                <?= $r['status'] == 'Present' ? '✅' : '❌' ?> <?= $r['status'] ?>
                            </td>
                            <td>
                                <a href="edit_attendance.php?id=<?= $r['id'] ?>" class="edit-link">Edit</a>
                            </td>
                        </tr>
                        <?php } ?>
                        
                        <?php if(!$has_records): ?>
                        <tr>
                            <td colspan="<?= $subjects_exists ? '5' : '4' ?>" style="text-align: center; padding: 40px; color: #6c757d;">
                                No attendance records found
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                
                <div class="text-center mt-4">
                    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
