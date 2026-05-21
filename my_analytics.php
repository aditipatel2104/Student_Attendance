<?php
session_start();
include "../backend/db.php";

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

// Overall attendance statistics
$overall_stats = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT 
        COUNT(*) as total_classes,
        SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present_count,
        SUM(CASE WHEN status='Absent' THEN 1 ELSE 0 END) as absent_count,
        ROUND((SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as percentage
    FROM attendance 
    WHERE user_id = $user_id
"));

// Subject-wise statistics
$subject_stats = mysqli_query($conn, "
    SELECT 
        s.subject_name,
        s.subject_code,
        COUNT(a.id) as total_classes,
        SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) as present_count,
        ROUND((SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) / COUNT(a.id)) * 100, 2) as percentage
    FROM subjects s
    LEFT JOIN attendance a ON s.id = a.subject_id AND a.user_id = $user_id
    WHERE a.id IS NOT NULL
    GROUP BY s.id
    ORDER BY percentage DESC
");

// Monthly trend (last 6 months)
$monthly_trend = mysqli_query($conn, "
    SELECT 
        DATE_FORMAT(date, '%Y-%m') as month,
        COUNT(*) as total_classes,
        SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present_count,
        ROUND((SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as percentage
    FROM attendance
    WHERE user_id = $user_id AND date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(date, '%Y-%m')
    ORDER BY month ASC
");

// Daily attendance (last 30 days)
$daily_attendance = mysqli_query($conn, "
    SELECT 
        DATE(date) as attendance_date,
        status
    FROM attendance
    WHERE user_id = $user_id AND date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    ORDER BY date ASC
");

// Prepare chart data
$subject_names = [];
$subject_percentages = [];
$subject_colors = [];
mysqli_data_seek($subject_stats, 0);
while($row = mysqli_fetch_assoc($subject_stats)){
    $subject_names[] = $row['subject_code'];
    $subject_percentages[] = $row['percentage'];
    if($row['percentage'] >= 75){
        $subject_colors[] = '#28a745';
    } elseif($row['percentage'] >= 60){
        $subject_colors[] = '#ffc107';
    } else {
        $subject_colors[] = '#dc3545';
    }
}

$months_array = [];
$monthly_percentages = [];
mysqli_data_seek($monthly_trend, 0);
while($row = mysqli_fetch_assoc($monthly_trend)){
    $months_array[] = date('M Y', strtotime($row['month'] . '-01'));
    $monthly_percentages[] = $row['percentage'];
}

// Calculate classes needed for 75%
$current_percentage = $overall_stats['percentage'];
$total_classes = $overall_stats['total_classes'];
$present_count = $overall_stats['present_count'];

$classes_needed = 0;
if($current_percentage < 75 && $total_classes > 0){
    $classes_needed = ceil((0.75 * $total_classes - $present_count) / 0.25);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Analytics - P.P. Savani University</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <style>
        .analytics-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,.1);
        }
        
        .page-header h1 {
            margin: 0 0 10px 0;
            font-size: 28px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            text-align: center;
            border-top: 4px solid #667eea;
        }
        
        .stat-card.success {
            border-top-color: #28a745;
        }
        
        .stat-card.warning {
            border-top-color: #ffc107;
        }
        
        .stat-card.danger {
            border-top-color: #dc3545;
        }
        
        .stat-icon {
            font-size: 36px;
            margin-bottom: 10px;
        }
        
        .stat-value {
            font-size: 36px;
            font-weight: 700;
            color: #333;
            margin: 10px 0;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 13px;
            text-transform: uppercase;
        }
        
        .alert-box {
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .alert-box.danger {
            background: #f8d7da;
            border-left: 4px solid #dc3545;
            color: #721c24;
        }
        
        .alert-box.warning {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            color: #856404;
        }
        
        .alert-box.success {
            background: #d4edda;
            border-left: 4px solid #28a745;
            color: #155724;
        }
        
        .alert-icon {
            font-size: 32px;
        }
        
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .chart-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        
        .chart-card h3 {
            margin: 0 0 20px 0;
            color: #333;
            font-size: 18px;
        }
        
        .chart-container {
            position: relative;
            height: 300px;
        }
        
        .subject-table {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        
        .subject-table h3 {
            margin: 0 0 20px 0;
            color: #333;
        }
        
        .subject-table table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .subject-table th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
        }
        
        .subject-table td {
            padding: 12px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 0.3s;
        }
        
        .progress-fill.success {
            background: #28a745;
        }
        
        .progress-fill.warning {
            background: #ffc107;
        }
        
        .progress-fill.danger {
            background: #dc3545;
        }
        
        @media (max-width: 768px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">☰</button>
    <div class="sidebar-overlay" onclick="toggleMobileMenu()"></div>
    
    <div class="sidebar">
        <h2>P.P. Savani University</h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="my_analytics.php" class="active">📈 My Analytics</a>
        <a href="announcements.php">📢 Announcements</a>
        <a href="my_qr_code.php">🎫 My QR Code</a>
        <a href="scan_qr.php">📱 Scan QR</a>
        <a href="view_qr.php">👁️ View QR Codes</a>
        <a href="university_info.php">🏛️ University Info</a>
        <a href="profile.php">👤 Profile</a>
        <a href="my_attendance.php">📋 Attendance</a>
        <a href="subject_wise_attendance.php">📚 Subject-wise</a>
        <a href="monthly_report.php">📅 Monthly Report</a>
        <a href="apply_leave.php">📝 Apply Leave</a>
        <a href="my_leaves.php">📄 My Leaves</a>
        <a href="../logout.php">🚪 Logout</a>
    </div>

    <div class="main">
        <div class="analytics-container">
            <div class="page-header">
                <h1>📈 My Attendance Analytics</h1>
                <p style="margin: 0; opacity: 0.9;">Hello, <?php echo htmlspecialchars($user_name); ?>! Here's your attendance analysis</p>
            </div>
            
            <?php if($current_percentage < 75): ?>
            <div class="alert-box danger">
                <div class="alert-icon">⚠️</div>
                <div>
                    <strong>Critical: Your attendance is below 75%!</strong><br>
                    You need to attend <strong><?php echo $classes_needed; ?> more consecutive classes</strong> to reach 75% attendance.
                </div>
            </div>
            <?php elseif($current_percentage < 80): ?>
            <div class="alert-box warning">
                <div class="alert-icon">⚡</div>
                <div>
                    <strong>Warning: Your attendance is below 80%</strong><br>
                    Try to maintain regular attendance to stay above the minimum requirement.
                </div>
            </div>
            <?php else: ?>
            <div class="alert-box success">
                <div class="alert-icon">✅</div>
                <div>
                    <strong>Great job! Your attendance is excellent!</strong><br>
                    Keep up the good work and maintain this consistency.
                </div>
            </div>
            <?php endif; ?>
            
            <div class="stats-grid">
                <div class="stat-card <?php echo $current_percentage >= 75 ? 'success' : ($current_percentage >= 60 ? 'warning' : 'danger'); ?>">
                    <div class="stat-icon">📊</div>
                    <div class="stat-value"><?php echo $overall_stats['percentage']; ?>%</div>
                    <div class="stat-label">Overall Attendance</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">📚</div>
                    <div class="stat-value"><?php echo $overall_stats['total_classes']; ?></div>
                    <div class="stat-label">Total Classes</div>
                </div>
                
                <div class="stat-card success">
                    <div class="stat-icon">✅</div>
                    <div class="stat-value"><?php echo $overall_stats['present_count']; ?></div>
                    <div class="stat-label">Classes Attended</div>
                </div>
                
                <div class="stat-card danger">
                    <div class="stat-icon">❌</div>
                    <div class="stat-value"><?php echo $overall_stats['absent_count']; ?></div>
                    <div class="stat-label">Classes Missed</div>
                </div>
            </div>
            
            <div class="charts-grid">
                <div class="chart-card">
                    <h3>📈 Monthly Attendance Trend</h3>
                    <div class="chart-container">
                        <canvas id="monthlyChart"></canvas>
                    </div>
                </div>
                
                <div class="chart-card">
                    <h3>📚 Subject-wise Performance</h3>
                    <div class="chart-container">
                        <canvas id="subjectChart"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="subject-table">
                <h3>📋 Detailed Subject-wise Analysis</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Code</th>
                            <th>Total Classes</th>
                            <th>Present</th>
                            <th>Percentage</th>
                            <th>Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php mysqli_data_seek($subject_stats, 0); ?>
                        <?php while($subject = mysqli_fetch_assoc($subject_stats)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                            <td><?php echo htmlspecialchars($subject['subject_code']); ?></td>
                            <td><?php echo $subject['total_classes']; ?></td>
                            <td><?php echo $subject['present_count']; ?></td>
                            <td><strong><?php echo $subject['percentage']; ?>%</strong></td>
                            <td>
                                <div class="progress-bar">
                                    <div class="progress-fill <?php echo $subject['percentage'] >= 75 ? 'success' : ($subject['percentage'] >= 60 ? 'warning' : 'danger'); ?>" 
                                         style="width: <?php echo $subject['percentage']; ?>%"></div>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function toggleMobileMenu() {
            document.querySelector('.sidebar').classList.toggle('active');
            document.querySelector('.sidebar-overlay').classList.toggle('active');
        }
        
        // Monthly Trend Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($months_array); ?>,
                datasets: [{
                    label: 'Attendance %',
                    data: <?php echo json_encode($monthly_percentages); ?>,
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    }
                }
            }
        });
        
        // Subject Chart
        const subjectCtx = document.getElementById('subjectChart').getContext('2d');
        new Chart(subjectCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($subject_names); ?>,
                datasets: [{
                    label: 'Attendance %',
                    data: <?php echo json_encode($subject_percentages); ?>,
                    backgroundColor: <?php echo json_encode($subject_colors); ?>,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
