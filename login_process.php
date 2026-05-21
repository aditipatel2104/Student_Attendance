<?php
session_start();
include "db.php";

$user = $_POST['username'];
$pass = $_POST['password'];
$role = $_POST['role'];

$q = mysqli_query($conn,
    "SELECT * FROM users 
     WHERE username='$user' AND role='$role'"
);

if(mysqli_num_rows($q)==1){
    $row = mysqli_fetch_assoc($q);

    if($pass == $row['password']){
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['name']    = $row['name'];
        $_SESSION['role']    = $row['role'];

        if($row['role']=="student"){
            header("Location: ../user/dashboard.php");
        }else{
            header("Location: ../admin/dashboard.php");
        }
        exit;
    }
}

header("Location: ../login.php?error=1");
exit;
?>
