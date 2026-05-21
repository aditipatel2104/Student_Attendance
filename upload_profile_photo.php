<?php
session_start();
include "db.php";

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

// Get target user ID (for admin uploading for others)
$target_user_id = isset($_POST['target_user_id']) ? intval($_POST['target_user_id']) : $user_id;

// Only admin can upload for other users
if($target_user_id != $user_id && !$is_admin){
    $_SESSION['error'] = "You don't have permission to upload photos for other users.";
    header("Location: ../user/profile.php");
    exit;
}

if(isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] == 0){
    $allowed = array('jpg', 'jpeg', 'png', 'gif');
    $filename = $_FILES['profile_photo']['name'];
    $filetype = $_FILES['profile_photo']['type'];
    $filesize = $_FILES['profile_photo']['size'];
    
    // Get file extension
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    // Validate file extension
    if(!in_array($ext, $allowed)){
        $_SESSION['error'] = "Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.";
        header("Location: " . ($is_admin ? "../admin/students.php" : "../user/profile.php"));
        exit;
    }
    
    // Validate file size (max 5MB)
    if($filesize > 5 * 1024 * 1024){
        $_SESSION['error'] = "File size too large. Maximum 5MB allowed.";
        header("Location: " . ($is_admin ? "../admin/students.php" : "../user/profile.php"));
        exit;
    }
    
    // Create uploads directory if it doesn't exist
    $upload_dir = "../uploads/profile_photos/";
    if(!file_exists($upload_dir)){
        mkdir($upload_dir, 0777, true);
    }
    
    // Generate unique filename
    $new_filename = "user_" . $target_user_id . "_" . time() . "." . $ext;
    $upload_path = $upload_dir . $new_filename;
    
    // Get old photo to delete
    $old_photo_query = mysqli_query($conn, "SELECT profile_photo FROM users WHERE id = $target_user_id");
    $old_photo_row = mysqli_fetch_assoc($old_photo_query);
    $old_photo = $old_photo_row['profile_photo'];
    
    // Move uploaded file
    if(move_uploaded_file($_FILES['profile_photo']['tmp_name'], $upload_path)){
        // Update database
        $db_path = "uploads/profile_photos/" . $new_filename;
        $update_query = "UPDATE users SET profile_photo = '$db_path' WHERE id = $target_user_id";
        
        if(mysqli_query($conn, $update_query)){
            // Delete old photo if exists
            if($old_photo && file_exists("../" . $old_photo)){
                unlink("../" . $old_photo);
            }
            
            $_SESSION['success'] = "Profile photo updated successfully!";
        } else {
            $_SESSION['error'] = "Database error: " . mysqli_error($conn);
            // Delete uploaded file if database update fails
            unlink($upload_path);
        }
    } else {
        $_SESSION['error'] = "Failed to upload file. Please try again.";
    }
} else {
    $_SESSION['error'] = "No file uploaded or upload error occurred.";
}

// Redirect back
if($is_admin && isset($_POST['from_admin'])){
    header("Location: ../admin/students.php");
} else {
    header("Location: ../user/profile.php");
}
exit;
?>
