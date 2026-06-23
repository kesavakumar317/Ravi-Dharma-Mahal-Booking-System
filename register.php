<?php
include "db.php";

$error = "";

if (isset($_POST['register'])) {

    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $pass  = md5($_POST['password']);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT user_id FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $error = "Email already registered. Please login.";
    } else {
        // Basic validation could go here
        mysqli_query($conn, "INSERT INTO users(name,email,phone,password)
                             VALUES('$name','$email','$phone','$pass')");
        // Redirect to login
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Ravi Dharma Mahal</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --primary: #7b2cbf;
            --primary-dark: #5a189a;
            --accent: #ffb703;
            --text-dark: #1f2933;
            --text-light: #64748b;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #240046, #7b2cbf, #9d4edd);
            background-size: 200% 200%;
            animation: gradientMove 15s ease infinite;
            position: relative;
            overflow: hidden;
        }

        /* Abstract Background Shapes */
        .shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 0;
            animation: float 20s infinite;
        }
        .shape-1 {
            width: 400px;
            height: 400px;
            background: #ffb703;
            top: -100px;
            left: -100px;
            opacity: 0.4;
        }
        .shape-2 {
            width: 300px;
            height: 300px;
            background: #3c096c;
            bottom: -50px;
            right: -50px;
            opacity: 0.5;
            animation-delay: -5s;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(20px); }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            width: 100%;
            max-width: 460px;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            position: relative;
            z-index: 10;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            transform: translateY(20px);
            opacity: 0;
            animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes slideUp {
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            position: relative;
        }
        
        /* Language Toggle - Absolute top right of card */
        .lang-toggle {
            position: absolute;
            top: -20px;
            right: -20px;
            background: #f1e8ff;
            border-radius: 20px;
            padding: 4px;
            display: flex;
            gap: 4px;
        }
        
        .lang-toggle button {
            border: none;
            background: transparent;
            padding: 6px 10px;
            border-radius: 16px;
            font-size: 12px;
            font-weight: 700;
            color: var(--primary);
            cursor: pointer;
            transition: 0.3s;
        }
        
        .lang-toggle button:hover {
            background: rgba(123, 44, 191, 0.1);
        }
        
        .lang-toggle button[aria-pressed="true"] {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 2px 5px rgba(123, 44, 191, 0.3);
        }

        .header .icon-bg {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
            box-shadow: 0 10px 20px rgba(123, 44, 191, 0.3);
            transform: rotate(-5deg);
        }

        .header h2 {
            color: var(--text-dark);
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .header p {
            color: var(--text-light);
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 18px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: var(--text-dark);
            font-weight: 600;
            font-size: 13px;
            margin-left: 4px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            transition: 0.3s;
            z-index: 2;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px 14px 45px;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            font-size: 15px;
            transition: all 0.3s ease;
            outline: none;
            background: #f8fafc;
        }

        .form-control:focus {
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(123, 44, 191, 0.1);
        }

        .form-control:focus + i {
            color: var(--primary);
        }

        .btn-register {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--accent), #ffca3a);
            color: var(--text-dark);
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 5px;
            box-shadow: 0 10px 20px rgba(255, 183, 3, 0.25);
        }

        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(255, 183, 3, 0.4);
        }

        .btn-register:active {
            transform: translateY(-1px);
        }

        .error-msg {
            background: #fee2e2;
            color: #ef4444;
            padding: 12px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid #fecaca;
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #f1f5f9;
        }
        
        .login-link span {
            color: var(--text-light);
            font-size: 14px;
        }
        
        .login-link a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
            font-size: 15px;
            margin-left: 5px;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        .back-link {
            text-align: center;
            margin-top: 24px;
        }
        
        .back-link a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: 0.3s;
        }
        
        .back-link a:hover {
            color: #fff;
            text-decoration: underline;
        }

        /* Mobile Responsive */
        @media (max-width: 480px) {
            .login-card {
                padding: 30px 20px;
                margin: 20px;
            }
            .lang-toggle {
                top: 10px;
                right: 10px;
            }
        }
    </style>
</head>
<body>

    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>

    <div class="login-card">
        <div class="header">
            <div class="lang-toggle">
                <button type="button" data-lang-btn data-lang="en" aria-pressed="true">EN</button>
                <button type="button" data-lang-btn data-lang="ta" aria-pressed="false">TA</button>
            </div>
            
            <div class="icon-bg">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h2 data-i18n="register_title">Create Account</h2>
            <p>Join us to book your perfect event hall</p>
        </div>

        <?php if($error): ?>
            <div class="error-msg">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="form-group">
                <label>Full Name</label>
                <div class="input-wrapper">
                    <input type="text" name="name" class="form-control" data-i18n-placeholder="register_name" placeholder="John Doe" required>
                    <i class="fa-regular fa-user"></i>
                </div>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <div class="input-wrapper">
                    <input type="email" name="email" class="form-control" data-i18n-placeholder="register_email" placeholder="john@example.com" required>
                    <i class="fa-regular fa-envelope"></i>
                </div>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <div class="input-wrapper">
                    <input type="tel" name="phone" class="form-control" data-i18n-placeholder="register_phone" placeholder="9876543210" required>
                    <i class="fa-solid fa-phone"></i>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <input type="password" name="password" class="form-control" data-i18n-placeholder="register_password" placeholder="••••••••" required>
                    <i class="fa-solid fa-lock"></i>
                </div>
            </div>

            <button type="submit" name="register" class="btn-register" data-i18n="register_btn">
                Register
            </button>
            
            <div class="login-link">
                <span data-i18n="register_have_account">Already have an account?</span>
                <a href="login.php" data-i18n="register_login">Login</a>
            </div>
        </form>
    </div>

    <div class="back-link" style="position:absolute; bottom:30px; margin:0; width:100%;">
        <a href="index.php"><i class="fa-solid fa-house"></i> Back to Main Website</a>
    </div>

    <script src="assets/js/i18n.js"></script>
</body>
</html>
