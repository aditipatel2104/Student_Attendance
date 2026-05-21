<?php
session_start();
include "../backend/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff'){
    header("location: ../login.php");
    exit;
}

$admin_id = $_SESSION['user_id'];

// Handle QR generation
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['generate_qr'])){
    $subject_id = intval($_POST['subject_id']);
    $session_date = mysqli_real_escape_string($conn, $_POST['session_date']);
    $duration = intval($_POST['duration']); // in minutes
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    
    // Generate unique QR code
    $qr_code = 'QR_' . time() . '_' . rand(1000, 9999);
    
    $start_time = date('Y-m-d H:i:s');
    $end_time = date('Y-m-d H:i:s', strtotime("+$duration minutes"));
    
    $query = "INSERT INTO qr_attendance_sessions (subject_id, session_date, qr_code, start_time, end_time, location, created_by) 
              VALUES ($subject_id, '$session_date', '$qr_code', '$start_time', '$end_time', '$location', $admin_id)";
    
    if(mysqli_query($conn, $query)){
        $session_id = mysqli_insert_id($conn);
        $success = "QR Code generated successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Handle deactivate session
if(isset($_GET['deactivate'])){
    $session_id = intval($_GET['deactivate']);
    mysqli_query($conn, "UPDATE qr_attendance_sessions SET is_active = 0 WHERE id = $session_id");
    $success = "Session deactivated!";
}

$subjects = mysqli_query($conn, "SELECT * FROM subjects ORDER BY subject_name");
$sessions = mysqli_query($conn, "SELECT s.*, sub.subject_name, sub.subject_code 
                                 FROM qr_attendance_sessions s 
                                 LEFT JOIN subjects sub ON s.subject_id = sub.id 
                                 ORDER BY s.created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>QR Attendance - P.P. Savani University</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    <script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
    <style>
        .qr-container { max-width: 1200px; margin: 0 auto; }
        .generate-card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 15px;
        }
        .form-group { display: flex; flex-direction: column; }
        .form-group label { font-weight: 600; margin-bottom: 5px; color: #333; }
        .form-group input, .form-group select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }
        .session-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: 20px;
            align-items: center;
        }
        .session-card.inactive { opacity: 0.6; background: #f8f9fa; }
        .qr-code-display {
            width: 150px;
            height: 150px;
            border: 2px solid #007bff;
            border-radius: 8px;
            padding: 10px;
            background: white;
        }
        .session-info h3 { margin: 0 0 10px 0; color: #333; }
        .session-meta {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            font-size: 13px;
            color: #6c757d;
        }
        .session-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .btn-small {
            padding: 8px 16px;
            font-size: 13px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }
        .btn-view { background: #007bff; color: white; }
        .btn-deactivate { background: #dc3545; color: white; }
        .btn-print { background: #28a745; color: white; }
        .status-badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-active { background: #d4edda; color: #155724; }
        .status-expired { background: #f8d7da; color: #721c24; }
        .status-inactive { background: #e2e3e5; color: #383d41; }
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .qr-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.8);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }
        .qr-modal.active { display: flex; }
        .qr-modal-content {
            background: white;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            max-width: 500px;
        }
        .qr-modal-content h2 { margin: 0 0 20px 0; }
        .qr-large { margin: 20px auto; }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .session-card {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .qr-code-display {
                margin: 0 auto;
            }
            
            .session-actions {
                flex-direction: row;
                flex-wrap: wrap;
            }
            
            .btn-small {
                flex: 1;
                min-width: 120px;
            }
            
            .session-meta {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .generate-card {
                padding: 20px;
            }
            
            .qr-modal-content {
                padding: 25px;
            }
            
            .session-card {
                padding: 15px;
            }
            
            .btn-small {
                font-size: 12px;
                padding: 8px 12px;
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
        <h2>Admin Portal</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_announcements.php">📢 Announcements</a>
        <a href="scan_student_qr.php">📱 Scan Student QR</a>
        <a href="qr_attendance.php" class="active">QR Sessions (Old)</a>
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
        <div class="qr-container">
            <h1>📱 QR Code Attendance</h1>
            
            <?php if(isset($success)): ?>
                <div class="alert alert-success">✓ <?= $success ?></div>
            <?php endif; ?>
            <?php if(isset($error)): ?>
                <div class="alert alert-error">✗ <?= $error ?></div>
            <?php endif; ?>
            
            <div class="generate-card">
                <h2>Generate New QR Session</h2>
                <form method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Subject *</label>
                            <select name="subject_id" required>
                                <option value="">Select Subject</option>
                                <?php 
                                mysqli_data_seek($subjects, 0);
                                while($sub = mysqli_fetch_assoc($subjects)): 
                                ?>
                                    <option value="<?= $sub['id'] ?>"><?= htmlspecialchars($sub['subject_name']) ?> (<?= htmlspecialchars($sub['subject_code']) ?>)</option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Session Date *</label>
                            <input type="date" name="session_date" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Duration (minutes) *</label>
                            <input type="number" name="duration" value="15" min="5" max="60" required>
                        </div>
                        <div class="form-group">
                            <label>Location</label>
                            <input type="text" name="location" placeholder="e.g., Room 101">
                        </div>
                    </div>
                    <button type="submit" name="generate_qr" class="btn btn-primary">📱 Generate QR Code</button>
                </form>
            </div>

            <h2>Active & Recent Sessions</h2>
            <?php while($session = mysqli_fetch_assoc($sessions)): 
                $is_active = $session['is_active'] && strtotime($session['end_time']) > time();
                $is_expired = strtotime($session['end_time']) < time();
                $status = !$session['is_active'] ? 'inactive' : ($is_expired ? 'expired' : 'active');
                
                // Count scans
                $scan_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM qr_attendance_logs WHERE session_id = {$session['id']}"))['count'];
            ?>
                <div class="session-card <?= $status == 'inactive' ? 'inactive' : '' ?>">
                    <div class="qr-code-display" id="qr-<?= $session['id'] ?>"></div>
                    <script>
                        new QRCode(document.getElementById("qr-<?= $session['id'] ?>"), {
                            text: "<?= $session['qr_code'] ?>",
                            width: 130,
                            height: 130
                        });
                    </script>
                    
                    <div class="session-info">
                        <h3><?= htmlspecialchars($session['subject_name']) ?> (<?= htmlspecialchars($session['subject_code']) ?>)</h3>
                        <div class="session-meta">
                            <div>📅 Date: <?= date('d M Y', strtotime($session['session_date'])) ?></div>
                            <div>🕐 Start: <?= date('h:i A', strtotime($session['start_time'])) ?></div>
                            <div>📍 Location: <?= htmlspecialchars($session['location'] ?: 'Not specified') ?></div>
                            <div>⏰ End: <?= date('h:i A', strtotime($session['end_time'])) ?></div>
                            <div>👥 Scans: <?= $scan_count ?> students</div>
                            <div>
                                <span class="status-badge status-<?= $status ?>">
                                    <?= ucfirst($status) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="session-actions">
                        <button onclick="showQR('<?= $session['qr_code'] ?>', '<?= htmlspecialchars($session['subject_name']) ?>')" class="btn-small btn-view">🔍 View Large</button>
                        <a href="qr_attendance_logs.php?session=<?= $session['id'] ?>" class="btn-small btn-print">📊 View Logs</a>
                        <?php if($is_active): ?>
                            <a href="?deactivate=<?= $session['id'] ?>" class="btn-small btn-deactivate" onclick="return confirm('Deactivate this session?')">🛑 Deactivate</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- QR Modal -->
    <div class="qr-modal" id="qrModal">
        <div class="qr-modal-content">
            <h2 id="modalTitle">QR Code</h2>
            <div id="qrLarge" class="qr-large"></div>
            <p style="color: #6c757d; margin: 20px 0;">Students can scan this QR code to mark attendance</p>
            <button onclick="closeModal()" class="btn btn-secondary">Close</button>
            <button onclick="window.print()" class="btn btn-primary">🖨️ Print</button>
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
        
        function showQR(code, subject) {
            document.getElementById('modalTitle').textContent = subject + ' - QR Code';
            document.getElementById('qrLarge').innerHTML = '';
            new QRCode(document.getElementById("qrLarge"), {
                text: code,
                width: 300,
                height: 300
            });
            document.getElementById('qrModal').classList.add('active');
        }
        
        function closeModal() {
            document.getElementById('qrModal').classList.remove('active');
        }
        
        document.getElementById('qrModal').addEventListener('click', function(e) {
            if(e.target === this) closeModal();
        });
    </script>
</body>
</html>
