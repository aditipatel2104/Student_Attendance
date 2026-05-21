<?php
include "db.php";

// Check if form was submitted
if(!isset($_POST['register'])) {
    header("Location: ../register.php");
    exit;
}

// Sanitize input data
$name = mysqli_real_escape_string($conn, $_POST['name']);
$username = mysqli_real_escape_string($conn, $_POST['username']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);
$role = mysqli_real_escape_string($conn, $_POST['role']);

// Get parent information (if provided for students)
$parent_name = isset($_POST['parent_name']) && !empty($_POST['parent_name']) ? mysqli_real_escape_string($conn, $_POST['parent_name']) : NULL;
$parent_email = isset($_POST['parent_email']) && !empty($_POST['parent_email']) ? mysqli_real_escape_string($conn, $_POST['parent_email']) : NULL;
$parent_phone = isset($_POST['parent_phone']) && !empty($_POST['parent_phone']) ? mysqli_real_escape_string($conn, $_POST['parent_phone']) : NULL;
$parent_password = isset($_POST['parent_password']) && !empty($_POST['parent_password']) ? mysqli_real_escape_string($conn, $_POST['parent_password']) : NULL;

// Check if username or email already exists
$check_existing = "SELECT * FROM users WHERE username = '$username' OR email = '$email'";
$result = mysqli_query($conn, $check_existing);

if(mysqli_num_rows($result) > 0) {
    $existing_user = mysqli_fetch_assoc($result);
    if($existing_user['username'] == $username) {
        header("Location: ../register.php?error=username_exists");
    } else {
        header("Location: ../register.php?error=email_exists");
    }
    exit;
}

// Insert new user with parent information
if($parent_name !== NULL) {
    $sql = "INSERT INTO users(name, username, email, password, role, parent_name, parent_email, parent_phone, parent_password)
    VALUES('$name', '$username', '$email', '$password', '$role', '$parent_name', '$parent_email', '$parent_phone', '$parent_password')";
} else {
    $sql = "INSERT INTO users(name, username, email, password, role)
    VALUES('$name', '$username', '$email', '$password', '$role')";
}

if(mysqli_query($conn, $sql)){
    header("Location: ../login.php?success=registered");
}else{
    header("Location: ../register.php?error=database_error");
}

exit;
?>
