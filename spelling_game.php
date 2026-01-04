<?php
session_start();
$currentUser = $_SESSION['username'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Spelling Game</title>
    <link rel="icon" href="assest/logo.png" type="image/png">
    <meta name="viewport" content="width=device-width,initial-scale=1">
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
            /* copied exact measurements from fill_in_the_blank.php */
            max-width: 1100px;
            margin: 0px auto;
            padding: 0;
            text-align: center;
            position: relative;
            z-index: 40; /* <-- bring UI above scene images */
        }

        /* make scene purely decorative so it doesn't block UI */
        .scene-bg,
        .scene-bg img,
        .scene-bg * {
            pointer-events: none;
        }

        /* ensure appContainer elements are visible */
        #appContainer,
        .game-question,
        .game-image,
        .answer-row {
            position: relative;
            z-index: 41;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px 32px 0 32px;
        }
        .home-btn {
            background: linear-gradient(135deg, #f472b6 0%, #fbbf24 100%);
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
        .score-label {
            font-size: 1.5rem;
            color: #6d28d9;
            font-weight: 900;
            margin-right: 12px;
            text-shadow: 1px 1px 0 #fff;
        }
        .game-question { font-size:1.6rem; font-weight:900; margin:12px 0; }
        .game-image { width: 280px; height: 290px; object-fit:contain; border-radius:0px; box-shadow:0 0px 0px rgba(0, 0, 0, 0.04); display:block; margin: 10px auto; }
        .answer-row { display:flex; justify-content:center; gap:10px; flex-wrap:wrap; margin-top:12px; }
        .letter-box { width:56px; height:56px; border-radius:8px; background:#fff; display:flex; align-items:center; justify-content:center; font-weight:900; font-size:2.5rem; box-shadow:0 4px 12px rgba(0,0,0,0.06); }
        .choice-btn { padding:12px 14px; border-radius:8px; background:#ffe066; border:none; font-weight:900; cursor:pointer; min-width:56px; height:56px; font-size:1.5rem; }
        .choice-btn.used { background:#e5e7eb; color:#999; cursor:default; }
        .answer-btn.asul { background: #1d4ed8; }
        .answer-btn {
            min-width: 180px;
            padding: 18px 0;
            font-size: 1.5rem;
            font-weight: 900;
            border: none;
            border-radius: 12px;
            color: #fff;
            margin: 0 8px;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,0.10);
            transition: transform 0.1s, box-shadow 0.1s;
            outline: 3px solid #fff;
            text-shadow: 1px 1px 0 #222;}
        .level-grid { display:flex; gap:12px; justify-content:center; flex-wrap:wrap; margin:18px 0; }
        .level-btn { padding:12px 18px; border-radius:12px; background:#1d4ed8; color:#fff; font-weight:900; border:none;cursor: pointer; }
        .modal { position:fixed; inset:0; display:flex; align-items:center; justify-content:center; background:rgba(0,0,0,0.25); z-index:9999; }
        .modal .card { background:#fff; padding:28px; border-radius:20px; text-align:center; min-width:300px; }
        @media (max-width:600px){ .game-image{width:160px;height:160px;} .letter-box{width:56px;height:56px;font-size:1.5rem;} }

        /* firework styles */
        .firework {
            position: absolute;
            pointer-events: none;
            width: 120px;
            height: 120px;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            transform: translate(-50%, -50%);
        }
        .firework-dot {
            position: absolute;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            opacity: 0.9;
            animation: firework-burst 0.9s forwards;
        }
        @keyframes firework-burst {
            0% { transform: scale(0.2) translate(0,0); opacity: 1; }
            70% { opacity: 1; }
            100% { transform: scale(1) translate(var(--tx), var(--ty)); opacity: 0; }
        }
        .hearts-container { font-size: 2rem; color: #ef4444; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2)); }
        .game-over-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 20000;
        }
        .game-over-modal {
            background: #ffffff85;
            padding: 40px;
            border-radius: 30px;
            text-align: center;
            max-width: 400px;
            width: 90%;
            border: 8px solid #ef4444;
            box-shadow: 0 20px 0 rgba(0,0,0,0.2);
        }
            .game-over-modal h2 {
            font-size: 3rem;
            color: #ef4444;
            margin: 0 0 20px 0;
            text-shadow: 2px 2px 0 #fff;
        }
        .game-over-modal p {
            font-size: 1.5rem;
            margin-bottom: 30px;
            color: #4b5563;
        }
        .restart-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 15px 40px;
            font-size: 1.5rem;
            font-weight: 900;
            border-radius: 15px;
            cursor: pointer;
            box-shadow: 0 6px 0 #b91c1c;
            transition: all 0.1s;
        }
        .restart-btn:active {
            transform: translateY(4px);
            box-shadow: 0 2px 0 #b91c1c;
        }
        .level-label {
            font-size: 1.5rem;
            color: #6d28d9;
            font-weight: 900;
            margin-right: 12px;
            text-shadow: 1px 1px 0 #fff;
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
    <div class="container" id="appContainer">
        <div class="top-bar">
            <button class="home-btn" title="Home" onclick="window.location.href='dashboard1.php'"><img src="assest/home.png" alt="Home"></button>
            <div class="level-label" id="levelLabel">Antas: 1</div>
            <div id="heartsDisplay" class="hearts-container">❤️❤️❤️</div>
            <div class="score-label" id="scoreLabel">Score: 0</div>
        </div>
        <div class="game-question" id="gameQuestion"></div>
            <img src="" class="game-image" id="gameImage" alt="Object">
            <div class="answer-row" id="letterBoxes"></div>
            <div class="answer-row" id="letterChoices" style="margin-top:16px;"></div>
            <div style="margin-top:16px;"><a href="minigames.php" style="text-decoration:none;font-weight:700;color:#000000ff">⬅ Back to Mini-Games</a></div>
    </div>

    <script>
        const currentUser = <?php echo json_encode($currentUser); ?>;
        const GAME_KEY = 'spelling_game';
    const allLevels = [
        [   // Level 1
            { img: "assest/agila.png", answer: "AGILA", choices: ["A","G","I","L","A"] },
            { img: "assest/bata.png", answer: "BATA", choices: ["B","A","T","A"] },
            { img: "assest/daga.png", answer: "DAGA", choices: ["D","A","G","A"] },
            { img: "assest/ibon.png", answer: "IBON", choices: ["I","B","O","N"] },
            { img: "assest/manga.png", answer: "MANGGA", choices: ["M","A","N","G","G","A"] },
            { img: "assest/elepante.png", answer: "ELEPANTE", choices: ["E","L","E","P","A","N","T","E"] },
            { img: "assest/gatas.png", answer: "GATAS", choices: ["G","A","T","A","S"] },
            { img: "assest/kabayo.png", answer: "KABAYO", choices: ["K","A","B","A","Y","O"] },
            { img: "assest/langgam.png", answer: "LANGGAM", choices: ["L","A","N","G","G","A","M"] },
            { img: "assest/niyog.png", answer: "NIYOG", choices: ["N","I","Y","O","G"] }
        ],
        [   // Level 2
            { img: "assest/orasan.png", answer: "ORASAN", choices: ["O","R","A","S","A","N"] },
            { img: "assest/payong.png", answer: "PAYONG", choices: ["P","A","Y","O","N","G"] },
            { img: "assest/tsinelas.png", answer: "TSINELAS", choices: ["T","S","I","N","E","L","A","S"] },
            { img: "assest/walis.png", answer: "WALIS", choices: ["W","A","L","I","S"] },
            { img: "assest/ubas.png", answer: "UBAS", choices: ["U","B","A","S"] },
            { img: "assest/salamin.png", answer: "SALAMIN", choices: ["S","A","L","A","M","I","N"] },
            { img: "assest/folder.png", answer: "FOLDER", choices: ["F","O","L","D","E","R"] },
            { img: "assest/jacket.png", answer: "JACKET", choices: ["J","A","C","K","E","T"] },
            { img: "assest/square.png", answer: "QUADRADO", choices: ["Q","U","A","D","R","A","D","O"] },
            { img: "assest/candelabra.png", answer: "CANDELABRA", choices: ["C","A","N","D","E","L","A","B","R","A"] }
        ],
        [   // Level 3
            { img: "assest/radyo.png", answer: "RADYO", choices: ["R","A","D","Y","O"] },
            { img: "assest/vinta.png", answer: "VINTA", choices: ["V","I","N","T","A"] },
            { img: "assest/yoyo.png", answer: "YOYO", choices: ["Y","O","Y","O"] },
            { img: "assest/zebra.png", answer: "ZEBRA", choices: ["Z","E","B","R","A"] },
            { img: "assest/salamin.png", answer: "SALAMIN", choices: ["S","A","L","A","M","I","N"] },
            { img: "assest/tsinelas.png", answer: "TSINELAS", choices: ["T","S","I","N","E","L","A","S"] },
            { img: "assest/orasan.png", answer: "ORASAN", choices: ["O","R","A","S","A","N"] },
            { img: "assest/payong.png", answer: "PAYONG", choices: ["P","A","Y","O","N","G"] },
            { img: "assest/ubas.png", answer: "UBAS", choices: ["U","B","A","S"] },
            { img: "assest/langgam.png", answer: "LANGGAM", choices: ["L","A","N","G","G","A","M"] }
        ],
        [   // Level 4
            { img: "assest/bata.png", answer: "BATA", choices: ["B","A","T","A"] },
            { img: "assest/daga.png", answer: "DAGA", choices: ["D","A","G","A"] },
            { img: "assest/ibon.png", answer: "IBON", choices: ["I","B","O","N"] },
            { img: "assest/manga.png", answer: "MANGGA", choices: ["M","A","N","G","G","A"] },
            { img: "assest/elepante.png", answer: "ELEPANTE", choices: ["E","L","E","P","A","N","T","E"] },
            { img: "assest/gatas.png", answer: "GATAS", choices: ["G","A","T","A","S"] },
            { img: "assest/kabayo.png", answer: "KABAYO", choices: ["K","A","B","A","Y","O"] },
            { img: "assest/niyog.png", answer: "NIYOG", choices: ["N","I","Y","O","G"] },
            { img: "assest/folder.png", answer: "FOLDER", choices: ["F","O","L","D","E","R"] },
            { img: "assest/jacket.png", answer: "JACKET", choices: ["J","A","C","K","E","T"] }
        ],
        [ // Level 5
            { img: "assest/candelabra.png", answer: "CANDELABRA", choices: ["C","A","N","D","E","L","A","B","R","A"] },
            { img: "assest/square.png", answer: "QUADRADO", choices: ["Q","U","A","D","R","A","D","O"] },
            { img: "assest/gatas.png", answer: "GATAS", choices: ["G","A","T","A","S"] },
            { img: "assest/hagdan.png", answer: "HAGDAN", choices: ["H","A","G","D","A","N"] },
            { img: "assest/elepante.png", answer: "ELEPANTE", choices: ["E","L","E","P","A","N","T","E"] },
            { img: "assest/vinta.png", answer: "VINTA", choices: ["V","I","N","T","A"] },
            { img: "assest/yoyo.png", answer: "YOYO", choices: ["Y","O","Y","O"] },
            { img: "assest/zebra.png", answer: "ZEBRA", choices: ["Z","E","B","R","A"] },
            { img: "assest/orasan.png", answer: "ORASAN", choices: ["O","R","A","S","A","N"] },
            { img: "assest/payong.png", answer: "PAYONG", choices: ["P","A","Y","O","N","G"] }
        ],
        [ // Level 6
            { img: "assest/orasan.png", answer: "ORASAN", choices: ["O","R","A","S","A","N"] },
            { img: "assest/payong.png", answer: "PAYONG", choices: ["P","A","Y","O","N","G"] },
            { img: "assest/tsinelas.png", answer: "TSINELAS", choices: ["T","S","I","N","E","L","A","S"] },
            { img: "assest/walis.png", answer: "WALIS", choices: ["W","A","L","I","S"] },
            { img: "assest/ibon.png", answer: "IBON", choices: ["I","B","O","N"] },
            { img: "assest/ubas.png", answer: "UBAS", choices: ["U","B","A","S"] },
            { img: "assest/salamin.png", answer: "SALAMIN", choices: ["S","A","L","A","M","I","N"] },
            { img: "assest/folder.png", answer: "FOLDER", choices: ["F","O","L","D","E","R"] },
            { img: "assest/jacket.png", answer: "JACKET", choices: ["J","A","C","K","E","T"] },
            { img: "assest/candelabra.png", answer: "CANDELABRA", choices: ["C","A","N","D","E","L","A","B","R","A"] }
        ],
        [ // Level 7
            { img: "assest/agila.png", answer: "AGILA", choices: ["A","G","I","L","A"] },
            { img: "assest/bata.png", answer: "BATA", choices: ["B","A","T","A"] },
            { img: "assest/daga.png", answer: "DAGA", choices: ["D","A","G","A"] },
            { img: "assest/ibon.png", answer: "IBON", choices: ["I","B","O","N"] },
            { img: "assest/manga.png", answer: "MANGGA", choices: ["M","A","N","G","G","A"] },
            { img: "assest/orasan.png", answer: "ORASAN", choices: ["O","R","A","S","A","N"] },
            { img: "assest/gatas.png", answer: "GATAS", choices: ["G","A","T","A","S"] },
            { img: "assest/vinta.png", answer: "VINTA", choices: ["V","I","N","T","A"] },
            { img: "assest/radyo.png", answer: "RADYO", choices: ["R","A","D","Y","O"] },
            { img: "assest/elepante.png", answer: "ELEPANTE", choices: ["E","L","E","P","A","N","T","E"] }
        ],
        [ // Level 8
            { img: "assest/ubas.png", answer: "UBAS", choices: ["U","B","A","S"] },
            { img: "assest/walis.png", answer: "WALIS", choices: ["W","A","L","I","S"] },
            { img: "assest/zebra.png", answer: "ZEBRA", choices: ["Z","E","B","R","A"] },
            { img: "assest/cat.png", answer: "PUSA", choices: ["P","U","S","A"] },
            { img: "assest/picture_match/aso.png", answer: "ASO", choices: ["A","S","O"] },
            { img: "assest/picture_match/kabayo.png", answer: "KABAYO", choices: ["K","A","B","A","Y","O"] },
            { img: "assest/picture_match/silya.png", answer: "SILYA", choices: ["S","I","L","Y","A"] },
            { img: "assest/picture_match/saging.png", answer: "SAGING", choices: ["S","A","G","I","N","G"] },
            { img: "assest/picture_match/keso.png", answer: "KESO", choices: ["K","E","S","O"] },
            { img: "assest/picture_match/telepono.png", answer: "TELEPONO", choices: ["T","E","L","E","P","O","N","O"] }
        ],
        [   // Level 9
            { img: "assest/radyo.png", answer: "RADYO", choices: ["R","A","D","Y","O"] },
            { img: "assest/vinta.png", answer: "VINTA", choices: ["V","I","N","T","A"] },
            { img: "assest/yoyo.png", answer: "YOYO", choices: ["Y","O","Y","O"] },
            { img: "assest/zebra.png", answer: "ZEBRA", choices: ["Z","E","B","R","A"] },
            { img: "assest/salamin.png", answer: "SALAMIN", choices: ["S","A","L","A","M","I","N"] },
            { img: "assest/tsinelas.png", answer: "TSINELAS", choices: ["T","S","I","N","E","L","A","S"] },
            { img: "assest/orasan.png", answer: "ORASAN", choices: ["O","R","A","S","A","N"] },
            { img: "assest/payong.png", answer: "PAYONG", choices: ["P","A","Y","O","N","G"] }
        ],
        [   // Level 10
            { img: "assest/agila.png", answer: "AGILA", choices: ["A","G","I","L","A"] },
            { img: "assest/bata.png", answer: "BATA", choices: ["B","A","T","A"] },
            { img: "assest/daga.png", answer: "DAGA", choices: ["D","A","G","A"] },
            { img: "assest/ibon.png", answer: "IBON", choices: ["I","B","O","N"] },
            { img: "assest/picture_match/silya.png", answer: "SILYA", choices: ["S","I","L","Y","A"] },
            { img: "assest/picture_match/saging.png", answer: "SAGING", choices: ["S","A","G","I","N","G"] },
            { img: "assest/picture_match/keso.png", answer: "KESO", choices: ["K","E","S","O"] },
            { img: "assest/picture_match/telepono.png", answer: "TELEPONO", choices: ["T","E","L","E","P","O","N","O"] }
        ]
    ];
    let lives = 3;
    let levels = [];
    for (let i = 0; i < allLevels.length; i++) levels.push(pickQuestionsForLevel(i));
    let currentLevel = 0;
    let currentQuestion = 0;
    let score = 0; // per-level score
    let userAnswer = [];
    let used = [];
    let totalScore = 0;
    let totalStars = 0;
    // Load persisted total stats from sessionStorage
    try {
        totalScore = parseInt(sessionStorage.getItem(GAME_KEY + '_totalScore') || '0', 10) || 0;
        totalStars = parseInt(sessionStorage.getItem(GAME_KEY + '_totalStars') || '0', 10) || 0;
    } catch (e) {
        console.error('sessionStorage unavailable', e);
        totalScore = 0;
        totalStars = 0;
    }
    // Update score label on load to show current session total
    const topLbl = document.getElementById('scoreLabel');
    if (topLbl) topLbl.textContent = 'Score: ' + totalScore;
    
    function updateLevelIndicator() {
            const levelLabel = document.getElementById('levelLabel');
            if (levelLabel) {
                // levels is 0-indexed, so we add 1 for the player's view
                levelLabel.textContent = `Antas: ${currentLevel + 1}`;
            }
        }

    function shuffle(array) {
        for (let i = array.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [array[i], array[j]] = [array[j], array[i]];
        }
        return array;
    }

    // Function to record a completed item to the dashboard progress tracker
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
                console.log(`Progress recorded for ${item_key}!`);
            } else {
            console.error("Failed to record progress:", data.message);
        }
    })
    .catch(error => {
        console.error("Error connecting to server:", error);
    });
}

    function pickQuestionsForLevel(levelIdx) {
        const arr = (allLevels[levelIdx] || allLevels[0]).slice();
        shuffle(arr);
        return arr.slice(0, 5);
    }



    // Render level select UI (copied/updated to use localStorage numeric 'unlockedLevels' and per-level stars)
    function renderLevelSelect() {
        const container = document.getElementById('appContainer');

        // Read highest unlocked level from localStorage (1-based). Default = 1.
    let unlocked = parseInt(localStorage.getItem(GAME_KEY + '_unlockedLevels') || '1', 10);

        if (Array.isArray(levels[currentLevel]) && levels[currentLevel].length > 0 && currentQuestion >= levels[currentLevel].length) {
            // currentLevel is 0-based; unlocked is 1-based (levels count)
            const newlyAvailable = Math.min(levels.length, currentLevel + 2); // +2 => next level number (1-based)
                if (newlyAvailable > unlocked) {
                unlocked = newlyAvailable;
                localStorage.setItem(GAME_KEY + '_unlockedLevels', String(unlocked));
            }
        }

        // Build the level selection UI with locks for locked levels
        container.innerHTML = `
        <div class="top-bar">
            <button class="home-btn" title="Home" onclick="window.location.href='dashboard1.php'"><img src="assest/home.png" alt="Home"></button>
            <div class="score-label" id="scoreLabel">Score: ${totalScore}</div>
        </div>

        <div class="game-question" style="font-size:2.2rem; margin-top: 8px;">Pumili ng Antas</div>

        <div style="display:flex;justify-content:center;gap:24px;margin:32px 0;flex-wrap:wrap;">
            ${levels.map((lvl, i) => {
            const levelNum = i + 1;
            const isUnlocked = levelNum <= unlocked;
            // small stored stars per level (optional)
            const starsKey = GAME_KEY + '_level' + levelNum + '_stars';
            const savedStars = parseInt(localStorage.getItem(starsKey) || '0', 10);
            const starHtml = `<div style="margin-top:8px;">${[1,2,3,4,5].map(s => `<span style="font-size:1.1rem;color:${s<=savedStars?'#fbbf24':'#e5e7eb'};">★</span>`).join('')}</div>`;

            if (isUnlocked) {
                return `<div style="text-align:center;">
                <button class="answer-btn asul" style="min-width:140px;font-size:1.2rem;padding:14px 8px;" onclick="startLevel(${i});">${'Antas ' + levelNum}</button>
                ${starHtml}
                </div>`;
            } else {
                return `<div style="text-align:center;opacity:0.5;filter:grayscale(30%);">
                <button class="answer-btn" style="min-width:140px;font-size:1.2rem;padding:14px 8px;cursor:default;" disabled>${'Antas ' + levelNum} 🔒</button>
                ${starHtml}
                </div>`;
            }
            }).join('')}
        </div>

        <div style="margin-top: 10px; text-align:center;">
            <a href="minigames.php" style="color: #000000ff; font-weight: 700; text-decoration: none; font-size: 1.1rem; ">⬅ Back to Mini-Games</a>
        </div>
        `;

        window._saveLevelStars = function(levelIndexZeroBased, stars) {
            const key = GAME_KEY + '_level' + (levelIndexZeroBased + 1) + '_stars';
            const prev = parseInt(localStorage.getItem(key) || '0', 10);
            if (stars > prev) localStorage.setItem(key, String(stars));
            // Also ensure unlocking next level visually if applicable
            const nextLevel = levelIndexZeroBased + 2;
            if (nextLevel <= levels.length) {
                const currentUnlocked = parseInt(localStorage.getItem(GAME_KEY + '_unlockedLevels') || '1', 10);
                if (nextLevel > currentUnlocked) {
                    localStorage.setItem(GAME_KEY + '_unlockedLevels', String(nextLevel));
                }
            }
        };


        if (Array.isArray(levels[currentLevel]) && levels[currentLevel].length > 0 && currentQuestion >= levels[currentLevel].length) {
            // compute stars based on score
            let stars = 0;
            if (score >= 50) stars = 5;
            else if (score >= 40) stars = 4;
            else if (score >= 30) stars = 3;
            else if (score >= 20) stars = 2;
            else if (score >= 10) stars = 1;
            else stars = 0;
            // persist for the level we just finished
            if (typeof currentLevel === 'number') {
                window._saveLevelStars(currentLevel, stars);
            }
        }
    }

    function startLevel(levelIdx) {
        lives = 3
        currentLevel = levelIdx;
        score = 0;
        currentQuestion = 0;
        // refresh questions for this level
        levels[currentLevel] = pickQuestionsForLevel(currentLevel);
        renderGameUI();
        renderQuestion();
    }

    function renderGameUI() {
        const container = document.getElementById('appContainer');
        container.innerHTML = `
        <div class="top-bar">
            <button class="home-btn" title="Home" onclick="window.location.href='dashboard1.php'"><img src="assest/home.png" alt="Home"></button>
            <div class="level-label" id="levelLabel">Antas: ${currentLevel + 1}</div>
            <div id="heartsDisplay" class="hearts-container"></div> 
            <div class="score-label" id="scoreLabel">Score: ${totalScore}</div>
        </div>
            <div class="game-question" id="gameQuestion"></div>
            <img src="" class="game-image" id="gameImage" alt="Object">
            <div class="answer-row" id="letterBoxes"></div>
            <div class="answer-row" id="letterChoices" style="margin-top:16px;"></div>

            <div style="margin-top:16px;"><a href="minigames.php" style="text-decoration:none;font-weight:700;color:#000000ff;">⬅ Back to Mini-Games</a></div>
        `;
        updateHeartsUI();
        updateScore(); // Update score on UI render
    }

    function renderQuestion() {
        if (currentQuestion >= levels[currentLevel].length) {
            showLevelComplete();
            return;
        }
        updateLevelIndicator();
        const q = levels[currentLevel][currentQuestion];
        document.getElementById('gameQuestion').textContent = `Ibaybay ang nasa Larawan`;
        document.getElementById('gameImage').src = q.img;
        // prepare state
        userAnswer = Array(q.answer.length).fill('');
        used = Array(q.choices.length).fill(false);
        // render letter boxes
        const boxes = document.getElementById('letterBoxes');
        boxes.innerHTML = '';
        for (let i = 0; i < q.answer.length; i++) {
            const b = document.createElement('div');
            b.className = 'letter-box';
            b.dataset.idx = i;
            b.textContent = '';
            b.onclick = () => { removeLetter(i); };
            boxes.appendChild(b);
        }   
        // shuffle choices and render
        const choices = q.choices.slice();
        shuffle(choices);
        const choicesRow = document.getElementById('letterChoices');
        choicesRow.innerHTML = '';
        choices.forEach((ch, idx) => {
            const btn = document.createElement('button');
            btn.className = 'choice-btn';
            btn.textContent = ch;
            btn.dataset.idx = idx;
            btn.onclick = () => selectLetter(idx, ch);
            choicesRow.appendChild(btn);
        });
        updateScore();
    }

    function selectLetter(idx, ch) {
        const q = levels[currentLevel][currentQuestion];
        // find first empty slot
        const empty = userAnswer.findIndex(v => v === '');
        if (empty === -1) return;
        const btns = Array.from(document.querySelectorAll('#letterChoices .choice-btn'));
        const btn = btns[idx];
        if (!btn || btn.classList.contains('used')) return;
        userAnswer[empty] = ch;
        btn.classList.add('used');
        btn.disabled = true;
        // update boxes
        const boxes = document.querySelectorAll('#letterBoxes .letter-box');
        boxes[empty].textContent = ch;
        checkComplete();
    }

    function removeLetter(boxIdx) {
        const boxes = document.querySelectorAll('#letterBoxes .letter-box');
        const ch = boxes[boxIdx].textContent;
        if (!ch) return;
        // free one used choice button that matches this letter (first found)
        const btns = Array.from(document.querySelectorAll('#letterChoices .choice-btn'));
        for (let i=0;i<btns.length;i++){
            if (btns[i].textContent === ch && btns[i].classList.contains('used')) {
                btns[i].classList.remove('used');
                btns[i].disabled = false;
                break;
            }
        }
        userAnswer[boxIdx] = '';
        boxes[boxIdx].textContent = '';
    }

    function checkComplete() {
        if (userAnswer.every(ch => ch !== '')) {
            const q = levels[currentLevel][currentQuestion];
            const answerStr = userAnswer.join('');
            if (answerStr === q.answer) {
                score += 10;
                updateScore();
                // disable choices
                document.querySelectorAll('#letterChoices .choice-btn').forEach(b=>{ b.disabled=true; b.classList.add('used'); });

                // show firework centered on the image
                const imgEl = document.getElementById('gameImage');
                showFirework(imgEl);

                // play a success voice/sound
                playCorrectSound();

                // automatically proceed to next question after a short delay
                setTimeout(() => {
                    nextQuestion();
                }, 1400); // slightly longer so firework/sound can be perceived
            } else {
                // wrong - indicate quickly
                const boxes = document.querySelectorAll('#letterBoxes .letter-box');
                boxes.forEach(b => b.style.background = '#fbe4e6');
                setTimeout(()=> boxes.forEach(b => b.style.background = '#fff'), 600);
                // Play the incorrect answer voiceover
                playIncorrectSound();
                
                // Reveal the correct answer after a short delay
                setTimeout(() => {
                    revealCorrectAnswer();
                }, 1200);
            }
        }
    }
    
    function revealCorrectAnswer() {
        const q = levels[currentLevel][currentQuestion];
        const boxes = document.querySelectorAll('#letterBoxes .letter-box');
        const btns = Array.from(document.querySelectorAll('#letterChoices .choice-btn'));
        
        // Disable all choice buttons
        btns.forEach(b => b.disabled = true);
        
        // Clear user answer and fill in the correct answer
        for (let i = 0; i < q.answer.length; i++) {
            boxes[i].textContent = q.answer[i];
            boxes[i].style.background = '#d1fae5'; // Light green to indicate correct answer
            userAnswer[i] = q.answer[i];
        }
        
        // After showing the correct answer, proceed to the next question
        setTimeout(() => {
            nextQuestion();
        }, 2000);
    }

    // helper: show a small firework centered on an element
    function showFirework(targetEl) {
        if (!targetEl) return;
        const rect = targetEl.getBoundingClientRect();
        const centerX = rect.left + rect.width / 2;
        const centerY = rect.top + rect.height / 2;

        const firework = document.createElement('div');
        firework.className = 'firework';
        firework.style.left = centerX + 'px';
        firework.style.top = centerY + 'px';

        const colors = ['#fbbf24','#f43f5e','#22c55e','#3b82f6','#a21caf','#f59e42','#f87171','#4ade80'];
        for (let i = 0; i < 8; i++) {
            const dot = document.createElement('div');
            dot.className = 'firework-dot';
            dot.style.background = colors[i % colors.length];
            const angle = (i / 8) * 2 * Math.PI;
            const distance = 48 + Math.random() * 18;
            const tx = Math.cos(angle) * distance + 'px';
            const ty = Math.sin(angle) * distance + 'px';
            dot.style.setProperty('--tx', tx);
            dot.style.setProperty('--ty', ty);
            firework.appendChild(dot);
        }

        document.body.appendChild(firework);
        setTimeout(() => firework.remove(), 900);
    }

    function playCorrectSound() {
        try {
            const audio = new Audio('voiceover/tama.aac');
            audio.volume = 0.95;
            audio.play().catch(()=>{/* ignore autoplay errors */});
        } catch (e) { /* ignore */ }
    }

    // NEW FUNCTION: Play sound for an incorrect answer
    function playIncorrectSound() {
        try {
            // Assuming 'voiceover/mali.aac' is the file for incorrect answers
            const audio = new Audio('voiceover/mali.aac');
            audio.volume = 0.95;
            audio.play().catch(()=>{/* ignore autoplay errors */});
        } catch (e) { /* ignore */ }
    }

    function updateScore() {
        const el = document.getElementById('scoreLabel');
        // EDITED: Display the running total (session total + current level score)
        if (el) el.textContent = 'Score: ' + (totalScore + score);
    }

    function nextQuestion() {
        currentQuestion++;
        if (currentQuestion < levels[currentLevel].length) {
            renderQuestion();
        } else {
            showLevelComplete();
        }
    }

    function showLevelComplete() {
        // Calculate stars: 5 = perfect, 4 = 40-49, 3 = 30-39, 2 = 20-29, 1 = 10-19, 0 = below 10 (for 5 questions, 10 pts each)
        let stars = 0;
        if (score >= 50) stars = 5;
        else if (score >= 40) stars = 4;
        else if (score >= 30) stars = 3;
        else if (score >= 20) stars = 2;
        else if (score >= 10) stars = 1;
        else stars = 0;

        // Add this level's score to the total and persist
        totalScore += score;
        totalStars += stars;
        try {
            sessionStorage.setItem(GAME_KEY + '_totalScore', String(totalScore));
            sessionStorage.setItem(GAME_KEY + '_totalStars', String(totalStars));
        } catch (e) {
            console.error('Failed to save score to sessionStorage', e);
        }

        // EDITED: Use the correct itemKey for this spelling game level
    const itemKey = `spelling_game_level_${currentLevel + 1}`;
    recordLessonCompletion('games', itemKey); 

        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'save_score.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.send('stars=' + encodeURIComponent(stars) + '&score=' + encodeURIComponent(score));

        // Build modal using picture_match.php modal style (copied)
        const modal = document.createElement('div');
        modal.id = 'levelCompleteModal';
        modal.style.position = 'fixed';
        modal.style.top = '0';
        modal.style.left = '0';
        modal.style.width = '100vw';
        modal.style.height = '100vh';
        modal.style.background = 'rgba(0,0,0,0.25)';
        modal.style.display = 'flex';
        modal.style.alignItems = 'center';
        modal.style.justifyContent = 'center';
        modal.style.zIndex = '9999';

       modal.innerHTML = `
        <div style="background: #fffbe9; border-radius: 38px; box-shadow: 0 8px 32px rgba(0,0,0,0.18); padding: 38px 38px 32px 38px; min-width: 340px; min-height: 420px; display: flex; flex-direction: column; align-items: center; position: relative;">
            <button onclick="closeLevelComplete()" style="position:absolute;top:18px;right:18px;background:linear-gradient(135deg,#fbbf24 0%,#f43f5e 100%);border:none;border-radius:50%;width:48px;height:48px;display:flex;align-items:center;justify-content:center;font-size:2rem;color:#fff;box-shadow:0 2px 8px rgba(0,0,0,0.10);cursor:pointer;"><b>&times;</b></button>
            <div style="font-size:2.5rem;font-weight:900;color:#fbbf24;text-shadow:1px 1px 0 #fff,0 2px 8px #fbbf24;margin-bottom:8px;">Level Complete</div>
            <div style="display:flex;gap:12px;margin:18px 0 12px 0;">
                ${[0,1,2,3,4].map(i => `<span style='font-size:2.8rem;color:${i<stars?'#fbbf24':'#e5e7eb'};text-shadow:1px 1px 0 #fff;'>★</span>`).join('')}
            </div>
            <div style="font-size:1.5rem;color:#334155;font-weight:900;margin-bottom:4px;">score</div>
            <div style="background:#334155;color:#fff;font-size:2.2rem;font-weight:900;padding:8px 32px;border-radius:18px;margin-bottom:18px;">${score.toLocaleString()}</div>
            <button onclick="replayLevel()" style="background:linear-gradient(180deg,#bae6fd 0%,#7dd3fc 100%);color:#334155;font-size:1.3rem;font-weight:900;padding:10px 38px;border:none;border-radius:16px;box-shadow:0 2px 8px rgba(0,0,0,0.10);margin-bottom:18px;cursor:pointer;">Replay</button>
            <div style="display:flex;gap:32px;margin-top:12px;">
                <button onclick="backToLevelSelect()" style="background:linear-gradient(180deg,#fbbf24 0%,#f43f5e 100%);color:#fff;font-size:1.4rem;font-weight:900;padding:10px 32px 10px 24px;border:none;border-radius:16px;box-shadow:0 2px 8px rgba(0,0,0,0.10);cursor:pointer;display:flex;align-items:center;gap:8px;"><span style='font-size:1.6rem;'>&#x25C0;&#x25C0;</span>Back</button>
                <button onclick="nextLevel()" style="background:linear-gradient(180deg,#fbbf24 0%,#22c55e 100%);color:#fff;font-size:1.4rem;font-weight:900;padding:10px 24px 10px 32px;border:none;border-radius:16px;box-shadow:0 2px 8px rgba(0,0,0,0.10);cursor:pointer;display:flex;align-items:center;gap:8px;">Next<span style='font-size:1.6rem;'>&#x25B6;&#x25B6;</span></button>
            </div>
        </div>
        `;

        document.body.appendChild(modal);
        (function playLevelVoiceover() {
            const specific = `voiceover/level${currentLevel+1}complete.mp3`;
            const fallback = 'voiceover/levelcomplete.mp3';
            try {
                const voice = new Audio(specific);
                voice.volume = 0.9;
                voice.play().catch(() => {
                    // fallback if specific fails (e.g. not found or autoplay blocked)
                    try {
                        const fb = new Audio(fallback);
                        fb.volume = 0.9;
                        fb.play().catch(()=>{/* ignore */});
                    } catch(e){/* ignore */ }
                });
            } catch (e) {
                try {
                    const fb = new Audio(fallback);
                    fb.volume = 0.9;
                    fb.play().catch(()=>{/* ignore */});
                } catch(e){}
            }
        })();

        // Persist stars for display on the level select screen
        if (typeof currentLevel === 'number') {
            window._saveLevelStars(currentLevel, stars);
        }
    }

    function closeLevelComplete() {
        const modal = document.getElementById('levelCompleteModal');
        if (modal) modal.remove();
        renderLevelSelect();
    }
    function backToLevelSelect() {
        closeLevelComplete();
    }
    function replayLevel() {
        closeLevelComplete();
        startLevel(currentLevel);
    }
    function nextLevel() {
        closeLevelComplete();
        if (currentLevel < levels.length - 1) {
            startLevel(currentLevel + 1);
        } else {
            renderLevelSelect();
        }
    }

    // initialize UI on DOM ready
    window.addEventListener('load', () => {
        try {
            if (currentUser && typeof currentUser === 'string' && currentUser.length > 0) {
                const last = localStorage.getItem(GAME_KEY + '_lastPlayer') || '';
                if (last !== currentUser) {
                    // Reset unlocked levels and per-level stars for the new player
                    localStorage.setItem(GAME_KEY + '_unlockedLevels', '1');
                    for (let i = 1; i <= levels.length; i++) {
                        localStorage.removeItem(GAME_KEY + '_level' + i + '_stars');
                    }
                    // Reset session totals for the new player
                    try {
                        sessionStorage.setItem(GAME_KEY + '_totalScore', '0');
                        sessionStorage.setItem(GAME_KEY + '_totalStars', '0');
                        totalScore = 0;
                        totalStars = 0;
                    } catch (e) {
                        console.error('Failed to reset session totals', e);
                    }
                    localStorage.setItem(GAME_KEY + '_lastPlayer', currentUser);
                }
            }
        } catch (e) {
            // ignore localStorage errors
            console.error(e);
        }
        renderLevelSelect();
    });
    function updateHeartsUI() {
    const heartsDisplay = document.getElementById('heartsDisplay');
    if (heartsDisplay) {
        // Generates ❤️❤️❤️, ❤️❤️🖤, or ❤️🖤🖤 based on current lives
        const heartStr = '❤️'.repeat(Math.max(0, lives)) + '🖤'.repeat(Math.max(0, 3 - lives));
        heartsDisplay.textContent = heartStr;
    }
}

function showGameOverModal() {
    const modal = document.createElement('div');
    modal.className = 'game-over-overlay';
    modal.innerHTML = `
        <div class="game-over-modal">
            <h1>Tapos na ang laro!</h1>
            <p>Naubusan ka ng buhay.</p>
            <button class="restart-btn" onclick="restartLevelFromBeginning()">ULITIN ANG ANTAS</button>
        </div>
    `;
    document.body.appendChild(modal);
}

function restartLevelFromBeginning() {
    const modal = document.querySelector('.game-over-overlay');
    if (modal) modal.remove();
    startLevel(currentLevel); // Resets level progress and hearts
}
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

            // Attempt autoplay on load. Most browsers block audible autoplay unless there's user interaction.
            // If autoplay is blocked, show a small prompt button so the logged-in user can enable sound with one tap.
            function tryPlay() {
                audio.play().then(() => {
                    btn.textContent = '🔊';
                }).catch(() => {
                    // autoplay blocked - show an enable button
                    showEnableSoundButton();
                    btn.textContent = '🔈'; // Assuming it's muted if it didn't play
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
                        btn.textContent = '🔊';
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