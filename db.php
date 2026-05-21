<?php
// Suppress warnings in production
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', '0');

$conn = mysqli_connect("localhost","root","","student_portal");
if(!$conn){
    die("Database Connection Failed");
}
?>
