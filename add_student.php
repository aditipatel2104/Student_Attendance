<?php
session_start();
include "../backend/db.php";

/* Check if admin logged in */
if(!isset($_SESSION['admin_id'])){
    header("location: ../login.php");
    exit;
}

$message = '';

if(isset($_POST['add_student'])){
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);
    $father = mysqli_real_escape_string($conn,$_POST['father_name']);
    $mother = mysqli_real_escape_string($conn,$_POST['mother_name']);
    $school = mysqli_real_escape_string($conn,$_POST['past_school']);
    $college = mysqli_real_escape_string($conn,$_POST['past_college']);
    $address = mysqli_real_escape_string($conn,$_POST['address']);
    $phone = mysqli_real_escape_string($conn,$_POST['phone']);

    $q = mysqli_query($conn,"INSERT INTO users 
        (name,email,password,role,father_name,mother_name,past_school,past_college,address,phone)
        VALUES ('$name','$email','$password','user','$father','$mother','$school','$college','$address','$phone')");

    if($q){
        $message = "Student added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<style>
body{font-family:Arial;background:#eef1f5;}
.container{width:600px;margin:40px auto;background:white;padding:20px;border-radius:8px;box-shadow:0 5px 10px rgba(0,0,0,.1);}
h2{text-align:center;}
input,textarea{width:100%;padding:10px;margin:8px 0;border-radius:5px;border:1px solid #ccc;}
button{padding:10px 15px;background:#1abc9c;color:white;border:none;border-radius:5px;cursor:pointer;}
button:hover{background:#16a085;}
.message{color:green;text-align:center;margin-bottom:10px;}
</style>
</head>
<body>
<div class="container">
<h2>Add New Student</h2>
<?php if($message) echo "<div class='message'>$message</div>"; ?>
<form method="post" onsubmit="return validateForm()">
<input type="text" name="name" placeholder="Student Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<input type="text" name="father_name" placeholder="Father's Name" required>
<input type="text" name="mother_name" placeholder="Mother's Name" required>
<input type="text" name="past_school" placeholder="Past School" required>
<input type="text" name="past_college" placeholder="Past College" required>
<textarea name="address" placeholder="Address" required></textarea>
<input type="text" name="phone" placeholder="Phone" required>
<button type="submit" name="add_student">Add Student</button>
</form>
</div>

<script>
function validateForm(){
    const phone = document.querySelector('[name="phone"]').value;
    if(phone.length < 10 || isNaN(phone)){
        alert("Please enter a valid phone number");
        return false;
    }
    return true;
}
</script>
</body>
</html>
