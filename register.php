<?php
session_start();
require 'db.php';

$loginError = '';
$registerError = '';
$registerSuccess = '';



// REGISTER
if (isset($_POST['register'])) {
    $username = trim($_POST['username_register']);

    if (empty($username)) {
        $registerError = "Please enter a username.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);

        if ($stmt->rowCount() > 0) {
            $registerError = "Username already taken.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (username) VALUES (?)");
            $stmt->execute([$username]);

            // automatically log the user in after successful registration
            $_SESSION['username'] = $username;
            header("Location: dashboard1.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="icon" href="assest/logo.png" type="image/png">
    <style>
        body {
            font-family: 'Baloo 2', 'Comic Sans MS', Arial, sans-serif;
            background: linear-gradient(180deg, #B3E5FC 0%, #C8FFD4 100%);
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
        }
        .scene-bg {
            position: absolute;
            left: 0; right: 0; top: 0; bottom: 0;
            z-index: 0;
            width: 100vw;
            height: 100vh;
            background: linear-gradient(180deg, #B3E5FC 0%, #C8FFD4 100%);
            overflow: hidden;
        }
        .ground {
            position: absolute;
            left: 0; right: 0; bottom: 0;
            height: 40vh;
            background: linear-gradient(0deg, #C8FFD4 60%, #A7F3D0 100%);
            border-top-left-radius: 80px;
            border-top-right-radius: 80px;
            z-index: 0;
        }
        .grass {
            position:absolute;
            left:0;
            top:0;
            width:100vw;
            height:100vh;
            object-fit:cover;
            z-index:0;
            pointer-events:none;
        }
        .animated-picture1 {
            animation: cloudMoveRight 15s linear infinite;
            width: 400px;
            height: 200px;
            top: 40px;
            left: 50px;
            z-index: 1;
            position: absolute;
        }
        .animated-picture2 {
            animation: cloudMoveRight 15s linear infinite;
            width: 500px;
            height: 200px;
            top: 50px;
            left: 500px;
            z-index: 1;
            position: absolute;
        }
        .animated-picture3 {
            animation: cloudMoveRight 15s linear infinite;
            width: 350px;
            height: 200px;
            top: 100px;
            right: 120px;
            z-index: 3;
            position: absolute;
        }
        .tree {
            position: absolute;
            left: 1vh;
            width: 500px;
            height: 400px;
            background: none;
            bottom: 10vh;
            transform-origin: 50% 90%; /* pivot near the base of the tree */
            animation: sway 7s ease-in-out infinite;
            will-change: transform;
            z-index: 1;
            pointer-events: none;
        }
        .tree2 {
            position: absolute;
            right: 5vh;
            width: 550px;
            height: 700px;
            background: none;
            bottom: 10vh;
            transform-origin: 50% 90%; /* pivot near the base of the tree */
            will-change: transform;
            z-index: 2;
            pointer-events: none;
            animation: sway 6s ease-in-out infinite;
        }
        .birds {
            animation: cloudMoveLeft 15s linear infinite;
            width: 400px;
            height: 200px;
            top: 40px;
            left: auto;
            right: 50px;
            z-index: 1;
            position: absolute;
        }
        .buyak {
            position: absolute;
            right: 11vh;
            width: 300px;
            height: 160px;
            background: none;
            bottom: 15vh;
            z-index: 3; /* bring buyak in front of the tree */
            pointer-events: none;
        }
        .buyak1 {
            position: absolute;
            right: 25vh;
            width: 300px;
            height: 180px;
            background: none;
            bottom: 15vh;
            z-index: 3; /* bring buyak in front of the tree */
            pointer-events: none;
        }
        @keyframes cloudMoveLeft {
            0% { right: -400px; opacity: 0.92; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { right: 100vw; opacity: 0.92; }
        }
         @keyframes cloudMoveRight {
            0% { transform: translateX(0); }
            100% { transform: translateX(120px); }
        }
        @keyframes sway {
            0%   { transform: rotate(-2deg) translateY(0); }
            20%  { transform: rotate( 2deg) translateY(-3px); }
            40%  { transform: rotate(-1.2deg) translateY(0); }
            60%  { transform: rotate( 1.2deg) translateY(-2px); }
            80%  { transform: rotate(-1.5deg) translateY(0); }
            100% { transform: rotate(-2deg) translateY(0); }
        }
        .dashboard-title img {
            width: 220px;
            max-width: 90vw;
            height: auto;
            display: block;
            margin: 0 auto;
        }
        .login-container {
            position: relative;
            z-index: 3;
            width: 450px;
            margin: 0 auto;
            top: 30vh;
            background: rgba(255, 255, 255, 0.18);
            border-radius: 32px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.12);
            padding: 32px 32px 24px 32px;
            text-align: center;
        }
        .login-title {
            font-size: 2.2rem;
            font-weight: 900;
            color: #3B82F6;
            margin-bottom: 8px;
            font-family: 'Baloo 2', cursive;
        }
        .login-desc {
            font-size: 1.1rem;
            color: #000000ff;
            margin-bottom: 24px;
        }
        input[type="text"] {
            width: 90%;
            padding: 12px;
            margin: 18px 0;
            border-radius: 12px;
            border: 2px solid #A7F3D0;
            font-size: 1.1rem;
            background: #F0FFF4;
            transition: border 0.2s;
        }
        input[type="text"]:focus {
            border: 2px solid #3B82F6;
            outline: none;
        }
        input[type="submit"] {
            padding: 12px 32px;
            background: #FBBF24;
            color: #fff;
            border: none;
            border-radius: 16px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            margin: 0 8px;
            box-shadow: 0 2px 8px rgba(251,191,36,0.15);
            transition: background 0.2s;
        }
        input[type="submit"]:hover {
            background: #3B82F6;
        }
        .error { color: #F43F5E; margin-top: 10px; font-weight: 700; }
        .success { color: #22C55E; margin-top: 10px; font-weight: 700; }
        .login-btn {
            background: #3B82F6;
        }
        .register-btn {
            background: #FBBF24;
        }
        .login-switch {
            margin-top: 18px;
            color: #000000ff;
            font-size: 1rem;
        }
        .login-switch a {
            color: #3B82F6;
            font-weight: 700;
            text-decoration: none;
        }
        .login-switch a:hover {
            text-decoration: underline;
        }
        @media (max-width: 600px) {
            .login-container { width: 95vw; padding: 18px; }
            .character { width: 220px; height: 140px; }
        }
    </style>   
</head>
<body>
   <div class="scene-bg">
        <img src="assest/grass.jpg" class="grass" alt="Grass background">
        <img src="assest/clouds.png" class="cloud animated-picture1" alt="Cloud" loading="lazy" decoding="async">
        <img src="assest/clouds.png" class="cloud animated-picture2" alt="Cloud" loading="lazy" decoding="async">
        <img src="assest/clouds.png" class="cloud animated-picture3" alt="Cloud" loading="lazy" decoding="async">
        <img src="assest/birds.gif" class="birds" alt="Birds animation">
        <img src="assest/buyak.png" class="buyak" alt="Tree" loading="lazy" decoding="async">
        <img src="assest/buyak.png" class="buyak1" alt="Tree" loading="lazy" decoding="async">
        <img src="assest/tree1.png" class="tree" alt="Tree" loading="lazy" decoding="async">
        <img src="assest/tree2.png" class="tree2" alt="Character" loading="lazy" decoding="async">
        
        
    </div>
        <!-- Character illustration placeholder
        <img src="assest/bob.png" alt="Cute Characters" class="character" />-->
    </div>
    <div class="login-container">
         <div class="dashboard-title">
            <img src="assest/talas-isip.gif" alt="Talas-Isip" loading="lazy" decoding="async">
        </div>
        <div class="login-desc">Learn tagalog lessons</div>
        <form method="post">
            <input type="text" name="username_register" placeholder="Enter username" required><br>
            <input type="submit" name="register" value="Register" class="register-btn">
        </form>
        <?php if ($registerError): ?>
            <div class="error"><?= $registerError ?></div>
        <?php elseif ($registerSuccess): ?>
            <div class="success"><?= $registerSuccess ?></div>
        <?php elseif ($loginError): ?>
            <div class="error"><?= $loginError ?></div>
        <?php endif; ?>
        <div class="login-switch">Already have an account? <a href="login.php">Log in</a></div>
    </div>
</body>
</html>