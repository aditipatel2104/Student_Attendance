<?php
session_start();
include "../backend/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

$query = mysqli_query($conn,
    "SELECT a.date, a.status, s.subject_name, s.subject_code 
     FROM attendance a
     LEFT JOIN subjects s ON a.subject_id = s.id
     WHERE a.user_id='$user_id' 
     ORDER BY a.date DESC"
);

// Calculate statistics
$total = 0;
$present = 0;
$records = [];
while($row = mysqli_fetch_assoc($query)) {
    $records[] = $row;
    $total++;
    if($row['status'] == 'Present') $present++;
}
$percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Attendance - P.P. Savani University</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    
    <style>
        .print-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            overflow: hidden;
        }
        
        .print-header {
            background: #007bff;
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .print-header h1 {
            margin: 0 0 8px 0;
            font-size: 24px;
            color: white;
        }
        
        .print-header p {
            margin: 0;
            color: rgba(255,255,255,0.9);
            font-size: 14px;
        }
        
        .print-content {
            padding: 30px;
        }
        
        .print-actions {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .status-present {
            color: #28a745;
            font-weight: 600;
        }
        
        .status-absent {
            color: #dc3545;
            font-weight: 600;
        }
        
        /* Print Styles */
        @media print {
            body {
                background: white;
            }
            
            .sidebar,
            .print-actions,
            .no-print {
                display: none !important;
            }
            
            .main {
                margin-left: 0;
                padding: 0;
            }
            
            .print-container {
                box-shadow: none;
                border-radius: 0;
            }
            
            .print-header {
                background: #007bff !important;
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
            }
        }
    </style>
</head>

<body>
    <div class="sidebar no-print">
        <h2>P.P. Savani University</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="university_info.php">University Info</a>
        <a href="profile.php">My Profile</a>
        <a href="my_attendance.php">My Attendance</a>
        <a href="subject_wise_attendance.php">Subject-wise Attendance</a>
        <a href="monthly_report.php">Monthly Report</a>
        <a href="print_attendance.php" class="active">Print Attendance</a>
        <a href="apply_leave.php">Apply Leave</a>
        <a href="my_leaves.php">My Leaves</a>
        <a href="print_leaves.php">Print Leave Report</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="print-container">
            <div class="print-header">
                <h1><?php echo htmlspecialchars($name); ?>'s Attendance Sheet</h1>
                <p>Complete attendance record for printing</p>
            </div>
            
            <div class="print-content">
                <div class="print-actions no-print">
                    <button onclick="window.print()" class="btn btn-primary">
                        🖨️ Print Attendance
                    </button>
                    <a href="my_attendance.php" class="btn btn-secondary">
                        View Online
                    </a>
                </div>

                <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 25px;">
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; text-align: center;">
                        <div>
                            <div style="font-size: 24px; font-weight: 700; color: #333;"><?= $total ?></div>
                            <div style="font-size: 13px; color: #6c757d;">Total Classes</div>
                        </div>
                        <div>
                            <div style="font-size: 24px; font-weight: 700; color: #28a745;"><?= $present ?></div>
                            <div style="font-size: 13px; color: #6c757d;">Present</div>
                        </div>
                        <div>
                            <div style="font-size: 24px; font-weight: 700; color: #007bff;"><?= $percentage ?>%</div>
                            <div style="font-size: 13px; color: #6c757d;">Attendance</div>
                        </div>
                    </div>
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
                        <?php foreach($records as $row): ?>
                        <tr>
                            <td><?= date('M d, Y', strtotime($row['date'])); ?></td>
                            <td>
                                <?php if($row['subject_name']): ?>
                                    <?= htmlspecialchars($row['subject_name']) ?> (<?= htmlspecialchars($row['subject_code']) ?>)
                                <?php else: ?>
                                    <span style="color: #6c757d;">No subject</span>
                                <?php endif; ?>
                            </td>
                            <td class="status-<?= strtolower($row['status']); ?>">
                                <?= $row['status'] == 'Present' ? '✅' : '❌' ?> <?= $row['status']; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if($total == 0): ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                No attendance records found
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                
                <div class="text-center mt-4 no-print">
                    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
