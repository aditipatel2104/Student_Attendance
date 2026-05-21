<?php
session_start();
include "../backend/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student'){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$selected_subject = isset($_GET['subject_id']) ? intval($_GET['subject_id']) : 0;

// Get all subjects
$subjects = mysqli_query($conn, "SELECT * FROM subjects ORDER BY subject_name");

// Get user info
$user_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📚 My Subject-wise Attendance</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    
    <style>
        .attendance-container {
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
            grid-template-columns: 1fr auto;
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-box {
            background: white;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            border-top: 4px solid #667eea;
        }
        
        .stat-box.success {
            border-top-color: #28a745;
        }
        
        .stat-box.danger {
            border-top-color: #dc3545;
        }
        
        .stat-box.warning {
            border-top-color: #ffc107;
        }
        
        .stat-value {
            font-size: 36px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .attendance-card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        
        .attendance-card h2 {
            margin: 0 0 20px 0;
            color: #333;
            font-size: 20px;
        }
        
        .attendance-table {
            width: 100%;
            border-collapse: collapse;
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
        
        .subject-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .subject-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
        }
        
        .subject-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,.15);
            border-color: #667eea;
        }
        
        .subject-card.active {
            border-color: #667eea;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .subject-name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .subject-code {
            font-size: 13px;
            opacity: 0.8;
            margin-bottom: 15px;
        }
        
        .subject-stats {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
        }
        
        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 10px;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #28a745, #20c997);
            transition: width 0.3s ease;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <h2>P.P. Savani University</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="university_info.php">University Info</a>
        <a href="profile.php">My Profile</a>
        <a href="my_attendance.php">My Attendance</a>
        <a href="subject_wise_attendance.php" class="active">Subject-wise Attendance</a>
        <a href="monthly_report.php">Monthly Report</a>
        <a href="print_attendance.php">Print Attendance</a>
        <a href="my_leaves.php">My Leaves</a>
        <a href="apply_leave.php">Apply Leave</a>
        <a href="print_leaves.php">Print Leave Report</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="attendance-container">
            <h1 style="margin-bottom: 25px; color: #333;">📚 My Subject-wise Attendance</h1>
            
            <!-- Subject Cards Grid -->
            <div class="subject-grid">
                <?php 
                mysqli_data_seek($subjects, 0);
                while($subject = mysqli_fetch_assoc($subjects)): 
                    // Calculate attendance for this subject
                    $subject_id = $subject['id'];
                    $total_query = mysqli_query($conn, 
                        "SELECT COUNT(*) as total FROM attendance 
                         WHERE user_id = $user_id AND subject_id = $subject_id");
                    $total = mysqli_fetch_assoc($total_query)['total'];
                    
                    $present_query = mysqli_query($conn, 
                        "SELECT COUNT(*) as present FROM attendance 
                         WHERE user_id = $user_id AND subject_id = $subject_id AND status = 'Present'");
                    $present = mysqli_fetch_assoc($present_query)['present'];
                    
                    $percentage = $total > 0 ? round(($present / $total) * 100, 1) : 0;
                    $is_active = $selected_subject == $subject_id ? 'active' : '';
                ?>
                    <a href="?subject_id=<?= $subject_id ?>" style="text-decoration: none; color: inherit;">
                        <div class="subject-card <?= $is_active ?>">
                            <div class="subject-name"><?= htmlspecialchars($subject['subject_name']) ?></div>
                            <div class="subject-code"><?= htmlspecialchars($subject['subject_code']) ?></div>
                            <div class="subject-stats">
                                <span><?= $present ?>/<?= $total ?> Present</span>
                                <span><strong><?= $percentage ?>%</strong></span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?= $percentage ?>%"></div>
                            </div>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
            
            <?php if($selected_subject > 0): ?>
                <?php
                // Get subject details
                $subject_info = mysqli_fetch_assoc(mysqli_query($conn, 
                    "SELECT * FROM subjects WHERE id = $selected_subject"));
                
                // Get attendance records for selected subject
                $records = mysqli_query($conn, 
                    "SELECT * FROM attendance 
                     WHERE user_id = $user_id AND subject_id = $selected_subject 
                     ORDER BY date DESC");
                
                // Calculate statistics
                $total_records = mysqli_num_rows($records);
                $present_count = 0;
                $absent_count = 0;
                
                mysqli_data_seek($records, 0);
                while($rec = mysqli_fetch_assoc($records)) {
                    if($rec['status'] == 'Present') $present_count++;
                    else $absent_count++;
                }
                
                $attendance_percentage = $total_records > 0 ? round(($present_count / $total_records) * 100, 2) : 0;
                ?>
                
                <div class="stats-grid">
                    <div class="stat-box">
                        <div class="stat-value"><?= $total_records ?></div>
                        <div class="stat-label">Total Classes</div>
                    </div>
                    <div class="stat-box success">
                        <div class="stat-value"><?= $present_count ?></div>
                        <div class="stat-label">Present</div>
                    </div>
                    <div class="stat-box danger">
                        <div class="stat-value"><?= $absent_count ?></div>
                        <div class="stat-label">Absent</div>
                    </div>
                    <div class="stat-box <?= $attendance_percentage >= 75 ? 'success' : 'warning' ?>">
                        <div class="stat-value"><?= $attendance_percentage ?>%</div>
                        <div class="stat-label">Attendance</div>
                    </div>
                </div>
                
                <div class="attendance-card">
                    <h2>📋 Attendance Records - <?= htmlspecialchars($subject_info['subject_name']) ?></h2>
                    
                    <?php if($total_records > 0): ?>
                        <table class="attendance-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Day</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                mysqli_data_seek($records, 0);
                                while($rec = mysqli_fetch_assoc($records)): 
                                ?>
                                    <tr>
                                        <td><strong><?= date('d M Y', strtotime($rec['date'])) ?></strong></td>
                                        <td><?= date('l', strtotime($rec['date'])) ?></td>
                                        <td>
                                            <span class="badge badge-<?= $rec['status'] == 'Present' ? 'present' : 'absent' ?>">
                                                <?= $rec['status'] == 'Present' ? '✅' : '❌' ?> <?= $rec['status'] ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state">
                            <h3>📭 No Records Found</h3>
                            <p>No attendance has been marked for this subject yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="attendance-card">
                    <div class="empty-state">
                        <h3>👆 Select a Subject</h3>
                        <p>Click on any subject card above to view your attendance details.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
