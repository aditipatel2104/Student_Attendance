<?php
include "../backend/db.php";

$id=$_GET['id'];
$status=$_GET['s'];

mysqli_query($conn,"UPDATE leaves SET status='$status' WHERE id='$id'");

header("location: manage_leaves.php");
