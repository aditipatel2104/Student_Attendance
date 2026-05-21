<?php
session_start();
include "../backend/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff'){
    header("location: ../login.php");
    exit;
}

// Create backups directory if it doesn't exist
$backup_dir = '../backups/';
if (!file_exists($backup_dir)) {
    mkdir($backup_dir, 0755, true);
}

// Handle backup action
if(isset($_POST['create_backup'])){
    // Redirect to PHP-based backup script
    header("Location: ../backend/create_backup.php");
    exit;
}

// Check for session messages
if(isset($_SESSION['success'])){
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
if(isset($_SESSION['error'])){
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

// Handle delete backup
if(isset($_GET['delete'])){
    $file = basename($_GET['delete']);
    $file_path = $backup_dir . $file;
    
    if(file_exists($file_path) && unlink($file_path)){
        $success = "Backup deleted successfully!";
    } else {
        $error = "Failed to delete backup.";
    }
}

// Get list of backups
$backups = array();
if(is_dir($backup_dir)){
    $files = scandir($backup_dir);
    foreach($files as $file){
        if($file != '.' && $file != '..' && pathinfo($file, PATHINFO_EXTENSION) == 'sql'){
            $backups[] = array(
                'name' => $file,
                'size' => filesize($backup_dir . $file),
                'date' => filemtime($backup_dir . $file)
            );
        }
    }
    // Sort by date, newest first
    usort($backups, function($a, $b) {
        return $b['date'] - $a['date'];
    });
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Backup - P.P. Savani University</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    <style>
        body {
            margin: 0;
            padding: 0;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
            background: #f5f6fa;
        }
        
        .mobile-menu-btn {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1001;
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 20px;
        }
        
        .backup-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .backup-header {
            background: white;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .backup-header h1 {
            margin: 0;
            color: #333;
        }
        
        .btn-create-backup {
            background: #28a745;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            font-size: 15px;
        }
        
        .btn-create-backup:hover {
            background: #218838;
        }
        
        .info-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        
        .info-card h3 {
            margin: 0 0 10px 0;
            color: #6c757d;
            font-size: 14px;
            font-weight: 600;
        }
        
        .info-card p {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            color: #333;
        }
        
        .backups-list {
            background: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        
        .backups-list h2 {
            margin: 0 0 20px 0;
            color: #333;
        }
        
        .backup-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border: 1px solid #e9ecef;
            border-radius: 6px;
            margin-bottom: 10px;
        }
        
        .backup-info {
            flex: 1;
        }
        
        .backup-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        
        .backup-meta {
            font-size: 13px;
            color: #6c757d;
        }
        
        .backup-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-download {
            background: #007bff;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
        
        .instructions {
            background: #e7f3ff;
            border-left: 4px solid #007bff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 25px;
        }
        
        .instructions h3 {
            margin: 0 0 10px 0;
            color: #004085;
        }
        
        .instructions ul {
            margin: 10px 0 0 20px;
            color: #004085;
        }
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 70px 20px 20px 20px;
            }
            .mobile-menu-btn {
                display: block;
            }
            .info-cards {
                grid-template-columns: 1fr;
            }
            .backup-header {
                flex-direction: column;
                gap: 15px;
            }
            .backup-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Portal</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_announcements.php">Announcements</a>
        <a href="manage_university_info.php">University Info</a>
        <a href="manage_subjects.php">Manage Subjects</a>
        <a href="mark_attendance.php">Mark Attendance</a>
        <a href="students.php">Students</a>
        <a href="manage_parent_info.php">Parent Info</a>
        <a href="database_backup.php" class="active">Database Backup</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main-content">
        <div class="mobile-menu-btn" onclick="toggleSidebar()">☰</div>
        
        <div class="backup-container">
            <div class="backup-header">
                <h1>💾 Database Backup & Restore</h1>
                <form method="POST" style="margin: 0;">
                    <button type="submit" name="create_backup" class="btn-create-backup">
                        ➕ Create New Backup
                    </button>
                </form>
            </div>
            
            <?php if(isset($success)): ?>
                <div class="alert alert-success">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-error">❌ <?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="instructions">
                <h3>📋 Instructions</h3>
                <ul>
                    <li><strong>Create Backup:</strong> Click "Create New Backup" to save current database</li>
                    <li><strong>Download:</strong> Download backup files to your computer for safekeeping</li>
                    <li><strong>Restore:</strong> Use phpMyAdmin or MySQL command line to restore backups</li>
                    <li><strong>Automatic:</strong> Backups are stored in the 'backups' folder</li>
                </ul>
            </div>
            
            <div class="info-cards">
                <div class="info-card">
                    <h3>Total Backups</h3>
                    <p><?php echo count($backups); ?></p>
                </div>
                <div class="info-card">
                    <h3>Total Size</h3>
                    <p><?php 
                        $total_size = 0;
                        foreach($backups as $backup) {
                            $total_size += $backup['size'];
                        }
                        echo number_format($total_size / 1024 / 1024, 2) . ' MB';
                    ?></p>
                </div>
                <div class="info-card">
                    <h3>Last Backup</h3>
                    <p><?php 
                        if(count($backups) > 0) {
                            echo date('M d, Y', $backups[0]['date']);
                        } else {
                            echo 'Never';
                        }
                    ?></p>
                </div>
            </div>
            
            <div class="backups-list">
                <h2>📂 Available Backups</h2>
                
                <?php if(count($backups) > 0): ?>
                    <?php foreach($backups as $backup): ?>
                        <div class="backup-item">
                            <div class="backup-info">
                                <div class="backup-name">📄 <?php echo htmlspecialchars($backup['name']); ?></div>
                                <div class="backup-meta">
                                    📅 <?php echo date('F d, Y - h:i A', $backup['date']); ?> | 
                                    💾 <?php echo number_format($backup['size'] / 1024, 2); ?> KB
                                </div>
                            </div>
                            <div class="backup-actions">
                                <a href="../backups/<?php echo $backup['name']; ?>" class="btn-download" download>
                                    ⬇️ Download
                                </a>
                                <button onclick="if(confirm('Are you sure you want to delete this backup?')) window.location.href='?delete=<?php echo $backup['name']; ?>'" class="btn-delete">
                                    🗑️ Delete
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <p>📭 No backups found. Create your first backup now!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }
    </script>
</body>
</html>
