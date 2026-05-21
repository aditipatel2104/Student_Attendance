<?php
session_start();
include "../backend/db.php";

if(!isset($_SESSION['user_id'])){
    header("location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];
$month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');

// Check if subjects table exists
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'subjects'");
$subjects_exists = mysqli_num_rows($table_check) > 0;

// Get attendance records for the month
if($subjects_exists) {
    $result = mysqli_query($conn,"
        SELECT a.*, s.subject_name, s.subject_code 
        FROM attendance a
        LEFT JOIN subjects s ON a.subject_id = s.id
        WHERE a.user_id=$user_id AND DATE_FORMAT(a.date,'%Y-%m')='$month' 
        ORDER BY a.date DESC
    ");
} else {
    $result = mysqli_query($conn,"
        SELECT * FROM attendance 
        WHERE user_id=$user_id AND DATE_FORMAT(date,'%Y-%m')='$month' 
        ORDER BY date DESC
    ");
}

// Calculate monthly statistics
$total_classes = 0;
$present_count = 0;
$absent_count = 0;
$records = [];

mysqli_data_seek($result, 0);
while($row = mysqli_fetch_assoc($result)) {
    $records[] = $row;
    $total_classes++;
    if($row['status'] == 'Present') {
        $present_count++;
    } else {
        $absent_count++;
    }
}

$monthly_percentage = $total_classes > 0 ? round(($present_count / $total_classes) * 100, 2) : 0;

// Get subject-wise statistics for the month
$subject_stats = [];
if($subjects_exists) {
    $subjects_query = mysqli_query($conn, "SELECT * FROM subjects ORDER BY subject_name");
    while($subject = mysqli_fetch_assoc($subjects_query)) {
        $sid = $subject['id'];
        $sub_query = mysqli_query($conn, "
            SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present
            FROM attendance 
            WHERE user_id=$user_id AND subject_id=$sid AND DATE_FORMAT(date,'%Y-%m')='$month'
        ");
        $sub_data = mysqli_fetch_assoc($sub_query);
        if($sub_data['total'] > 0) {
            $subject_stats[] = [
                'name' => $subject['subject_name'],
                'code' => $subject['subject_code'],
                'total' => $sub_data['total'],
                'present' => $sub_data['present'],
                'percentage' => round(($sub_data['present'] / $sub_data['total']) * 100, 2)
            ];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Report - P.P. Savani University</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        
        .month-selector {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .month-selector label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #212529;
        }
        
        .month-input {
            padding: 10px 15px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            margin-right: 10px;
            font-size: 14px;
        }
        
        .view-btn {
            padding: 10px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .view-btn:hover {
            background: #764ba2;
            transform: translateY(-2px);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            border-top: 4px solid #667eea;
        }
        
        .stat-card.success {
            border-top-color: #28a745;
        }
        
        .stat-card.danger {
            border-top-color: #dc3545;
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 13px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .subject-stats-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        .subject-stats-section h3 {
            margin: 0 0 20px 0;
            color: #333;
            font-size: 18px;
        }
        
        .subject-item {
            background: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,.1);
        }
        
        .subject-info {
            flex: 1;
        }
        
        .subject-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 3px;
        }
        
        .subject-code {
            font-size: 12px;
            color: #6c757d;
        }
        
        .subject-percentage {
            font-size: 24px;
            font-weight: 700;
        }
        
        .subject-percentage.high {
            color: #28a745;
        }
        
        .subject-percentage.medium {
            color: #ffc107;
        }
        
        .subject-percentage.low {
            color: #dc3545;
        }
        
        .no-records {
            text-align: center;
            padding: 40px;
            color: #6c757d;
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
    </style>
</head>

<body>
    <div class="sidebar">
        <h2>P.P. Savani University</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="university_info.php">University Info</a>
        <a href="profile.php">My Profile</a>
        <a href="my_attendance.php">My Attendance</a>
        <a href="subject_wise_attendance.php">Subject-wise Attendance</a>
        <a href="monthly_report.php" class="active">Monthly Report</a>
        <a href="print_attendance.php">Print Attendance</a>
        <a href="apply_leave.php">Apply Leave</a>
        <a href="my_leaves.php">My Leaves</a>
        <a href="print_leaves.php">Print Leave Report</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="report-container">
            <div class="report-header">
                <h1><?= htmlspecialchars($user_name) ?>'s Monthly Report</h1>
                <p>Detailed attendance analysis for selected month</p>
            </div>
            
            <div class="report-content">
                <div class="month-selector">
                    <form method="get" onsubmit="return validateForm()">
                        <label for="month">📅 Select Month:</label>
                        <input type="month" name="month" value="<?= $month ?>" id="month" class="month-input" required max="<?= date('Y-m') ?>">
                        <button type="submit" class="view-btn">View Report</button>
                    </form>
                </div>

                <?php if($total_classes > 0): ?>
                
                <!-- Monthly Statistics -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value"><?= $total_classes ?></div>
                        <div class="stat-label">Total Classes</div>
                    </div>
                    <div class="stat-card success">
                        <div class="stat-value"><?= $present_count ?></div>
                        <div class="stat-label">Present</div>
                    </div>
                    <div class="stat-card danger">
                        <div class="stat-value"><?= $absent_count ?></div>
                        <div class="stat-label">Absent</div>
                    </div>
                    <div class="stat-card <?= $monthly_percentage >= 75 ? 'success' : 'danger' ?>">
                        <div class="stat-value"><?= $monthly_percentage ?>%</div>
                        <div class="stat-label">Monthly Attendance</div>
                    </div>
                </div>
                
                <!-- Subject-wise Statistics -->
                <?php if($subjects_exists && count($subject_stats) > 0): ?>
                <div class="subject-stats-section">
                    <h3>📚 Subject-wise Performance for <?= date('F Y', strtotime($month . '-01')) ?></h3>
                    <?php foreach($subject_stats as $stat): 
                        $perc_class = $stat['percentage'] >= 75 ? 'high' : ($stat['percentage'] >= 50 ? 'medium' : 'low');
                    ?>
                        <div class="subject-item">
                            <div class="subject-info">
                                <div class="subject-name"><?= htmlspecialchars($stat['name']) ?></div>
                                <div class="subject-code">
                                    <?= htmlspecialchars($stat['code']) ?> • 
                                    <?= $stat['present'] ?>/<?= $stat['total'] ?> classes attended
                                </div>
                            </div>
                            <div class="subject-percentage <?= $perc_class ?>">
                                <?= $stat['percentage'] ?>%
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <!-- Attendance Alert -->
                <?php if($monthly_percentage < 75): ?>
                <div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    <strong>⚠️ Attention:</strong> Your attendance for <?= date('F Y', strtotime($month . '-01')) ?> is <strong><?= $monthly_percentage ?>%</strong>, 
                    which is below the required 75%. Please improve your attendance in the coming months.
                </div>
                <?php endif; ?>
                
                <!-- Detailed Records Table -->
                <h3 style="margin: 30px 0 15px 0; color: #333;">📋 Detailed Attendance Records</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Day</th>
                            <?php if($subjects_exists): ?>
                            <th>Subject</th>
                            <?php endif; ?>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($records as $row): ?>
                        <tr>
                            <td><?= date('M d, Y', strtotime($row['date'])) ?></td>
                            <td><?= date('l', strtotime($row['date'])) ?></td>
                            <?php if($subjects_exists): ?>
                            <td>
                                <?php if(isset($row['subject_name']) && $row['subject_name']): ?>
                                    <span class="subject-badge">
                                        <?= htmlspecialchars($row['subject_name']) ?> (<?= htmlspecialchars($row['subject_code']) ?>)
                                    </span>
                                <?php else: ?>
                                    <span style="color: #6c757d; font-size: 13px;">No subject</span>
                                <?php endif; ?>
                            </td>
                            <?php endif; ?>
                            <td class="<?= strtolower($row['status']) == 'present' ? 'text-success' : 'text-danger' ?>">
                                <strong><?= $row['status'] == 'Present' ? '✅' : '❌' ?> <?= $row['status'] ?></strong>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <?php else: ?>
                <div class="no-records">
                    <h3>📭 No Records Found</h3>
                    <p>No attendance records found for <?= date('F Y', strtotime($month . '-01')) ?>.</p>
                    <p style="margin-top: 15px;">
                        <a href="?month=<?= date('Y-m') ?>" class="btn btn-primary">View Current Month</a>
                    </p>
                </div>
                <?php endif; ?>
                
                <div class="text-center mt-4">
                    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                    <a href="subject_wise_attendance.php" class="btn btn-primary">Subject-wise View</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function validateForm(){
            const month = document.getElementById('month').value;
            if(month === ""){
                alert("Please select a month");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
