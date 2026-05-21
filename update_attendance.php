<?php
include "db.php";

$date = $_POST['date'];

foreach($_POST['status'] as $uid => $stat){
    mysqli_query($conn,"INSERT INTO attendance(user_id,date,status)
    VALUES('$uid','$date','$stat')");
}

header("Location: ../admin/dashboard.php");
?>
