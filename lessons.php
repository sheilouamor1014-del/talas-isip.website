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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            top: 5vh;
            background: rgba(255, 255, 255, 0);
            border-radius: 32px;
            padding: 32px 16px 24px 16px;
            text-align: center;
            box-shadow: none;
        }
        .lessons-title {
            font-size: 2.2rem;
            font-weight: 900;
            color: #3B82F6;
            margin-top: 1vh;
            font-family: 'Baloo 2', cursive;
        }
        .lessons-desc {
            font-size: 1.1rem;
            color: #4B5563;
            margin-bottom: 24px;
        }
        .widgets-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-bottom: 20px;
            align-items: stretch;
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
            height: 90%;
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
        .widget-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .widget-header h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #22C55E;
        }
        .widget-header .text-red-700 { color: #F43F5E; }
        .widget-header .text-yellow-700 { color: #A855F7; }
        .widget-header span {
            font-size: 1.125rem;
            font-weight: 800;
        }
        .widget-header .text-green-500 { color: #4ADE80; }
        .widget-header .text-red-500 { color: #F87171; }
        .widget-header .text-yellow-500 { color: #C084FC; }
        .widget-value {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 8px;
            color: #22C55E;
        }
         
        .widget-value.text-red-900 { color: #F43F5E; }
        .widget-value.text-yellow-900 { color: #A855F7; }
        .widget-description {
            color: #4B5563;
            font-size: 1rem;
            margin-top: 8px;
        }
        /* Responsive styles */
        @media (max-width: 900px) {
            .lessons-container {
                max-width: 98vw;
                padding: 12px;
            }
            .widgets-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
            }
            .lessons-title {
                font-size: 1.5rem;
            }
        }
        @media (max-width: 600px) {
            .lessons-container {
                width: 100vw;
                padding: 6px;
                top: 0;
            }
            .widgets-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            .widget-card {
                padding: 14px;
                font-size: 0.95rem;
            }
            .widget-header h3 {
                font-size: 1rem;
            }
            .widget-value {
                font-size: 1.3rem;
            }
            .lessons-title {
                font-size: 1.1rem;
            }
            .lessons-desc {
                font-size: 0.95rem;
            }
        }
        @media (max-width: 400px) {
            .lessons-title {
                font-size: 1rem;
            }
            .widget-header h3 {
                font-size: 0.9rem;
            }
            .widget-value {
                font-size: 1rem;
            }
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
        <div class="lessons-title">📘 Leksyon</div>
        <div class="lessons-desc">Tara at Matuto!</div>
        <div class="widgets-grid">
            <a href="alphabet.php" class="widget-link" style="text-decoration:none;">
                <div class="widget-card">
                    <div class="widget-header">
                        <h3>Alpabeto</h3>
                        <span class="text-green-500">🔤</span>
                    </div>
                    <p class="widget-value">Alpabetong Filipino!</p>
                    <p class="widget-description"> </p>
                </div>
            </a>
            <a href="numbers.php" class="widget-link" style="text-decoration:none;">
                <div class="widget-card red">
                    <div class="widget-header">
                        <h3 class="text-red-700">Mga Numero</h3>
                        <span class="text-red-500">🔢</span>
                    </div>
                    <p class="widget-value text-red-900">Magbilang at Maglaro!</p>
                    <p class="widget-description"></p>
                </div>
            </a>
            <a href="things.php" class="widget-link" style="text-decoration:none;">
                <div class="widget-card yellow">
                    <div class="widget-header">
                        <h3 class="text-yellow-700">Mga Bagay</h3>
                        <span class="text-yellow-500">🎨</span>
                    </div>
                    <p class="widget-value text-yellow-900">Pagkilala sa bagay!</p>
                    <p class="widget-description"></p>
                </div>
            </a>
            <a href="weekdays.php" class="widget-link" style="text-decoration:none;">
                <div class="widget-card yellow">
                    <div class="widget-header">
                        <h3 class="text-yellow-700">Mga Araw ng Linggo</h3>
                        <span class="text-yellow-500"> </span>
                    </div>
                    <p class="widget-value text-yellow-900">Mga Araw ng Linggo!</p>
                    <p class="widget-description"></p>
                </div>
            </a>
        </div>
        <div style="margin-top: 32px;">
            <a href="dashboard1.php" style="color: #000000ff; font-weight: 700; text-decoration: none; font-size: 1.1rem;">⬅ Back to Dashboard</a>
        </div>
    </div>
    <audio id="bgAudio" src="voiceover/background.mp3" loop preload="auto" playsinline></audio>
    <button id="bgToggle" title="Toggle background sound"
        style="position:fixed;right:14px;bottom:14px;z-index:9999;background:#0000000d;border:none;border-radius:50%;width:48px;height:48px;box-shadow:0 4px 12px rgba(0,0,0,0.12);cursor:pointer;font-size:18px;">
        
    </button>
    <script>
        (function(){
            const audio = document.getElementById('bgAudio');
            const btn = document.getElementById('bgToggle');
            audio.volume = 0.32;
            audio.loop = true;

            // Attempt autoplay on load. Most browsers block audible autoplay unless there's user interaction.
            // If autoplay is blocked, show a small prompt button so the logged-in user can enable sound with one tap.
            function tryPlay() {
                audio.play().then(() => {
                    btn.textContent = ' ';
                }).catch(() => {
                    // autoplay blocked - show an enable button
                    showEnableSoundButton();
                });
            }

            function showEnableSoundButton() {
                if (document.getElementById('forcePlayBtn')) return;
                const f = document.createElement('button');
                f.id = 'forcePlayBtn';
                f.textContent = '▶ Enable Sound';
                Object.assign(f.style, {
                    position: 'fixed',
                    left: '50%',
                    top: '50%',
                    transform: 'translate(-50%, -50%)',
                    zIndex: 10000,
                    padding: '12px 18px',
                    borderRadius: '12px',
                    border: 'none',
                    background: 'linear-gradient(90deg,#34d399,#60a5fa)',
                    color: '#fff',
                    fontWeight: 800,
                    cursor: 'pointer',
                    boxShadow: '0 8px 24px rgba(0,0,0,0.18)'
                });
                f.addEventListener('click', () => {
                    audio.play().then(() => {
                        btn.textContent = ' ';
                        f.remove();
                    }).catch(() => {
                        // still blocked or failure — keep the button so user can try again
                    });
                });
                document.body.appendChild(f);
            }

            // Toggle control for user to mute/unmute
            btn.addEventListener('click', () => {
                if (audio.paused) {
                    audio.play().then(()=> btn.textContent = '🔊').catch(()=> showEnableSoundButton());
                } else {
                    audio.pause();
                    btn.textContent = '🔈';
                }
            });

            // Try to play on load and also on first user gesture (covers many browsers)
            window.addEventListener('load', tryPlay);
            ['click','touchstart','keydown'].forEach(ev => {
                window.addEventListener(ev, function oneTime() {
                    tryPlay();
                    ['click','touchstart','keydown'].forEach(e => window.removeEventListener(e, oneTime));
                }, { once: true });
            });
        })();
    </script>
</body>
</html>
