<?php
// Email Configuration using PHPMailer (Better Windows/WAMP Support)

// Load email settings
if (file_exists(__DIR__ . '/email_settings.php')) {
    include __DIR__ . '/email_settings.php';
} else {
    die('Email settings not configured. Please run install_phpmailer_now.php');
}

// OTP Settings
$otp_expiry_minutes = 60; // OTP expires in 60 minutes
$otp_length = 6; // 6-digit OTP

// Check if PHPMailer is available
function isPHPMailerAvailable() {
    $paths = [
        __DIR__ . '/../PHPMailer/src/PHPMailer.php',
        __DIR__ . '/../PHPMailer/PHPMailer.php',
        __DIR__ . '/../vendor/autoload.php'
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            return $path;
        }
    }
    return false;
}

// Load PHPMailer
$phpmailer_path = isPHPMailerAvailable();
if ($phpmailer_path) {
    if (strpos($phpmailer_path, 'autoload.php') !== false) {
        require_once $phpmailer_path;
    } else if (strpos($phpmailer_path, '/src/') !== false) {
        require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
        require_once __DIR__ . '/../PHPMailer/src/SMTP.php';
        require_once __DIR__ . '/../PHPMailer/src/Exception.php';
    } else {
        require_once __DIR__ . '/../PHPMailer/PHPMailer.php';
        require_once __DIR__ . '/../PHPMailer/SMTP.php';
        require_once __DIR__ . '/../PHPMailer/Exception.php';
    }
}

// Function to send email using PHPMailer
function sendSMTPEmail($to_email, $to_name, $subject, $html_body) {
    global $smtp_config;
    
    try {
        // Check if PHPMailer is available
        if (!isPHPMailerAvailable()) {
            logEmailAttempt($to_email, false, "PHPMailer not installed. Please run install_phpmailer_now.php");
            return false;
        }
        
        // Create PHPMailer instance
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host = $smtp_config['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $smtp_config['username'];
        $mail->Password = $smtp_config['password'];
        $mail->SMTPSecure = $smtp_config['encryption'];
        $mail->Port = $smtp_config['port'];
        
        // Disable SSL verification for Windows/WAMP
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
        
        // Email content
        $mail->setFrom($smtp_config['from_email'], $smtp_config['from_name']);
        $mail->addAddress($to_email, $to_name);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $html_body;
        $mail->CharSet = 'UTF-8';
        
        // Send email
        $mail->send();
        
        logEmailAttempt($to_email, true, "Email sent successfully via PHPMailer");
        return true;
        
    } catch (Exception $e) {
        logEmailAttempt($to_email, false, "PHPMailer Error: " . $e->getMessage());
        return false;
    }
}

// Enhanced email template with better styling
function getOTPEmailTemplate($name, $otp) {
    $current_year = date('Y');
    return "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Password Reset OTP</title>
        <style>
            body { 
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
                line-height: 1.6; 
                color: #333; 
                margin: 0; 
                padding: 0; 
                background-color: #f4f4f4; 
            }
            .container { 
                max-width: 600px; 
                margin: 20px auto; 
                background: white; 
                border-radius: 10px; 
                overflow: hidden; 
                box-shadow: 0 0 20px rgba(0,0,0,0.1); 
            }
            .header { 
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                color: white; 
                padding: 30px; 
                text-align: center; 
            }
            .header h1 { 
                margin: 0; 
                font-size: 28px; 
                font-weight: 600; 
            }
            .content { 
                padding: 40px 30px; 
            }
            .greeting { 
                font-size: 18px; 
                margin-bottom: 20px; 
                color: #2c3e50; 
            }
            .otp-container { 
                text-align: center; 
                margin: 30px 0; 
                padding: 25px; 
                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); 
                border-radius: 10px; 
                border: 2px dashed #667eea; 
            }
            .otp-label { 
                font-size: 16px; 
                color: #666; 
                margin-bottom: 10px; 
            }
            .otp { 
                font-size: 36px; 
                font-weight: bold; 
                color: #667eea; 
                letter-spacing: 8px; 
                font-family: 'Courier New', monospace; 
                margin: 10px 0; 
            }
            .instructions { 
                background: #fff3cd; 
                border: 1px solid #ffeaa7; 
                border-radius: 8px; 
                padding: 20px; 
                margin: 25px 0; 
            }
            .instructions h3 { 
                color: #856404; 
                margin-top: 0; 
                font-size: 16px; 
            }
            .instructions ul { 
                color: #856404; 
                margin: 10px 0; 
                padding-left: 20px; 
            }
            .instructions li { 
                margin: 8px 0; 
            }
            .security-note { 
                background: #d1ecf1; 
                border: 1px solid #bee5eb; 
                border-radius: 8px; 
                padding: 15px; 
                margin: 20px 0; 
                font-size: 14px; 
                color: #0c5460; 
            }
            .footer { 
                background: #f8f9fa; 
                padding: 25px; 
                text-align: center; 
                border-top: 1px solid #dee2e6; 
                color: #6c757d; 
                font-size: 14px; 
            }
            @media (max-width: 600px) {
                .container { margin: 10px; }
                .content { padding: 20px; }
                .otp { font-size: 28px; letter-spacing: 4px; }
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>🔐 Password Reset Request</h1>
                <p>P.P. Savani University Security</p>
            </div>
            
            <div class='content'>
                <div class='greeting'>
                    Hello <strong>$name</strong>,
                </div>
                
                <p>We received a request to reset your password for your P.P. Savani University account. To proceed with the password reset, please use the One-Time Password (OTP) below:</p>
                
                <div class='otp-container'>
                    <div class='otp-label'>Your OTP Code:</div>
                    <div class='otp'>$otp</div>
                    <div style='font-size: 14px; color: #666; margin-top: 10px;'>
                        ⏰ Valid for 1 hour from now
                    </div>
                </div>
                
                <div class='instructions'>
                    <h3>📋 How to use this OTP:</h3>
                    <ul>
                        <li>Go back to the password reset page</li>
                        <li>Enter this 6-digit OTP code</li>
                        <li>Create your new password</li>
                        <li>Login with your new credentials</li>
                    </ul>
                </div>
                
                <div class='security-note'>
                    <strong>🛡️ Security Notice:</strong><br>
                    • This OTP will expire in <strong>1 hour</strong><br>
                    • Never share this code with anyone<br>
                    • If you didn't request this reset, please ignore this email<br>
                    • Contact support if you have concerns
                </div>
                
                <p>If you're having trouble, you can contact our support team for assistance.</p>
            </div>
            
            <div class='footer'>
                <p>This is an automated message from <strong>P.P. Savani University</strong></p>
                <p>Please do not reply to this email.</p>
                <p>&copy; $current_year P.P. Savani University. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";
}

// Function to validate email format
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Function to log email attempts (for debugging)
function logEmailAttempt($email, $success, $error = '') {
    $log_entry = date('Y-m-d H:i:s') . " - Email to: $email - Success: " . ($success ? 'YES' : 'NO');
    if ($error) {
        $log_entry .= " - Error: $error";
    }
    $log_entry .= "\n";
    
    // Log to file (create logs directory if it doesn't exist)
    $log_dir = __DIR__ . '/logs';
    if (!file_exists($log_dir)) {
        mkdir($log_dir, 0777, true);
    }
    file_put_contents($log_dir . '/email_log.txt', $log_entry, FILE_APPEND | LOCK_EX);
}
?>
