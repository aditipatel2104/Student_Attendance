<?php
session_start();
include "../backend/db.php";

if($_SESSION['role'] != 'student'){
    header("Location: ../login.php");
    exit;
}

$uid = $_SESSION['user_id'];

$q = mysqli_query($conn,
    "SELECT a.*, s.subject_name, s.subject_code 
     FROM attendance a
     LEFT JOIN subjects s ON a.subject_id = s.id
     WHERE a.user_id='$uid'
     ORDER BY a.date DESC"
);

/* calculate percentage */
$total = mysqli_num_rows($q);
$present = 0;
$data = [];

while($row=mysqli_fetch_assoc($q)){
    $data[] = $row;
    if($row['status']=='Present'){
        $present++;
    }
}

$percent = ($total>0) ? round(($present/$total)*100,2) : 0;

// Get subject-wise statistics
$subject_stats = [];
$subjects_query = mysqli_query($conn, "SELECT * FROM subjects ORDER BY subject_name");
while($subject = mysqli_fetch_assoc($subjects_query)) {
    $sid = $subject['id'];
    $total_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM attendance WHERE user_id='$uid' AND subject_id='$sid'");
    $total_count = mysqli_fetch_assoc($total_q)['total'];
    
    $present_q = mysqli_query($conn, "SELECT COUNT(*) as present FROM attendance WHERE user_id='$uid' AND subject_id='$sid' AND status='Present'");
    $present_count = mysqli_fetch_assoc($present_q)['present'];
    
    if($total_count > 0) {
        $subject_stats[] = [
            'name' => $subject['subject_name'],
            'code' => $subject['subject_code'],
            'total' => $total_count,
            'present' => $present_count,
            'percentage' => round(($present_count / $total_count) * 100, 2)
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Attendance - P.P. Savani University</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    
    <style>
        .attendance-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .summary-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            border-left: 4px solid #007bff;
        }
        
        .summary-card.present {
            border-left-color: #28a745;
        }
        
        .summary-card.percentage {
            border-left-color: #17a2b8;
        }
        
        .summary-card h2 {
            font-size: 36px;
            font-weight: 700;
            margin: 0 0 10px 0;
            color: #212529;
        }
        
        .summary-card p {
            margin: 0;
            color: #6c757d;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 13px;
        }
        
        .subject-stats {
            background: white;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        
        .subject-stats h3 {
            margin: 0 0 20px 0;
            color: #333;
            font-size: 18px;
        }
        
        .subject-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border: 1px solid #e9ecef;
            border-radius: 5px;
            margin-bottom: 10px;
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
            color: #28a745;
        }
        
        .subject-percentage.low {
            color: #dc3545;
        }
        
        .attendance-table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        
        .table-header {
            background: #007bff;
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .table-header h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            color: white;
        }
        
        .status-present {
            color: #28a745;
            font-weight: 600;
        }
        
        .status-absent {
            color: #dc3545;
            font-weight: 600;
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
        <a href="my_attendance.php" class="active">My Attendance</a>
        <a href="subject_wise_attendance.php">Subject-wise Attendance</a>
        <a href="monthly_report.php">Monthly Report</a>
        <a href="print_attendance.php">Print Attendance</a>
        <a href="apply_leave.php">Apply Leave</a>
        <a href="my_leaves.php">My Leaves</a>
        <a href="print_leaves.php">Print Leave Report</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="welcome-section">
            <h1>My Attendance Records</h1>
            <p>View your complete attendance history and performance statistics</p>
        </div>

        <div class="attendance-summary">
            <div class="summary-card">
                <h2><?= $total ?></h2>
                <p>Total Classes</p>
            </div>
            <div class="summary-card present">
                <h2><?= $present ?></h2>
                <p>Present Days</p>
            </div>
            <div class="summary-card percentage">
                <h2><?= $percent ?>%</h2>
                <p>Attendance Rate</p>
            </div>
        </div>

        <?php if(count($subject_stats) > 0): ?>
        <div class="subject-stats">
            <h3>📚 Subject-wise Attendance Summary</h3>
            <?php foreach($subject_stats as $stat): ?>
                <div class="subject-item">
                    <div class="subject-info">
                        <div class="subject-name"><?= htmlspecialchars($stat['name']) ?></div>
                        <div class="subject-code"><?= htmlspecialchars($stat['code']) ?> • <?= $stat['present'] ?>/<?= $stat['total'] ?> classes</div>
                    </div>
                    <div class="subject-percentage <?= $stat['percentage'] < 75 ? 'low' : '' ?>">
                        <?= $stat['percentage'] ?>%
                    </div>
                </div>
            <?php endforeach; ?>
            <div style="text-align: center; margin-top: 15px;">
                <a href="subject_wise_attendance.php" class="btn btn-primary">View Detailed Subject-wise Report</a>
            </div>
        </div>
        <?php endif; ?>

        <div class="attendance-table">
            <div class="table-header">
                <h3>📋 Complete Attendance History</h3>
            </div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Subject</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($data as $row){ ?>
                    <tr>
                        <td><?= date('M d, Y', strtotime($row['date'])); ?></td>
                        <td>
                            <?php if($row['subject_name']): ?>
                                <span class="subject-badge">
                                    <?= htmlspecialchars($row['subject_name']) ?> (<?= htmlspecialchars($row['subject_code']) ?>)
                                </span>
                            <?php else: ?>
                                <span style="color: #6c757d; font-size: 13px;">No subject</span>
                            <?php endif; ?>
                        </td>
                        <td class="status-<?= strtolower($row['status']); ?>">
                            <?= $row['status'] == 'Present' ? '✅' : '❌' ?> <?= $row['status']; ?>
                        </td>
                    </tr>
                    <?php } ?>

                    <?php if($total==0){ ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            No attendance records found
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="text-center mt-4">
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            <a href="print_attendance.php" class="btn btn-primary">Print Records</a>
        </div>
    </div>
</body>
</html>
