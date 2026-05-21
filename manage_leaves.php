<?php
include "../backend/db.php";

$q = mysqli_query($conn, "SELECT leaves.*, users.name 
                          FROM leaves 
                          JOIN users ON users.id = leaves.user_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Leaves - Admin Portal</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    
    <style>
        .leaves-container {
            max-width: 1200px;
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
        
        .action-btn {
            padding: 6px 14px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-block;
            margin: 0 3px;
        }
        
        .approve-btn {
            background: #28a745;
        }
        
        .approve-btn:hover {
            background: #218838;
            transform: translateY(-1px);
        }
        
        .reject-btn {
            background: #dc3545;
        }
        
        .reject-btn:hover {
            background: #c82333;
            transform: translateY(-1px);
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
            max-width: 250px;
            word-wrap: break-word;
            text-align: left;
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
        <a href="attendance_report.php">Attendance Report</a>
        <a href="monthly_report.php">Monthly Report</a>
        <a href="print_leaves.php">Print Leave Report</a>
        <a href="manage_leaves.php" class="active">Manage Leaves</a>
        <a href="database_backup.php">💾 Database Backup</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="leaves-container">
            <div class="leaves-header">
                <h1>Manage Leave Requests</h1>
                <p>Review and approve or reject student leave applications</p>
            </div>
            
            <div class="leaves-content">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>From Date</th>
                            <th>To Date</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($r=mysqli_fetch_assoc($q)){ ?>
                        <tr>
                            <td><?= htmlspecialchars($r['name']) ?></td>
                            <td><?= date('M d, Y', strtotime($r['from_date'])) ?></td>
                            <td><?= date('M d, Y', strtotime($r['to_date'])) ?></td>
                            <td class="reason-cell"><?= htmlspecialchars($r['reason']) ?></td>
                            <td class="status-<?= strtolower($r['status']) ?>">
                                <?= $r['status'] ?>
                            </td>
                            <td>
                                <?php if($r['status'] == 'Pending'): ?>
                                    <a class="action-btn approve-btn" href="update_leave.php?id=<?= $r['id'] ?>&s=Approved">Approve</a>
                                    <a class="action-btn reject-btn" href="update_leave.php?id=<?= $r['id'] ?>&s=Rejected">Reject</a>
                                <?php else: ?>
                                    <span style="color: #6c757d; font-size: 13px;">No action needed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php } ?>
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
