<?php
session_start();
include "../backend/db.php";

$uid = $_SESSION['user_id'];

$q = mysqli_query($conn,"SELECT * FROM leaves WHERE user_id='$uid' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Leaves - P.P. Savani University</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    
    <style>
        .leaves-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            overflow: hidden;
        }
        
        .leaves-header {
            background: #6c757d;
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .leaves-header h1 {
            margin: 0 0 8px 0;
            font-size: 24px;
            color: white;
        }
        
        .leaves-header p {
            margin: 0;
            color: rgba(255,255,255,0.9);
            font-size: 14px;
        }
        
        .leaves-content {
            padding: 30px;
        }
        
        .status-approved {
            color: #28a745;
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
        
        .status-rejected {
            color: #dc3545;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        
        .reason-cell {
            max-width: 300px;
            word-wrap: break-word;
            text-align: left;
        }
        
        .no-leaves {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
        
        .action-buttons {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <h2>P.P. Savani University</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="university_info.php">University Info</a>
        <a href="my_attendance.php">My Attendance</a>
        <a href="monthly_report.php">Monthly Report</a>
        <a href="print_attendance.php">Print Attendance</a>
        <a href="apply_leave.php">Apply Leave</a>
        <a href="my_leaves.php" class="active">My Leaves</a>
        <a href="print_leaves.php">Print Leave Report</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="leaves-container">
            <div class="leaves-header">
                <h1>My Leave Applications</h1>
                <p>Track and manage your submitted leave requests</p>
            </div>
            
            <div class="leaves-content">
                <div class="action-buttons">
                    <a href="apply_leave.php" class="btn btn-primary">Apply New Leave</a>
                    <a href="print_leaves.php" class="btn btn-secondary">Print Leave Report</a>
                </div>

                <?php if(mysqli_num_rows($q) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>From Date</th>
                            <th>To Date</th>
                            <th>Reason</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($r=mysqli_fetch_assoc($q)){ ?>
                        <tr>
                            <td><?= date('M d, Y', strtotime($r['from_date'])) ?></td>
                            <td><?= date('M d, Y', strtotime($r['to_date'])) ?></td>
                            <td class="reason-cell"><?= htmlspecialchars($r['reason']) ?></td>
                            <td class="status-<?= strtolower($r['status']) ?>">
                                <?= $r['status'] ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="no-leaves">
                    <h3>No Leave Applications</h3>
                    <p>You haven't submitted any leave applications yet.</p>
                    <a href="apply_leave.php" class="btn btn-primary">Apply for Leave</a>
                </div>
                <?php endif; ?>
                
                <div class="text-center mt-4">
                    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
