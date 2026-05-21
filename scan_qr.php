<?php
session_start();
include "../backend/db.php";

if(!isset($_SESSION['user_id'])){
    header("location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Scan QR - P.P. Savani University</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <style>
        .scan-container { max-width: 800px; margin: 0 auto; }
        .scanner-card {
            background: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            text-align: center;
        }
        #reader {
            width: 100%;
            max-width: 500px;
            margin: 20px auto;
            border: 2px solid #007bff;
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
            background: #e7f3ff;
            border-left: 4px solid #007bff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: left;
        }
        .instructions h3 {
            margin: 0 0 10px 0;
            color: #007bff;
        }
        .instructions ul {
            margin: 10px 0;
            padding-left: 20px;
        }
        .instructions li {
            margin: 5px 0;
            color: #495057;
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .scan-container {
                max-width: 100%;
            }
            
            .scanner-card {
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
            .scanner-card {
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
    <button class="mobile-menu-toggle" id="mobileMenuToggle" onclick="toggleMobileMenu()">☰</button>
    
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleMobileMenu()"></div>
    
    <div class="sidebar" id="sidebar">
        <h2>P.P. Savani University</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="announcements.php">📢 Announcements</a>
        <a href="my_qr_code.php">🎫 My QR Code</a>
        <a href="scan_qr.php" class="active">📱 Scan QR (Old)</a>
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
        <div class="scan-container">
            <h1>📱 Scan QR Code for Attendance</h1>
            
            <div class="instructions">
                <h3>📋 Instructions:</h3>
                <ul>
                    <li>Allow camera access when prompted</li>
                    <li>Point your camera at the QR code displayed by your teacher</li>
                    <li>Hold steady until the code is scanned</li>
                    <li>Your attendance will be marked automatically</li>
                    <li>You can only scan once per session</li>
                </ul>
            </div>

            <div class="scanner-card">
                <h2>Position QR Code in Camera View</h2>
                <div id="reader"></div>
                <p style="color: #6c757d; margin-top: 15px;">
                    <small>Make sure the QR code is clearly visible and well-lit</small>
                </p>
            </div>

            <div id="result" class="result-card">
                <div class="result-icon" id="resultIcon"></div>
                <h2 id="resultTitle"></h2>
                <p id="resultMessage"></p>
                <div id="resultDetails"></div>
                <button onclick="location.reload()" class="btn btn-primary" style="margin-top: 15px;">Scan Another</button>
            </div>
        </div>
    </div>

    <script>
        function toggleMobileMenu() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }
        
        // Close menu when clicking on a link
        document.querySelectorAll('.sidebar a').forEach(link => {
            link.addEventListener('click', function() {
                if(window.innerWidth <= 768) {
                    toggleMobileMenu();
                }
            });
        });
        
        let html5QrCode;
        let isScanning = false;
        
        function onScanSuccess(decodedText, decodedResult) {
            if(isScanning) return; // Prevent multiple scans
            isScanning = true;
            
            // Stop scanning
            html5QrCode.stop().then(() => {
                // Send to backend for processing
                processAttendance(decodedText);
            }).catch(err => {
                console.log('Stop error:', err);
                processAttendance(decodedText);
            });
        }

        function onScanError(errorMessage) {
            // Handle scan error silently
        }

        // Initialize scanner with better error handling
        function startScanner() {
            html5QrCode = new Html5Qrcode("reader");
            
            // Try to get camera list first
            Html5Qrcode.getCameras().then(cameras => {
                if (cameras && cameras.length) {
                    console.log('Cameras found:', cameras.length);
                    
                    // Start with the back camera if available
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

        // Start scanner when page loads
        window.addEventListener('load', function() {
            startScanner();
        });

        function processAttendance(qrCode) {
            fetch('../backend/process_qr_attendance.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'qr_code=' + encodeURIComponent(qrCode)
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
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
            
            // Scroll to result
            resultCard.scrollIntoView({ behavior: 'smooth' });
        }
    </script>
</body>
</html>
