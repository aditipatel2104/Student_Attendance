<?php
session_start();
include "../backend/db.php";

if(!isset($_SESSION['parent_email'])){
    header("Location: login.php");
    exit;
}

$parent_email = $_SESSION['parent_email'];

// Get children
$children_query = "SELECT * FROM users WHERE parent_email = '$parent_email' AND role = 'student' ORDER BY name";
$children_result = mysqli_query($conn, $children_query);

$selected_student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;
if($selected_student_id == 0 && mysqli_num_rows($children_result) == 1) {
    $first_child = mysqli_fetch_assoc($children_result);
    $selected_student_id = $first_child['id'];
}

$student_data = null;
if($selected_student_id > 0) {
    $student_query = mysqli_query($conn, "SELECT * FROM users WHERE id = $selected_student_id AND parent_email = '$parent_email'");
    $student_data = mysqli_fetch_assoc($student_query);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Child Profile - Parent Portal</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    <style>
        .profile-header {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 40px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 30px;
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            background: white;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            font-weight: 700;
            color: #28a745;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .info-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .info-item label {
            font-weight: 600;
            color: #6c757d;
            font-size: 13px;
            display: block;
            margin-bottom: 5px;
        }
        .info-item .value {
            color: #333;
            font-size: 16px;
        }
    </style>
</head>

<body>
    <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">☰</button>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleMobileMenu()"></div>
    
    <div class="sidebar" id="sidebar">
        <h2>Parent Portal</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="attendance.php">Attendance Details</a>
        <a href="leaves.php">Leave Applications</a>
        <a href="announcements.php">Announcements</a>
        <a href="profile.php" class="active">Child Profile</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">
        <h1>👤 Child Profile</h1>
        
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

        <?php if($student_data): ?>
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php if(!empty($student_data['profile_photo']) && file_exists("../" . $student_data['profile_photo'])): ?>
                        <img src="../<?= htmlspecialchars($student_data['profile_photo']) ?>" alt="Profile">
                    <?php else: ?>
                        <?= strtoupper(substr($student_data['name'], 0, 1)) ?>
                    <?php endif; ?>
                </div>
                <h2 style="margin: 0 0 5px 0; color: white;"><?= htmlspecialchars($student_data['name']) ?></h2>
                <p style="margin: 0; color: rgba(255,255,255,0.9);">Student Profile</p>
            </div>

            <div class="card">
                <h3>Personal Information</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Full Name</label>
                        <div class="value"><?= htmlspecialchars($student_data['name']) ?></div>
                    </div>
                    <div class="info-item">
                        <label>Email</label>
                        <div class="value"><?= htmlspecialchars($student_data['email']) ?></div>
                    </div>
                    <div class="info-item">
                        <label>Username</label>
                        <div class="value"><?= htmlspecialchars($student_data['username']) ?></div>
                    </div>
                    <div class="info-item">
                        <label>Role</label>
                        <div class="value"><?= ucfirst($student_data['role']) ?></div>
                    </div>
                </div>
            </div>

            <div class="card" style="margin-top: 20px;">
                <h3>Parent Information</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Parent Name</label>
                        <div class="value"><?= htmlspecialchars($student_data['parent_name'] ?: 'Not Set') ?></div>
                    </div>
                    <div class="info-item">
                        <label>Parent Email</label>
                        <div class="value"><?= htmlspecialchars($student_data['parent_email'] ?: 'Not Set') ?></div>
                    </div>
                    <div class="info-item">
                        <label>Parent Phone</label>
                        <div class="value"><?= htmlspecialchars($student_data['parent_phone'] ?: 'Not Set') ?></div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <div class="card" style="text-align: center; padding: 60px 20px;">
                <div style="font-size: 60px; margin-bottom: 20px;">👆</div>
                <h3>Select a Child</h3>
                <p style="color: #6c757d;">Please select a child to view their profile.</p>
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
