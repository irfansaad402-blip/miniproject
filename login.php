

<?php


session_start();

$conn = mysqli_connect("localhost","root","","employee_db")
or die("Connection failed: " . mysqli_connect_error());

$error = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if($user && password_verify($password, $user['password'])){

        $_SESSION['user'] = $user['username'];

        header("Location: welcome.php");
        exit();

    } else {
        $error = "❌ Invalid email or password";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Cormorant+Garamond:wght@300;400;500&display=swap" rel="stylesheet">
  
</head>
<body>
<style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #0a0a0a;
            font-family: 'Cormorant Garamond', serif;
        }

        .wrapper {
            display: flex;
            width: 900px;
            max-width: 95%;
            min-height: 580px;
            background: #141414;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.6);
        }

        /* LEFT PANEL */
        .left-panel {
            flex: 1;
            background: linear-gradient(160deg, #1a1a1a 0%, #0d0d0d 100%);
            border-right: 1px solid #b8860b;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 50px 35px;
            text-align: center;
        }

        .restaurant-icon {
            font-size: 50px;
            margin-bottom: 20px;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            color: #d4af37;
            line-height: 1.3;
            margin-bottom: 10px;
        }

        .brand-tagline {
            color: #999;
            font-size: 15px;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 25px;
        }

        .divider {
            width: 60px;
            height: 1px;
            background: #b8860b;
            margin-bottom: 25px;
        }

        .left-quote {
            font-style: italic;
            font-size: 16px;
            color: #bbb;
            line-height: 1.6;
            max-width: 280px;
        }

        /* RIGHT PANEL */
        .right-panel {
            flex: 1;
            background: #181818;
            padding: 55px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-title {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: #fff;
            margin-bottom: 8px;
        }

        .login-subtitle {
            color: #999;
            font-size: 15px;
            margin-bottom: 30px;
        }

        .error-msg {
            background: rgba(178, 34, 34, 0.15);
            border: 1px solid #b22222;
            color: #ff8a8a;
            padding: 10px 14px;
            border-radius: 5px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #d4af37;
            font-size: 14px;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .input-wrap {
            display: flex;
            align-items: center;
            background: #0f0f0f;
            border: 1px solid #333;
            border-radius: 5px;
            padding: 0 14px;
            transition: 0.3s;
        }

        .input-wrap:hover,
        .input-wrap:focus-within {
            border-color: #b8860b;
        }

        .input-wrap .icon {
            font-size: 15px;
            margin-right: 10px;
            opacity: 0.8;
        }

        .input-wrap input {
            width: 100%;
            background: transparent;
            border: none;
            outline: none;
            color: #fff;
            font-family: 'Cormorant Garamond', serif;
            font-size: 16px;
            padding: 13px 0;
        }

        .input-wrap input::placeholder {
            color: #666;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            margin-top: 10px;
            background: linear-gradient(135deg, #d4af37, #b8860b);
            color: #0a0a0a;
            border: none;
            border-radius: 5px;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 2px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #f0c84a, #d4af37);
        }

        .bottom-ornament {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin: 30px 0 20px;
        }

        .bottom-ornament .line {
            flex: 1;
            height: 1px;
            background: #333;
        }

        .bottom-ornament .dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #b8860b;
        }

        .signup-link {
            text-align: center;
            color: #999;
            font-size: 14px;
        }

        .signup-link a {
            color: #d4af37;
            text-decoration: none;
            font-weight: 600;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .wrapper {
                flex-direction: column;
                width: 95%;
                min-height: auto;
            }

            .left-panel {
                padding: 35px 25px;
            }

            .right-panel {
                padding: 35px 30px;
            }

            .brand-name {
                font-size: 26px;
            }
        }

        @media (max-width: 480px) {
            .left-panel {
                padding: 25px 20px;
            }

            .left-quote {
                font-size: 14px;
            }

            .right-panel {
                padding: 30px 22px;
            }

            .login-title {
                font-size: 24px;
            }
        }
    </style>
<div class="wrapper">

    <!-- Left Decorative Panel -->
    <div class="left-panel">
        <div class="restaurant-icon">🍽️</div>
        <div class="brand-name">Login Your<br>Account</div>
        <div class="brand-tagline">Fine Dining</div>
        <div class="divider"></div>
        <div class="left-quote">"Where every meal is a journey, and every guest is family."</div>
    </div>

    <!-- Right Login Panel -->
    <div class="right-panel">
        <div class="login-title">Welcome Back</div>
        <div class="login-subtitle">Sign in to your account</div>

        <?php if(isset($error)): ?>
            <div class="error-msg">⚠️ &nbsp;<?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">

            

            <div class="form-group">
                <label>Email</label>
                <div class="input-wrap">
                    <span class="icon">✉️</span>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>
            </div>
             <div class="form-group">
                <label>Password</label>
                <div class="input-wrap">
                    <span class="icon">🔒</span>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
            </div>
<button type="submit" name="login" class="btn-login">LOGIN</button>
        </form>

        <div class="bottom-ornament">
            <div class="line"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="line"></div>
        </div>


        <div class="signup-link">
            Don't have an account? <a href="signup.php">Sign Up</a>
        </div>
    </div>

</div>

</body>
</html>