<?php
session_start();
include "../backend/db.php";

if(!isset($_SESSION['parent_email'])){
    header("Location: login.php");
    exit;
}

$parent_email = $_SESSION['parent_email'];

// Get children
$children_query = "SELECT id, name FROM users WHERE parent_email = '$parent_email' AND role = 'student' ORDER BY name";
$children_result = mysqli_query($conn, $children_query);

$selected_student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;
if($selected_student_id == 0 && mysqli_num_rows($children_result) == 1) {
    $first_child = mysqli_fetch_assoc($children_result);
    $selected_student_id = $first_child['id'];
}

// Get leave applications
$leave_records = [];
if($selected_student_id > 0) {
    $query = "SELECT * FROM leaves WHERE user_id = $selected_student_id ORDER BY created_at DESC";
    $result = mysqli_query($conn, $query);
    while($row = mysqli_fetch_assoc($result)) {
        $leave_records[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Applications - Parent Portal</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
</head>

<body>
    <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">☰</button>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleMobileMenu()"></div>
    
    <div class="sidebar" id="sidebar">
        <h2>Parent Portal</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="attendance.php">Attendance Details</a>
        <a href="leaves.php" class="active">Leave Applications</a>
        <a href="announcements.php">Announcements</a>
        <a href="profile.php">Child Profile</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">
        <h1>📝 Leave Applications</h1>
        
        <div class="card" style="margin-bottom: 25px;">
            <h3>Select Child</h3>
            <form method="GET" style="display: grid; grid-template-columns: 1fr auto; gap: 15px; align-items: end;">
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
                <button type="submit" class="btn btn-primary">View</button>
            </form>
        </div>

        <?php if($selected_student_id > 0): ?>
            <?php if(count($leave_records) > 0): ?>
                <div style="display: grid; gap: 15px;">
                    <?php foreach($leave_records as $leave): ?>
                        <div class="card" style="border-left: 4px solid <?= $leave['status'] == 'Approved' ? '#28a745' : ($leave['status'] == 'Pending' ? '#ffc107' : '#dc3545') ?>;">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                                <div>
                                    <h3 style="margin: 0 0 5px 0;">Leave Application</h3>
                                    <p style="color: #6c757d; font-size: 13px; margin: 0;">
                                        Applied on: <?= date('d M Y', strtotime($leave['created_at'])) ?>
                                    </p>
                                </div>
                                <span style="padding: 6px 14px; border-radius: 15px; font-size: 12px; font-weight: 600;
                                             background: <?= $leave['status'] == 'Approved' ? '#d4edda' : ($leave['status'] == 'Pending' ? '#fff3cd' : '#f8d7da') ?>;
                                             color: <?= $leave['status'] == 'Approved' ? '#155724' : ($leave['status'] == 'Pending' ? '#856404' : '#721c24') ?>;">
                                    <?= $leave['status'] == 'Approved' ? '✅ Approved' : ($leave['status'] == 'Pending' ? '⏳ Pending' : '❌ Rejected') ?>
                                </span>
                            </div>
                            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 15px;">
                                <div>
                                    <strong>From Date:</strong><br>
                                    <?= date('d M Y', strtotime($leave['from_date'])) ?>
                                </div>
                                <div>
                                    <strong>To Date:</strong><br>
                                    <?= date('d M Y', strtotime($leave['to_date'])) ?>
                                </div>
                            </div>
                            <div>
                                <strong>Reason:</strong><br>
                                <p style="margin: 5px 0 0 0; color: #495057;">
                                    <?= nl2br(htmlspecialchars($leave['reason'])) ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="card" style="text-align: center; padding: 60px 20px;">
                    <div style="font-size: 60px; margin-bottom: 20px;">📝</div>
                    <h3>No Leave Applications</h3>
                    <p style="color: #6c757d;">No leave applications found for this student.</p>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="card" style="text-align: center; padding: 60px 20px;">
                <div style="font-size: 60px; margin-bottom: 20px;">👆</div>
                <h3>Select a Child</h3>
                <p style="color: #6c757d;">Please select a child to view leave applications.</p>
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
