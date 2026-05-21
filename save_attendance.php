<?php
session_start();
include "db.php";

$date = $_POST['date'];
$subject_id = intval($_POST['subject_id']);
$statusArr = $_POST['status'];

foreach($statusArr as $uid => $status){

    // prevent duplicate entry for same date and subject
    $check = mysqli_query($conn,
        "SELECT * FROM attendance 
         WHERE user_id='$uid' AND date='$date' AND subject_id='$subject_id'"
    );

    if(mysqli_num_rows($check)==0){
        mysqli_query($conn,
            "INSERT INTO attendance(user_id, subject_id, date, status)
             VALUES('$uid', '$subject_id', '$date', '$status')"
        );
    } else {
        // Update existing record
        mysqli_query($conn,
            "UPDATE attendance 
             SET status='$status' 
             WHERE user_id='$uid' AND date='$date' AND subject_id='$subject_id'"
        );
    }
}

header("Location: ../admin/mark_attendance.php");
exit;
?>
