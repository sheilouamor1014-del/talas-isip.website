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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assest/logo.png" type="image/png">
    <title>Tagalog Numbers - Interactive Lesson</title>
    <style>
        body {
            font-family: 'Baloo 2', 'Comic Sans MS', Arial, sans-serif;
            background: linear-gradient(180deg, #ffffff 0%, #ffffff 100%);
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 0;
            position: relative;
            z-index: 3;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px 32px 0 32px;
        }
        .home-btn {
            background: #FCE7F3;
            border: none;
            border-radius: 50%;
            width: 64px;
            height: 64px;
            box-shadow: 0 2px 8px rgba(251,191,36,0.10);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .home-btn img {
            width: 40px;
            height: 40px;
        }
        .board {
            background: url('assest/boards.png') no-repeat center center;
            background-size: contain;
            margin: auto;
            max-width: 950px;
            min-height: 480px;
            width:100%;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow: none;
            padding: 0px;
            gap: 0px;
        }
        .number-main {
            font-size: 6rem;
            font-weight: 900;
            color: #0073ffff;
            text-shadow: 2px 2px 8px #3e3be475;
            margin-bottom: 10vh;
            margin-top: 20px;
        }
        .word-section {
            text-align: center;
            flex: 1;
            bottom: 150px;
        }
        .word-syllable {
            font-size: 3.5rem;
            font-weight: 200;
            color: #F59E42;
            margin-bottom: 8px;
            letter-spacing: 0.em;
        }
        .word-full {
            font-size: 3.5rem;
            font-weight: 200;
            color: #22C55E;
            text-decoration: underline;
            margin-top: 8px;
        }
        .number-bar {
            background: #ffffff0a;
            padding: 24px 0;
            display: flex;
            justify-content: flex-start;
            gap: 18px;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 10;
            overflow-x: auto;
            flex-wrap: nowrap;
            scrollbar-width: thin;
        }
        .controls {
            position: fixed;
            left: 50%;
            bottom: 25px;
            transform: translateX(-50%);
            z-index: 12;
            display: flex;
            gap: 12px;
            align-items: center;
            justify-content: center;
            pointer-events: auto;
        }
        .nav-btn {
            background: linear-gradient(180deg,#fbbf24 0%,#f97316 100%);
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 64px;
            height: 64px;
            font-size: 1.6rem;
            font-weight: 900;
            box-shadow: 0 6px 18px rgba(0,0,0,0.15);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .nav-btn:active { transform: scale(0.96); }
        @media (max-width: 900px) {
            .board { width: 98vw; padding: 16px 8vw; }
        }
        @media (max-width: 600px) {
            .board { min-height: 220px; }
            .number-main { font-size: 3.5rem; }
            .word-section { text-align: center; }
            .nav-btn { width: 56px; height: 56px; font-size: 1.2rem; right: 12px; bottom: 12px;}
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

    <div class="container">
        <div class="top-bar"> 
            <button class="home-btn" title="Back" onclick="window.history.back()" style="margin-right: 12px;">
                <img src="assest/arrow.png" alt="Back">
            </button>
            <button class="home-btn" title="Home" onclick="window.location.href='dashboard1.php'"> 
                <img src="assest/home.png" alt="Home">
            </button>
        </div>
        <div class="board">
            <div class="number-main" id="mainNumber">1</div>
            <div class="word-section">
                <div class="word-syllable" id="mainSyllable">I-SA</div>
                <div class="word-full" id="mainWord">Isa</div>
            </div>
        </div>
       <div class="controls" aria-hidden="false">
        <button id="nextBtn" class="nav-btn" title="Next">▶</button>
    </div>
</div>
    </div>
    <script>
        // Tagalog number data with syllables
        const numberData = [
            { number: 1, word: 'Isa', syllable: 'I-SA', voiceoverAudio: 'voiceover/numbers/1.aac' },
            { number: 2, word: 'Dalawa', syllable: 'DA-LA-WA', voiceoverAudio: 'voiceover/numbers/2.aac' },
            { number: 3, word: 'Tatlo', syllable: 'TAT-LO', voiceoverAudio: 'voiceover/numbers/3.aac' },
            { number: 4, word: 'Apat', syllable: 'A-PAT', voiceoverAudio: 'voiceover/numbers/4.aac' },
            { number: 5, word: 'Lima', syllable: 'LI-MA', voiceoverAudio: 'voiceover/numbers/5.aac' },
            { number: 6, word: 'Anim', syllable: 'A-NIM', voiceoverAudio: 'voiceover/numbers/6.aac' },
            { number: 7, word: 'Pito', syllable: 'PI-TO', voiceoverAudio: 'voiceover/numbers/7.aac' },
            { number: 8, word: 'Walo', syllable: 'WA-LO', voiceoverAudio: 'voiceover/numbers/8.aac' },
            { number: 9, word: 'Siyam', syllable: 'SI-YAM', voiceoverAudio: 'voiceover/numbers/9.aac' },
            { number: 10, word: 'Sampu', syllable: 'SAM-PU', voiceoverAudio: 'voiceover/numbers/10.aac' },
            { number: 11, word: 'Labing-isa', syllable: 'LA-BING-I-SA', voiceoverAudio: 'voiceover/numbers/11.aac' },
            { number: 12, word: 'Labindalawa', syllable: 'LA-BIN-DA-LA-WA', voiceoverAudio: 'voiceover/numbers/12.aac' },
            { number: 13, word: 'Labintatlo', syllable: 'LA-BIN-TAT-LO', voiceoverAudio: 'voiceover/numbers/13.aac' },
            { number: 14, word: 'Labing-apat', syllable: 'LA-BING-A-PAT', voiceoverAudio: 'voiceover/numbers/14.aac' },
            { number: 15, word: 'Labing-lima', syllable: 'LA-BING-LI-MA', voiceoverAudio: 'voiceover/numbers/15.aac' },
            { number: 16, word: 'Labing-anim', syllable: 'LA-BING-A-NIM', voiceoverAudio: 'voiceover/numbers/16.aac' },
            { number: 17, word: 'Labing-pito', syllable: 'LA-BING-PI-TO', voiceoverAudio: 'voiceover/numbers/17.aac' },
            { number: 18, word: 'Labing-walo', syllable: 'LA-BING-WA-LO', voiceoverAudio: 'voiceover/numbers/18.wav' },
            { number: 19, word: 'Labing-siyam', syllable: 'LA-BING-SI-YAM', voiceoverAudio: 'voiceover/numbers/19.wav' },
            { number: 20, word: 'Dalawampu', syllable: 'DA-LA-WAM-PU', voiceoverAudio: 'voiceover/numbers/20.wav' },
            { number: 21, word: "Dalawampu't isa", syllable: "DA-LA-WAM-PUT I-SA", voiceoverAudio: 'voiceover/numbers/21.wav' },
            { number: 22, word: "Dalawampu't dalawa", syllable: "DA-LA-WAM-PUT DA-LA-WA", voiceoverAudio: 'voiceover/numbers/22.wav' },
            { number: 23, word: "Dalawampu't tatlo", syllable: "DA-LA-WAM-PUT TAT-LO", voiceoverAudio: 'voiceover/numbers/23.wav' },
            { number: 24, word: "Dalawampu't apat", syllable: "DA-LA-WAM-PUT A-PAT", voiceoverAudio: 'voiceover/numbers/24.wav' },
            { number: 25, word: "Dalawampu't lima", syllable: "DA-LA-WAM-PUT LI-MA", voiceoverAudio: 'voiceover/numbers/25.wav' },
            { number: 26, word: "Dalawampu't anim", syllable: "DA-LA-WAM-PUT A-NIM", voiceoverAudio: 'voiceover/numbers/26.wav' },
            { number: 27, word: "Dalawampu't pito", syllable: "DA-LA-WAM-PUT PI-TO", voiceoverAudio: 'voiceover/numbers/27.wav' },
            { number: 28, word: "Dalawampu't walo", syllable: "DA-LA-WAM-PUT WA-LO", voiceoverAudio: 'voiceover/numbers/28.wav' },
            { number: 29, word: "Dalawampu't siyam", syllable: "DA-LA-WAM-PUT SI-YAM", voiceoverAudio: 'voiceover/numbers/29.wav' },
            { number: 30, word: 'Tatlumpu', syllable: 'TAT-LUM-PU', voiceoverAudio: 'voiceover/numbers/30.wav' },
            { number: 31, word: "Tatlumpu't isa", syllable: "TAT-LUM-PUT I-SA", voiceoverAudio: 'voiceover/numbers/31.wav' },
            { number: 32, word: "Tatlumpu't dalawa", syllable: "TAT-LUM-PUT DA-LA-WA", voiceoverAudio: 'voiceover/numbers/32.wav' },
            { number: 33, word: "Tatlumpu't tatlo", syllable: "TAT-LUM-PUT TAT-LO", voiceoverAudio: 'voiceover/numbers/33.wav' },
            { number: 34, word: "Tatlumpu't apat", syllable: "TAT-LUM-PUT A-PAT", voiceoverAudio: 'voiceover/numbers/34.wav' },
            { number: 35, word: "Tatlumpu't lima", syllable: "TAT-LUM-PUT LI-MA", voiceoverAudio: 'voiceover/numbers/35.wav' },
            { number: 36, word: "Tatlumpu't anim", syllable: "TAT-LUM-PUT A-NIM", voiceoverAudio: 'voiceover/numbers/36.wav' },
            { number: 37, word: "Tatlumpu't pito", syllable: "TAT-LUM-PUT PI-TO", voiceoverAudio: 'voiceover/numbers/37.wav' },
            { number: 38, word: "Tatlumpu't walo", syllable: "TAT-LUM-PUT WA-LO", voiceoverAudio: 'voiceover/numbers/38.wav' },
            { number: 39, word: "Tatlumpu't siyam", syllable: "TAT-LUM-PUT SI-YAM", voiceoverAudio: 'voiceover/numbers/39.wav' },
            { number: 40, word: 'Apatnapu', syllable: 'A-PAT-NA-PU', voiceoverAudio: 'voiceover/numbers/40.wav' },
            { number: 41, word: "Apatnapu't isa", syllable: "A-PAT-NA-PUT I-SA", voiceoverAudio: 'voiceover/numbers/41.wav' },
            { number: 42, word: "Apatnapu't dalawa", syllable: "A-PAT-NA-PUT DA-LA-WA", voiceoverAudio: 'voiceover/numbers/42.wav' },
            { number: 43, word: "Apatnapu't tatlo", syllable: "A-PAT-NA-PUT TAT-LO", voiceoverAudio: 'voiceover/numbers/43.wav' },
            { number: 44, word: "Apatnapu't apat", syllable: "A-PAT-NA-PUT A-PAT", voiceoverAudio: 'voiceover/numbers/44.wav' },
            { number: 45, word: "Apatnapu't lima", syllable: "A-PAT-NA-PUT LI-MA", voiceoverAudio: 'voiceover/numbers/45.wav' },
            { number: 46, word: "Apatnapu't anim", syllable: "A-PAT-NA-PUT A-NIM", voiceoverAudio: 'voiceover/numbers/46.wav' },
            { number: 47, word: "Apatnapu't pito", syllable: "A-PAT-NA-PUT PI-TO", voiceoverAudio: 'voiceover/numbers/47.wav' },
            { number: 48, word: "Apatnapu't walo", syllable: "A-PAT-NA-PUT WA-LO", voiceoverAudio: 'voiceover/numbers/48.wav' },
            { number: 49, word: "Apatnapu't siyam", syllable: "A-PAT-NA-PUT SI-YAM", voiceoverAudio: 'voiceover/numbers/49.wav' },
            { number: 50, word: 'Limampu', syllable: 'LI-MAM-PU', voiceoverAudio: 'voiceover/numbers/50.wav' },
        ];
       
        function recordLessonCompletion(category, item_key) {
            fetch('record_progress.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                // IMPORTANT: The body must send the parameter name 'lesson_key'
                body: `category=${category}&item_key=${item_key}` 
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log(`Lesson ${item_key} progress recorded successfully!`);
                } else {
                    console.error("Failed to record progress:", data.message);
                }
            })
            .catch(error => {
                console.error("Error connecting to server:", error);
            });
        }
        let currentNumberIndex = 0;
        const totalNumbers = numberData.length;

        // Get reference to the next button
        const nextBtn = document.getElementById('nextBtn');

        // Function to update the displayed content and play audio
        function selectNumber(idx) {
            const item = numberData[idx];
            document.getElementById('mainNumber').textContent = item.number;
            document.getElementById('mainWord').textContent = item.word;
            document.getElementById('mainSyllable').textContent = item.syllable;
            
            // Disable next button if we reach the last number (index 49)
            if (nextBtn) {
                nextBtn.disabled = currentNumberIndex === totalNumbers - 1;
            }

            // Play voiceover if available
            if (item.voiceoverAudio) {
                try {
                    // Create a new Audio object for each play to ensure it restarts if clicked quickly
                    const audio = new Audio(item.voiceoverAudio);
                    audio.play().catch(()=>{/* ignore autoplay errors */});
                } catch (e) { 
                    console.error("Audio playback error:", e);
                }
            }
        }

        // Next button handler
        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                // Only advance if not at the end
                if (currentNumberIndex < totalNumbers - 1) {
                    currentNumberIndex += 1;
                    selectNumber(currentNumberIndex);

                    // Check if the new index is the LAST index
                    if (currentNumberIndex === totalNumbers - 1) {
                        // Lesson complete: Call to record progress
                        recordLessonCompletion('leksyon', 'numbers_lesson');
                        
                        // Optional: Redirect the player back to the main lessons page after a short delay
                        setTimeout(() => {
                            window.location.href = 'lessons.php';
                        }, 1000); 
                    }
                }
            });
        }
        
        // Initialization: Call selectNumber(0) when the page loads
        document.addEventListener('DOMContentLoaded', () => {
            selectNumber(currentNumberIndex);
        });
    </script>
    <audio id="bgAudio" src="voiceover/background.mp3" loop preload="auto" playsinline></audio>
    <button id="bgToggle" title="Toggle background sound"
        style="position:fixed;right:14px;bottom:14px;z-index:9999;background:#0000000d;border:none;border-radius:50%;width:48px;height:48px;box-shadow:0 4px 12px rgba(0,0,0,0.12);cursor:pointer;font-size:18px;">
        
    </button>
    <script>
        (function(){
            const audio = document.getElementById('bgAudio');
            const btn = document.getElementById('bgToggle');
            audio.volume = 0.15;
            audio.loop = true;

            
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
                    color: '#ffffff16',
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
            }, { passive: true }); // passive true for touchstart/scroll events
        })();
    </script>
</body>
</html>