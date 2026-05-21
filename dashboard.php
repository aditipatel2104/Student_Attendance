<?php
session_start();
include "../backend/db.php";

if(!isset($_SESSION['parent_email'])){
    header("Location: login.php");
    exit;
}

$parent_email = $_SESSION['parent_email'];
$parent_name = $_SESSION['parent_name'];

// Get all children linked to this parent
$children_query = "SELECT id, name, email, profile_photo FROM users 
                   WHERE parent_email = '$parent_email' AND role = 'student'
                   ORDER BY name";
$children_result = mysqli_query($conn, $children_query);

// If only one child, auto-select them
$children_count = mysqli_num_rows($children_result);
$selected_student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;

if($children_count == 1 && $selected_student_id == 0) {
    mysqli_data_seek($children_result, 0);
    $first_child = mysqli_fetch_assoc($children_result);
    $selected_student_id = $first_child['id'];
}

// Get selected student details
$student_data = null;
if($selected_student_id > 0) {
    $student_query = mysqli_query($conn, "SELECT * FROM users WHERE id = $selected_student_id AND parent_email = '$parent_email'");
    $student_data = mysqli_fetch_assoc($student_query);
}

// Get attendance statistics for selected student
$attendance_stats = ['total' => 0, 'present' => 0, 'absent' => 0, 'percentage' => 0];
if($selected_student_id > 0) {
    $total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM attendance WHERE user_id = $selected_student_id");
    $present_query = mysqli_query($conn, "SELECT COUNT(*) as present FROM attendance WHERE user_id = $selected_student_id AND status = 'Present'");
    
    $attendance_stats['total'] = mysqli_fetch_assoc($total_query)['total'];
    $attendance_stats['present'] = mysqli_fetch_assoc($present_query)['present'];
    $attendance_stats['absent'] = $attendance_stats['total'] - $attendance_stats['present'];
    $attendance_stats['percentage'] = $attendance_stats['total'] > 0 ? 
        round(($attendance_stats['present'] / $attendance_stats['total']) * 100, 2) : 0;
}

// Get leave statistics
$leave_stats = ['total' => 0, 'approved' => 0, 'pending' => 0, 'rejected' => 0];
if($selected_student_id > 0) {
    $leave_stats['total'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM leaves WHERE user_id = $selected_student_id"))['total'];
    $leave_stats['approved'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM leaves WHERE user_id = $selected_student_id AND status = 'Approved'"))['total'];
    $leave_stats['pending'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM leaves WHERE user_id = $selected_student_id AND status = 'Pending'"))['total'];
    $leave_stats['rejected'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM leaves WHERE user_id = $selected_student_id AND status = 'Rejected'"))['total'];
}

// Get subject-wise attendance
$subject_attendance = [];
if($selected_student_id > 0) {
    $subject_query = "SELECT s.subject_name, s.subject_code,
                      COUNT(a.id) AS total,
                      SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) AS present
                      FROM subjects s
                      LEFT JOIN attendance a ON s.id = a.subject_id AND a.user_id = $selected_student_id
                      GROUP BY s.id
                      ORDER BY s.subject_name";
    $subject_result = mysqli_query($conn, $subject_query);
    while($row = mysqli_fetch_assoc($subject_result)) {
        $row['percentage'] = $row['total'] > 0 ? round(($row['present'] / $row['total']) * 100, 2) : 0;
        $subject_attendance[] = $row;
    }
}

// Get recent announcements
$announcements = mysqli_query($conn, "SELECT * FROM announcements 
                                      WHERE is_active = 1 
                                      AND target_audience IN ('All', 'Students')
                                      AND (expires_at IS NULL OR expires_at > NOW())
                                      ORDER BY created_at DESC LIMIT 3");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Dashboard - P.P. Savani University</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    
    <style>
        .parent-header {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 25px 30px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }
        
        .parent-header h1 {
            color: white;
            margin: 0 0 5px 0;
            font-size: 28px;
        }
        
        .parent-header p {
            color: rgba(255,255,255,0.9);
            margin: 0;
        }
        
        .children-selector {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        
        .children-selector h3 {
            margin: 0 0 15px 0;
            color: #333;
        }
        
        .child-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .child-card {
            padding: 20px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            color: #333;
        }
        
        .child-card:hover {
            border-color: #28a745;
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.2);
        }
        
        .child-card.active {
            border-color: #28a745;
            background: #f0fff4;
        }
        
        .child-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #28a745, #20c997);
            border-radius: 50%;
            margin: 0 auto 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            font-weight: 700;
            overflow: hidden;
        }
        
        .child-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .child-card h4 {
            margin: 0;
            font-size: 16px;
        }
        
        .no-student-selected {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        
        .no-student-selected .icon {
            font-size: 80px;
            margin-bottom: 20px;
        }
        
        .attendance-overview {
            background: white;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        
        .progress-circle {
            width: 150px;
            height: 150px;
            margin: 0 auto 20px;
            position: relative;
        }
        
        .progress-circle svg {
            transform: rotate(-90deg);
        }
        
        .progress-circle-bg {
            fill: none;
            stroke: #e9ecef;
            stroke-width: 10;
        }
        
        .progress-circle-fill {
            fill: none;
            stroke: #28a745;
            stroke-width: 10;
            stroke-linecap: round;
            transition: stroke-dashoffset 1s ease;
        }
        
        .progress-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 32px;
            font-weight: 700;
            color: #28a745;
        }
        
        .subject-table {
            margin-top: 20px;
        }
        
        .status-badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .status-excellent { background: #d4edda; color: #155724; }
        .status-good { background: #fff3cd; color: #856404; }
        .status-warning { background: #f8d7da; color: #721c24; }
    </style>
</head>

<body>
    <!-- Mobile Menu Toggle -->
    <button class="mobile-menu-toggle" id="mobileMenuToggle" onclick="toggleMobileMenu()">☰</button>
    
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleMobileMenu()"></div>
    
    <div class="sidebar" id="sidebar">
        <h2>Parent Portal</h2>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="attendance.php">Attendance Details</a>
        <a href="leaves.php">Leave Applications</a>
        <a href="announcements.php">Announcements</a>
        <a href="profile.php">Child Profile</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="parent-header">
            <h1>👪 Welcome, <?= htmlspecialchars($parent_name) ?>!</h1>
            <p>Monitor your child's academic progress and attendance</p>
        </div>

        <?php if($children_count > 0): ?>
            <div class="children-selector">
                <h3>Select Child</h3>
                <div class="child-cards">
                    <?php 
                    mysqli_data_seek($children_result, 0);
                    while($child = mysqli_fetch_assoc($children_result)): 
                    ?>
                        <a href="?student_id=<?= $child['id'] ?>" class="child-card <?= $selected_student_id == $child['id'] ? 'active' : '' ?>">
                            <div class="child-avatar">
                                <?php if(!empty($child['profile_photo']) && file_exists("../" . $child['profile_photo'])): ?>
                                    <img src="../<?= htmlspecialchars($child['profile_photo']) ?>" alt="Profile">
                                <?php else: ?>
                                    <?= strtoupper(substr($child['name'], 0, 1)) ?>
                                <?php endif; ?>
                            </div>
                            <h4><?= htmlspecialchars($child['name']) ?></h4>
                        </a>
                    <?php endwhile; ?>
                </div>
            </div>

            <?php if($selected_student_id > 0 && $student_data): ?>
                <div class="attendance-overview">
                    <h2 style="text-align: center; margin-bottom: 30px;">
                        📊 Attendance Overview - <?= htmlspecialchars($student_data['name']) ?>
                    </h2>
                    
                    <div class="progress-circle">
                        <svg width="150" height="150">
                            <circle class="progress-circle-bg" cx="75" cy="75" r="65"></circle>
                            <circle class="progress-circle-fill" cx="75" cy="75" r="65" 
                                    stroke-dasharray="<?= 2 * 3.14159 * 65 ?>" 
                                    stroke-dashoffset="<?= 2 * 3.14159 * 65 * (1 - $attendance_stats['percentage'] / 100) ?>">
                            </circle>
                        </svg>
                        <div class="progress-text"><?= $attendance_stats['percentage'] ?>%</div>
                    </div>
                    
                    <div style="text-align: center; margin-bottom: 20px;">
                        <?php if($attendance_stats['percentage'] >= 85): ?>
                            <span class="status-badge status-excellent">✅ Excellent Attendance!</span>
                        <?php elseif($attendance_stats['percentage'] >= 75): ?>
                            <span class="status-badge status-good">⚠️ Good - Maintain This</span>
                        <?php else: ?>
                            <span class="status-badge status-warning">❌ Below 75% - Needs Improvement</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="stats-grid">
                    <div class="stat-card stat-primary">
                        <p>📋 Total Classes</p>
                        <h1><?= $attendance_stats['total'] ?></h1>
                    </div>
                    <div class="stat-card stat-success">
                        <p>✅ Present</p>
                        <h1><?= $attendance_stats['present'] ?></h1>
                    </div>
                    <div class="stat-card stat-danger">
                        <p>❌ Absent</p>
                        <h1><?= $attendance_stats['absent'] ?></h1>
                    </div>
                    <div class="stat-card stat-warning">
                        <p>📝 Leave Requests</p>
                        <h1><?= $leave_stats['total'] ?></h1>
                    </div>
                </div>

                <?php if(count($subject_attendance) > 0): ?>
                    <div class="card" style="margin-top: 25px;">
                        <h3>📚 Subject-wise Attendance</h3>
                        <div class="subject-table">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Code</th>
                                        <th>Total</th>
                                        <th>Present</th>
                                        <th>Percentage</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($subject_attendance as $subject): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($subject['subject_name']) ?></td>
                                            <td><?= htmlspecialchars($subject['subject_code']) ?></td>
                                            <td><?= $subject['total'] ?></td>
                                            <td><?= $subject['present'] ?></td>
                                            <td style="font-weight: 600; color: <?= $subject['percentage'] >= 75 ? '#28a745' : '#dc3545' ?>">
                                                <?= $subject['percentage'] ?>%
                                            </td>
                                            <td>
                                                <?php if($subject['percentage'] >= 85): ?>
                                                    <span class="status-badge status-excellent">Excellent</span>
                                                <?php elseif($subject['percentage'] >= 75): ?>
                                                    <span class="status-badge status-good">Good</span>
                                                <?php else: ?>
                                                    <span class="status-badge status-warning">Low</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if(mysqli_num_rows($announcements) > 0): ?>
                    <div style="margin-top: 25px;">
                        <h2>📢 Recent Announcements</h2>
                        <?php while($ann = mysqli_fetch_assoc($announcements)): ?>
                            <div style="background: white; border-radius: 8px; padding: 20px; margin-bottom: 15px; box-shadow: 0 2px 10px rgba(0,0,0,.08); border-left: 4px solid #28a745;">
                                <h3 style="margin: 0 0 10px 0; font-size: 18px;">
                                    <?= htmlspecialchars($ann['title']) ?>
                                </h3>
                                <p style="color: #6c757d; font-size: 13px; margin: 0 0 10px 0;">
                                    📅 <?= date('d M Y', strtotime($ann['created_at'])) ?>
                                </p>
                                <p style="margin: 0; color: #495057;">
                                    <?= nl2br(htmlspecialchars($ann['content'])) ?>
                                </p>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="no-student-selected">
                    <div class="icon">👆</div>
                    <h2>Select a Child</h2>
                    <p style="color: #6c757d;">Please select a child from above to view their details</p>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="no-student-selected">
                <div class="icon">👪</div>
                <h2>No Children Found</h2>
                <p style="color: #6c757d;">No student accounts are linked to your parent account.</p>
                <p style="color: #6c757d;">Please contact the administration for assistance.</p>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function toggleMobileMenu() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }
        
        document.querySelectorAll('.sidebar a').forEach(link => {
            link.addEventListener('click', function() {
                if(window.innerWidth <= 768) {
                    toggleMobileMenu();
                }
            });
        });
    </script>
</body>
</html>
