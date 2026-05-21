<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff'){
    die(json_encode(['success' => false, 'message' => 'Unauthorized']));
}

// Create backups directory if it doesn't exist
$backup_dir = '../backups/';
if (!file_exists($backup_dir)) {
    mkdir($backup_dir, 0755, true);
}

$backup_file = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
$backup_path = $backup_dir . $backup_file;

// Database credentials
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'student_portal';

// Get all tables
$tables = array();
$result = mysqli_query($conn, "SHOW TABLES");
while($row = mysqli_fetch_row($result)){
    $tables[] = $row[0];
}

// Start building SQL content
$sql_content = "-- Database Backup\n";
$sql_content .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
$sql_content .= "-- Database: $dbname\n\n";
$sql_content .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

// Loop through tables
foreach($tables as $table){
    // Drop table statement
    $sql_content .= "DROP TABLE IF EXISTS `$table`;\n";
    
    // Create table statement
    $create_table = mysqli_query($conn, "SHOW CREATE TABLE `$table`");
    $row = mysqli_fetch_row($create_table);
    $sql_content .= $row[1] . ";\n\n";
    
    // Insert data
    $rows = mysqli_query($conn, "SELECT * FROM `$table`");
    $num_fields = mysqli_num_fields($rows);
    $total_rows = mysqli_num_rows($rows);
    
    if($total_rows > 0){
        $sql_content .= "INSERT INTO `$table` VALUES\n";
        $row_count = 0;
        
        while($row = mysqli_fetch_row($rows)){
            $row_count++;
            $sql_content .= "(";
            
            for($i = 0; $i < $num_fields; $i++){
                if(isset($row[$i])){
                    $sql_content .= "'" . mysqli_real_escape_string($conn, $row[$i]) . "'";
                } else {
                    $sql_content .= "NULL";
                }
                
                if($i < $num_fields - 1){
                    $sql_content .= ", ";
                }
            }
            
            $sql_content .= ")";
            
            if($row_count < $total_rows){
                $sql_content .= ",\n";
            } else {
                $sql_content .= ";\n\n";
            }
        }
    }
}

$sql_content .= "SET FOREIGN_KEY_CHECKS=1;\n";

// Save to file
if(file_put_contents($backup_path, $sql_content)){
    $_SESSION['success'] = "Backup created successfully: $backup_file";
    header("Location: ../admin/database_backup.php");
} else {
    $_SESSION['error'] = "Failed to save backup file.";
    header("Location: ../admin/database_backup.php");
}
exit;
?>
