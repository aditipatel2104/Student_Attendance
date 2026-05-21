<?php
session_start();
include "../backend/db.php";

if(!isset($_SESSION['parent_email'])){
    header("Location: login.php");
    exit;
}

$parent_email = $_SESSION['parent_email'];
$parent_name = $_SESSION['parent_name'];

// Get children
$children_query = "SELECT id, name FROM users WHERE parent_email = '$parent_email' AND role = 'student' ORDER BY name";
$children_result = mysqli_query($conn, $children_query);

$selected_student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;
if($selected_student_id == 0 && mysqli_num_rows($children_result) == 1) {
    $first_child = mysqli_fetch_assoc($children_result);
    $selected_student_id = $first_child['id'];
}

// Get attendance records
$attendance_records = [];
if($selected_student_id > 0) {
    $month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
    
    $query = "SELECT a.*, s.subject_name, s.subject_code 
              FROM attendance a
              LEFT JOIN subjects s ON a.subject_id = s.id
              WHERE a.user_id = $selected_student_id 
              AND DATE_FORMAT(a.date, '%Y-%m') = '$month'
              ORDER BY a.date DESC, s.subject_name";
    
    $result = mysqli_query($conn, $query);
    while($row = mysqli_fetch_assoc($result)) {
        $attendance_records[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Details - Parent Portal</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
</head>

<body>
    <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">☰</button>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleMobileMenu()"></div>
    
    <div class="sidebar" id="sidebar">
        <h2>Parent Portal</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="attendance.php" class="active">Attendance Details</a>
        <a href="leaves.php">Leave Applications</a>
        <a href="announcements.php">Announcements</a>
        <a href="profile.php">Child Profile</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">
        <h1>📊 Attendance Details</h1>
        
        <div class="card" style="margin-bottom: 25px;">
            <h3>Select Child & Month</h3>
            <form method="GET" style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 15px; align-items: end;">
                <div class="form-group" style="margin: 0;">
                    <label>Child</label>
                    <select name="student_id" class="form-control" required>
                        <option value="">Select Child</option>
                        <?php 
                        mysqli_data_seek($children_result, 0);
                        while($child = mysqli_fetch_assoc($children_result)): 
                        ?>
                            <option value="<?= $child['id'] ?>" <?= $selected_student_id == $child['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($child['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group" style="margin: 0;">
                    <label>Month</label>
                    <input type="month" name="month" class="form-control" value="<?= isset($_GET['month']) ? $_GET['month'] : date('Y-m') ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">View</button>
            </form>
        </div>

        <?php if($selected_student_id > 0): ?>
            <?php if(count($attendance_records) > 0): ?>
                <div class="card">
                    <h3>Attendance Records</h3>
                    <div style="overflow-x: auto;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Subject</th>
                                    <th>Code</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($attendance_records as $record): ?>
                                    <tr>
                                        <td><?= date('d M Y', strtotime($record['date'])) ?></td>
                                        <td><?= htmlspecialchars($record['subject_name'] ?: 'N/A') ?></td>
                                        <td><?= htmlspecialchars($record['subject_code'] ?: 'N/A') ?></td>
                                        <td>
                                            <span style="padding: 5px 12px; border-radius: 15px; font-size: 12px; font-weight: 600; 
                                                         background: <?= $record['status'] == 'Present' ? '#d4edda' : '#f8d7da' ?>; 
                                                         color: <?= $record['status'] == 'Present' ? '#155724' : '#721c24' ?>;">
                                                <?= $record['status'] == 'Present' ? '✅ Present' : '❌ Absent' ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <div class="card" style="text-align: center; padding: 60px 20px;">
                    <div style="font-size: 60px; margin-bottom: 20px;">📅</div>
                    <h3>No Records Found</h3>
                    <p style="color: #6c757d;">No attendance records for the selected month.</p>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="card" style="text-align: center; padding: 60px 20px;">
                <div style="font-size: 60px; margin-bottom: 20px;">👆</div>
                <h3>Select a Child</h3>
                <p style="color: #6c757d;">Please select a child to view attendance details.</p>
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
