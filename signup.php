<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "employee_db") 
    or die("Connection failed: " . mysqli_connect_error());

if (isset($_POST['signup'])) {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hash);

    if ($stmt->execute()) {
        $success = "Account created successfully!";
        header("refresh:2;url=login.php");
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up – La Maison Rouge</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Cormorant+Garamond:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            margin: 0; padding: 0; box-sizing: border-box;
        }

        :root {
            --gold: #C9A84C;
            --gold-light: #E8C97A;
            --gold-dark: #8B6914;
            --dark: #0D0A07;
            --dark-card: #1A1410;
            --dark-input: #211A12;
            --cream: #F5EDD8;
            --text-muted: #8A7560;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--dark);
            background-image:
                radial-gradient(ellipse at 80% 50%, rgba(201,168,76,0.07) 0%, transparent 60%),
                radial-gradient(ellipse at 20% 80%, rgba(201,168,76,0.05) 0%, transparent 50%);
            font-family: 'Cormorant Garamond', serif;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                repeating-linear-gradient(0deg, transparent, transparent 80px, rgba(201,168,76,0.03) 80px, rgba(201,168,76,0.03) 81px),
                repeating-linear-gradient(90deg, transparent, transparent 80px, rgba(201,168,76,0.03) 80px, rgba(201,168,76,0.03) 81px);
            pointer-events: none;
        }

        .wrapper {
            display: flex;
            width: 900px;
            max-width: 95vw;
            min-height: 600px;
            border-radius: 4px;
            overflow: hidden;
            box-shadow:
                0 0 0 1px rgba(201,168,76,0.15),
                0 40px 80px rgba(0,0,0,0.7),
                0 0 100px rgba(201,168,76,0.05);
            animation: fadeUp 0.8s ease forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }

        /* ── Left Panel ── */
        .left-panel {
            flex: 1;
            background:
                linear-gradient(160deg, rgba(13,10,7,0.55) 0%, rgba(13,10,7,0.88) 100%),
                url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800&q=80') center/cover no-repeat;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 50px 40px;
            position: relative;
            border-right: 1px solid rgba(201,168,76,0.2);
        }

        .left-panel::before {
            content: '';
            position: absolute;
            inset: 14px;
            border: 1px solid rgba(201,168,76,0.13);
            border-radius: 2px;
            pointer-events: none;
        }

        .restaurant-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-8px); }
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: var(--gold-light);
            letter-spacing: 3px;
            text-align: center;
            line-height: 1.25;
            margin-bottom: 10px;
        }

        .brand-tagline {
            font-size: 0.85rem;
            color: var(--text-muted);
            letter-spacing: 5px;
            text-transform: uppercase;
            text-align: center;
            margin-bottom: 35px;
        }

        .divider {
            width: 60px;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            margin: 0 auto 30px;
        }

        .perks {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .perks li {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.95rem;
            color: rgba(245,237,216,0.5);
            letter-spacing: 0.5px;
        }

        .perks li .perk-icon {
            font-size: 1.1rem;
            color: var(--gold-dark);
        }

        /* ── Right Panel ── */
        .right-panel {
            width: 420px;
            background: var(--dark-card);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px 45px;
        }

        .signup-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.9rem;
            color: var(--cream);
            margin-bottom: 6px;
            letter-spacing: 1px;
        }

        .signup-subtitle {
            font-size: 0.95rem;
            color: var(--text-muted);
            margin-bottom: 35px;
            letter-spacing: 1px;
        }

        /* Alerts */
        .alert {
            padding: 12px 16px;
            border-radius: 3px;
            font-size: 0.9rem;
            margin-bottom: 22px;
            letter-spacing: 0.5px;
        }

        .alert-error {
            background: rgba(180,60,60,0.12);
            border: 1px solid rgba(180,60,60,0.3);
            color: #e07070;
            animation: shake 0.4s ease;
        }

        .alert-success {
            background: rgba(60,150,80,0.12);
            border: 1px solid rgba(60,150,80,0.3);
            color: #70c080;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25%       { transform: translateX(-8px); }
            75%       { transform: translateX(8px); }
        }

        /* Form */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 0.75rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 9px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap .icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1rem;
            color: var(--text-muted);
            transition: color 0.3s;
            pointer-events: none;
        }

        .form-group input {
            width: 100%;
            padding: 13px 16px 13px 44px;
            background: var(--dark-input);
            border: 1px solid rgba(201,168,76,0.15);
            border-radius: 3px;
            color: var(--cream);
            font-family: 'Cormorant Garamond', serif;
            font-size: 1rem;
            letter-spacing: 0.5px;
            outline: none;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-group input::placeholder {
            color: var(--text-muted);
            font-style: italic;
        }

        .form-group input:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(201,168,76,0.08);
        }

        .input-wrap:focus-within .icon { color: var(--gold); }

        /* Button */
        .btn-signup {
            width: 100%;
            padding: 15px;
            margin-top: 8px;
            background: linear-gradient(135deg, var(--gold-dark) 0%, var(--gold) 50%, var(--gold-light) 100%);
            background-size: 200% 200%;
            background-position: left center;
            border: none;
            border-radius: 3px;
            color: var(--dark);
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 4px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-position 0.4s ease, box-shadow 0.3s, transform 0.2s;
            position: relative;
            overflow: hidden;
        }

        .btn-signup::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.18), transparent);
            transition: left 0.5s;
        }

        .btn-signup:hover::before { left: 100%; }

        .btn-signup:hover {
            background-position: right center;
            box-shadow: 0 8px 30px rgba(201,168,76,0.3);
            transform: translateY(-1px);
        }

        .btn-signup:active { transform: translateY(0); }

        /* Ornament + link */
        .bottom-ornament {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 30px;
        }

        .bottom-ornament .line {
            flex: 1;
            height: 1px;
            background: rgba(201,168,76,0.15);
        }

        .bottom-ornament .dot {
            width: 4px; height: 4px;
            border-radius: 50%;
            background: var(--gold-dark);
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.92rem;
            color: var(--text-muted);
        }

        .login-link a {
            color: var(--gold);
            text-decoration: none;
            border-bottom: 1px solid transparent;
            transition: color 0.2s, border-color 0.2s;
        }

        .login-link a:hover {
            color: var(--gold-light);
            border-bottom-color: var(--gold-light);
        }

        @media (max-width: 680px) {
            .left-panel  { display: none; }
            .right-panel { width: 100%; padding: 40px 28px; }
        }
    </style>
</head>
<body>

<div class="wrapper">

    <!-- Left Panel -->
    <div class="left-panel">
        <div class="restaurant-icon">🍽️</div>
        <div class="brand-name">La Maison<br>Rouge</div>
        <div class="brand-tagline">Fine Dining</div>
        <div class="divider"></div>
        <ul class="perks">
            <li><span class="perk-icon">✦</span> Exclusive table reservations</li>
            <li><span class="perk-icon">✦</span> Members-only chef specials</li>
            <li><span class="perk-icon">✦</span> Priority event invitations</li>
            <li><span class="perk-icon">✦</span> Personalised dining experience</li>
        </ul>
    </div>

    <!-- Right Signup Panel -->
    <div class="right-panel">
        <div class="signup-title">Create Account</div>
        <div class="signup-subtitle">Join our exclusive dining family</div>

        <?php if (isset($error)): ?>
            <div class="alert alert-error">⚠️ &nbsp;<?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (isset($success)): ?>
            <div class="alert alert-success">✔ &nbsp;<?= htmlspecialchars($success) ?> Redirecting…</div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">

            <div class="form-group">
                <label>Username</label>
                <div class="input-wrap">
                    <span class="icon">👤</span>
                    <input type="text" name="username" placeholder="Your name" required>
                </div>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <div class="input-wrap">
                    <span class="icon">✉</span>
                    <input type="email" name="email" placeholder="you@example.com" required>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrap">
                    <span class="icon">🔒</span>
                    <input type="password" name="password" placeholder="Create a password" required>
                </div>
            </div>

            <button type="submit" name="signup" class="btn-signup">Sign Up</button>

        </form>

        <div class="bottom-ornament">
            <div class="line"></div>
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
            <div class="line"></div>
        </div>

        <div class="login-link">
            Already have an account? <a href="login.php">Login</a>
        </div>
    </div>

</div>

</body>
</html>