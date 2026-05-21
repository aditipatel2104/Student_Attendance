<?php
session_start();
include "../backend/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff'){
    header("location: ../login.php");
    exit;
}

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])){
    if($_POST['action'] == 'add'){
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $content = mysqli_real_escape_string($conn, $_POST['content']);
        $category = mysqli_real_escape_string($conn, $_POST['category']);
        $priority = mysqli_real_escape_string($conn, $_POST['priority']);
        $target = mysqli_real_escape_string($conn, $_POST['target_audience']);
        $expires = !empty($_POST['expires_at']) ? "'" . mysqli_real_escape_string($conn, $_POST['expires_at']) . "'" : "NULL";
        $created_by = $_SESSION['user_id'];
        
        $query = "INSERT INTO announcements (title, content, category, priority, target_audience, created_by, expires_at) 
                  VALUES ('$title', '$content', '$category', '$priority', '$target', $created_by, $expires)";
        
        if(mysqli_query($conn, $query)){
            $success = "Announcement created successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    } elseif($_POST['action'] == 'delete'){
        $id = intval($_POST['id']);
        mysqli_query($conn, "DELETE FROM announcements WHERE id = $id");
        $success = "Announcement deleted successfully!";
    } elseif($_POST['action'] == 'toggle'){
        $id = intval($_POST['id']);
        $status = intval($_POST['status']);
        mysqli_query($conn, "UPDATE announcements SET is_active = $status WHERE id = $id");
        $success = "Announcement status updated!";
    }
}

$announcements = mysqli_query($conn, "SELECT a.*, u.name as creator_name FROM announcements a 
                                       LEFT JOIN users u ON a.created_by = u.id 
                                       ORDER BY a.created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Announcements - P.P. Savani University</title>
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
        
        .announcements-container { 
            max-width: 1200px; 
            margin: 0 auto; 
        }
        
        .add-announcement-card {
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
        .form-group input, .form-group select, .form-group textarea {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }
        .form-group textarea { resize: vertical; min-height: 100px; }
        .announcement-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            border-left: 4px solid #007bff;
        }
        .announcement-card.urgent { border-left-color: #dc3545; }
        .announcement-card.high { border-left-color: #ffc107; }
        .announcement-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 10px;
        }
        .announcement-title { font-size: 18px; font-weight: 600; color: #333; margin: 0; }
        .announcement-meta {
            display: flex;
            gap: 10px;
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 10px;
        }
        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .badge-academic { background: #d1ecf1; color: #0c5460; }
        .badge-events { background: #d4edda; color: #155724; }
        .badge-holidays { background: #fff3cd; color: #856404; }
        .badge-urgent { background: #f8d7da; color: #721c24; }
        .badge-general { background: #e2e3e5; color: #383d41; }
        .badge-high { background: #ffc107; color: #000; }
        .badge-medium { background: #17a2b8; color: #fff; }
        .badge-low { background: #6c757d; color: #fff; }
        .announcement-actions {
            display: flex;
            gap: 10px;
        }
        .btn-small {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
        }
        .btn-toggle { background: #28a745; color: white; }
        .btn-toggle.inactive { background: #6c757d; }
        .btn-delete { background: #dc3545; color: white; }
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 70px 20px 20px 20px;
            }
            .mobile-menu-btn {
                display: block;
            }
            .form-grid { grid-template-columns: 1fr; }
            .announcement-header { flex-direction: column; gap: 10px; }
            .announcement-actions { flex-wrap: wrap; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Portal</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_announcements.php" class="active">Announcements</a>
        <a href="qr_attendance.php">QR Attendance</a>
        <a href="manage_university_info.php">University Info</a>
        <a href="manage_subjects.php">Manage Subjects</a>
        <a href="mark_attendance.php">Mark Attendance</a>
        <a href="students.php">Students</a>
        <a href="manage_parent_info.php">Parent Info</a>
        <a href="database_backup.php">💾 Database Backup</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main-content">
        <div class="mobile-menu-btn" onclick="toggleSidebar()">☰</div>
        <div class="announcements-container">
            <h1>Manage Announcements</h1>
            
            <?php if(isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="add-announcement-card">
                <h2>Create New Announcement</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Title *</label>
                            <input type="text" name="title" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Category *</label>
                            <select name="category" required>
                                <option value="General">General</option>
                                <option value="Academic">Academic</option>
                                <option value="Events">Events</option>
                                <option value="Holidays">Holidays</option>
                                <option value="Urgent">Urgent</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Priority *</label>
                            <select name="priority" required>
                                <option value="Low">Low</option>
                                <option value="Medium" selected>Medium</option>
                                <option value="High">High</option>
                                <option value="Urgent">Urgent</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Target Audience *</label>
                            <select name="target_audience" required>
                                <option value="All">All</option>
                                <option value="Students">Students Only</option>
                                <option value="Staff">Staff Only</option>
                                <option value="Parents">Parents Only</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Expires At (Optional)</label>
                            <input type="datetime-local" name="expires_at">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Content *</label>
                        <textarea name="content" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Create Announcement</button>
                </form>
            </div>
            
            <h2>All Announcements</h2>
            
            <?php while($ann = mysqli_fetch_assoc($announcements)): ?>
                <div class="announcement-card <?php echo strtolower($ann['priority']); ?>">
                    <div class="announcement-header">
                        <div>
                            <h3 class="announcement-title"><?php echo htmlspecialchars($ann['title']); ?></h3>
                            <div class="announcement-meta">
                                <span class="badge badge-<?php echo strtolower($ann['category']); ?>">
                                    <?php echo $ann['category']; ?>
                                </span>
                                <span class="badge badge-<?php echo strtolower($ann['priority']); ?>">
                                    <?php echo $ann['priority']; ?>
                                </span>
                                <span>Target: <?php echo $ann['target_audience']; ?></span>
                                <span>By: <?php echo htmlspecialchars($ann['creator_name']); ?></span>
                                <span><?php echo date('M d, Y', strtotime($ann['created_at'])); ?></span>
                            </div>
                        </div>
                        <div class="announcement-actions">
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="id" value="<?php echo $ann['id']; ?>">
                                <input type="hidden" name="status" value="<?php echo $ann['is_active'] ? 0 : 1; ?>">
                                <button type="submit" class="btn-small btn-toggle <?php echo $ann['is_active'] ? '' : 'inactive'; ?>">
                                    <?php echo $ann['is_active'] ? 'Active' : 'Inactive'; ?>
                                </button>
                            </form>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this announcement?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $ann['id']; ?>">
                                <button type="submit" class="btn-small btn-delete">Delete</button>
                            </form>
                        </div>
                    </div>
                    <p><?php echo nl2br(htmlspecialchars($ann['content'])); ?></p>
                    <?php if($ann['expires_at']): ?>
                        <small style="color: #6c757d;">Expires: <?php echo date('M d, Y H:i', strtotime($ann['expires_at'])); ?></small>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }
    </script>
</body>
</html>
