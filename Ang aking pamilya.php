<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assest/logo.png" type="image/png">
    <title>Ang Aking Pamilya</title>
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

        /* grass image covers the scene background */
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
        
        .container {
            background-size: cover;
            max-width: 700px;
            margin: 0 auto;
            padding: 32px 16px;
            background-color: rgba(104, 176, 104, 0.04);
            border-radius: 32px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.10);
            margin-top: 0px;
            position: relative;
            z-index: 1;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px 32px 0 32px;
            position: relative;
            z-index: 2;
        }
        .home-btn {
            background: #FCE7F3;
            border: none;
            border-radius: 50%;
            width: 64px;
            height: 64px;
            box-shadow: 0 2px 8px rgba(251, 190, 36, 0.04);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            margin-right: 16px;
        }
        .home-btn img {
            width: 40px;
            height: 40px;
        }
        /* Custom styles for the video container */
        .video-container {
            width: 100%;
            max-width: 700px; /* Match the original container max-width */
            margin: 0 auto;
            background: #ffff;
            border-radius: 0 0 32px 32px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.10);
            margin-top: -8px;
            padding: 0;
            overflow: hidden; /* Ensure video respects border radius */
        }
        .video-player {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 0 0 32px 32px;
        }

        @media (max-width: 600px) {
            .container { width: 98vw; padding: 10px; }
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
    <div class="top-bar"> 
        <button class="home-btn" title="Back" onclick="window.history.back()" style="margin-right: 12px;">
            <img src="assest/arrow.png" alt="Back">
        </button>
        <button class="home-btn" title="Home" onclick="window.location.href='dashboard1.php'"> 
            <img src="assest/home.png" alt="Home">
        </button>
    </div>
    <div class="container" style="padding:0;max-width:700px;">
        <div style="background:linear-gradient(135deg,104, 176, 104, 0.04);border-radius:32px 32px 0 0;padding:32px 32px 0 32px;text-align:center;">
            <div style="font-size:2rem;font-weight:900;color:#22C55E;margin-bottom:4px;">Ang Aking Pamilya</div>
            <div style="font-size:1.1rem;color:#4B5563;margin-bottom:16px;">ni Jo Ann Q. Aquino</div>
        </div>
        <div class="video-container">
            <video id="storyVideo" class="video-player" controls autoplay playsinline>
                <source src="assest/Ang Aking Pamilya Vid.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const video = document.getElementById('storyVideo');
            const storyKey = 'Ang_Aking_Pamilya_Vid'; // A unique key for this story

            // Check if video is paused (e.g., due to browser restriction) and try to play
            function tryPlay() {
                if (video.paused) {
                    video.play().catch(error => {
                        // Handle the case where autoplay is blocked
                        console.log('Autoplay blocked. User needs to interact to start the video.');
                    });
                }
            }
            
            // Initial attempt to play
            tryPlay();

            // 1. Logic to record progress when the video ends
            video.addEventListener('ended', function() {
                // Check if the video is at the end of its duration (to prevent accidental triggers)
                if (video.currentTime >= video.duration) {
                    
                    const data = new URLSearchParams();
                    data.append('category', 'stories'); 
                    data.append('item_key', storyKey); 

                    // Send an asynchronous POST request to the PHP script
                    fetch('record_progress.php', {
                        method: 'POST',
                        body: data
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            console.log('Story progress recorded successfully!');
                            // Optional: Redirect the user to the dashboard after completion
                            // window.location.href = 'dashboard1.php'; 
                        } else {
                            console.error('Failed to record progress:', result.message);
                        }
                    })
                    .catch(error => {
                        console.error('Network error while recording progress:', error);
                    });
                }
            }, { once: true }); // Use { once: true } to ensure it only runs one time
        });
    </script>
</body>
</html>