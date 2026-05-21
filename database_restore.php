<?php
session_start();
include "../backend/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff'){
    header("location: ../login.php");
    exit;
}

$backup_dir = '../backups/';

// Handle restore action
if(isset($_POST['restore_backup'])){
    $backup_file = basename($_POST['backup_file']);
    $backup_path = $backup_dir . $backup_file;
    
    if(!file_exists($backup_path)){
        $error = "Backup file not found!";
    } else {
        // Database credentials
        $host = 'localhost';
        $user = 'root';
        $pass = '';
        $dbname = 'student_portal';
        
        // Restore using mysql command
        $command = "mysql --host=$host --user=$user --password=$pass $dbname < $backup_path";
        
        // For Windows without password
        if(empty($pass)){
            $command = "mysql --host=$host --user=$user $dbname < $backup_path";
        }
        
        exec($command, $output, $result);
        
        if($result == 0){
            $success = "Database restored successfully from: $backup_file";
        } else {
            $error = "Failed to restore database. Make sure mysql is in your PATH.";
        }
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
    usort($backups, function($a, $b) {
        return $b['date'] - $a['date'];
    });
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Restore - P.P. Savani University</title>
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
        
        .restore-container {
            max-width: 900px;
            margin: 0 auto;
        }
        
        .warning-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 25px;
        }
        
        .warning-box h3 {
            margin: 0 0 10px 0;
            color: #856404;
        }
        
        .warning-box ul {
            margin: 10px 0 0 20px;
            color: #856404;
        }
        
        .restore-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        
        .restore-card h2 {
            margin: 0 0 20px 0;
            color: #333;
        }
        
        .backup-select {
            margin-bottom: 20px;
        }
        
        .backup-select label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        .backup-select select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 6px;
            font-size: 15px;
        }
        
        .btn-restore {
            background: #dc3545;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            font-size: 15px;
        }
        
        .btn-restore:hover {
            background: #c82333;
        }
        
        .btn-back {
            background: #6c757d;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            font-size: 15px;
            text-decoration: none;
            display: inline-block;
            margin-left: 10px;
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
        <a href="database_backup.php">Database Backup</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main-content">
        <div class="restore-container">
            <h1>🔄 Restore Database</h1>
            
            <?php if(isset($success)): ?>
                <div class="alert alert-success">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-error">❌ <?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="warning-box">
                <h3>⚠️ Warning: Read Before Restoring</h3>
                <ul>
                    <li><strong>All current data will be replaced</strong> with the backup data</li>
                    <li>This action <strong>cannot be undone</strong></li>
                    <li>Create a backup of current data before restoring</li>
                    <li>Make sure you select the correct backup file</li>
                    <li>All users will be logged out after restore</li>
                </ul>
            </div>
            
            <div class="restore-card">
                <h2>Select Backup to Restore</h2>
                
                <?php if(count($backups) > 0): ?>
                    <form method="POST" onsubmit="return confirm('⚠️ WARNING: This will replace ALL current data with the backup. Are you absolutely sure?');">
                        <div class="backup-select">
                            <label>Choose Backup File:</label>
                            <select name="backup_file" required>
                                <option value="">-- Select a backup --</option>
                                <?php foreach($backups as $backup): ?>
                                    <option value="<?php echo htmlspecialchars($backup['name']); ?>">
                                        <?php echo htmlspecialchars($backup['name']); ?> 
                                        (<?php echo date('M d, Y - h:i A', $backup['date']); ?> - 
                                        <?php echo number_format($backup['size'] / 1024, 2); ?> KB)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <button type="submit" name="restore_backup" class="btn-restore">
                            🔄 Restore Database
                        </button>
                        <a href="database_backup.php" class="btn-back">← Back to Backups</a>
                    </form>
                <?php else: ?>
                    <p style="color: #6c757d;">No backup files found. Please create a backup first.</p>
                    <a href="database_backup.php" class="btn-back">← Back to Backups</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
