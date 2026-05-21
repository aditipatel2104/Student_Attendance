<?php
session_start();
include "../backend/db.php";

// Check if admin is logged in
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff'){
    header("location: ../login.php");
    exit;
}

$q = mysqli_query($conn, "SELECT * FROM users WHERE role IN ('student', 'staff') ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Students - Admin Panel</title>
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
        
        .students-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .page-header {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            margin-bottom: 25px;
        }
        
        .page-header h1 {
            margin: 0;
            color: #333;
            font-size: 28px;
        }

        /* ── Search bar ── */
        .search-bar {
            display: flex;
            gap: 12px;
            margin-top: 18px;
            flex-wrap: wrap;
        }
        .search-bar input {
            flex: 1;
            min-width: 200px;
            padding: 10px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            transition: border-color .2s;
        }
        .search-bar input:focus { border-color: #667eea; }
        .search-bar select {
            padding: 10px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            background: #fff;
            cursor: pointer;
            transition: border-color .2s;
        }
        .search-bar select:focus { border-color: #667eea; }
        .search-count {
            font-size: 13px;
            color: #64748b;
            margin-top: 10px;
        }
        .no-results {
            display: none;
            text-align: center;
            padding: 40px;
            color: #64748b;
            font-size: 15px;
            background: #fff;
            border-radius: 10px;
            grid-column: 1/-1;
        }
        
        .students-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .student-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .student-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,.15);
        }
        
        .student-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            text-align: center;
            position: relative;
        }
        
        .student-avatar {
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            font-weight: 700;
            color: #667eea;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
            overflow: hidden;
            position: relative;
        }
        
        .student-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .upload-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(102, 126, 234, 0.9);
            color: white;
            padding: 5px;
            font-size: 11px;
            cursor: pointer;
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .student-avatar:hover .upload-overlay {
            opacity: 1;
        }
        
        .student-name {
            color: white;
            font-size: 18px;
            font-weight: 600;
            margin: 0 0 5px 0;
        }
        
        .student-role {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            background: rgba(255,255,255,0.2);
            color: white;
        }
        
        .student-body {
            padding: 20px;
        }
        
        .student-info {
            margin-bottom: 15px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 13px;
        }
        
        .info-label {
            color: #6c757d;
            font-weight: 600;
        }
        
        .info-value {
            color: #333;
            text-align: right;
        }
        
        .photo-upload-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.7);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }
        
        .photo-upload-modal.active {
            display: flex;
        }
        
        .upload-modal-content {
            background: white;
            padding: 30px;
            border-radius: 12px;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        
        .upload-modal-content h3 {
            margin: 0 0 20px 0;
            color: #333;
        }
        
        .file-input-wrapper {
            position: relative;
            margin: 20px 0;
        }
        
        .file-input-wrapper input[type="file"] {
            display: none;
        }
        
        .file-input-label {
            display: block;
            padding: 15px;
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .file-input-label:hover {
            border-color: #667eea;
            background: #f0f4ff;
        }
        
        .preview-image {
            max-width: 100%;
            max-height: 200px;
            margin: 15px auto;
            display: none;
            border-radius: 50%;
            object-fit: cover;
            width: 200px;
            height: 200px;
        }
        
        .modal-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .modal-buttons button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }
        
        .btn-upload {
            background: #667eea;
            color: white;
        }
        
        .btn-cancel {
            background: #6c757d;
            color: white;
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
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 70px 20px 20px 20px;
            }
            .mobile-menu-btn {
                display: block;
            }
            .students-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Portal</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_announcements.php">Announcements</a>
        <a href="qr_attendance.php">QR Attendance</a>
        <a href="students.php" class="active">Manage Students</a>
        <a href="manage_subjects.php">Manage Subjects</a>
        <a href="mark_attendance.php">Mark Attendance</a>
        <a href="attendance_report.php">Attendance Report</a>
        <a href="subject_wise_report.php">Subject-wise Report</a>
        <a href="student_percentage.php">Student Percentage</a>
        <a href="monthly_report.php">Monthly Report</a>
        <a href="print_attendance.php">Print Attendance</a>
        <a href="manage_leaves.php">Manage Leaves</a>
        <a href="print_leaves.php">Print Leaves</a>
        <a href="manage_university_info.php">University Info</a>
        <a href="manage_parent_info.php">Parent Info</a>
        <a href="database_backup.php">Database Backup</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main-content">
        <div class="mobile-menu-btn" onclick="toggleSidebar()">☰</div>
        
        <div class="students-container">
            <div class="page-header">
                <h1>👥 Manage Students & Staff</h1>
                <p style="color: #6c757d; margin: 10px 0 0 0;">View and manage student/staff profiles and photos</p>
                <div class="search-bar">
                    <input type="text" id="searchInput" placeholder="🔍 Search by name or email..." oninput="filterCards()">
                    <select id="roleFilter" onchange="filterCards()">
                        <option value="">All Roles</option>
                        <option value="student">Students</option>
                        <option value="staff">Staff</option>
                    </select>
                </div>
                <div class="search-count" id="searchCount"></div>
            </div>
            
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    ✓ <?= $_SESSION['success'] ?>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    ✗ <?= $_SESSION['error'] ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
            
            <div class="students-grid" id="studentsGrid">
                <?php while($user = mysqli_fetch_assoc($q)): ?>
                <div class="student-card"
                     data-name="<?php echo strtolower(htmlspecialchars($user['name'])); ?>"
                     data-email="<?php echo strtolower(htmlspecialchars($user['email'])); ?>"
                     data-role="<?php echo strtolower($user['role']); ?>">
                    <div class="student-header">
                        <div class="student-avatar" onclick="openUploadModal(<?= $user['id'] ?>, '<?= htmlspecialchars($user['name']) ?>')">
                            <?php if(!empty($user['profile_photo']) && file_exists("../" . $user['profile_photo'])): ?>
                                <img src="../<?= htmlspecialchars($user['profile_photo']) ?>" alt="Profile Photo">
                            <?php else: ?>
                                <?= strtoupper(substr($user['name'], 0, 1)) ?>
                            <?php endif; ?>
                            <div class="upload-overlay">📷 Change Photo</div>
                        </div>
                        <h3 class="student-name"><?= htmlspecialchars($user['name']) ?></h3>
                        <span class="student-role"><?= ucfirst($user['role']) ?></span>
                    </div>
                    
                    <div class="student-body">
                        <div class="student-info">
                            <div class="info-row">
                                <span class="info-label">ID:</span>
                                <span class="info-value">#<?= $user['id'] ?></span>
                            </div>
                            <?php if(isset($user['roll']) && !empty($user['roll'])): ?>
                            <div class="info-row">
                                <span class="info-label">Roll:</span>
                                <span class="info-value"><?= htmlspecialchars($user['roll']) ?></span>
                            </div>
                            <?php endif; ?>
                            <div class="info-row">
                                <span class="info-label">Email:</span>
                                <span class="info-value"><?= htmlspecialchars($user['email']) ?></span>
                            </div>
                            <?php if(isset($user['phone']) && !empty($user['phone'])): ?>
                            <div class="info-row">
                                <span class="info-label">Phone:</span>
                                <span class="info-value"><?= htmlspecialchars($user['phone']) ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
                <div class="no-results" id="noResults">No students found matching your search.</div>
            </div>
        </div>
    </div>
    
    <!-- Photo Upload Modal -->
    <div class="photo-upload-modal" id="uploadModal">
        <div class="upload-modal-content">
            <h3>📷 Upload Profile Photo</h3>
            <p style="color: #6c757d; font-size: 14px; margin-bottom: 15px;">
                Upload photo for <strong id="studentName"></strong>
            </p>
            
            <form action="../backend/upload_profile_photo.php" method="POST" enctype="multipart/form-data" id="uploadForm">
                <input type="hidden" name="target_user_id" id="targetUserId">
                <input type="hidden" name="from_admin" value="1">
                
                <div class="file-input-wrapper">
                    <input type="file" name="profile_photo" id="photoInput" accept="image/*" required onchange="previewImage(this)">
                    <label for="photoInput" class="file-input-label">
                        <span id="fileLabel">📁 Click to select photo (JPG, PNG, GIF, max 5MB)</span>
                    </label>
                </div>
                
                <img id="imagePreview" class="preview-image" alt="Preview">
                
                <div class="modal-buttons">
                    <button type="button" class="btn-cancel" onclick="closeUploadModal()">Cancel</button>
                    <button type="submit" class="btn-upload">Upload Photo</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }
        
        function openUploadModal(userId, userName) {
            document.getElementById('targetUserId').value = userId;
            document.getElementById('studentName').textContent = userName;
            document.getElementById('uploadModal').classList.add('active');
        }
        
        function closeUploadModal() {
            document.getElementById('uploadModal').classList.remove('active');
            document.getElementById('uploadForm').reset();
            document.getElementById('imagePreview').style.display = 'none';
            document.getElementById('fileLabel').textContent = '📁 Click to select photo (JPG, PNG, GIF, max 5MB)';
        }
        
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                const preview = document.getElementById('imagePreview');
                const label = document.getElementById('fileLabel');
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    label.textContent = '✅ ' + input.files[0].name;
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Close modal when clicking outside
        document.getElementById('uploadModal').addEventListener('click', function(e) {
            if (e.target === this) closeUploadModal();
        });

        // Search & filter
        function filterCards() {
            var search = document.getElementById('searchInput').value.toLowerCase().trim();
            var role   = document.getElementById('roleFilter').value.toLowerCase();
            var cards  = document.querySelectorAll('.student-card');
            var visible = 0;

            cards.forEach(function(card) {
                var name  = card.getAttribute('data-name') || '';
                var email = card.getAttribute('data-email') || '';
                var crole = card.getAttribute('data-role') || '';

                var matchSearch = (name.indexOf(search) !== -1 || email.indexOf(search) !== -1);
                var matchRole   = (role === '' || crole === role);

                if(matchSearch && matchRole) {
                    card.style.display = '';
                    visible++;
                } else {
                    card.style.display = 'none';
                }
            });

            var total = cards.length;
            document.getElementById('searchCount').textContent =
                visible + ' of ' + total + ' user' + (total !== 1 ? 's' : '') + ' shown';
            document.getElementById('noResults').style.display = visible === 0 ? 'block' : 'none';
        }

        // Init count on load
        window.addEventListener('load', filterCards);
    </script>
</body>
</html>
