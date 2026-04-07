<?php 
include 'connection/db_conn.php';

session_start();

if (isset($_SESSION['lcs_user_id'])) {
    // Redirect based on acc_type
    if ($_SESSION['lcs_acc_type'] == 'admission') {
        header("Location: admission");
        exit();
    }
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iLSCore - Login | Lake Shore Colleges</title>
    <link rel="stylesheet" href="dist/css/bootstrap.min.css">
  
    <!-- Font Awesome -->
    <link rel="stylesheet" href="dist/v6.6.0/css/all.css">
    <link rel="stylesheet" href="dist/v6.6.0/css/sharp-solid.css">
    <link rel="stylesheet" href="dist/v6.6.0/css/sharp-regular.css">

    <link rel="stylesheet" href="node_modules/sweetalert2/dist/sweetalert2.min.css">
    <script src="node_modules/sweetalert2/dist/sweetalert2.min.js"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            height: 100%;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4efe9 100%);
        }

        /* Main Container with Background */
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .login-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                linear-gradient(rgba(255, 255, 255, 0.85), rgba(255, 255, 255, 0.92)),
                url('lsc_background.jpg') center/cover no-repeat;
            filter: brightness(1.05);
            z-index: 1;
        }

        /* LSC Background Text Overlay */
        .lsc-background-text {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 2;
            opacity: 0.1;
            pointer-events: none;
        }

        .lsc-background-text h1 {
            font-family: 'Times New Roman', serif;
            font-size: 4rem;
            color: #2d6a4f;
            text-align: center;
            line-height: 1.2;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .lsc-background-text .motto {
            font-family: 'Georgia', serif;
            font-size: 1.8rem;
            color: #1b4332;
            font-style: italic;
            letter-spacing: 2px;
        }

        .lsc-background-text .founded {
            font-family: 'Arial', sans-serif;
            font-size: 1.2rem;
            color: #40916c;
            margin-top: 10px;
            letter-spacing: 1px;
        }

        /* Login Container */
        .login-container {
            position: relative;
            z-index: 3;
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        /* Login Card */
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px 35px;
            box-shadow: 
                0 15px 35px rgba(45, 106, 79, 0.1),
                0 5px 15px rgba(0, 0, 0, 0.07),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(64, 145, 108, 0.2);
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 
                0 20px 40px rgba(45, 106, 79, 0.15),
                0 8px 20px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }

        /* Logo */
        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-container img {
            width: 90px;
            height: 90px;
            object-fit: contain;
            filter: drop-shadow(0 4px 6px rgba(45, 106, 79, 0.2));
        }

        /* Title */
        .login-title {
            text-align: center;
            color: #2d6a4f;
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 30px;
            position: relative;
            padding-bottom: 15px;
        }

        .login-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #2d6a4f, #52b788);
            border-radius: 2px;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #2d6a4f;
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .form-label i {
            color: #40916c;
            font-size: 1rem;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e9f5ec;
            border-radius: 12px;
            background: #f8fdf9;
            color: #2d6a4f;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #52b788;
            box-shadow: 0 0 0 3px rgba(82, 183, 136, 0.2);
            background: #ffffff;
        }

        .form-control::placeholder {
            color: #95d5b2;
        }

        /* Login Button */
        .login-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #2d6a4f 0%, #40916c 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(45, 106, 79, 0.3);
        }

        .login-btn:hover {
            background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(45, 106, 79, 0.4);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .login-btn i {
            font-size: 1.1rem;
        }

        /* Forgot Password */
        .forgot-password {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid rgba(64, 145, 108, 0.1);
        }

        .forgot-password a {
            color: #40916c;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .forgot-password a:hover {
            color: #2d6a4f;
            text-decoration: underline;
        }

        /* Footer */
        .login-footer {
            text-align: center;
            margin-top: 30px;
            color: #74c69d;
            font-size: 0.85rem;
            opacity: 0.8;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .login-wrapper {
                padding: 20px;
                background: linear-gradient(135deg, #f5f7fa 0%, #e4efe9 100%);
            }
            
            .login-wrapper::before {
                background: 
                    linear-gradient(rgba(255, 255, 255, 0.92), rgba(255, 255, 255, 0.95)),
                    url('lsc_background.jpg') center/cover no-repeat;
            }
            
            .lsc-background-text h1 {
                font-size: 2.5rem;
                letter-spacing: 2px;
            }
            
            .lsc-background-text .motto {
                font-size: 1.2rem;
            }
            
            .lsc-background-text .founded {
                font-size: 0.9rem;
            }
            
            .login-container {
                padding: 15px;
            }
            
            .login-card {
                padding: 30px 25px;
            }
            
            .login-title {
                font-size: 1.6rem;
            }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 25px 20px;
            }
            
            .logo-container img {
                width: 75px;
                height: 75px;
            }
            
            .login-title {
                font-size: 1.4rem;
            }
            
            .form-control {
                padding: 12px 14px;
            }
            
            .login-btn {
                padding: 14px;
                font-size: 1rem;
            }
        }

        /* Animation for form elements */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-card > * {
            animation: fadeInUp 0.5s ease forwards;
        }

        .login-card > *:nth-child(1) { animation-delay: 0.1s; }
        .login-card > *:nth-child(2) { animation-delay: 0.2s; }
        .login-card > *:nth-child(3) { animation-delay: 0.3s; }
        .login-card > *:nth-child(4) { animation-delay: 0.4s; }
        .login-card > *:nth-child(5) { animation-delay: 0.5s; }
        .login-card > *:nth-child(6) { animation-delay: 0.6s; }

        /* Loading animation for button */
        .login-btn.loading {
            position: relative;
            color: transparent;
        }

        .login-btn.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    
    <!-- LSC Background Text -->
    <div class="lsc-background-text">
        <h1>LAKE<br>SHORE<br>COLLEGES</h1>
        <div class="motto">PRO PATRIA</div>
        <div class="founded">FOUNDED A.D. 1931</div>
    </div>

    <!-- Login Form Container -->
    <div class="login-container">
        <div class="login-card">
            
            <!-- Logo -->
            <div class="logo-container">
                <img src="img/lsc_logo.png" alt="Lake Shore Colleges Logo">
            </div>

            <!-- Title -->
            <h2 class="login-title">Welcome Back</h2>

            <!-- Login Form -->
            <form class="loginForm" method="post">
                
                <!-- Username Field -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fa-regular fa-user"></i> Username
                    </label>
                    <input type="text"
                           class="form-control"
                           id="username"
                           name="username"
                           placeholder="Enter your username"
                           required>
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fa-solid fa-lock"></i> Password
                    </label>
                    <input type="password"
                           class="form-control"
                           id="password"
                           name="password"
                           placeholder="Enter your password"
                           required>
                </div>

                <!-- Login Button -->
                <button type="submit" class="login-btn">
                    <i class="fa-solid fa-right-to-bracket"></i> Login
                </button>

            </form>

            <!-- Forgot Password -->
            <div class="forgot-password">
                <a href="#" id="forgotPasswordLink">Forgot Password?</a>
            </div>

            <!-- Footer -->
            <div class="login-footer">
                &copy; <?php echo date('Y'); ?> Lake Shore Colleges. All rights reserved.
            </div>

        </div>
    </div>

</div>

<script src="node_modules/jquery/dist/jquery.slim.min.js"></script>
<script src="dist/js/bootstrap.min.js"></script>
<script src="dist/jquery/jquery.min.js"></script>

<script>
    $(document).ready(function() {
        // Form submission handler
        $('.loginForm').on('submit', function(event) {
            event.preventDefault(); // Prevent form submission

            var username = $('#username').val().trim();
            var password = $('#password').val().trim();
            var loginBtn = $(this).find('.login-btn');

            // Validation
            if (username === "" || password === "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Please enter both username and password!',
                    confirmButtonColor: '#2d6a4f',
                    background: '#f8fdf9',
                    color: '#2d6a4f'
                });
                return;
            }

            // Add loading state to button
            loginBtn.addClass('loading');

            // Submit form via AJAX
            $.ajax({
                type: 'POST',
                url: './Login/login.php',
                data: $(this).serialize(),
                success: function(response) {
                    // Remove loading state
                    loginBtn.removeClass('loading');
                    
                    if (response === 'Password incorrect') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Invalid Password',
                            text: 'The password you entered is incorrect.',
                            confirmButtonColor: '#2d6a4f',
                            background: '#f8fdf9',
                            color: '#2d6a4f'
                        });
                    } else if (response === 'Username not found') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Username Not Found',
                            text: 'The username does not exist in our system.',
                            confirmButtonColor: '#2d6a4f',
                            background: '#f8fdf9',
                            color: '#2d6a4f'
                        });
                    } else {
                        // Successful login - redirect
                        window.location.href = response;
                    }
                },
                error: function() {
                    // Remove loading state
                    loginBtn.removeClass('loading');
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Connection Error',
                        text: 'Unable to connect to server. Please try again.',
                        confirmButtonColor: '#2d6a4f',
                        background: '#f8fdf9',
                        color: '#2d6a4f'
                    });
                }
            });
        });

        // Forgot password link handler
        $('#forgotPasswordLink').on('click', function(e) {
            e.preventDefault();
            Swal.fire({
                icon: 'info',
                title: 'Forgot Password?',
                html: 'Please contact the system administrator or visit the IT department for password assistance.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#2d6a4f',
                background: '#f8fdf9',
                color: '#2d6a4f'
            });
        });

        // Add focus effects
        $('.form-control').on('focus', function() {
            $(this).parent().find('.form-label').css('color', '#1b4332');
        }).on('blur', function() {
            $(this).parent().find('.form-label').css('color', '#2d6a4f');
        });
    });
</script>
</body>
</html>