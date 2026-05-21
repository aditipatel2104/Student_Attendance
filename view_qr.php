<?php
session_start();
include "../backend/db.php";

if(!isset($_SESSION['user_id'])){
    header("location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];

// Get active QR sessions (within time window)
$current_time = date('Y-m-d H:i:s');
$sessions = mysqli_query($conn, "SELECT s.*, sub.subject_name, sub.subject_code 
                                 FROM qr_attendance_sessions s 
                                 LEFT JOIN subjects sub ON s.subject_id = sub.id 
                                 WHERE s.is_active = 1 
                                 AND s.start_time <= '$current_time'
                                 AND s.end_time >= '$current_time'
                                 ORDER BY s.created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Active QR Codes - P.P. Savani University</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    <script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
    <style>
        .qr-container { max-width: 1000px; margin: 0 auto; }
        .info-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: center;
        }
        .info-banner h2 { margin: 0 0 10px 0; }
        .info-banner p { margin: 0; opacity: 0.9; }
        .qr-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,.1);
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 30px;
            align-items: center;
            border-left: 5px solid #28a745;
        }
        .qr-display {
            width: 200px;
            height: 200px;
            border: 3px solid #28a745;
            border-radius: 12px;
            padding: 15px;
            background: white;
            box-shadow: 0 2px 10px rgba(40, 167, 69, 0.2);
        }
        .qr-info h2 {
            margin: 0 0 15px 0;
            color: #333;
            font-size: 24px;
        }
        .qr-meta {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 15px;
        }
        .meta-item {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
        }
        .meta-item strong {
            display: block;
            color: #6c757d;
            font-size: 12px;
            margin-bottom: 4px;
        }
        .time-remaining {
            background: #fff3cd;
            border: 2px solid #ffc107;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            font-weight: 600;
            color: #856404;
        }
        .no-sessions {
            background: white;
            border-radius: 12px;
            padding: 60px 30px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        .no-sessions h2 {
            color: #6c757d;
            margin: 0 0 15px 0;
        }
        .no-sessions p {
            color: #adb5bd;
            margin: 0;
        }
        .scan-button {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 20px;
            transition: all 0.3s;
        }
        .scan-button:hover {
            background: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
        }
        .refresh-info {
            background: #e7f3ff;
            border-left: 4px solid #007bff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #004085;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>P.P. Savani University</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="announcements.php">📢 Announcements</a>
        <a href="my_qr_code.php">🎫 My QR Code</a>
        <a href="scan_qr.php">📱 Scan QR (Old)</a>
        <a href="view_qr.php" class="active">👁️ View QR Codes</a>
        <a href="university_info.php">University Info</a>
        <a href="profile.php">My Profile</a>
        <a href="my_attendance.php">My Attendance</a>
        <a href="subject_wise_attendance.php">Subject-wise Attendance</a>
        <a href="monthly_report.php">Monthly Report</a>
        <a href="apply_leave.php">Apply Leave</a>
        <a href="my_leaves.php">My Leaves</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="qr-container">
            <div class="info-banner">
                <h2>👁️ Active QR Codes for Attendance</h2>
                <p>View currently active QR codes. You can scan them directly from this page or use the camera scanner.</p>
            </div>

            <div class="refresh-info">
                ℹ️ This page shows only active QR codes (within the time window). Page auto-refreshes every 30 seconds.
            </div>

            <?php if(mysqli_num_rows($sessions) > 0): ?>
                <?php while($session = mysqli_fetch_assoc($sessions)): 
                    $end_time = strtotime($session['end_time']);
                    $current = time();
                    $remaining_minutes = ceil(($end_time - $current) / 60);
                    
                    // Check if already scanned
                    $check_scan = mysqli_query($conn, "SELECT * FROM qr_attendance_logs WHERE session_id = {$session['id']} AND user_id = $user_id");
                    $already_scanned = mysqli_num_rows($check_scan) > 0;
                ?>
                    <div class="qr-card" style="<?= $already_scanned ? 'opacity: 0.6; border-left-color: #6c757d;' : '' ?>">
                        <div class="qr-display" id="qr-<?= $session['id'] ?>"></div>
                        <script>
                            new QRCode(document.getElementById("qr-<?= $session['id'] ?>"), {
                                text: "<?= $session['qr_code'] ?>",
                                width: 170,
                                height: 170
                            });
                        </script>
                        
                        <div class="qr-info">
                            <h2><?= htmlspecialchars($session['subject_name']) ?> (<?= htmlspecialchars($session['subject_code']) ?>)</h2>
                            
                            <?php if($already_scanned): ?>
                                <div style="background: #d4edda; border: 2px solid #28a745; padding: 12px; border-radius: 8px; margin-bottom: 15px; text-align: center; color: #155724; font-weight: 600;">
                                    ✅ You have already marked attendance for this session
                                </div>
                            <?php endif; ?>
                            
                            <div class="qr-meta">
                                <div class="meta-item">
                                    <strong>📅 DATE</strong>
                                    <?= date('d M Y', strtotime($session['session_date'])) ?>
                                </div>
                                <div class="meta-item">
                                    <strong>🕐 START TIME</strong>
                                    <?= date('h:i A', strtotime($session['start_time'])) ?>
                                </div>
                                <div class="meta-item">
                                    <strong>⏰ END TIME</strong>
                                    <?= date('h:i A', strtotime($session['end_time'])) ?>
                                </div>
                                <div class="meta-item">
                                    <strong>📍 LOCATION</strong>
                                    <?= htmlspecialchars($session['location'] ?: 'Not specified') ?>
                                </div>
                            </div>
                            
                            <div class="time-remaining">
                                ⏱️ Time Remaining: <?= $remaining_minutes ?> minute<?= $remaining_minutes != 1 ? 's' : '' ?>
                            </div>
                            
                            <?php if(!$already_scanned): ?>
                                <a href="scan_qr.php" class="scan-button">📱 Open Camera Scanner</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-sessions">
                    <h2>📭 No Active QR Codes</h2>
                    <p>There are no active QR codes at the moment. Check back when your class starts.</p>
                    <a href="dashboard.php" class="scan-button">🏠 Back to Dashboard</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Auto-refresh every 30 seconds
        setTimeout(function() {
            location.reload();
        }, 30000);
    </script>
</body>
</html>
