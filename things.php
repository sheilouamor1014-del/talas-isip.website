
<!DOCTYPE html>
<html lang="tl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assest/logo.png" type="image/png">
    <title>Pagkilala ng mga Bagay (A-Z) - Tagalog Object Recognition</title>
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
            font-size: 6rem;
            font-weight: 900;
            color: #ffffffff;
            text-shadow: 2px 2px 8px #292c2aff;
            margin-bottom: 10px;
        }
        .object-section {
            text-align: center;
            flex: 1;
        }
        .object-image {
            width: 220px;
            height: 220px;
            object-fit: contain;
            border-radius: 24px;
            margin: 0 auto 18px auto;
            display: block;
            box-shadow: 0 2px 2px rgba(11, 11, 11, 0.66);
            transition: transform 0.6s cubic-bezier(.68,-0.55,.27,1.55), opacity 0.9s;
            transform: translateX(0);
            opacity: 1;
        }
        .object-image.slide-in {
            transform: translateX(-400px);
            opacity: 0;
            height: 160px;
            object-fit: contain;
            margin: 16px auto 0 auto;
            display: block;
        }
        .object-desc {
            font-size: 1.3rem;
            color: #ffe600ff;
            margin-top: 5px;
        }
        .object-name {
            font-size: 2rem;
            color: #2fff00ff;
            margin-top: 8px;
        }

        /* REPLACE: letter-bar with a single next arrow button */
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
            .board { min-height: 500px; }
            .letter-main { font-size: 3.5rem; }
            .object-section { text-align: center; }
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
            <div class="letter-main" id="mainLetter">A</div>
            <div class="object-section">
                <img src="assest/Apple.jpg" alt="Bagay" class="object-image" id="mainImage">
                <div class="object-name" id="mainObject">A - "Apat na Apol" (Mansanas)</div>
                <div class="object-desc" id="mainDesc">Isang prutas na kulay pula o berde.</div>
            </div>
        </div>
    </div>

    <!-- single next-arrow control (replaces the letter bar) -->
    <div class="controls" aria-hidden="false">
        <button id="nextBtn" class="nav-btn" title="Next">▶</button>
    </div>

    <script>
        // Filipino objects A-Z (Tagalog words, simple desc, and sample images)
        const objectData = [
            { letter: 'A', object: 'Atis', desc: 'Isang prutas na kulay berde.', img: "assest/things/atis.png", voiceoverAudio: 'voiceover/atis(2).aac' },
            { letter: 'B', object: 'Bola', desc: 'Laruan na bilog at ginagamit sa laro.', img: 'assest/things/bola.png', voiceoverAudio: 'voiceover/bola(2).aac' },
            { letter: 'C', object: 'Cremang Keso', desc: 'Isang uri ng pagkain na gawa sa gatas.', img: "assest/things/keso.png", voiceoverAudio: 'voiceover/cremang keso(2).aac' },
            { letter: 'D', object: 'Diyamante', desc: 'Isang mamahaling bato.', img: 'assest/things/dyamante.png', voiceoverAudio: 'voiceover/diyamante.aac' },
            { letter: 'E', object: 'Eroplano', desc: 'Sasakyang lumilipad sa himpapawid.', img: 'assest/things/eroplano.png', voiceoverAudio: 'voiceover/eroplano(2).aac' },
            { letter: 'F', object: 'Florera', desc: 'Sisidlan ng bulaklak.', img: 'assest/things/vase.png', voiceoverAudio: 'voiceover/florera(2).aac' },
            { letter: 'G', object: 'Gatas', desc: 'Inumin na galing sa baka o kalabaw.', img: 'assest/things/gatas.png', voiceoverAudio: 'voiceover/gatas(2).aac' },
            { letter: 'H', object: 'Hapag', desc: 'Lamesa para sa kainan.', img: 'assest/things/misa.png', voiceoverAudio: 'voiceover/hapag(2).aac' },
            { letter: 'I', object: 'Isda', desc: 'Hayop na nabubuhay sa tubig.', img: 'assest/things/isda.png', voiceoverAudio: 'voiceover/isda(2).aac' },
            { letter: 'J', object: 'Jackstone', desc: 'Laruan na ginagamit sa laro ng jackstone.', img: 'assest/things/jackstone.png', voiceoverAudio: 'voiceover/jackstone(2).aac' },
            { letter: 'K', object: 'Kandila', desc: 'Ginagamit na ilaw kapag brownout.', img: 'assest/things/kandila.png', voiceoverAudio: 'voiceover/kandila(2).aac' },
            { letter: 'L', object: 'Lapis', desc: 'Pang-sulat na gawa sa kahoy at tingga.', img: 'assest/things/lapis.png', voiceoverAudio: 'voiceover/lapis(2).aac' },
            { letter: 'M', object: 'Maleta', desc: 'Gamit bilang lalagyan ng mga damit at iba pang gamit sa paglalakbay.', img: 'assest/things/maleta.png', voiceoverAudio: 'voiceover/maleta(2).aac' },
            { letter: 'N', object: 'Notebook', desc: 'Gamit sa pagsusulat ng leksyon.', img: 'assest/things/notebook.png', voiceoverAudio: 'voiceover/notebook(2).aac' },
            { letter: 'O', object: 'Orasan', desc: 'Gamit sa pagsukat ng oras.', img: 'assest/things/orasan.png', voiceoverAudio: 'voiceover/orasan(2).aac' },
            { letter: 'P', object: 'Payong', desc: 'Gamit na panangga sa ulan o araw.', img: 'assest/things/payong.png', voiceoverAudio: 'voiceover/payong(2).aac' },
            { letter: 'Q', object: 'Quaderno', desc: 'Isa pang tawag sa kuwaderno.', img: 'assest/things/quaderno.png', voiceoverAudio: 'voiceover/quaderno(2).aac' },
            { letter: 'R', object: 'Relo', desc: 'Gamit sa pulso para malaman ang oras.', img: 'assest/things/relo.png', voiceoverAudio: 'voiceover/relo(2).aac' },
            { letter: 'S', object: 'Silya', desc: 'Upuan na may sandalan.', img: 'assest/things/chair.png', voiceoverAudio: 'voiceover/silya(2).aac' },
            { letter: 'T', object: 'Telepono', desc: 'Gamit sa pakikipag-usap.', img: 'assest/things/telepono.png', voiceoverAudio: 'voiceover/teleponi(2).aac' },
            { letter: 'U', object: 'Ubas', desc: 'Maliit na prutas na kulay lila o berde.', img: 'assest/things/ubas.png', voiceoverAudio: 'voiceover/ubas(2).aac' },
            { letter: 'V', object: 'Van', desc: 'Uri ng sasakyan.', img: 'assest/things/jeep.png', voiceoverAudio: 'voiceover/van(2).aac' },
            { letter: 'W', object: 'Walis', desc: 'Gamit sa paglilinis ng sahig.', img: 'assest/things/walis.png', voiceoverAudio: 'voiceover/walis1.aac' },
            { letter: 'X', object: 'Xylophone', desc: 'Isang instrumentong pangmusika.', img: 'assest/things/xylophone.png', voiceoverAudio: 'voiceover/phone.aac' },
            { letter: 'Y', object: 'Yoyo', desc: 'Laruan na umiikot sa tali.', img: 'assest/things/yoyo.png', voiceoverAudio: 'voiceover/yoyo.aac' },
            { letter: 'Z', object: 'Zipper', desc: 'Pang-sara ng bag o damit.', img: 'assest/things/zipper.png', voiceoverAudio: 'voiceover/zipper.aac' }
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

        // current index for objectData
        let currentIndex = 0;

        // update display for a given index
        function showObject(idx) {
            if (idx < 0) idx = 0;
            if (idx >= objectData.length) idx = 0; // loop to start
            currentIndex = idx;
            const item = objectData[currentIndex];
            document.getElementById('mainLetter').textContent = item.letter;
            document.getElementById('mainObject').textContent = item.letter + " - " + item.object;
            document.getElementById('mainDesc').textContent = item.desc;
            const img = document.getElementById('mainImage');
            // Animate image: slide out, then change src, then slide in
            img.classList.add('slide-in');
            img.style.opacity = '0';
            setTimeout(() => {
                img.src = item.img;
                img.alt = item.object;
                img.classList.remove('slide-in');
                img.style.opacity = '1';
            }, 400);
            // Play voiceover if available
            if (item.voiceoverAudio) {
                try {
                    const audio = new Audio(item.voiceoverAudio);
                    audio.play().catch(()=>{/* ignore autoplay errors */});
                } catch (e) { /* ignore audio errors */ }
            }
        }

        // next button handler
       document.getElementById('nextBtn').addEventListener('click', () => {
    const nextIndex = (currentIndex + 1) % objectData.length;

    if (nextIndex === 0 && objectData.length > 0) {
        // LESSON COMPLETE: Call to record progress when the cycle finishes
        recordLessonCompletion('leksyon', 'things_lesson');

        // Optional: Redirect the player back to the main lessons page after a short delay
        setTimeout(() => {
            window.location.href = 'lessons.php';
        }, 1000); 
    }
    currentIndex = nextIndex;
    showObject(currentIndex);
});

        // allow keyboard right-arrow to move next
        window.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') {
                currentIndex = (currentIndex + 1) % objectData.length;
                showObject(currentIndex);
            }
        });

        // initialize first object
        showObject(0);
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
```