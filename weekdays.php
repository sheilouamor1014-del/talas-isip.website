<!DOCTYPE html>
<html lang="tl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assest/logo.png" type="image/png">
    <title>Araw ng Linggo (Monday to Sunday) - Tagalog Days Game</title>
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
            max-width: 900px;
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
            margin-right: 16px;
        }
        .home-btn img {
            width: 40px;
            height: 40px;
        }
        .board {
            background: url('assest/boards.png') no-repeat center center;
            background-size: contain;
            margin: auto;
            max width: 950px;
            min-height: 500px;
            width: 100%;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow: none;
            padding: 0px;
            gap: 0px;
        }
        .day-main {
            font-size: 5rem;
            font-weight: 900;
            color: #fff202ff;
            text-shadow: 2px 2px 8px #877714ff;
            margin-bottom:90px;
            margin-top: 20px;
        }
        .day-tagalog {
            font-size: 2.5rem;
            font-weight: 900;
            color: #06a741ff;
            margin-bottom: 5px;
            margin-top: 5px;
        }
        .day-desc {
            font-size: 1.3rem;
            color: #ffffffff;
            margin-bottom: 16px;
        }
        .day-bar {
            background: #ffffff0e;
            padding: 20px 0;
            display: flex;
            justify-content: center;
            gap: 18px;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 10;
        }
        .day-btn {
            font-size: 1.5rem;
            font-weight: 900;
            color: 091a34ff;
            background: #38BDF8;
            border: none;
            border-radius: 12px;
            width: auto;
            height: auto;
            box-shadow: 0 2px 8px rgba(59,130,246,0.10);
            cursor: pointer;
            transition: background 0.2s;
        }
        .day-btn.active {
            background: #FBBF24;
            color: #222;
        }
        @media (max-width: 700px) {
            .board { width: 98vw; padding: 16px 2vw; }
            .day-bar { gap: 8px; }
            .day-btn { width: 70px; font-size: 1.1rem; }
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
            <div class="day-main" id="mainDay">Monday</div>
            <div class="day-tagalog" id="mainTagalog">Lunes</div>
            <div class="day-desc" id="mainDesc">Unang araw ng linggo sa paaralan o trabaho.</div>
        </div>
        <div class="day-bar" id="dayBar">
        <!-- Day buttons will be rendered here -->
    </div>
</div>
<!-- audio element for day voiceovers -->
<audio id="dayAudio" preload="auto" playsinline></audio>
</body>
</html>

<script>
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
        // Days of the week: English, Tagalog, a simple description and optional voiceover
        const daysData = [
            { eng: 'Lunes', tag: 'Monday', desc: 'Unang araw ng linggo sa paaralan o trabaho.', voiceover: 'voiceover/weekdays/lunes.aac' },
            { eng: 'Martes', tag: 'Tuesday', desc: 'Pangalawang araw ng linggo.', voiceover: 'voiceover/weekdays/martes.aac' },
            { eng: 'Miyerkules', tag: 'Wednesday', desc: 'Gitnang araw ng linggo.', voiceover: 'voiceover/weekdays/miyerkules.aac' },
            { eng: 'Huwebes', tag: 'Thursday', desc: 'Ika-apat na araw ng linggo.', voiceover: 'voiceover/weekdays/huwebes.aac' },
            { eng: 'Biyernes', tag: 'Friday', desc: 'Huling araw ng pasok sa paaralan o trabaho.', voiceover: 'voiceover/weekdays/biyernes.aac' },
            { eng: 'Sabado', tag: 'Saturday', desc: 'Araw ng pahinga o paglalaro.', voiceover: 'voiceover/weekdays/sabado.aac' },
            { eng: 'Linggo', tag: 'Sunday', desc: 'Araw ng pagsisimba at pahinga.', voiceover: 'voiceover/weekdays/linggo.aac' }
        ];
        const dayBar = document.getElementById('dayBar');
        const dayAudio = document.getElementById('dayAudio');
        let isPlayingDayAudio = false;

        function setDayButtonsDisabled(isDisabled) {
            document.querySelectorAll('.day-btn').forEach(btn => btn.disabled = isDisabled);
        }

        function renderDayBar() {
            dayBar.innerHTML = '';
            daysData.forEach((item, idx) => {
                const btn = document.createElement('button');
                btn.className = 'day-btn' + (idx === 0 ? ' active' : '');
                btn.textContent = item.eng;
                btn.onclick = () => selectDay(idx);
                dayBar.appendChild(btn);
            });
            // respect playing state if any
            setDayButtonsDisabled(isPlayingDayAudio);
        }

        function selectDay(idx) {
            // prevent clicks while audio is playing
            if (isPlayingDayAudio) return;

            document.querySelectorAll('.day-btn').forEach((btn, i) => {
                btn.classList.toggle('active', i === idx);
            });
            const item = daysData[idx];
            document.getElementById('mainDay').textContent = item.eng;
            document.getElementById('mainTagalog').textContent = item.tag;
            document.getElementById('mainDesc').textContent = item.desc;

            // play voiceover if provided
            if (item.voiceover) {
                try {
                    // stop any existing playback then set new source
                    dayAudio.pause();
                    dayAudio.currentTime = 0;
                    dayAudio.src = item.voiceover;
                    isPlayingDayAudio = true;
                    setDayButtonsDisabled(true);
                    // attempt play; some browsers require user interaction (we're in a click handler so it's OK)
                    const playPromise = dayAudio.play();
                    if (playPromise !== undefined) {
                        playPromise.catch(err => {
                            console.warn('Voiceover playback failed:', err);
                            // restore UI state on failure
                            isPlayingDayAudio = false;
                            setDayButtonsDisabled(false);
                        });
                    }
                    dayAudio.onended = () => {
                        isPlayingDayAudio = false;
                        setDayButtonsDisabled(false);
                        // record completion when the user finishes the last day voiceover
                        if (idx === daysData.length - 1) {
                            recordLessonCompletion('leksyon', 'weekdays_lesson');
                        }
                    };
                    dayAudio.onerror = () => {
                        console.warn('Voiceover audio error for', item.voiceover);
                        isPlayingDayAudio = false;
                        setDayButtonsDisabled(false);
                    };
                } catch (e) {
                    console.error('Error playing voiceover:', e);
                    isPlayingDayAudio = false;
                    setDayButtonsDisabled(false);
                }
            } else {
                // no voiceover provided — still record completion if last day
                if (idx === daysData.length - 1) {
                    recordLessonCompletion('leksyon', 'weekdays_lesson');
                }
            }
        }
        renderDayBar();
        selectDay(0); // Select first day by default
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