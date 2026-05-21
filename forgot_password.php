<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - P.P. Savani University</title>
    <link rel="stylesheet" href="assets/css/global-styles.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .forgot-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .forgot-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .forgot-header h1 {
            color: #212529;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .forgot-header p {
            color: #6c757d;
            font-size: 14px;
            margin: 0;
        }

        .step-indicator {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 30px;
            gap: 10px;
        }

        .step {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #dee2e6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #6c757d;
            font-size: 14px;
        }

        .step.active {
            background: #007bff;
            color: white;
        }

        .step.completed {
            background: #28a745;
            color: white;
        }

        .step-line {
            width: 40px;
            height: 2px;
            background: #dee2e6;
        }

        .step-content {
            display: none;
        }

        .step-content.active {
            display: block;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            color: #212529;
            font-size: 14px;
        }

        .submit-btn {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 15px;
        }

        .submit-btn:hover {
            background: #0056b3;
            transform: translateY(-1px);
        }

        .back-btn {
            width: 100%;
            padding: 12px;
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: #545b62;
            transform: translateY(-1px);
        }

        .alert {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="forgot-container">
        <div class="forgot-header">
            <h1>Reset Password</h1>
            <p>Follow the steps to reset your password</p>
        </div>
        
        <div class="step-indicator">
            <div class="step active" id="step1-indicator">1</div>
            <div class="step-line"></div>
            <div class="step" id="step2-indicator">2</div>
            <div class="step-line"></div>
            <div class="step" id="step3-indicator">3</div>
        </div>

        <?php if(isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type']; ?>">
                <?php echo $_SESSION['message']; unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['test_mode']) && $_GET['test_mode'] == '1' && isset($_SESSION['test_otp'])): ?>
            <div class="alert alert-info" style="background: #e7f3ff; border: 2px solid #007bff; border-radius: 8px; padding: 20px; margin-bottom: 25px; text-align: center;">
                <h4 style="margin: 0 0 10px 0; color: #004085;">🧪 Test Mode - Email Not Configured</h4>
                <p style="margin: 0 0 15px 0; color: #004085;">Since email is not set up, here's your OTP for testing:</p>
                <div style="background: white; border: 2px dashed #007bff; border-radius: 8px; padding: 15px; margin: 10px 0;">
                    <span style="font-size: 24px; font-weight: bold; color: #007bff; letter-spacing: 3px; font-family: monospace;">
                        <?php echo $_SESSION['test_otp']; unset($_SESSION['test_otp']); ?>
                    </span>
                </div>
                <p style="margin: 0; font-size: 14px; color: #6c757d;">Copy this OTP and paste it in the field below</p>
            </div>
        <?php endif; ?>

        <!-- Step 1: Enter Email -->
        <div class="step-content active" id="step1">
            <form method="post" action="backend/forgot_password_process.php">
                <input type="hidden" name="action" value="send_otp">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email address" required>
                </div>
                <button type="submit" class="submit-btn">Send OTP</button>
            </form>
        </div>

        <!-- Step 2: Enter OTP -->
        <div class="step-content" id="step2">
            <form method="post" action="backend/forgot_password_process.php">
                <input type="hidden" name="action" value="verify_otp">
                <input type="hidden" name="email" id="email_hidden" value="">
                <div class="form-group">
                    <label for="otp">Enter OTP</label>
                    <input type="text" id="otp" name="otp" class="form-control" placeholder="Enter 6-digit OTP" maxlength="6" required>
                </div>
                <button type="submit" class="submit-btn">Verify OTP</button>
            </form>
        </div>

        <!-- Step 3: Reset Password -->
        <div class="step-content" id="step3">
            <form method="post" action="backend/forgot_password_process.php">
                <input type="hidden" name="action" value="reset_password">
                <input type="hidden" name="email" id="email_hidden2" value="">
                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Enter new password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Confirm new password" required>
                </div>
                <button type="submit" class="submit-btn">Reset Password</button>
            </form>
        </div>

        <button class="back-btn" onclick="window.location.href='login.php'">Back to Login</button>
    </div>

    <script>
        // Check URL parameters to show appropriate step
        const urlParams = new URLSearchParams(window.location.search);
        const step = urlParams.get('step');
        const email = urlParams.get('email');

        if(step === '2' && email) {
            showStep(2);
            document.getElementById('email_hidden').value = email;
        } else if(step === '3' && email) {
            showStep(3);
            document.getElementById('email_hidden2').value = email;
        }

        function showStep(stepNumber) {
            // Hide all steps
            document.querySelectorAll('.step-content').forEach(step => {
                step.classList.remove('active');
            });
            
            // Reset all step indicators
            document.querySelectorAll('.step').forEach(step => {
                step.classList.remove('active', 'completed');
            });
            
            // Show current step
            document.getElementById('step' + stepNumber).classList.add('active');
            document.getElementById('step' + stepNumber + '-indicator').classList.add('active');
            
            // Mark previous steps as completed
            for(let i = 1; i < stepNumber; i++) {
                document.getElementById('step' + i + '-indicator').classList.add('completed');
            }
        }
    </script>
</body>
</html>