<?php
session_start();
include "../backend/db.php";

// Suppress warnings
error_reporting(E_ERROR | E_PARSE);

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff'){
    header("location: ../login.php");
    exit;
}

$admin_id = $_SESSION['user_id'];
$subjects = mysqli_query($conn, "SELECT * FROM subjects ORDER BY subject_name");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Scan Student QR - P.P. Savani University</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <style>
        .scan-container { max-width: 900px; margin: 0 auto; }
        
        .subject-selector {
            background: white;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        
        .subject-selector h3 {
            margin: 0 0 15px 0;
            color: #333;
        }
        
        .subject-selector select {
            width: 100%;
            padding: 12px;
            border: 2px solid #007bff;
            border-radius: 6px;
            font-size: 15px;
            background: white;
        }
        
        .scanner-card {
            background: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            text-align: center;
        }
        
        .scanner-disabled {
            opacity: 0.5;
            pointer-events: none;
        }
        
        #reader {
            width: 100%;
            max-width: 500px;
            margin: 20px auto;
            border: 3px solid #007bff;
            border-radius: 8px;
        }
        
        .result-card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            display: none;
        }
        
        .result-card.show { display: block; }
        
        .result-success {
            border-left: 4px solid #28a745;
            background: #d4edda;
        }
        
        .result-error {
            border-left: 4px solid #dc3545;
            background: #f8d7da;
        }
        
        .result-icon {
            font-size: 60px;
            margin-bottom: 15px;
        }
        
        .instructions {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: left;
        }
        
        .instructions h3 {
            margin: 0 0 10px 0;
            color: #856404;
        }
        
        .instructions ul {
            margin: 10px 0;
            padding-left: 20px;
        }
        
        .instructions li {
            margin: 5px 0;
            color: #856404;
        }
        
        .stats-card {
            background: #e7f3ff;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
            text-align: left;
        }
        
        .stats-card h3 {
            margin: 0 0 15px 0;
            color: #007bff;
        }
        
        .stat-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #cce5ff;
        }
        
        .stat-item:last-child {
            border-bottom: none;
        }
        
        .stat-label {
            color: #495057;
            font-weight: 500;
        }
        
        .stat-value {
            color: #007bff;
            font-weight: 600;
            font-size: 18px;
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .scan-container {
                max-width: 100%;
            }
            
            .scanner-card, .subject-selector {
                padding: 20px;
            }
            
            #reader {
                max-width: 100%;
            }
            
            .result-card {
                padding: 20px;
            }
            
            .instructions {
                padding: 15px;
            }
        }
        
        @media (max-width: 480px) {
            .scanner-card, .subject-selector {
                padding: 15px;
            }
            
            .scanner-card h2 {
                font-size: 18px;
            }
            
            .result-icon {
                font-size: 48px;
            }
            
            .instructions h3 {
                font-size: 16px;
            }
            
            .instructions li {
                font-size: 13px;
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
        <h2>Admin Portal</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_announcements.php">📢 Announcements</a>
        <a href="scan_student_qr.php" class="active">📱 Scan Student QR</a>
        <a href="qr_attendance.php">QR Sessions (Old)</a>
        <a href="qr_attendance_logs.php">QR Logs</a>
        <a href="students.php">👥 Manage Students</a>
        <a href="manage_university_info.php">University Info</a>
        <a href="manage_subjects.php">Manage Subjects</a>
        <a href="mark_attendance.php">Mark Attendance</a>
        <a href="student_percentage.php">Student Percentage</a>
        <a href="subject_wise_report.php">Subject-wise Report</a>
        <a href="attendance_report.php">Attendance Report</a>
        <a href="manage_leaves.php">Manage Leaves</a>
        <a href="manage_parent_info.php">Parent Info</a>
        <a href="database_backup.php">💾 Database Backup</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="scan-container">
            <h1>📱 Scan Student QR Codes</h1>
            
            <div class="instructions">
                <h3>⚠️ Anti-Proxy Attendance System</h3>
                <ul>
                    <li><strong>Each student has a unique QR code</strong> - prevents proxy attendance</li>
                    <li>Students show their personal QR code from their phone</li>
                    <li>QR codes are time-stamped and expire after 5 minutes</li>
                    <li>Each QR code is validated against the student's identity</li>
                    <li>All scans are logged with IP address and timestamp</li>
                </ul>
            </div>
            
            <div class="subject-selector">
                <h3>Step 1: Select Subject</h3>
                <select id="subjectSelect" onchange="updateSubject()">
                    <option value="">-- Select Subject --</option>
                    <?php while($sub = mysqli_fetch_assoc($subjects)): ?>
                        <option value="<?php echo $sub['id']; ?>">
                            <?php echo htmlspecialchars($sub['subject_name']); ?> (<?php echo htmlspecialchars($sub['subject_code']); ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="scanner-card scanner-disabled" id="scannerCard">
                <h2>Step 2: Scan Student QR Codes</h2>
                <p style="color: #6c757d; margin-bottom: 20px;">
                    Ask students to open their "My QR Code" page and show their phone screen
                </p>
                <div id="reader"></div>
                <p style="color: #6c757d; margin-top: 15px;">
                    <small>Position the student's QR code in the camera view</small>
                </p>
            </div>

            <div id="result" class="result-card">
                <div class="result-icon" id="resultIcon"></div>
                <h2 id="resultTitle"></h2>
                <p id="resultMessage"></p>
                <div id="resultDetails"></div>
                <button onclick="resetScanner()" class="btn btn-primary" style="margin-top: 15px;">Scan Next Student</button>
            </div>
            
            <div class="stats-card" id="statsCard" style="display: none;">
                <h3>📊 Today's Attendance Statistics</h3>
                <div class="stat-item">
                    <span class="stat-label">Total Scanned:</span>
                    <span class="stat-value" id="totalScanned">0</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Subject:</span>
                    <span class="stat-value" id="currentSubject">-</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Date:</span>
                    <span class="stat-value"><?php echo date('d M Y'); ?></span>
                </div>
            </div>
        </div>
    </div>

    <script>
        let html5QrCode;
        let isScanning = false;
        let selectedSubject = 0;
        let scannedCount = 0;
        
        function toggleMobileMenu() {
            document.querySelector('.sidebar').classList.toggle('active');
            document.querySelector('.sidebar-overlay').classList.toggle('active');
        }
        
        function updateSubject() {
            selectedSubject = document.getElementById('subjectSelect').value;
            const scannerCard = document.getElementById('scannerCard');
            
            if(selectedSubject) {
                scannerCard.classList.remove('scanner-disabled');
                if(!html5QrCode) {
                    startScanner();
                }
                
                // Update stats
                const subjectText = document.getElementById('subjectSelect').options[document.getElementById('subjectSelect').selectedIndex].text;
                document.getElementById('currentSubject').textContent = subjectText;
                document.getElementById('statsCard').style.display = 'block';
            } else {
                scannerCard.classList.add('scanner-disabled');
                if(html5QrCode) {
                    html5QrCode.stop();
                }
            }
        }
        
        function onScanSuccess(decodedText, decodedResult) {
            if(isScanning) return;
            isScanning = true;
            
            html5QrCode.pause(true);
            processAttendance(decodedText);
        }

        function onScanError(errorMessage) {
            // Handle scan error silently
        }

        function startScanner() {
            html5QrCode = new Html5Qrcode("reader");
            
            Html5Qrcode.getCameras().then(cameras => {
                if (cameras && cameras.length) {
                    const cameraId = cameras.length > 1 ? cameras[1].id : cameras[0].id;
                    
                    html5QrCode.start(
                        cameraId,
                        {
                            fps: 10,
                            qrbox: { width: 250, height: 250 },
                            aspectRatio: 1.0
                        },
                        onScanSuccess,
                        onScanError
                    ).catch(err => {
                        console.error('Start error:', err);
                        showResult('error', 'Camera Error', 'Unable to start camera: ' + err, '');
                    });
                } else {
                    showResult('error', 'No Camera', 'No cameras found on this device.', '');
                }
            }).catch(err => {
                console.error('Camera list error:', err);
                showResult('error', 'Camera Access Denied', 'Please allow camera permissions in your browser settings and refresh the page.', '');
            });
        }

        function processAttendance(qrCode) {
            if(!selectedSubject) {
                showResult('error', '❌ Error', 'Please select a subject first', '');
                isScanning = false;
                html5QrCode.resume();
                return;
            }
            
            fetch('../backend/process_qr_attendance.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'qr_code=' + encodeURIComponent(qrCode) + '&subject_id=' + selectedSubject
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    scannedCount++;
                    document.getElementById('totalScanned').textContent = scannedCount;
                    showResult('success', '✅ Attendance Marked!', data.message, data.details);
                } else {
                    showResult('error', '❌ Error', data.message, '');
                }
            })
            .catch(error => {
                console.error('Process error:', error);
                showResult('error', '❌ Error', 'Failed to process attendance. Please try again.', '');
            });
        }

        function showResult(type, title, message, details) {
            const resultCard = document.getElementById('result');
            const resultIcon = document.getElementById('resultIcon');
            const resultTitle = document.getElementById('resultTitle');
            const resultMessage = document.getElementById('resultMessage');
            const resultDetails = document.getElementById('resultDetails');
            
            resultCard.className = 'result-card show result-' + type;
            resultIcon.textContent = type === 'success' ? '✅' : '❌';
            resultTitle.textContent = title;
            resultMessage.textContent = message;
            resultDetails.innerHTML = details;
            
            resultCard.scrollIntoView({ behavior: 'smooth' });
        }
        
        function resetScanner() {
            document.getElementById('result').classList.remove('show');
            isScanning = false;
            if(html5QrCode) {
                html5QrCode.resume();
            }
        }
    </script>
</body>
</html>
