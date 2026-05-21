<?php
session_start();
include "../backend/db.php";

if($_SESSION['role'] != 'staff'){
    header("Location: ../login.php");
    exit;
}

$selected_subject = isset($_GET['subject_id']) ? intval($_GET['subject_id']) : 0;
$selected_student = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;

$subjects = mysqli_query($conn, "SELECT * FROM subjects ORDER BY subject_name");
$students = mysqli_query($conn, "SELECT * FROM users WHERE role='student' ORDER BY name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📊 Subject-wise Attendance Report</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    
    <style>
        .report-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .filter-card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        
        .filter-row {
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
        
        .form-group select {
            padding: 10px 15px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .btn-filter {
            padding: 10px 25px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-filter:hover {
            background: #0056b3;
        }
        
        .report-card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        
        .stat-box.success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }
        
        .stat-box.danger {
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .attendance-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .attendance-table th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
        }
        
        .attendance-table td {
            padding: 12px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .attendance-table tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-present {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-absent {
            background: #f8d7da;
            color: #721c24;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        
        .empty-state h3 {
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <h2>Admin Portal</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_university_info.php">University Info</a>
        <a href="manage_subjects.php">Manage Subjects</a>
        <a href="mark_attendance.php">Mark Attendance</a>
        <a href="student_percentage.php">Student Percentage</a>
        <a href="subject_wise_report.php" class="active">Subject-wise Report</a>
        <a href="print_attendance.php">Print Attendance</a>
        <a href="attendance_report.php">Attendance Report</a>
        <a href="monthly_report.php">Monthly Report</a>
        <a href="print_leaves.php">Print Leave Report</a>
        <a href="manage_leaves.php">Manage Leaves</a>
        <a href="students.php">Students</a>
        <a href="manage_parent_info.php">Parent Info</a>
        <a href="database_backup.php">💾 Database Backup</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="report-container">
            <h1 style="margin-bottom: 25px; color: #333;">📊 Subject-wise Attendance Report</h1>
            
            <div class="filter-card">
                <form method="GET">
                    <div class="filter-row">
                        <div class="form-group">
                            <label>📚 Select Subject</label>
                            <select name="subject_id">
                                <option value="0">-- All Subjects --</option>
                                <?php 
                                mysqli_data_seek($subjects, 0);
                                while($subject = mysqli_fetch_assoc($subjects)): 
                                ?>
                                    <option value="<?= $subject['id'] ?>" <?= $selected_subject == $subject['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($subject['subject_name']) ?> (<?= htmlspecialchars($subject['subject_code']) ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>👤 Select Student</label>
                            <select name="student_id">
                                <option value="0">-- All Students --</option>
                                <?php 
                                mysqli_data_seek($students, 0);
                                while($student = mysqli_fetch_assoc($students)): 
                                ?>
                                    <option value="<?= $student['id'] ?>" <?= $selected_student == $student['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($student['name']) ?><?= isset($student['roll']) && !empty($student['roll']) ? ' (' . htmlspecialchars($student['roll']) . ')' : '' ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn-filter">🔍 Filter</button>
                    </div>
                </form>
            </div>
            
            <?php if($selected_subject > 0 || $selected_student > 0): ?>
                <div class="report-card">
                    <?php
                    // Build query based on filters
                    $where_conditions = [];
                    if($selected_subject > 0) {
                        $where_conditions[] = "a.subject_id = $selected_subject";
                    }
                    if($selected_student > 0) {
                        $where_conditions[] = "a.user_id = $selected_student";
                    }
                    
                    $where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";
                    
                    // Get attendance records
                    $query = "SELECT a.*, u.name, s.subject_name, s.subject_code 
                              FROM attendance a 
                              JOIN users u ON a.user_id = u.id 
                              LEFT JOIN subjects s ON a.subject_id = s.id 
                              $where_clause 
                              ORDER BY a.date DESC, u.name";
                    
                    $records = mysqli_query($conn, $query);
                    
                    if(!$records) {
                        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
                        exit;
                    }
                    
                    // Calculate statistics
                    $total_records = mysqli_num_rows($records);
                    $present_count = 0;
                    $absent_count = 0;
                    
                    if($total_records > 0) {
                        mysqli_data_seek($records, 0);
                        while($rec = mysqli_fetch_assoc($records)) {
                            if($rec['status'] == 'Present') $present_count++;
                            else $absent_count++;
                        }
                    }
                    
                    $attendance_percentage = $total_records > 0 ? round(($present_count / $total_records) * 100, 2) : 0;
                    ?>
                    
                    <div class="stats-grid">
                        <div class="stat-box">
                            <div class="stat-value"><?= $total_records ?></div>
                            <div class="stat-label">Total Records</div>
                        </div>
                        <div class="stat-box success">
                            <div class="stat-value"><?= $present_count ?></div>
                            <div class="stat-label">Present</div>
                        </div>
                        <div class="stat-box danger">
                            <div class="stat-value"><?= $absent_count ?></div>
                            <div class="stat-label">Absent</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-value"><?= $attendance_percentage ?>%</div>
                            <div class="stat-label">Attendance Rate</div>
                        </div>
                    </div>
                    
                    <?php if($total_records > 0): ?>
                        <table class="attendance-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Student</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                if($total_records > 0) {
                                    mysqli_data_seek($records, 0);
                                    while($rec = mysqli_fetch_assoc($records)): 
                                ?>
                                    <tr>
                                        <td><?= date('d M Y', strtotime($rec['date'])) ?></td>
                                        <td><?= htmlspecialchars($rec['name']) ?></td>
                                        <td>
                                            <?php if(isset($rec['subject_name']) && $rec['subject_name']): ?>
                                                <?= htmlspecialchars($rec['subject_name']) ?>
                                                <small style="color: #6c757d;">(<?= htmlspecialchars($rec['subject_code']) ?>)</small>
                                            <?php else: ?>
                                                <span style="color: #6c757d;">No Subject</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= $rec['status'] == 'Present' ? 'present' : 'absent' ?>">
                                                <?= $rec['status'] == 'Present' ? '✅' : '❌' ?> <?= $rec['status'] ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php 
                                    endwhile;
                                } else {
                                    echo "<tr><td colspan='4' style='text-align:center;'>No records found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state">
                            <h3>📭 No Records Found</h3>
                            <p>No attendance records match your filter criteria.</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="report-card">
                    <div class="empty-state">
                        <h3>🔍 Select Filters</h3>
                        <p>Please select a subject or student to view attendance report.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
