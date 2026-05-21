<?php
session_start();
include "../backend/db.php";

// Suppress warnings
error_reporting(E_ERROR | E_PARSE);

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student'){
    header("location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];

// Get user info
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($user_query);

// Generate unique QR code for this student
// Format: STUDENT_ID|TIMESTAMP|HASH
$timestamp = time();
$hash = md5($user_id . $timestamp . 'SECRET_KEY_2026');
$qr_data = $user_id . '|' . $timestamp . '|' . $hash;
?>
<!DOCTYPE html>
<html>
<head>
    <title>My QR Code - P.P. Savani University</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    <script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
    <style>
        .qr-container {
            max-width: 600px;
            margin: 0 auto;
        }
        
        .qr-card {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0,0,0,.1);
            text-align: center;
        }
        
        .student-info {
            margin-bottom: 30px;
        }
        
        .student-info h2 {
            color: #333;
            margin: 0 0 10px 0;
        }
        
        .student-info p {
            color: #6c757d;
            margin: 5px 0;
        }
        
        .qr-display {
            background: white;
            border: 3px solid #007bff;
            border-radius: 12px;
            padding: 20px;
            display: inline-block;
            margin: 20px 0;
        }
        
        #qrcode {
            display: inline-block;
        }
        
        .instructions {
            background: #e7f3ff;
            border-left: 4px solid #007bff;
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
            text-align: left;
        }
        
        .instructions h3 {
            margin: 0 0 15px 0;
            color: #007bff;
        }
        
        .instructions ul {
            margin: 10px 0;
            padding-left: 20px;
        }
        
        .instructions li {
            margin: 8px 0;
            color: #495057;
        }
        
        .refresh-btn {
            background: #28a745;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            font-size: 15px;
            margin-top: 20px;
        }
        
        .refresh-btn:hover {
            background: #218838;
        }
        
        .warning {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            color: #856404;
        }
        
        .warning strong {
            display: block;
            margin-bottom: 5px;
        }
        
        @media (max-width: 768px) {
            .qr-card {
                padding: 20px;
            }
            
            .qr-display {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Mobile Menu Toggle -->
    <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">☰</button>
    
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" onclick="toggleMobileMenu()"></div>
    
    <div class="sidebar">
        <h2>P.P. Savani University</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="announcements.php">📢 Announcements</a>
        <a href="my_qr_code.php" class="active">🎫 My QR Code</a>
        <a href="scan_qr.php">📱 Scan QR (Old)</a>
        <a href="view_qr.php">👁️ View QR Codes</a>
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
            <div class="qr-card">
                <div class="student-info">
                    <h2>🎫 My Personal QR Code</h2>
                    <p><strong><?php echo htmlspecialchars($user_name); ?></strong></p>
                    <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
                    <p>Student ID: <?php echo $user_id; ?></p>
                </div>
                
                <div class="qr-display">
                    <div id="qrcode"></div>
                </div>
                
                <p style="color: #6c757d; margin-top: 15px;">
                    <small>Show this QR code to your teacher for attendance</small>
                </p>
                
                <button onclick="location.reload()" class="refresh-btn">
                    🔄 Refresh QR Code
                </button>
                
                <div class="warning">
                    <strong>⚠️ Important:</strong>
                    This QR code is unique to you. Do not share it with others.
                    Each scan is logged with your identity.
                </div>
                
                <div class="instructions">
                    <h3>📋 How to Use:</h3>
                    <ul>
                        <li><strong>Step 1:</strong> When teacher asks for attendance, open this page</li>
                        <li><strong>Step 2:</strong> Show your QR code to the teacher's scanner</li>
                        <li><strong>Step 3:</strong> Wait for confirmation</li>
                        <li><strong>Step 4:</strong> Your attendance will be marked automatically</li>
                    </ul>
                    
                    <h3 style="margin-top: 20px;">🔒 Security Features:</h3>
                    <ul>
                        <li>✅ Unique to your student ID</li>
                        <li>✅ Time-stamped for security</li>
                        <li>✅ Cannot be used by others</li>
                        <li>✅ Validated against your login session</li>
                        <li>✅ IP address logged</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleMobileMenu() {
            document.querySelector('.sidebar').classList.toggle('active');
            document.querySelector('.sidebar-overlay').classList.toggle('active');
        }
        
        // Generate QR Code
        var qrcode = new QRCode(document.getElementById("qrcode"), {
            text: "<?php echo $qr_data; ?>",
            width: 256,
            height: 256,
            colorDark: "#000000",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
        
        // Auto-refresh every 2 minutes for security
        setTimeout(function() {
            location.reload();
        }, 120000); // 2 minutes
    </script>
</body>
</html>
