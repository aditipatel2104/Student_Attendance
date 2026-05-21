<?php
session_start();
include "../backend/db.php";

error_reporting(E_ERROR | E_PARSE);

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff'){
    header("location: ../login.php");
    exit;
}

// Get date range (default: last 30 days)
$end_date = date('Y-m-d');
$start_date = date('Y-m-d', strtotime('-30 days'));

if(isset($_GET['start_date']) && isset($_GET['end_date'])){
    $start_date = $_GET['start_date'];
    $end_date = $_GET['end_date'];
}

// Overall Statistics
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role='student'"))['count'];
$total_subjects = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM subjects"))['count'];

// Attendance statistics for date range
$attendance_stats = mysqli_query($conn, "
    SELECT 
        DATE(date) as attendance_date,
        COUNT(*) as total_marked,
        SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present_count,
        SUM(CASE WHEN status='Absent' THEN 1 ELSE 0 END) as absent_count
    FROM attendance 
    WHERE date BETWEEN '$start_date' AND '$end_date'
    GROUP BY DATE(date)
    ORDER BY date ASC
");

// Subject-wise attendance
$subject_stats = mysqli_query($conn, "
    SELECT 
        s.subject_name,
        s.subject_code,
        COUNT(a.id) as total_records,
        SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) as present_count,
        ROUND((SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) / COUNT(a.id)) * 100, 2) as percentage
    FROM subjects s
    LEFT JOIN attendance a ON s.id = a.subject_id AND a.date BETWEEN '$start_date' AND '$end_date'
    GROUP BY s.id
    ORDER BY percentage DESC
");

// Low attendance students (< 75%)
$low_attendance = mysqli_query($conn, "
    SELECT 
        u.id,
        u.name,
        u.email,
        COUNT(a.id) as total_classes,
        SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) as present_count,
        ROUND((SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) / COUNT(a.id)) * 100, 2) as percentage
    FROM users u
    LEFT JOIN attendance a ON u.id = a.user_id AND a.date BETWEEN '$start_date' AND '$end_date'
    WHERE u.role = 'student'
    GROUP BY u.id
    HAVING percentage < 75 AND total_classes > 0
    ORDER BY percentage ASC
    LIMIT 10
");

// Monthly trend (last 6 months)
$monthly_trend = mysqli_query($conn, "
    SELECT 
        DATE_FORMAT(date, '%Y-%m') as month,
        COUNT(*) as total_records,
        SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present_count,
        ROUND((SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as percentage
    FROM attendance
    WHERE date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(date, '%Y-%m')
    ORDER BY month ASC
");

// Top performers (> 90%)
$top_performers = mysqli_query($conn, "
    SELECT 
        u.id,
        u.name,
        u.email,
        COUNT(a.id) as total_classes,
        SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) as present_count,
        ROUND((SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) / COUNT(a.id)) * 100, 2) as percentage
    FROM users u
    LEFT JOIN attendance a ON u.id = a.user_id AND a.date BETWEEN '$start_date' AND '$end_date'
    WHERE u.role = 'student'
    GROUP BY u.id
    HAVING percentage >= 90 AND total_classes > 0
    ORDER BY percentage DESC
    LIMIT 10
");

// Prepare data for charts
$dates_array = [];
$present_array = [];
$absent_array = [];
while($row = mysqli_fetch_assoc($attendance_stats)){
    $dates_array[] = date('M d', strtotime($row['attendance_date']));
    $present_array[] = $row['present_count'];
    $absent_array[] = $row['absent_count'];
}

mysqli_data_seek($subject_stats, 0);
$subject_names = [];
$subject_percentages = [];
while($row = mysqli_fetch_assoc($subject_stats)){
    $subject_names[] = $row['subject_code'];
    $subject_percentages[] = $row['percentage'];
}

mysqli_data_seek($monthly_trend, 0);
$months_array = [];
$monthly_percentages = [];
while($row = mysqli_fetch_assoc($monthly_trend)){
    $months_array[] = date('M Y', strtotime($row['month'] . '-01'));
    $monthly_percentages[] = $row['percentage'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance Analytics - P.P. Savani University</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <style>
        .analytics-container {
            max-width: 1400px;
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
            font-size: 32px;
        }
        
        .date-filter {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        
        .date-filter form {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .date-filter input {
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .date-filter button {
            padding: 10px 25px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }
        
        .date-filter button:hover {
            background: #5568d3;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            border-left: 4px solid #667eea;
        }
        
        .stat-card.warning {
            border-left-color: #ffc107;
        }
        
        .stat-card.success {
            border-left-color: #28a745;
        }
        
        .stat-card.danger {
            border-left-color: #dc3545;
        }
        
        .stat-icon {
            font-size: 36px;
            margin-bottom: 10px;
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin: 10px 0;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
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
        
        .full-width-chart {
            grid-column: 1 / -1;
        }
        
        .students-table {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            margin-bottom: 25px;
        }
        
        .students-table h3 {
            margin: 0 0 20px 0;
            color: #333;
        }
        
        .students-table table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .students-table th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
        }
        
        .students-table td {
            padding: 12px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .students-table tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }
        
        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }
        
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        
        @media (max-width: 768px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
            
            .date-filter form {
                flex-direction: column;
                align-items: stretch;
            }
            
            .students-table {
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">☰</button>
    <div class="sidebar-overlay" onclick="toggleMobileMenu()"></div>
    
    <div class="sidebar">
        <h2>Admin Portal</h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="analytics_dashboard.php" class="active">📈 Analytics</a>
        <a href="manage_announcements.php">📢 Announcements</a>
        <a href="scan_student_qr.php">📱 Scan Student QR</a>
        <a href="qr_attendance.php">QR Sessions</a>
        <a href="qr_attendance_logs.php">QR Logs</a>
        <a href="students.php">👥 Students</a>
        <a href="manage_subjects.php">📚 Subjects</a>
        <a href="mark_attendance.php">✓ Mark Attendance</a>
        <a href="attendance_report.php">📋 Reports</a>
        <a href="subject_wise_report.php">📊 Subject Reports</a>
        <a href="student_percentage.php">📈 Percentages</a>
        <a href="manage_leaves.php">📝 Leaves</a>
        <a href="manage_university_info.php">🏛️ University Info</a>
        <a href="manage_parent_info.php">👪 Parent Info</a>
        <a href="database_backup.php">💾 Backup</a>
        <a href="../logout.php">🚪 Logout</a>
    </div>

    <div class="main">
        <div class="analytics-container">
            <div class="page-header">
                <h1>📈 Attendance Analytics Dashboard</h1>
                <p style="margin: 0; opacity: 0.9;">Visual insights and trend analysis</p>
            </div>
            
            <div class="date-filter">
                <form method="GET">
                    <label>From:</label>
                    <input type="date" name="start_date" value="<?php echo $start_date; ?>" required>
                    <label>To:</label>
                    <input type="date" name="end_date" value="<?php echo $end_date; ?>" required>
                    <button type="submit">📅 Apply Filter</button>
                    <a href="analytics_dashboard.php" style="padding: 10px 25px; background: #6c757d; color: white; text-decoration: none; border-radius: 6px;">Reset</a>
                </form>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-value"><?php echo $total_students; ?></div>
                    <div class="stat-label">Total Students</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">📚</div>
                    <div class="stat-value"><?php echo $total_subjects; ?></div>
                    <div class="stat-label">Total Subjects</div>
                </div>
                
                <div class="stat-card danger">
                    <div class="stat-icon">⚠️</div>
                    <div class="stat-value"><?php echo mysqli_num_rows($low_attendance); ?></div>
                    <div class="stat-label">Low Attendance (&lt;75%)</div>
                </div>
                
                <div class="stat-card success">
                    <div class="stat-icon">⭐</div>
                    <div class="stat-value"><?php echo mysqli_num_rows($top_performers); ?></div>
                    <div class="stat-label">Top Performers (&gt;90%)</div>
                </div>
            </div>
            
            <div class="charts-grid">
                <div class="chart-card full-width-chart">
                    <h3>📊 Daily Attendance Trend (Last 30 Days)</h3>
                    <div class="chart-container">
                        <canvas id="dailyTrendChart"></canvas>
                    </div>
                </div>
                
                <div class="chart-card">
                    <h3>📈 Monthly Attendance Trend (Last 6 Months)</h3>
                    <div class="chart-container">
                        <canvas id="monthlyTrendChart"></canvas>
                    </div>
                </div>
                
                <div class="chart-card">
                    <h3>📚 Subject-wise Attendance</h3>
                    <div class="chart-container">
                        <canvas id="subjectChart"></canvas>
                    </div>
                </div>
            </div>
            
            <?php mysqli_data_seek($low_attendance, 0); ?>
            <?php if(mysqli_num_rows($low_attendance) > 0): ?>
            <div class="students-table">
                <h3>⚠️ Students with Low Attendance (&lt;75%)</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Total Classes</th>
                            <th>Present</th>
                            <th>Percentage</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($student = mysqli_fetch_assoc($low_attendance)): ?>
                        <tr>
                            <td>#<?php echo $student['id']; ?></td>
                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                            <td><?php echo htmlspecialchars($student['email']); ?></td>
                            <td><?php echo $student['total_classes']; ?></td>
                            <td><?php echo $student['present_count']; ?></td>
                            <td><strong><?php echo $student['percentage']; ?>%</strong></td>
                            <td>
                                <?php if($student['percentage'] < 60): ?>
                                    <span class="badge badge-danger">Critical</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Warning</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
            
            <?php mysqli_data_seek($top_performers, 0); ?>
            <?php if(mysqli_num_rows($top_performers) > 0): ?>
            <div class="students-table">
                <h3>⭐ Top Performing Students (&gt;90%)</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Total Classes</th>
                            <th>Present</th>
                            <th>Percentage</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($student = mysqli_fetch_assoc($top_performers)): ?>
                        <tr>
                            <td>#<?php echo $student['id']; ?></td>
                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                            <td><?php echo htmlspecialchars($student['email']); ?></td>
                            <td><?php echo $student['total_classes']; ?></td>
                            <td><?php echo $student['present_count']; ?></td>
                            <td><strong><?php echo $student['percentage']; ?>%</strong></td>
                            <td><span class="badge badge-success">Excellent</span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function toggleMobileMenu() {
            document.querySelector('.sidebar').classList.toggle('active');
            document.querySelector('.sidebar-overlay').classList.toggle('active');
        }
        
        // Daily Trend Chart
        const dailyCtx = document.getElementById('dailyTrendChart').getContext('2d');
        new Chart(dailyCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($dates_array); ?>,
                datasets: [{
                    label: 'Present',
                    data: <?php echo json_encode($present_array); ?>,
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Absent',
                    data: <?php echo json_encode($absent_array); ?>,
                    borderColor: '#dc3545',
                    backgroundColor: 'rgba(220, 53, 69, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        
        // Monthly Trend Chart
        const monthlyCtx = document.getElementById('monthlyTrendChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($months_array); ?>,
                datasets: [{
                    label: 'Attendance %',
                    data: <?php echo json_encode($monthly_percentages); ?>,
                    backgroundColor: 'rgba(102, 126, 234, 0.8)',
                    borderColor: '#667eea',
                    borderWidth: 2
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
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($subject_names); ?>,
                datasets: [{
                    data: <?php echo json_encode($subject_percentages); ?>,
                    backgroundColor: [
                        '#667eea',
                        '#764ba2',
                        '#f093fb',
                        '#4facfe',
                        '#43e97b',
                        '#fa709a',
                        '#fee140',
                        '#30cfd0'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                    }
                }
            }
        });
    </script>
</body>
</html>
