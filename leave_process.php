<?php
include "db.php"; session_start();
mysqli_query($conn,"INSERT INTO leaves(user_id,from_date,to_date,reason,status)
VALUES($_SESSION[uid],'$_POST[from]','$_POST[to]','$_POST[reason]','Pending')");
header("Location: ../user/dashboard.php");
?>
