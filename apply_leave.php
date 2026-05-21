<?php
session_start();
include "../backend/db.php";

if(!isset($_SESSION['user_id'])){
    header("location: ../login.php");
    exit;
}

if(isset($_POST['submit'])){
    $uid = $_SESSION['user_id'];
    $from = $_POST['from'];
    $to = $_POST['to'];
    $reason = $_POST['reason'];

    mysqli_query($conn,"INSERT INTO leaves(user_id,from_date,to_date,reason,status)
                        VALUES('$uid','$from','$to','$reason','Pending')");

    echo "<script>
        alert('✅ Leave Applied Successfully 😊\\nYour request is under review.');
        window.location='my_leaves.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply Leave - P.P. Savani University</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    
    <style>
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            padding: 30px;
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .form-header h1 {
            color: #212529;
            margin-bottom: 8px;
        }
        
        .form-header p {
            color: #6c757d;
            margin: 0;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <h2>P.P. Savani University</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="university_info.php">University Info</a>
        <a href="my_attendance.php">My Attendance</a>
        <a href="monthly_report.php">Monthly Report</a>
        <a href="print_attendance.php">Print Attendance</a>
        <a href="apply_leave.php" class="active">Apply Leave</a>
        <a href="my_leaves.php">My Leaves</a>
        <a href="print_leaves.php">Print Leave Report</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="form-container">
            <div class="form-header">
                <h1>Apply for Leave</h1>
                <p>Submit your leave application with proper details</p>
            </div>

            <form method="post" onsubmit="return validateForm()">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="from">From Date</label>
                        <input type="date" id="from" name="from" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="to">To Date</label>
                        <input type="date" id="to" name="to" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="reason">Reason for Leave</label>
                    <textarea id="reason" name="reason" class="form-textarea" placeholder="Please provide a detailed reason for your leave application..." required></textarea>
                </div>

                <div class="form-group">
                    <button type="submit" name="submit" class="btn btn-primary" style="width: 100%; padding: 15px;">
                        Submit Leave Application
                    </button>
                </div>

                <div class="form-group">
                    <a href="dashboard.php" class="btn btn-secondary" style="width: 100%; padding: 15px; text-align: center; display: block;">
                        Back to Dashboard
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function validateForm(){
            let from = document.forms[0]["from"].value;
            let to = document.forms[0]["to"].value;
            let today = new Date().toISOString().split('T')[0];

            if(from < today){
                alert("⚠️ From Date cannot be in the past!");
                return false;
            }

            if(from > to){
                alert("⚠️ From Date cannot be after To Date!");
                return false;
            }

            return true;
        }

        // Set minimum date to today
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('from').setAttribute('min', today);
            document.getElementById('to').setAttribute('min', today);
        });
    </script>
</body>
</html>