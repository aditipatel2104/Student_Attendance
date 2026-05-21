<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - P.P. Savani University</title>
    <link rel="stylesheet" href="assets/css/global-styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            position: relative;
            overflow-x: hidden;
            overflow-y: auto;
        }

        /* Slideshow Background */
        .slideshow-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .slideshow-background::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.2);
            z-index: 2;
        }

        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0;
            transition: opacity 1s ease-in-out;
            z-index: 1;
            filter: none;
        }

        .slide.active {
            opacity: 1;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        .register-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: none;
            border-radius: 20px;
            padding: 45px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.3);
            position: relative;
            z-index: 1;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .register-header .logo {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .register-header h1 {
            color: #1a1a1a;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .register-header p {
            color: #6c757d;
            font-size: 15px;
            font-weight: 400;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1a1a1a;
            font-size: 14px;
            letter-spacing: 0.2px;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            background: #fff;
        }

        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .form-control::placeholder {
            color: #adb5bd;
        }

        .form-select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23667eea' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 40px;
        }

        .register-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-top: 10px;
        }

        .register-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        }

        .register-btn:active {
            transform: translateY(0);
        }

        .login-section {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 2px solid #f1f3f5;
            font-size: 15px;
            color: #6c757d;
        }

        .login-section a {
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .login-section a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .alert {
            margin-bottom: 25px;
            padding: 14px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-danger {
            background: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .password-strength {
            margin-top: 8px;
            height: 4px;
            background: #e9ecef;
            border-radius: 2px;
            overflow: hidden;
            display: none;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .password-strength.weak .password-strength-bar {
            width: 33%;
            background: #dc3545;
        }

        .password-strength.medium .password-strength-bar {
            width: 66%;
            background: #ffc107;
        }

        .password-strength.strong .password-strength-bar {
            width: 100%;
            background: #28a745;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .register-container {
                padding: 30px 25px;
            }

            .register-header h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>
    <!-- Slideshow Background -->
    <div class="slideshow-background">
        <div class="slide active" style="background-image: url('images/campus1.jpg');"></div>
        <div class="slide" style="background-image: url('images/campus2.jpg');"></div>
        <div class="slide" style="background-image: url('images/campus3.jpg');"></div>
        <div class="slide" style="background-image: url('images/campus4.jpg');"></div>
        <div class="slide" style="background-image: url('images/campus5.jpg');"></div>
        <div class="slide" style="background-image: url('images/campus.jpeg');"></div>
    </div>

    <div class="register-container">
        <div class="register-header">
            <div class="logo">📝</div>
            <h1>Create Account</h1>
            <p>Join P.P. Savani University today</p>
        </div>

        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger">
                <?php 
                if($_GET['error'] == 'username_exists') {
                    echo 'Username already exists! Please choose another.';
                } elseif($_GET['error'] == 'email_exists') {
                    echo 'Email already exists! Please use another email.';
                } elseif($_GET['error'] == 'database_error') {
                    echo 'Registration failed. Please try again.';
                } else {
                    echo 'Registration failed. Please try again.';
                }
                ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success">
                Registration successful! Please login with your credentials.
            </div>
        <?php endif; ?>

        <form method="post" action="backend/register_process.php">
            <div class="form-group">
                <label for="role">Role</label>
                <select name="role" id="role" class="form-select" required>
                    <option value="">Select Role</option>
                    <option value="student">Student</option>
                    <option value="staff">Staff</option>
                </select>
            </div>

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Choose a username" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email address" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Create a strong password" required minlength="8">
                <div class="password-strength" id="passwordStrength">
                    <div class="password-strength-bar"></div>
                </div>
                <small style="color: #6c757d; font-size: 12px; margin-top: 5px; display: block;">Minimum 8 characters</small>
            </div>

            <!-- Parent Information (Only for Students) -->
            <div id="parentFields" style="display: none;">
                <div style="margin: 30px 0 20px 0; padding-top: 20px; border-top: 2px solid #f1f3f5;">
                    <h3 style="color: #667eea; font-size: 18px; margin-bottom: 15px;">👪 Parent Information</h3>
                    <p style="color: #6c757d; font-size: 13px; margin-bottom: 20px;">
                        Parent can use this information to login and monitor your progress
                    </p>
                </div>

                <div class="form-group">
                    <label for="parent_name">Parent Name</label>
                    <input type="text" id="parent_name" name="parent_name" class="form-control" placeholder="Enter parent's full name">
                </div>

                <div class="form-group">
                    <label for="parent_email">Parent Email (Login ID)</label>
                    <input type="email" id="parent_email" name="parent_email" class="form-control" placeholder="parent@example.com">
                    <small style="color: #6c757d; font-size: 12px; margin-top: 5px; display: block;">
                        Parent will use this email to login to parent portal
                    </small>
                </div>

                <div class="form-group">
                    <label for="parent_phone">Parent Phone</label>
                    <input type="text" id="parent_phone" name="parent_phone" class="form-control" placeholder="+91 1234567890">
                </div>

                <div class="form-group">
                    <label for="parent_password">Parent Password</label>
                    <input type="password" id="parent_password" name="parent_password" class="form-control" placeholder="Create parent login password">
                    <small style="color: #6c757d; font-size: 12px; margin-top: 5px; display: block;">
                        Parent will use this password to login
                    </small>
                </div>
            </div>

            <button type="submit" name="register" class="register-btn">
                Create Account
            </button>
        </form>

        <div class="login-section">
            Already have an account? <a href="login.php">Sign in here</a>
        </div>
    </div>

    <script>
        // Slideshow functionality
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const totalSlides = slides.length;

        function showNextSlide() {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % totalSlides;
            slides[currentSlide].classList.add('active');
        }

        // Change slide every 2 seconds
        setInterval(showNextSlide, 2000);

        // Show/hide parent fields based on role
        const roleSelect = document.getElementById('role');
        const parentFields = document.getElementById('parentFields');
        
        roleSelect.addEventListener('change', function() {
            if(this.value === 'student') {
                parentFields.style.display = 'block';
            } else {
                parentFields.style.display = 'none';
            }
        });
        
        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const strengthIndicator = document.getElementById('passwordStrength');

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            strengthIndicator.style.display = 'block';
            
            // Remove all classes
            strengthIndicator.classList.remove('weak', 'medium', 'strong');
            
            // Calculate strength
            let strength = 0;
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            
            // Apply class based on strength
            if (strength <= 1) {
                strengthIndicator.classList.add('weak');
            } else if (strength <= 3) {
                strengthIndicator.classList.add('medium');
            } else {
                strengthIndicator.classList.add('strong');
            }
        });

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            
            if (password.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters long');
                return false;
            }
        });
    </script>
</body>
</html>
