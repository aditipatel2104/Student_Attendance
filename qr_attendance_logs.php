<?php
session_start();

// Suppress warnings in production
error_reporting(E_ERROR | E_PARSE);

include "../backend/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff'){
    header("location: ../login.php");
    exit;
}

$session_id = isset($_GET['session']) ? intval($_GET['session']) : 0;

if($session_id == 0){
    header("location: qr_attendance.php");
    exit;
}

// Get session details
$session_query = mysqli_query($conn, "SELECT s.*, sub.subject_name, sub.subject_code 
                                       FROM qr_attendance_sessions s 
                                       LEFT JOIN subjects sub ON s.subject_id = sub.id 
                                       WHERE s.id = $session_id");
$session = mysqli_fetch_assoc($session_query);

// Get attendance logs
$logs = mysqli_query($conn, "SELECT l.*, u.name, u.email 
                              FROM qr_attendance_logs l 
                              LEFT JOIN users u ON l.user_id = u.id 
                              WHERE l.session_id = $session_id 
                              ORDER BY l.scanned_at ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>QR Attendance Logs - P.P. Savani University</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    <style>
        .logs-container { max-width: 1200px; margin: 0 auto; }
        .session-info-card {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,123,255,.3);
        }
        .session-info-card h2 { margin: 0 0 15px 0; color: white; }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }
        .info-item {
            background: rgba(255,255,255,0.2);
            padding: 15px;
            border-radius: 6px;
        }
        .info-item strong { display: block; margin-bottom: 5px; opacity: 0.9; }
        .logs-table {
            background: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }
        tr:hover {
            background: #f8f9fa;
        }
        .no-logs {
            text-align: center;
            padding: 40px;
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
        <a href="qr_attendance_logs.php" class="active">QR Logs</a>
        <a href="students.php">👥 Manage Students</a>
        <a href="manage_subjects.php">Manage Subjects</a>
        <a href="mark_attendance.php">Mark Attendance</a>
        <a href="student_percentage.php">Student Percentage</a>
        <a href="manage_parent_info.php">Parent Info</a>
        <a href="database_backup.php">💾 Database Backup</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="logs-container">
            <h1>📊 QR Attendance Logs</h1>
            
            <div class="session-info-card">
                <h2><?= htmlspecialchars($session['subject_name']) ?> (<?= htmlspecialchars($session['subject_code']) ?>)</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <strong>📅 Date</strong>
                        <?= date('d M Y', strtotime($session['session_date'])) ?>
                    </div>
                    <div class="info-item">
                        <strong>🕐 Time Window</strong>
                        <?= date('h:i A', strtotime($session['start_time'])) ?> - <?= date('h:i A', strtotime($session['end_time'])) ?>
                    </div>
                    <div class="info-item">
                        <strong>📍 Location</strong>
                        <?= htmlspecialchars($session['location'] ?: 'Not specified') ?>
                    </div>
                    <div class="info-item">
                        <strong>👥 Total Scans</strong>
                        <?= mysqli_num_rows($logs) ?> students
                    </div>
                </div>
            </div>

            <div class="logs-table">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2 style="margin: 0;">Attendance Records</h2>
                    <div>
                        <button onclick="window.print()" class="btn btn-primary">🖨️ Print</button>
                        <a href="qr_attendance.php" class="btn btn-secondary">← Back</a>
                    </div>
                </div>

                <?php if(mysqli_num_rows($logs) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student Name</th>
                                <th>Email</th>
                                <th>Marked At</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $count = 1;
                            while($log = mysqli_fetch_assoc($logs)): 
                            ?>
                                <tr>
                                    <td><?= $count++ ?></td>
                                    <td><?= htmlspecialchars($log['name']) ?></td>
                                    <td><?= htmlspecialchars($log['email']) ?></td>
                                    <td><?= date('d M Y, h:i:s A', strtotime($log['scanned_at'])) ?></td>
                                    <td><?= htmlspecialchars($log['ip_address']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-logs">
                        <div style="font-size: 60px; margin-bottom: 15px;">📱</div>
                        <h3>No Scans Yet</h3>
                        <p>No students have scanned this QR code yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
