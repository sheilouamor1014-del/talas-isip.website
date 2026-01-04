<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: dashboard1.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Leksyon</title>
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
        .lessons-container {
            position: relative;
            z-index: 3;
            width: 90vw;
            max-width: 900px;
            margin: 0 auto;
            top: 10vh;
            background: rgba(255, 255, 255, 0);
            border-radius: 32px;
            padding: 32px 32px 24px 32px;
            text-align: center;
            box-shadow: none;
        }
        .lessons-title {
            font-size: 2.2rem;
            font-weight: 900;
            color: #3B82F6;
            margin-bottom: 8px;
            font-family: 'Baloo 2', cursive;
        }
        .lessons-desc {
            font-size: 1.1rem;
            color: #4B5563;
            margin-bottom: 24px;
        }
        .widgets-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr); /* 4 equal columns like lessons.php */
            gap: 10px;
            margin-bottom: 20px;
            align-items: stretch; /* Make all grid items same height */
        }
        .widget-card {
            background: linear-gradient(135deg, #A7F3D0 0%, #FDE68A 100%);
            border-radius: 24px;
            box-shadow: 0 10px 15px rgba(0,0,0,0.08);
            padding: 24px;
            border-bottom: 4px solid #4ADE80;
            transition: transform 0.2s ease-in-out;
            min-width: 0;
            width: 100%;
            box-sizing: border-box;
            height: 99%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .widget-card.red {
            background: linear-gradient(135deg, #FCA5A5 0%, #FDE68A 100%);
            border-bottom: 4px solid #F87171;
        }
        .widget-card.yellow {
            background: linear-gradient(135deg, #E9D5FF 0%, #A7F3D0 100%);
            border-bottom: 4px solid #C084FC;
        }
        .widget-card.orange {
            background: linear-gradient(135deg, #FED7AA 0%, #FDE68A 100%);
            border-bottom: 4px solid #FBBF24;
        }
        .widget-card.pink {
            background: linear-gradient(135deg, #FBCFE8 0%, #A7F3D0 100%);
            border-bottom: 4px solid #EC4899;
        }
        .widget-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        .widget-header h2{
            font-size: 1.25rem;
            font-weight: 700;
            color: #22C55E;
        }
        .widget-header .text-red-700 { color: #F43F5E; }
        .widget-header .text-yellow-700 { color: #A855F7; }
        .widget-header .text-orange-700 { color: #FBBF24; }
        .widget-header .text-pink-700 { color: #EC4899; }
        .widget-header span {
            font-size: 1.125rem;
            font-weight: 800;
        }
        .widget-header .text-green-500 { color: #4ADE80; }
        .widget-header .text-red-500 { color: #F87171; }
        .widget-header .text-yellow-500 { color: #C084FC; }
        .widget-header .text-orange-500 { color: #FBBF24; }
        .widget-header .text-pink-500 { color: #EC4899; }
        .widget-value {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 5px;
            color: #22C55E;
            top: 2px;
        }
        .widget-value.text-red-900 { color: #F43F5E; }
        .widget-value.text-yellow-900 { color: #A855F7; }
        .widget-value.text-orange-900 { color: #FBBF24; }
        .widget-value.text-pink-900 { color: #EC4899; }
        .widget-description {
            color: #4B5563;
            font-size: 1rem;
            margin-top: 8px;
        }
    
        @media (max-width: 600px) {
            .lessons-container { width: 98vw; padding: 12px; }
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
    <div class="lessons-container">
        <div class="lessons-title">📘 Maikling Kwento</div>
        <div class="lessons-desc">Basahin at tangkilikin ang mga maikling kwentong Filipino!</div>
        <div class="widgets-grid">
            <a href="Ang aking pamilya.php" class="widget-link" style="text-decoration:none;">
                <div class="widget-card">
                    <p class="widget-value">Ang Aking Pamilya</p>
                    <p class="widget-description">ni Jo Ann Q. Aquino</p>
                </div>
            </a>
            <a href="Si willy na masipag.php" class="widget-link" style="text-decoration:none;">
                <div class="widget-card red">
                    <p class="widget-value text-red-900">Si Willy na Masipag</p>
                </div>
            </a>
            <a href="Ang Vinta ni Victor.php" class="widget-link" style="text-decoration:none;">
                <div class="widget-card yellow">
                    <p class="widget-value text-yellow-900">Ang Vinta ni Victor.</p>
                </div>
            </a>
            <a href="isko sa ilog.php" class="widget-link" style="text-decoration:none;">
                <div class="widget-card orange">
                    <p class="widget-value text-orange-900">Isko sa Ilog</p>
                </div>
            </a>
            <a href="simo at sally.php" class="widget-link" style="text-decoration:none;">
                <div class="widget-card pink">
                    <p class="widget-value text-pink-900">Simo at Sally</p>
                </div>
            </a>
        </div>
        <div style="margin-top: 50px;">
            <a href="dashboard1.php" style="color: #000000ff; font-weight: 700; text-decoration: none; font-size: 1.1rem;">⬅ Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
