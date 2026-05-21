<?php
session_start();
include "db.php";

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load email configuration (PHPMailer version)
require_once "email_config_phpmailer.php";

// Function to generate secure OTP
function generateOTP($length = 6) {
    // Use mt_rand for compatibility with older PHP versions
    $otp = '';
    for ($i = 0; $i < $length; $i++) {
        $otp .= mt_rand(0, 9);
    }
    return $otp;
}

// Function to send OTP email
function sendOTPEmail($email, $name, $otp) {
    global $smtp_config;
    
    try {
        $subject = "Password Reset OTP - P.P. Savani University";
        $html_body = getOTPEmailTemplate($name, $otp);
        
        // Log the attempt
        logEmailAttempt($email, false, "Attempting to send OTP");
        
        // Try to send email
        $success = sendSMTPEmail($email, $name, $subject, $html_body);
        
        // Log the result
        logEmailAttempt($email, $success, $success ? "OTP sent successfully" : "Failed to send OTP");
        
        return $success;
    } catch (Exception $e) {
        logEmailAttempt($email, false, "Exception: " . $e->getMessage());
        return false;
    }
}

// Handle different actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'send_otp') {
        $email = trim($_POST['email']);
        
        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['message'] = "Please enter a valid email address.";
            $_SESSION['message_type'] = "error";
            header("Location: ../forgot_password.php");
            exit;
        }
        
        // Check if user exists
        $stmt = $conn->prepare("SELECT id, name FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $_SESSION['message'] = "No account found with this email address.";
            $_SESSION['message_type'] = "error";
            header("Location: ../forgot_password.php");
            exit;
        }
        
        $user = $result->fetch_assoc();
        $user_id = $user['id'];
        $name = $user['name'];
        
        // Generate OTP
        $otp = generateOTP(6);
        $otp_expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        // Update user with OTP
        $stmt = $conn->prepare("UPDATE users SET otp = ?, otp_expiry = ? WHERE id = ?");
        $stmt->bind_param("ssi", $otp, $otp_expiry, $user_id);
        
        if ($stmt->execute()) {
            // Check if email is configured
            if (!isset($smtp_config) || empty($smtp_config['host'])) {
                // Test mode - show OTP directly on page
                $_SESSION['test_otp'] = $otp;
                $_SESSION['test_email'] = $email;
                $_SESSION['message'] = "Email not configured. For testing: Your OTP is <strong>$otp</strong>";
                $_SESSION['message_type'] = "info";
                header("Location: ../forgot_password.php?step=2&email=" . urlencode($email) . "&test_mode=1");
                exit;
            }
            
            // Try to send email via PHPMailer
            if (sendOTPEmail($email, $name, $otp)) {
                $_SESSION['message'] = "OTP has been sent to your email address. Please check your inbox and spam folder.";
                $_SESSION['message_type'] = "success";
                header("Location: ../forgot_password.php?step=2&email=" . urlencode($email));
            } else {
                $_SESSION['message'] = "Failed to send OTP email. Please make sure PHPMailer is installed.";
                $_SESSION['message_type'] = "error";
                header("Location: ../forgot_password.php");
            }
        } else{
            $_SESSION['message'] = "Database error. Please try again.";
            $_SESSION['message_type'] = "error";
            header("Location: ../forgot_password.php");
        }
        exit;
    }
    
    if ($action === 'verify_otp') {
        $email = trim($_POST['email']);
        $otp = trim($_POST['otp']);
        
        // Validate inputs
        if (empty($email) || empty($otp)) {
            $_SESSION['message'] = "Please enter the OTP code.";
            $_SESSION['message_type'] = "error";
            header("Location: ../forgot_password.php?step=2&email=" . urlencode($email));
            exit;
        }
        
        if (strlen($otp) !== 6 || !ctype_digit($otp)) {
            $_SESSION['message'] = "Please enter a valid 6-digit OTP.";
            $_SESSION['message_type'] = "error";
            header("Location: ../forgot_password.php?step=2&email=" . urlencode($email));
            exit;
        }
        
        // Check OTP
        $stmt = $conn->prepare("SELECT id, otp, otp_expiry FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $_SESSION['message'] = "Invalid email address.";
            $_SESSION['message_type'] = "error";
            header("Location: ../forgot_password.php");
            exit;
        }
        
        $user = $result->fetch_assoc();
        $stored_otp = $user['otp'];
        $otp_expiry = $user['otp_expiry'];
        
        // Check if OTP is valid and not expired
        if (empty($stored_otp) || $stored_otp !== $otp) {
            $_SESSION['message'] = "Invalid OTP code. Please try again.";
            $_SESSION['message_type'] = "error";
            header("Location: ../forgot_password.php?step=2&email=" . urlencode($email));
            exit;
        }
        
        if (strtotime($otp_expiry) < time()) {
            $_SESSION['message'] = "OTP has expired. Please request a new one.";
            $_SESSION['message_type'] = "error";
            header("Location: ../forgot_password.php");
            exit;
        }
        
        // OTP is valid, proceed to password reset
        $_SESSION['message'] = "OTP verified successfully! Please enter your new password.";
        $_SESSION['message_type'] = "success";
        header("Location: ../forgot_password.php?step=3&email=" . urlencode($email));
        exit;
    }
    
    if ($action === 'reset_password') {
        $email = trim($_POST['email']);
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validate inputs
        if (empty($email) || empty($new_password) || empty($confirm_password)) {
            $_SESSION['message'] = "Please fill in all fields.";
            $_SESSION['message_type'] = "error";
            header("Location: ../forgot_password.php?step=3&email=" . urlencode($email));
            exit;
        }
        
        if ($new_password !== $confirm_password) {
            $_SESSION['message'] = "Passwords do not match.";
            $_SESSION['message_type'] = "error";
            header("Location: ../forgot_password.php?step=3&email=" . urlencode($email));
            exit;
        }
        
        // Validate password strength
        if (strlen($new_password) < 6) {
            $_SESSION['message'] = "Password must be at least 6 characters long.";
            $_SESSION['message_type'] = "error";
            header("Location: ../forgot_password.php?step=3&email=" . urlencode($email));
            exit;
        }
        
        // Check if user exists and OTP is still valid
        $stmt = $conn->prepare("SELECT id, otp, otp_expiry FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $_SESSION['message'] = "Invalid email address.";
            $_SESSION['message_type'] = "error";
            header("Location: ../forgot_password.php");
            exit;
        }
        
        $user = $result->fetch_assoc();
        $user_id = $user['id'];
        $otp_expiry = $user['otp_expiry'];
        
        // Check if OTP session is still valid (within 2 hours)
        if (strtotime($otp_expiry) < time()) {
            $_SESSION['message'] = "Session expired. Please start the password reset process again.";
            $_SESSION['message_type'] = "error";
            header("Location: ../forgot_password.php");
            exit;
        }
        
        // Store password as plain text (matching current system)
        // Update password and clear OTP
        $stmt = $conn->prepare("UPDATE users SET password = ?, otp = NULL, otp_expiry = NULL WHERE id = ?");
        $stmt->bind_param("si", $new_password, $user_id);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Password reset successful! You can now login with your new password.";
            $_SESSION['message_type'] = "success";
            header("Location: ../login.php?success=1");
        } else {
            $_SESSION['message'] = "Failed to update password. Please try again.";
            $_SESSION['message_type'] = "error";
            header("Location: ../forgot_password.php?step=3&email=" . urlencode($email));
        }
        exit;
    }
    
    // Invalid action
    $_SESSION['message'] = "Invalid action.";
    $_SESSION['message_type'] = "error";
    header("Location: ../forgot_password.php");
    exit;
}

// Handle GET requests (for AJAX resend OTP)
if (isset($_GET['action']) && $_GET['action'] === 'resend_otp') {
    $email = isset($_GET['email']) ? $_GET['email'] : '';
    
    if (empty($email)) {
        echo json_encode(array('success' => false, 'message' => 'Email is required'));
        exit;
    }
    
    // Check if user exists
    $stmt = $conn->prepare("SELECT id, name FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(array('success' => false, 'message' => 'User not found'));
        exit;
    }
    
    $user = $result->fetch_assoc();
    $user_id = $user['id'];
    $name = $user['name'];
    
    // Generate new OTP
    $otp = generateOTP(6);
    $otp_expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
    
    // Update user with new OTP
    $stmt = $conn->prepare("UPDATE users SET otp = ?, otp_expiry = ? WHERE id = ?");
    $stmt->bind_param("ssi", $otp, $otp_expiry, $user_id);
    
    if ($stmt->execute()) {
        if (sendOTPEmail($email, $name, $otp)) {
            echo json_encode(array('success' => true, 'message' => 'OTP resent successfully'));
        } else {
            echo json_encode(array('success' => false, 'message' => 'Failed to send OTP'));
        }
    } else {
        echo json_encode(array('success' => false, 'message' => 'Database error'));
    }
    exit;
}

// Redirect to forgot password page for invalid requests
header("Location: ../forgot_password.php");
exit;
?>
