<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    header("Location: ../login.php");
    exit;
}

include "../backend/db.php";

// Handle form submissions
if($_POST) {
    $action = $_POST['action'];
    
    if($action == 'add_event') {
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $event_date = mysqli_real_escape_string($conn, $_POST['event_date']);
        $event_time = mysqli_real_escape_string($conn, $_POST['event_time']);
        $location = mysqli_real_escape_string($conn, $_POST['location']);
        $category = mysqli_real_escape_string($conn, $_POST['category']);
        // Use random campus image
        $random_image = rand(1, 5);
        $image_path = '../images/campus' . $random_image . '.jpg';
        
        $query = "INSERT INTO events (title, description, event_date, event_time, location, category, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sssssss", $title, $description, $event_date, $event_time, $location, $category, $image_path);
        
        if(mysqli_stmt_execute($stmt)) {
            $success = "Event added successfully!";
        } else {
            $error = "Error adding event: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
    
    if($action == 'add_album') {
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $category = mysqli_real_escape_string($conn, $_POST['category']);
        // Use random campus image
        $random_image = rand(1, 5);
        $image_path = '../images/campus' . $random_image . '.jpg';
        
        $query = "INSERT INTO photo_albums (title, description, category, image_path) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssss", $title, $description, $category, $image_path);
        
        if(mysqli_stmt_execute($stmt)) {
            $success = "Photo album added successfully!";
        } else {
            $error = "Error adding photo album: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
    
    if($action == 'delete_event') {
        $id = intval($_POST['id']);
        $query = "DELETE FROM events WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if(mysqli_stmt_execute($stmt)) {
            $success = "Event deleted successfully!";
        } else {
            $error = "Error deleting event: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
    
    if($action == 'delete_album') {
        $id = intval($_POST['id']);
        $query = "DELETE FROM photo_albums WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if(mysqli_stmt_execute($stmt)) {
            $success = "Photo album deleted successfully!";
        } else {
            $error = "Error deleting photo album: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}

// Get events and albums
$events_query = "SELECT * FROM events ORDER BY event_date DESC";
$events_result = mysqli_query($conn, $events_query);

$albums_query = "SELECT * FROM photo_albums ORDER BY category, created_date DESC";
$albums_result = mysqli_query($conn, $albums_query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage University Info - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            background: white;
            border-radius: 15px;
            padding: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .tab-btn {
            padding: 15px 25px;
            margin: 0 5px;
            background: transparent;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            color: #7f8c8d;
            transition: all 0.3s ease;
        }

        .tab-btn.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .tab-content {
            display: none;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .tab-content.active {
            display: block;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }

        .btn-back {
            background: #6c757d;
            color: white;
            margin-bottom: 20px;
        }

        .btn-back:hover {
            background: #5a6268;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }

        .table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }

        .table tr:hover {
            background: #f8f9fa;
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

        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .card h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .tabs {
                flex-direction: column;
            }
            
            .table {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="btn btn-back">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>

        <div class="header">
            <h1><i class="fas fa-university"></i> Manage University Information</h1>
            <p>Add and manage events, photo albums, and university content</p>
        </div>

        <?php if(isset($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if(isset($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="tabs">
            <button class="tab-btn active" onclick="showTab('events')">
                <i class="fas fa-calendar-alt"></i> Manage Events
            </button>
            <button class="tab-btn" onclick="showTab('albums')">
                <i class="fas fa-images"></i> Manage Photo Albums
            </button>
        </div>

        <!-- Events Tab -->
        <div id="events" class="tab-content active">
            <div class="card">
                <h3><i class="fas fa-plus-circle"></i> Add New Event</h3>
                <form method="post">
                    <input type="hidden" name="action" value="add_event">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Event Title</label>
                            <input type="text" name="title" required>
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category" required>
                                <option value="">Select Category</option>
                                <option value="cultural">Cultural</option>
                                <option value="technical">Technical</option>
                                <option value="sports">Sports</option>
                                <option value="academic">Academic</option>
                                <option value="workshop">Workshop</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Event Date</label>
                            <input type="date" name="event_date" required>
                        </div>
                        <div class="form-group">
                            <label>Event Time</label>
                            <input type="time" name="event_time" required>
                        </div>
                        <div class="form-group">
                            <label>Location</label>
                            <input type="text" name="location" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Event
                    </button>
                </form>
            </div>

            <div class="card">
                <h3><i class="fas fa-list"></i> Existing Events</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Category</th>
                            <th>Location</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($event = mysqli_fetch_assoc($events_result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($event['title']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($event['event_date'])); ?></td>
                            <td><?php echo date('h:i A', strtotime($event['event_time'])); ?></td>
                            <td><span style="text-transform: capitalize;"><?php echo $event['category']; ?></span></td>
                            <td><?php echo htmlspecialchars($event['location']); ?></td>
                            <td>
                                <form method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this event?')">
                                    <input type="hidden" name="action" value="delete_event">
                                    <input type="hidden" name="id" value="<?php echo $event['id']; ?>">
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Albums Tab -->
        <div id="albums" class="tab-content">
            <div class="card">
                <h3><i class="fas fa-plus-circle"></i> Add New Photo Album</h3>
                <form method="post">
                    <input type="hidden" name="action" value="add_album">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Album Title</label>
                            <input type="text" name="title" required>
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category" required>
                                <option value="">Select Category</option>
                                <option value="campus">Campus</option>
                                <option value="events">Events</option>
                                <option value="sports">Sports</option>
                                <option value="cultural">Cultural</option>
                                <option value="academic">Academic</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Album
                    </button>
                </form>
            </div>

            <div class="card">
                <h3><i class="fas fa-list"></i> Existing Photo Albums</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Created Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($album = mysqli_fetch_assoc($albums_result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($album['title']); ?></td>
                            <td><span style="text-transform: capitalize;"><?php echo $album['category']; ?></span></td>
                            <td><?php echo date('M d, Y', strtotime($album['created_date'])); ?></td>
                            <td>
                                <form method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this album?')">
                                    <input type="hidden" name="action" value="delete_album">
                                    <input type="hidden" name="id" value="<?php echo $album['id']; ?>">
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tab contents
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(tab => tab.classList.remove('active'));
            
            // Remove active class from all tab buttons
            const tabBtns = document.querySelectorAll('.tab-btn');
            tabBtns.forEach(btn => btn.classList.remove('active'));
            
            // Show selected tab content
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked tab button
            event.target.classList.add('active');
        }
    </script>
</body>
</html>