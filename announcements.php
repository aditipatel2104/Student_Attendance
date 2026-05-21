<?php
session_start();
include "../backend/db.php";

if(!isset($_SESSION['parent_email'])){
    header("Location: login.php");
    exit;
}

$announcements = mysqli_query($conn, "SELECT * FROM announcements 
                                       WHERE is_active = 1 
                                       AND target_audience IN ('All', 'Students')
                                       AND (expires_at IS NULL OR expires_at > NOW())
                                       ORDER BY 
                                       CASE priority 
                                           WHEN 'High' THEN 1
                                           WHEN 'Medium' THEN 2
                                           WHEN 'Low' THEN 3
                                       END,
                                       created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements - Parent Portal</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    <style>
        .announcement-card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            border-left: 4px solid #28a745;
        }
        .announcement-card.urgent { border-left-color: #dc3545; background: #fff5f5; }
        .announcement-card.high { border-left-color: #ffc107; background: #fffef5; }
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
        <a href="announcements.php" class="active">Announcements</a>
        <a href="profile.php">Child Profile</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">
        <h1>📢 Announcements</h1>
        <p style="color: #6c757d; margin-bottom: 25px;">Stay updated with university announcements</p>

        <?php if(mysqli_num_rows($announcements) > 0): ?>
            <?php while($ann = mysqli_fetch_assoc($announcements)): ?>
                <div class="announcement-card <?= strtolower($ann['priority']) ?>">
                    <h3 style="margin: 0 0 10px 0; font-size: 20px;">
                        <?php if($ann['category'] == 'Urgent'): ?>🚨<?php endif; ?>
                        <?= htmlspecialchars($ann['title']) ?>
                    </h3>
                    <div style="display: flex; gap: 15px; margin-bottom: 15px; font-size: 13px; color: #6c757d;">
                        <span>📅 <?= date('d M Y', strtotime($ann['created_at'])) ?></span>
                        <span>🕐 <?= date('h:i A', strtotime($ann['created_at'])) ?></span>
                        <span style="padding: 4px 10px; border-radius: 12px; font-weight: 600; 
                                     background: <?= $ann['category'] == 'Urgent' ? '#f8d7da' : '#e2e3e5' ?>; 
                                     color: <?= $ann['category'] == 'Urgent' ? '#721c24' : '#383d41' ?>;">
                            <?= $ann['category'] ?>
                        </span>
                    </div>
                    <p style="margin: 0; color: #495057; line-height: 1.6;">
                        <?= nl2br(htmlspecialchars($ann['content'])) ?>
                    </p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="card" style="text-align: center; padding: 60px 20px;">
                <div style="font-size: 60px; margin-bottom: 20px;">📢</div>
                <h3>No Announcements</h3>
                <p style="color: #6c757d;">There are no active announcements at the moment.</p>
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
