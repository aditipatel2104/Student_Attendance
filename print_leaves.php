<?php
session_start();
include "../backend/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$uid = $_SESSION['user_id'];

$query = mysqli_query($conn,
    "SELECT * FROM leaves 
     WHERE user_id='$uid'
     ORDER BY from_date DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Leave Report - P.P. Savani University</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    
    <style>
        .print-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            overflow: hidden;
        }
        
        .print-header {
            background: #6c757d;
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
        
        .status-approved {
            color: #28a745;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        
        .status-rejected {
            color: #dc3545;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        
        .status-pending {
            color: #ffc107;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        
        .reason-cell {
            max-width: 250px;
            word-wrap: break-word;
            text-align: left;
        }
        
        .no-records {
            text-align: center;
            padding: 40px;
            color: #6c757d;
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
                background: #6c757d !important;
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
        <a href="my_attendance.php">My Attendance</a>
        <a href="monthly_report.php">Monthly Report</a>
        <a href="print_attendance.php">Print Attendance</a>
        <a href="apply_leave.php">Apply Leave</a>
        <a href="my_leaves.php">My Leaves</a>
        <a href="print_leaves.php" class="active">Print Leave Report</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="print-container">
            <div class="print-header">
                <h1>📝 My Leave Report</h1>
                <p>Complete leave application history for printing</p>
            </div>
            
            <div class="print-content">
                <div class="print-actions no-print">
                    <button onclick="window.print()" class="btn btn-primary">
                        🖨️ Print Report
                    </button>
                    <a href="my_leaves.php" class="btn btn-secondary">
                        View Online
                    </a>
                </div>

                <?php if(mysqli_num_rows($query) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>From Date</th>
                            <th>To Date</th>
                            <th>Reason</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $i = 1;
                        mysqli_data_seek($query, 0); // Reset query pointer
                        while($row = mysqli_fetch_assoc($query)){ 
                        ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= date('M d, Y', strtotime($row['from_date'])) ?></td>
                            <td><?= date('M d, Y', strtotime($row['to_date'])) ?></td>
                            <td class="reason-cell"><?= htmlspecialchars($row['reason']) ?></td>
                            <td class="status-<?= strtolower($row['status']) ?>">
                                <?= $row['status'] ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="no-records">
                    <h3>No Leave Records Found</h3>
                    <p>You haven't submitted any leave applications yet.</p>
                </div>
                <?php endif; ?>
                
                <div class="text-center mt-4 no-print">
                    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
