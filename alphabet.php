<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assest/logo.png" type="image/png">
    <title>Filipino Alphabet - Interactive Lesson</title>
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
            max-width: 1500px;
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
            background: #ffffffae;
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
            max width: 950px;
            min-height: 480px;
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
        .letter-main {
            font-size: 9rem;
            font-weight: 200;
            color: #000000ff;
            text-shadow: 2px 2px 8px #a7f3d048;
            margin-right: 3px;
            text-align: right;
        }
        .word-section {
            text-align: center;
            flex: 1;
            position: relative;
            right: 60px;
        }
        .word-syllable {
            font-size: 2.5rem;
            font-weight: 700;
            color: #FBBF24;
            letter-spacing: 0.1rem;
            text-align: left;
        }
        .word-full {
            font-size: 3.0rem;
            font-weight: 200;
            color: #22C55E;
            text-decoration: underline;
            margin-top: 5px;
            text-align: left;
        }
        .eagle-img {
            position: relative;
            left: 40px;
            width: auto;
            max-width: 32vw;
            height: 250px;
            border-radius: 24px;
            text-align: center;
            transition: transform 0.6s cubic-bezier(.68,-0.55,.27,1.55), opacity 0.9s;
            transform: translateX(0);
            margin: 0px;
            display: block;
        }
        .eagle-img.slide-in {
            transform: translateX(-400px);
            opacity: 0;
        }
        .side-pics {
            position: absolute;
            top: 120px;
            left: 32px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            z-index: 2;
        }
        .side-pics-right {
            position: absolute;
            top: 120px;
            right: 32px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            z-index: 2;
        }
        .side-pic {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(59,130,246,0.10);
            background: #fff;
            object-fit: cover;
        }
        .alphabet-bar {
            background: #ffffff09;
            padding: 10px 0;
            display: flex;
            justify-content: center;
            gap: 18px;
            position: fixed;
            bottom: 7vh;
            left: 0;
            right: 0;
            z-index: 9999;
        }
        .alphabet-btn {
            font-size: 2rem;
            font-weight: 900;
            color: #091a34ff;
            background: #38BDF8;
            border: none;
            border-radius: 12px;
            width: 56px;
            height: 56px;
            box-shadow: 0 2px 8px rgba(59,130,246,0.10);
            cursor: pointer;
            transition: background 0.2s;
        }
        .alphabet-btn:disabled { /* CSS for disabled button */
            cursor: not-allowed;
            opacity: 0.6;
        }
        .alphabet-btn.active {
            background: #FBBF24;
            color: #222;
        }
        @media (max-width: 900px) {
            .board { max-width: 90vw; }
            .eagle-img { right: 32px; width: 120px; }
            .side-pics, .side-pics-right { left: 8px; right: 8px; }
        }
        .board {
            display: grid;
            grid-template-columns: repeat(var(--cols, 3), 1fr);
            gap: 3px;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 32px;
        }
        @media (max-width: 700px) {
            .board { flex-direction: column; align-items: flex-start; min-height: 200px; }
            .letter-main { font-size: 3.5rem; margin-right: 0; }
            .word-section { text-align: right; }
            .eagle-img { position: static; width: 80px; margin-top: 12px; }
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
            <div class="letter-main" id="mainLetter">Aa</div>
            <img src="assest/agila.png" class="eagle-img" id="mainImage" alt="Agila">
            <div class="word-section">
                <div class="word-syllable" id="mainSyllable" style="margin-right: 12px;">A-gi-la</div>
                <div class="word-full" id="mainWord">Agila</div>
            </div>
        </div>
        <div class="alphabet-bar" id="alphabetBar" style="align-items:center;">
            <span id="voiceoverSection" style="display:inline-block;text-align:center;margin-left:32px;vertical-align:middle;">
                <audio id="voiceoverAudio" controls style="display:none;margin:0 8px;vertical-align:middle;"></audio>
                <span id="voiceoverLabel" style="font-size:1.1rem;color:#3B82F6;font-weight:700;margin-left:8px;vertical-align:middle;"></span>
            </span>
        </div>
    </div>
    <script>
        const alphabetData = [
            { letter: 'A', display: 'Aa', word: 'Agila', syllable: 'A-gi-la', img: 'assest/agila.png', voiceoverAudio: 'voiceover/A.aac'},
            { letter: 'B', display: 'Bb', word: 'Bata', syllable: 'Ba-ta', img: 'assest/bata.png', voiceoverAudio: 'voiceover/b(2).aac' },
            { letter: 'C', display: 'Cc', word: 'Candelabra ', syllable: 'Can-de-la-bra', img: 'assest/candelabra.png', voiceoverAudio: 'voiceover/c.aac' },
            { letter: 'D', display: 'Dd', word: 'Daga', syllable: 'Da-ga', img: 'assest/daga.png', voiceoverAudio: 'voiceover/d.aac' },
            { letter: 'E', display: 'Ee', word: 'Elepante', syllable: 'E-le-pan-te', img: 'assest/elepante.png', voiceoverAudio: 'voiceover/e.aac' },
            { letter: 'F', display: 'Ff', word: 'Folder', syllable: 'Fol-der', img: 'assest/folder.png', voiceoverAudio: 'voiceover/f.aac' },
            { letter: 'G', display: 'Gg', word: 'Gatas', syllable: 'Ga-tas', img: 'assest/gatas.png', voiceoverAudio: 'voiceover/g.aac' },
            { letter: 'H', display: 'Hh', word: 'Hagdan', syllable: 'Hag-dan', img: 'assest/hagdan.png', voiceoverAudio: 'voiceover/h.aac' },
            { letter: 'I', display: 'Ii', word: 'Ibon', syllable: 'I-bon', img: 'assest/ibon.png', voiceoverAudio: 'voiceover/i.aac' },
            { letter: 'J', display: 'Jj', word: 'Jacket', syllable: 'Jac-ket', img: 'assest/jacket.png', voiceoverAudio: 'voiceover/j.aac' },
            { letter: 'K', display: 'Kk', word: 'Kabayo', syllable: 'Ka-ba-yo', img: 'assest/kabayo.png', voiceoverAudio: 'voiceover/k.aac' },
            { letter: 'L', display: 'Ll', word: 'Langgam', syllable: 'Lang-gam', img: 'assest/langgam.png', voiceoverAudio: 'voiceover/l.aac' },
            { letter: 'M', display: 'Mm', word: 'Mangga', syllable: 'Mang-ga', img: 'assest/manga.png', voiceoverAudio: 'voiceover/m.aac' },
            { letter: 'N', display: 'Nn', word: 'Niyog', syllable: 'Ni-yog', img: 'assest/niyog.png', voiceoverAudio: 'voiceover/n.aac' },
            { letter: 'O', display: 'Oo', word: 'Orasan', syllable: 'O-ra-san', img: 'assest/orasan.png', voiceoverAudio: 'voiceover/o.aac' },
            { letter: 'P', display: 'Pp', word: 'Payong', syllable: 'Pa-yong', img: 'assest/payong.png', voiceoverAudio: 'voiceover/p.aac' },
            { letter: 'Q', display: 'Qq', word: 'Quadrado', syllable: 'Qua-dra-do', img: 'assest/square.png', voiceoverAudio: 'voiceover/q.aac' },
            { letter: 'R', display: 'Rr', word: 'Radyo', syllable: 'Rad-yo', img: 'assest/radyo.png', voiceoverAudio: 'voiceover/r.aac' },
            { letter: 'S', display: 'Ss', word: 'Salamin', syllable: 'Sa-la-min', img: 'assest/salamin.png', voiceoverAudio: 'voiceover/s.aac' },
            { letter: 'T', display: 'Tt', word: 'Tsinelas', syllable: 'Tsi-ne-las', img: 'assest/tsinelas.png', voiceoverAudio: 'voiceover/t.aac' },
            { letter: 'U', display: 'Uu', word: 'Ubas', syllable: 'U-bas', img: 'assest/ubas.png', voiceoverAudio: 'voiceover/u.aac' },
            { letter: 'V', display: 'Vv', word: 'Vinta', syllable: 'Vin-ta', img: 'assest/vinta.png', voiceoverAudio: 'voiceover/v.aac' },
            { letter: 'W', display: 'Ww', word: 'Walis', syllable: 'Wa-lis', img: 'assest/walis.png', voiceoverAudio: 'voiceover/w.aac' },
            { letter: 'X', display: 'Xx', word: 'X-ray', syllable: 'X-ray', img: 'assest/xray.png', voiceoverAudio: 'voiceover/x.aac' },
            { letter: 'Y', display: 'Yy', word: 'Yo-yo', syllable: 'Yo-yo', img: 'assest/yoyo.png', voiceoverAudio: 'voiceover/y.aac' },
            { letter: 'Z', display: 'Zz', word: 'Zebra', syllable: 'Ze-bra', img: 'assest/zebra.png', voiceoverAudio: 'voiceover/z.aac' },
        ];
        function recordLessonCompletion(category, item_key) {
            fetch('record_progress.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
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
        let isVoiceoverPlaying = false; // New state variable
        const alphabetBar = document.getElementById('alphabetBar');

        function setAlphabetButtonsDisabled(isDisabled) {
            document.querySelectorAll('.alphabet-btn').forEach(btn => {
                btn.disabled = isDisabled;
            });
        }

        function renderAlphabetBar() {
            alphabetBar.innerHTML = '';
            alphabetData.forEach((item, idx) => {
                const btn = document.createElement('button');
                btn.className = 'alphabet-btn' + (idx === 0 ? ' active' : '');
                btn.textContent = item.letter;
                btn.onclick = () => {
                    if (isVoiceoverPlaying) return; // Prevent action if audio is playing
                    selectLetter(idx);
                };
                alphabetBar.appendChild(btn);
            });
        }

        let currentIdx = 0;
        function selectLetter(idx) {
            currentIdx = idx;
            document.querySelectorAll('.alphabet-btn').forEach((btn, i) => {
                btn.classList.toggle('active', i === idx);
            });
            const item = alphabetData[idx];
            // Show letter and prepare image swap/animation
            document.getElementById('mainLetter').textContent = item.display;
            const img = document.getElementById('mainImage');
            img.classList.add('slide-in');
            img.style.opacity = '0';
            document.getElementById('mainSyllable').textContent = '';
            document.getElementById('mainWord').textContent = '';
            setTimeout(() => {
                img.src = item.img;
                img.alt = item.word;
                img.classList.remove('slide-in');
                img.style.opacity = '1';
                document.getElementById('mainSyllable').textContent = item.syllable;
                document.getElementById('mainWord').textContent = item.word;
                // Play voiceover if available
                if (item.voiceoverAudio) {
                    const audio = new Audio(item.voiceoverAudio);
                    isVoiceoverPlaying = true;
                    setAlphabetButtonsDisabled(true);
                    audio.play().catch(() => {
                        // ignore autoplay policy errors; state restored in onerror/onended
                    });

                    audio.onended = () => {
                        isVoiceoverPlaying = false;
                        setAlphabetButtonsDisabled(false);
                        // Record completion when the user finishes the last letter
                        if (currentIdx === alphabetData.length - 1) {
                            recordLessonCompletion('leksyon', 'alphabet_lesson');
                            setTimeout(() => {
                                window.location.href = 'lessons.php';
                            }, 1500);
                        }
                    };
                    audio.onerror = () => {
                        isVoiceoverPlaying = false;
                        setAlphabetButtonsDisabled(false);
                    };
                }
            }, 300);
        }

        // Initialize alphabet bar and select the first letter so UI appears after reload
        renderAlphabetBar();
        selectLetter(0);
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