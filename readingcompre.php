<?php
session_start();
$currentUser = $_SESSION['username'] ?? '';
?>
<html lang="en"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assest/logo.png" type="image/png">
    <title>Reading Comprehension
    </title>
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
            max-width: 1000px;
            margin: 0 auto;
            padding: 0;
            min-height: 99vh;
            position: relative;
            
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
        .game-question {
            font-size: 2.5rem;
            font-weight: 900;
            color: #091a34ff;
            text-align: center;
            /* EDITED: Added top margin to move the question lower */
            margin: 50px 0 0 0; 
            bottom: 30vh;
            text-shadow: 2px 2px 0 #fff, 0 2px 8px #38bdf8;
        }
        /* REMOVED: .question-image-container and .question-image styles */
        .answer-row {
            display: flex;
            justify-content: center;
            gap: 32px;
            margin-top: 32px;
            z-index: 2;
        }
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
            text-shadow: 1px 1px 0 #222;
        }
        .answer-btn:active {
            transform: scale(0.97);
        }
        .answer-btn.lila { background: #a21caf; }
        .answer-btn.asul { background: #1d4ed8; }
        .answer-btn.kayumanggi { background: #78350f; }
        .answer-btn.correct { background: #22c55e !important; }
        .answer-btn.wiggle {
            animation: wiggle 0.4s;
        }
        @keyframes wiggle {
            0% { transform: rotate(-5deg) scale(1.05); }
            20% { transform: rotate(5deg) scale(1.1); }
            40% { transform: rotate(-5deg) scale(1.1); }
            60% { transform: rotate(5deg) scale(1.1); }
            80% { transform: rotate(-5deg) scale(1.05); }
            100% { transform: rotate(0deg) scale(1); }
        }
        .firework {
            position: absolute;
            pointer-events: none;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -60%);
            width: 80px;
            height: 80px;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .firework-dot {
            position: absolute;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            opacity: 0.8;
            animation: firework-burst 0.7s forwards;
        }
        @keyframes firework-burst {
            0% { transform: scale(0.2) translate(0,0); opacity: 1; }
            80% { opacity: 1; }
            100% { transform: scale(1) translate(var(--tx), var(--ty)); opacity: 0; }
        }
        @media (max-width: 700px) {
            .container { padding: 8px; }
            .answer-row { gap: 8px; }
            .answer-btn { min-width: 100px; font-size: 1.1rem; }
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
    <div class="container">
        <div class="top-bar">
            <button class="home-btn" title="Home" onclick="window.location.href='dashboard1.php'"><img src="assest/home.png" alt="Home"></button>
            <div class="level-label" id="levelLabel">Antas: 1</div>
            <div id="heartsDisplay" class="hearts-container">❤️❤️❤️</div>
            <div class="score-label" id="scoreLabel">Score: 0</div>
        </div>
        <div class="game-question" id="gameQuestion" ></div>
        <div class="answer-row" id="answerRow"></div>
        <div style="margin-top: 32px; text-align:center;">
            <a href="minigames.php" style="color: #000000ff; font-weight: 700; text-decoration: none; font-size: 1.1rem;">⬅ Back to Mini-Games</a>
        </div>
    </div>
    <script>
        const currentUser = <?php echo json_encode($currentUser); ?>;
        const GAME_KEY = 'readingcompre';
    const levels = [
         [ // Level 1
            { question: 'Ano ang bangka ni Victor?', audio: 'voiceover/compre/l1 q1.aac', choices: [ { text: 'Vinta', class: 'kayumanggi', correct: true }, { text: 'Jeep', class: 'asul', correct: false }, { text: 'Kotong', class: 'lila', correct: false } ] },
            { question: 'Sino ang may-ari ng Vinta?', audio: 'voiceover/compre/l1 q2.aac', choices: [ { text: 'Vina', class: 'lila', correct: false }, { text: 'Vilma', class: 'asul', correct: false }, { text: 'Victor', class: 'kayumanggi', correct: true } ] },
            { question: 'Ilan ang malalaking itlog na nakita ni isko?', audio: 'voiceover/compre/l1 q3.aac', choices: [ { text: 'Apat', class: 'asul', correct: true }, { text: 'Tatlo', class: 'kayumanggi', correct: false }, { text: 'Lima', class: 'lila', correct: false } ] },
            { question: 'Gaano kadalas nag lalayag ang Vinta?', audio: 'voiceover/compre/l1 q4.aac', choices: [ { text: 'Araw-araw', class: 'asul', correct: true }, { text: 'Tuwing gabi', class: 'kayumanggi', correct: false }, { text: 'Tuwing linggo', class: 'lila', correct: false } ] },
            { question: 'Sino-sino ang mga nakasakay sa Vinta?', audio: 'voiceover/compre/l1 q5.aac', choices: [ { text: 'Ver, Vilma, at Vina', class: 'kayumanggi', correct: true }, { text: 'Vicky, Vino, at Vera', class: 'asul', correct: false }, { text: 'Ana, Liza, at Tonyo', class: 'lila', correct: false } ] },
            { question: 'Ilan ang nakasakay sa vinta ni Victor sa Kuwento?', audio: 'voiceover/compre/l1 q6.aac', choices: [ { text: 'Tatlo', class: 'kayumanggi', correct: true }, { text: 'Dalawa', class: 'asul', correct: false }, { text: 'Isa', class: 'lila', correct: false } ] },
            { question: 'Ano ang pangalan ng unang taong binanggit na nakasakay sa vinta?', audio: 'voiceover/compre/l1 q7.aac', choices: [ { text: 'Vina', class: 'asul', correct: false }, { text: 'Versa', class: 'kayumanggi', correct: true }, { text: 'Vilma', class: 'lila', correct: false } ] },
            { question: 'Anong uri ng sasakyan ang vinta?', audio: 'voiceover/compre/l1 q8.aac', choices: [ { text: 'Sasakyang panghimpapawid', class: 'kayumanggi', correct: false }, { text: 'Sasakyang pangkalsada', class: 'asul', correct: false }, { text: 'Sasakyang Pangdagat', class: 'lila', correct: true } ] },
            { question: 'Ano ang ipinapakita ng kuwento tungkol kay Victor', audio: 'voiceover/compre/l1 q9.aac', choices: [ { text: 'Mahilig maglakbay sa dagat', class: 'kayumanggi', correct: true }, { text: 'Takot siyang lumangoy', class: 'lila', correct: false }, { text: 'Ayaw niyang sumakay sa vinta', class: 'asul', correct: false } ] },
            { question: 'Unang araw ng linggo sa paaralan o trabaho?', audio: 'voiceover/compre/l1 q10.aac', choices: [ { text: 'Sabado', class: 'asul', correct: false }, { text: 'Miyerkules', class: 'kayumanggi', correct: false }, { text: 'Lunes', class: 'lila', correct: true } ] }
        ],
        [ // Level 2
            { question: 'Sino ang mag-amang nabanggit sa kuwento', audio: 'voiceover/compre/l2 q1.aac', choices: [ { text: 'Simo at Sally', class: 'asul', correct: true }, { text: 'Simo at Sita', class: 'lila', correct: false }, { text: 'Simo at Silas', class: 'kayumanggi', correct: false } ] },
            { question: 'Huling araw ng pasok sa paaralan o trabaho.', audio: 'voiceover/compre/l2 q2.aac', choices: [ { text: 'Lunes', class: 'asul', correct: false }, { text: 'Martes', class: 'kayumanggi', correct: false }, { text: 'Biyernes', class: 'lila', correct: true } ] },
            { question: 'Basi sa kuwento, kailan gumigising si Willy?', audio: 'voiceover/compre/l2 q3.aac', choices: [ { text: 'Hapon', class: 'kayumanggi', correct: false }, { text: 'Maaga', class: 'asul', correct: true }, { text: 'Tanghali', class: 'lila', correct: false } ] },
            { question: 'Ano ang hinahanap ni Willy pagkagising?', audio: 'voiceover/compre/l2 q4.aac', choices: [ { text: 'Maliit ng walis', class: 'asul', correct: true }, { text: 'Laruan', class: 'kayumanggi', correct: false }, { text: 'Bola', class: 'lila', correct: false } ] },
            { question: 'Ano ang ginagawa ni Willy gamit ang kanyang walis?', audio: 'voiceover/compre/l2 q5.aac', choices: [ { text: 'Naglilinis', class: 'kayumanggi', correct: true }, { text: 'Naglalaro', class: 'asul', correct: false }, { text: 'Naghahapunan', class: 'lila', correct: false } ] },
            { question: 'Sino ang dumating para tulungan si Willy?', audio: 'voiceover/compre/l2 q6.aac', choices: [ { text: 'Si Nanay', class: 'lila', correct: false }, { text: 'Si Tatay', class: 'asul', correct: false }, { text: 'Si Kuya', class: 'kayumanggi', correct: true } ] },
            { question: 'Ano ang ugali ni Willy?', audio: 'voiceover/compre/l2 q7.aac', choices: [ { text: 'Tamad', class: 'kayumanggi', correct: false }, { text: 'Masipag', class: 'lila', correct: true }, { text: 'Matakaw', class: 'asul', correct: false } ] },
            { question: 'Ano ang ginawa ni Kuya upang ayusin ang walis?', audio: 'voiceover/compre/l2 q8.aac', choices: [ { text: 'Putol dito, putol doon', class: 'asul', correct: false }, { text: 'Ikot dito, ikot doon', class: 'kayumanggi', correct: true }, { text: 'Tahi dito, tahi doon', class: 'lila', correct: false } ] },
            { question: 'Sino-sino ang mga nakasakay sa Vinta?', audio: 'voiceover/compre/l1 q5.aac', choices: [ { text: 'Ver, Vilma, at Vina', class: 'kayumanggi', correct: true }, { text: 'Vicky, Vino, at Vera', class: 'asul', correct: false }, { text: 'Ana, Liza, at Tonyo', class: 'lila', correct: false } ] }
        ],
        [ // Level 3
            { question: 'Ano ang pamagat ng kuwento tungkol sa batang maagang gumigising at nagwawalis?', audio: 'voiceover/compre/l3 q1.aac',  choices: [ { text: 'Si Isko sa ilog', class: 'kayumanggi', correct: false }, { text: 'SImo at Sally', class: 'asul', correct: false }, { text: 'Si Willy na masipag', class: 'lila', correct: true } ] },
            { question: 'Ano ang hinahanap agad ni Willy pagkagising?', audio: 'voiceover/compre/l3 q2.aac', choices: [ { text: 'Laruan', class: 'asul', correct: false }, { text: 'Maliit ng walis', class: 'lila', correct: true }, { text: 'Tsinelas', class: 'kayumanggi', correct: false } ] },
            { question: 'Sino ang magkasamang nagtanim ng sili sa kwento', audio: 'voiceover/compre/l3 q3.aac', choices: [ { text: 'Willy at Kuya', class: 'lila', correct: false }, { text: 'Isko at Ina', class: 'asul', correct: false }, { text: 'SImo at Sally', class: 'kayumanggi', correct: true } ] },
            { question: 'Ano ang ginawa nina Simo at Sally bago sila umani', audio: 'voiceover/compre/l3 q4.aac', choices: [ { text: 'Nagdilig at nagbakod', class: 'asul', correct: true }, { text: 'Naglaro at nagpahinga', class: 'kayumanggi', correct: false }, { text: 'Nagbenta ng sili', class: 'lila', correct: false } ] },
            { question: 'Ano ang katangian ng mga sili nila Simo at Sally?', audio: 'voiceover/compre/l3 q5.aac', choices: [ { text: 'Maliit at berde', class: 'kayumanggi', correct: false }, { text: 'Dilaw at bilog', class: 'asul', correct: false }, { text: 'Malaki at pula', class: 'lila', correct: true } ] },
            { question: 'Saan pumunta si Isko sa kanyang kwento?', audio: 'voiceover/compre/l3 q6.aac', choices: [ { text: 'Sa bundok', class: 'kayumanggi', correct: false }, { text: 'Sa ilog', class: 'asul', correct: true }, { text: 'Sa paaralan', class: 'lila', correct: false } ] },
            { question: 'Saan naglalayag ang Vinta ni Victor?', audio: 'voiceover/compre/l3 q7.aac', choices: [ { text: 'Sa Kalsada', class: 'asul', correct: false }, { text: 'Sa Karagatan', class: 'lila', correct: true }, { text: 'Sa Bundok', class: 'kayumanggi', correct: false } ] },
            { question: 'Ano ang sinabi ni Isko tungkol sa mga itlog?', audio: 'voiceover/compre/l3 q8.aac', choices: [ { text: '"Bebenta ko ito"', class: 'kayumanggi', correct: false }, { text: '"Aalagaan ko ang mga ito"', class: 'asul', correct: true }, { text: '"Itatapon ko ito"', class: 'lila', correct: false } ] },
            { question: 'Ano ang tawag sa bangka ni Victor?', audio: 'voiceover/compre/l3 q9.aac', choices: [ { text: 'Vinta', class: 'kayumanggi', correct: true }, { text: 'Jeep', class: 'asul', correct: false }, { text: 'Kotong', class: 'lila', correct: false } ] },
            { question: 'Sino ang may-ari ng Vinta?', audio: 'voiceover/compre/l3 q10.aac', choices: [ { text: 'Vina', class: 'lila', correct: false }, { text: 'Vilma', class: 'asul', correct: false }, { text: 'Victor', class: 'kayumanggi', correct: true } ] }
        ],
        [ // Level 4
            { question: 'Ano ang ugali ni Willy?', audio: 'voiceover/compre/l4 q1.aac', choices: [ { text: 'Tamad', class: 'kayumanggi', correct: false }, { text: 'Masipag', class: 'lila', correct: true }, { text: 'Matakaw', class: 'asul', correct: false } ] },
            { question: 'Ano ang hinahanap agad ni Willy pagkagising?', audio: 'voiceover/compre/l4 q2.aac', choices: [ { text: 'Laruan', class: 'asul', correct: false }, { text: 'Maliit ng walis', class: 'lila', correct: true }, { text: 'Tsinelas', class: 'kayumanggi', correct: false } ] },
            { question: 'Sino-sino ang mga nakasakay sa Vinta?', audio: 'voiceover/compre/l4 q3.aac', choices: [ { text: 'Ver, Vilma, at Vina', class: 'kayumanggi', correct: true }, { text: 'Vicky, Vino, at Vera', class: 'asul', correct: false }, { text: 'Ana, Liza, at Tonyo', class: 'lila', correct: false } ] },
            { question: 'Ano ang tawag sa bangka ni Victor?', audio: 'voiceover/compre/l4 q4.aac', choices: [ { text: 'Vinta', class: 'kayumanggi', correct: true }, { text: 'Jeep', class: 'asul', correct: false }, { text: 'Kotong', class: 'lila', correct: false } ] },
            { question: 'Ano ang ipinapakita ng kuwento tungkol kay Victor', audio: 'voiceover/compre/l4 q5.aac', choices: [ { text: 'Mahilig maglakbay sa dagat', class: 'kayumanggi', correct: true }, { text: 'Takot siyang lumangoy', class: 'lila', correct: false }, { text: 'Ayaw niyang sumakay sa vinta', class: 'asul', correct: false } ] },
            { question: 'Saan naglalayag ang Vinta ni Victor?', audio: 'voiceover/compre/l4 q6.aac', choices: [ { text: 'Sa Kalsada', class: 'asul', correct: false }, { text: 'Sa Karagatan', class: 'lila', correct: true }, { text: 'Sa Bundok', class: 'kayumanggi', correct: false } ] },
            { question: 'Basi sa kuwento, kailan gumigising si Willy?', audio: 'voiceover/compre/l4 q7.aac', choices: [ { text: 'Hapon', class: 'kayumanggi', correct: false }, { text: 'Maaga', class: 'asul', correct: true }, { text: 'Tanghali', class: 'lila', correct: false } ] },
            { question: 'Sino ang magkasamang nagtanim ng sili sa kwento?', audio: 'voiceover/compre/l4 q8.aac', choices: [ { text: 'Willy at Kuya', class: 'lila', correct: false }, { text: 'Isko at Ina', class: 'asul', correct: false }, { text: 'SImo at Sally', class: 'kayumanggi', correct: true } ] },
            { question: 'Ano ang sinabi ni Isko tungkol sa mga itlog?', audio: 'voiceover/compre/l4 q9.aac', choices: [ { text: '"Bebenta ko ito"', class: 'kayumanggi', correct: false }, { text: '"Aalagaan ko ang mga ito"', class: 'asul', correct: true }, { text: '"Itatapon ko ito"', class: 'lila', correct: false } ] },
            { question: 'Sino ang Ama ni Maria?', audio: 'voiceover/compre/l4 q10.aac', choices: [ { text: 'Simo', class: 'kayumanggi', correct: false }, { text: 'Rommel', class: 'lila', correct: true }, { text: 'Victor', class: 'asul', correct: false } ] }
        ],
        [ // Level 5
            { question: 'Sino ang dumating para tulungan si Willy?',  audio: 'voiceover/compre/l5 q1.aac',choices: [ { text: 'Si Nanay', class: 'lila', correct: false }, { text: 'Si Tatay', class: 'asul', correct: false }, { text: 'Si Kuya', class: 'kayumanggi', correct: true } ] },
            { question: 'Ilan ang nakasakay sa vinta ni Victor sa Kuwento?', audio: 'voiceover/compre/l5 q2.aac', choices: [ { text: 'Tatlo', class: 'kayumanggi', correct: true }, { text: 'Dalawa', class: 'asul', correct: false }, { text: 'Isa', class: 'lila', correct: false } ] },
            { question: 'Ano ang pangalan ng unang taong binanggit na nakasakay sa vinta?', audio: 'voiceover/compre/l5 q3.aac', choices: [ { text: 'Vina', class: 'asul', correct: false }, { text: 'Versa', class: 'kayumanggi', correct: true }, { text: 'Vilma', class: 'lila', correct: false } ] },
            { question: 'Anong uri ng sasakyan ang vinta?', audio: 'voiceover/compre/l5 q4.aac', choices: [ { text: 'Sasakyang panghimpapawid', class: 'kayumanggi', correct: false }, { text: 'Sasakyang pangkalsada', class: 'asul', correct: false }, { text: 'Sasakyang Pangdagat', class: 'lila', correct: true } ] },
            { question: 'Ano ang ginagawa ni Willy gamit ang kanyang walis?', audio: 'voiceover/compre/l5 q5.aac', choices: [ { text: 'Naglilinis', class: 'kayumanggi', correct: true }, { text: 'Naglalaro', class: 'asul', correct: false }, { text: 'Naghahapunan', class: 'lila', correct: false } ] },
            { question: 'Sino ang dumating para tulungan si Willy?', audio: 'voiceover/compre/l5 q6.aac', choices: [ { text: 'Si Nanay', class: 'lila', correct: false }, { text: 'Si Tatay', class: 'asul', correct: false }, { text: 'Si Kuya', class: 'kayumanggi', correct: true } ] },
            { question: 'Ano ang ginawa ni Kuya upang ayusin ang walis?', audio: 'voiceover/compre/l5 q7.aac', choices: [ { text: 'Putol dito, putol doon', class: 'asul', correct: false }, { text: 'Ikot dito, ikot doon', class: 'kayumanggi', correct: true }, { text: 'Tahi dito, tahi doon', class: 'lila', correct: false } ] },
            { question: 'Sino-sino ang mga nakasakay sa Vinta?', audio: 'voiceover/compre/l5 q8.aac', choices: [ { text: 'Ver, Vilma, at Vina', class: 'kayumanggi', correct: true }, { text: 'Vicky, Vino, at Vera', class: 'asul', correct: false }, { text: 'Ana, Liza, at Tonyo', class: 'lila', correct: false } ] },
            { question: 'Ano ang tawag sa bangka ni Victor?', audio: 'voiceover/compre/l5 q9.aac', choices: [ { text: 'Vinta', class: 'kayumanggi', correct: true }, { text: 'Jeep', class: 'asul', correct: false }, { text: 'Kotong', class: 'lila', correct: false } ] },
            { question: 'Sino ang ina ni Maria?', audio: 'voiceover/compre/l5 q10.aac', choices: [ { text: 'Marta', class: 'kayumanggi', correct: true }, { text: 'Vera', class: 'asul', correct: false }, { text: 'Wilma', class: 'lila', correct: false } ] }
        ],
        [ // Level 6
            { question: 'Ano ang bangka ni Victor?', audio: 'voiceover/compre/l1 q1.aac', choices: [ { text: 'Vinta', class: 'kayumanggi', correct: true }, { text: 'Jeep', class: 'asul', correct: false }, { text: 'Kotong', class: 'lila', correct: false } ] },
            { question: 'Sino ang may-ari ng Vinta?', audio: 'voiceover/compre/l1 q2.aac', choices: [ { text: 'Vina', class: 'lila', correct: false }, { text: 'Vilma', class: 'asul', correct: false }, { text: 'Victor', class: 'kayumanggi', correct: true } ] },
            { question: 'Ilan ang malalaking itlog na nakita ni isko?', audio: 'voiceover/compre/l1 q3.aac', choices: [ { text: 'Apat', class: 'asul', correct: true }, { text: 'Tatlo', class: 'kayumanggi', correct: false }, { text: 'Lima', class: 'lila', correct: false } ] },
            { question: 'Gaano kadalas nag lalayag ang Vinta?', audio: 'voiceover/compre/l1 q4.aac', choices: [ { text: 'Araw-araw', class: 'asul', correct: true }, { text: 'Tuwing gabi', class: 'kayumanggi', correct: false }, { text: 'Tuwing linggo', class: 'lila', correct: false } ] },
            { question: 'Ano ang ginagawa ni Willy gamit ang kanyang walis?', audio: 'voiceover/compre/l5 q5.aac', choices: [ { text: 'Naglilinis', class: 'kayumanggi', correct: true }, { text: 'Naglalaro', class: 'asul', correct: false }, { text: 'Naghahapunan', class: 'lila', correct: false } ] },
            { question: 'Sino ang ina ni Maria?', audio: 'voiceover/compre/l5 q10.aac', choices: [ { text: 'Marta', class: 'kayumanggi', correct: true }, { text: 'Vera', class: 'asul', correct: false }, { text: 'Wilma', class: 'lila', correct: false } ] }
        ],
        [ // Level 7
            { question: 'Ano ang ugali ni Willy?', audio: 'voiceover/compre/l4 q1.aac', choices: [ { text: 'Tamad', class: 'kayumanggi', correct: false }, { text: 'Masipag', class: 'lila', correct: true }, { text: 'Matakaw', class: 'asul', correct: false } ] },
            { question: 'Ano ang hinahanap agad ni Willy pagkagising?', audio: 'voiceover/compre/l4 q2.aac', choices: [ { text: 'Laruan', class: 'asul', correct: false }, { text: 'Maliit ng walis', class: 'lila', correct: true }, { text: 'Tsinelas', class: 'kayumanggi', correct: false } ] },
            { question: 'Sino-sino ang mga nakasakay sa Vinta?', audio: 'voiceover/compre/l4 q3.aac', choices: [ { text: 'Ver, Vilma, at Vina', class: 'kayumanggi', correct: true }, { text: 'Vicky, Vino, at Vera', class: 'asul', correct: false }, { text: 'Ana, Liza, at Tonyo', class: 'lila', correct: false } ] },
            { question: 'Ano ang tawag sa bangka ni Victor?', audio: 'voiceover/compre/l4 q4.aac', choices: [ { text: 'Vinta', class: 'kayumanggi', correct: true }, { text: 'Jeep', class: 'asul', correct: false }, { text: 'Kotong', class: 'lila', correct: false } ] },
            { question: 'Ano ang ipinapakita ng kuwento tungkol kay Victor', audio: 'voiceover/compre/l4 q5.aac', choices: [ { text: 'Mahilig maglakbay sa dagat', class: 'kayumanggi', correct: true }, { text: 'Takot siyang lumangoy', class: 'lila', correct: false }, { text: 'Ayaw niyang sumakay sa vinta', class: 'asul', correct: false } ] },
            { question: 'Saan naglalayag ang Vinta ni Victor?', audio: 'voiceover/compre/l4 q6.aac', choices: [ { text: 'Sa Kalsada', class: 'asul', correct: false }, { text: 'Sa Karagatan', class: 'lila', correct: true }, { text: 'Sa Bundok', class: 'kayumanggi', correct: false } ] }
        ],
        [ // Level 8
            { question: 'Ano ang bangka ni Victor?', audio: 'voiceover/compre/l1 q1.aac', choices: [ { text: 'Vinta', class: 'kayumanggi', correct: true }, { text: 'Jeep', class: 'asul', correct: false }, { text: 'Kotong', class: 'lila', correct: false } ] },
            { question: 'Sino ang may-ari ng Vinta?', audio: 'voiceover/compre/l1 q2.aac', choices: [ { text: 'Vina', class: 'lila', correct: false }, { text: 'Vilma', class: 'asul', correct: false }, { text: 'Victor', class: 'kayumanggi', correct: true } ] },
            { question: 'Ilan ang malalaking itlog na nakita ni isko?', audio: 'voiceover/compre/l1 q3.aac', choices: [ { text: 'Apat', class: 'asul', correct: true }, { text: 'Tatlo', class: 'kayumanggi', correct: false }, { text: 'Lima', class: 'lila', correct: false } ] },
            { question: 'Gaano kadalas nag lalayag ang Vinta?', audio: 'voiceover/compre/l1 q4.aac', choices: [ { text: 'Araw-araw', class: 'asul', correct: true }, { text: 'Tuwing gabi', class: 'kayumanggi', correct: false }, { text: 'Tuwing linggo', class: 'lila', correct: false } ] },
            { question: 'Sino-sino ang mga nakasakay sa Vinta?', audio: 'voiceover/compre/l1 q5.aac', choices: [ { text: 'Ver, Vilma, at Vina', class: 'kayumanggi', correct: true }, { text: 'Vicky, Vino, at Vera', class: 'asul', correct: false }, { text: 'Ana, Liza, at Tonyo', class: 'lila', correct: false } ] },
            { question: 'Ilan ang nakasakay sa vinta ni Victor sa Kuwento?', audio: 'voiceover/compre/l1 q6.aac', choices: [ { text: 'Tatlo', class: 'kayumanggi', correct: true }, { text: 'Dalawa', class: 'asul', correct: false }, { text: 'Isa', class: 'lila', correct: false } ] }
        ],
        [ // Level 9
            { question: 'Sino ang dumating para tulungan si Willy?',  audio: 'voiceover/compre/l5 q1.aac',choices: [ { text: 'Si Nanay', class: 'lila', correct: false }, { text: 'Si Tatay', class: 'asul', correct: false }, { text: 'Si Kuya', class: 'kayumanggi', correct: true } ] },
            { question: 'Ilan ang nakasakay sa vinta ni Victor sa Kuwento?', audio: 'voiceover/compre/l5 q2.aac', choices: [ { text: 'Tatlo', class: 'kayumanggi', correct: true }, { text: 'Dalawa', class: 'asul', correct: false }, { text: 'Isa', class: 'lila', correct: false } ] },
            { question: 'Ano ang pangalan ng unang taong binanggit na nakasakay sa vinta?', audio: 'voiceover/compre/l5 q3.aac', choices: [ { text: 'Vina', class: 'asul', correct: false }, { text: 'Versa', class: 'kayumanggi', correct: true }, { text: 'Vilma', class: 'lila', correct: false } ] },
            { question: 'Anong uri ng sasakyan ang vinta?', audio: 'voiceover/compre/l5 q4.aac', choices: [ { text: 'Sasakyang panghimpapawid', class: 'kayumanggi', correct: false }, { text: 'Sasakyang pangkalsada', class: 'asul', correct: false }, { text: 'Sasakyang Pangdagat', class: 'lila', correct: true } ] },
            { question: 'Ano ang ginagawa ni Willy gamit ang kanyang walis?', audio: 'voiceover/compre/l5 q5.aac', choices: [ { text: 'Naglilinis', class: 'kayumanggi', correct: true }, { text: 'Naglalaro', class: 'asul', correct: false }, { text: 'Naghahapunan', class: 'lila', correct: false } ] },
            { question: 'Ano ang tawag sa bangka ni Victor?', audio: 'voiceover/compre/l4 q4.aac', choices: [ { text: 'Vinta', class: 'kayumanggi', correct: true }, { text: 'Jeep', class: 'asul', correct: false }, { text: 'Kotong', class: 'lila', correct: false } ] }
        ],
        [   //Level 10
            { question: 'Ano ang ipinapakita ng kuwento tungkol kay Victor', audio: 'voiceover/compre/l4 q5.aac', choices: [ { text: 'Mahilig maglakbay sa dagat', class: 'kayumanggi', correct: true }, { text: 'Takot siyang lumangoy', class: 'lila', correct: false }, { text: 'Ayaw niyang sumakay sa vinta', class: 'asul', correct: false } ] },
            { question: 'Saan naglalayag ang Vinta ni Victor?', audio: 'voiceover/compre/l4 q6.aac', choices: [ { text: 'Sa Kalsada', class: 'asul', correct: false }, { text: 'Sa Karagatan', class: 'lila', correct: true }, { text: 'Sa Bundok', class: 'kayumanggi', correct: false } ] },
            { question: 'Basi sa kuwento, kailan gumigising si Willy?', audio: 'voiceover/compre/l4 q7.aac', choices: [ { text: 'Hapon', class: 'kayumanggi', correct: false }, { text: 'Maaga', class: 'asul', correct: true }, { text: 'Tanghali', class: 'lila', correct: false } ] },
            { question: 'Sino ang magkasamang nagtanim ng sili sa kwento?', audio: 'voiceover/compre/l4 q8.aac', choices: [ { text: 'Willy at Kuya', class: 'lila', correct: false }, { text: 'Isko at Ina', class: 'asul', correct: false }, { text: 'SImo at Sally', class: 'kayumanggi', correct: true } ] },
            { question: 'Ano ang sinabi ni Isko tungkol sa mga itlog?', audio: 'voiceover/compre/l4 q9.aac', choices: [ { text: '"Bebenta ko ito"', class: 'kayumanggi', correct: false }, { text: '"Aalagaan ko ang mga ito"', class: 'asul', correct: true }, { text: '"Itatapon ko ito"', class: 'lila', correct: false } ] },
            { question: 'Sino ang Ama ni Maria?', audio: 'voiceover/compre/l4 q10.aac', choices: [ { text: 'Simo', class: 'kayumanggi', correct: false }, { text: 'Rommel', class: 'lila', correct: true }, { text: 'Victor', class: 'asul', correct: false } ] }
        ]
    ];
    function recordReadingCompletion(levelId) {
    fetch('record_progress.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'item_key=' + encodeURIComponent(levelId)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log("Level progress recorded successfully for: " + levelId);
        } else {
            console.error("Failed to record progress:", data.error);
        }
    })
    .catch(error => {
        console.error("Network error:", error);
    });
}

    function recordLessonCompletion(category, item_key) {
        fetch('record_progress.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `category=${encodeURIComponent(category)}&item_key=${encodeURIComponent(item_key)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log("Level progress recorded successfully for: " + item_key);
            } else {
                console.error("Failed to record progress:", data.error);
            }
        })
        .catch(error => {
            console.error("Network error:", error);
        });
    }

    // Function to send score and stars to dashboard
    function sendScoreToDashboard() {
        if (!currentUser) return;

        fetch('save_game_score.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `game=readingcompre&score=${totalScore}&stars=${totalStars}&username=${encodeURIComponent(currentUser)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Score sent to dashboard successfully!');
            } else {
                console.error("Failed to send score:", data.message);
            }
        })
        .catch(error => {
            console.error("Error connecting to server:", error);
        });
    }

    function goHome() {
        sendScoreToDashboard();
        window.location.href = 'dashboard1.php';
    }
    let lives = 3;
    let score = 0;
    let totalScore = 0;
    let totalStars = 0;
    try {
        totalScore = parseInt(sessionStorage.getItem(GAME_KEY + '_totalScore') || '0', 10) || 0;
        totalStars = parseInt(sessionStorage.getItem(GAME_KEY + '_totalStars') || '0', 10) || 0;
    } catch (e) { totalScore = 0; totalStars = 0; }
    let currentQuestion = 0;
    let questionOrder = [];
    let currentLevel = 0;

    let currentQuestionAudio = null;
    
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
    }

    
    function renderLevelSelect() {
    if (currentQuestionAudio) {
        currentQuestionAudio.pause();
        currentQuestionAudio.currentTime = 0;
    }
    // Do NOT reset totals when showing level select; keep session running totals
    const container = document.querySelector('.container');
     // Read highest unlocked level from localStorage (1-based). Default = 1.
    let unlocked = parseInt(localStorage.getItem(GAME_KEY + '_unlockedLevels') || '1', 10);

    // If the player just finished a level (we are returning from a level),
    // detect completion and unlock the next level automatically.
    // Conditions: questionOrder exists and currentQuestion progressed to end.
    if (Array.isArray(questionOrder) && questionOrder.length > 0 && currentQuestion >= questionOrder.length) {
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

   
    if (Array.isArray(questionOrder) && questionOrder.length > 0 && currentQuestion >= questionOrder.length) {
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
    
    function renderQuestion() {
        if (currentQuestion >= questionOrder.length) {
            showLevelComplete();
            return;
        }
        updateLevelIndicator();
        const q = levels[currentLevel][questionOrder[currentQuestion]];
        const questionAudio = new Audio(q.audio);
        questionAudio.volume = 0.9; // Match volume of other audios
        questionAudio.play().catch(e => {
            console.error("Autoplay blocked or file not found:", e);
            
        });
        document.getElementById('gameQuestion').textContent = q.question;
        
        const choices = q.choices.slice();
        shuffle(choices);
        const answerRow = document.getElementById('answerRow');
        answerRow.innerHTML = '';
        choices.forEach((choice, idx) => {
            const btn = document.createElement('button');
            btn.className = 'answer-btn ' + choice.class;
            btn.textContent = choice.text;
            btn.id = 'btn' + idx;
            btn.onclick = () => selectAnswer(choice, btn, choices);
            answerRow.appendChild(btn);
        });

        // Always update the running total label (session total + current level score)
        const lbl = document.getElementById('scoreLabel');
        if (lbl) lbl.textContent = 'Score: ' + (totalScore + score);
    }

    function showFirework(targetBtn) {
        const rect = targetBtn.getBoundingClientRect();
        const parentRect = document.body.getBoundingClientRect();
        const firework = document.createElement('div');
        firework.className = 'firework';
        firework.style.left = (rect.left + rect.width/2 - parentRect.left) + 'px';
        firework.style.top = (rect.top + rect.height/2 - parentRect.top) + 'px';
        const colors = ['#fbbf24','#f43f5e','#22c55e','#3b82f6','#a21caf','#f59e42','#f87171','#4ade80'];
        for(let i=0;i<8;i++) {
            const dot = document.createElement('div');
            dot.className = 'firework-dot';
            dot.style.background = colors[i % colors.length];
            const angle = (i/8) * 2 * Math.PI;
            const tx = Math.cos(angle) * 38 + 'px';
            const ty = Math.sin(angle) * 38 + 'px';
            dot.style.setProperty('--tx', tx);
            dot.style.setProperty('--ty', ty);
            firework.appendChild(dot);
        }
        document.body.appendChild(firework);
        setTimeout(() => firework.remove(), 700);
    }

    // add correct-answer voiceover (audio element)
    const correctAudio = new Audio('voiceover/wow.aac');
    correctAudio.preload = 'auto';
    correctAudio.volume = 0.9;
    
    // incorrect-answer voiceover (audio element)
    const incorrectAudio = new Audio('voiceover/mali.aac');
    incorrectAudio.preload = 'auto';
    incorrectAudio.volume = 0.9;

    function selectAnswer(choice, btn, choices) {
        if (choice.correct) {
            btn.classList.add('correct', 'wiggle');
            showFirework(btn);
            // play correct voiceover/sound
            try {
                correctAudio.currentTime = 0;
                correctAudio.play().catch(()=>{ /* autoplay blocked - ignore */ });
            } catch (e) { /* ignore */ }
        } else {
             btn.classList.add('wrong', 'wiggle');
            lives--; // Subtract a heart
            updateHeartsUI(); // Update the visual hearts
        
        if (lives <= 0) {
            showGameOverModal();
            return;
        }
    }
        if (choice.correct) {
            score += 10;
        } else {
            // keep current-level score non-negative; adjust deduction here if desired
            score = Math.max(0, score);
        }

        // UPDATE: show running total (totalScore + current level score) so label never appears to reset on new level
        const lbl = document.getElementById('scoreLabel');
        if (lbl) lbl.textContent = 'Score: ' + (totalScore + score);

        // Disable all buttons after answer
        choices.forEach((c, idx) => {
            const el = document.getElementById('btn' + idx);
            if (el) el.disabled = true;
        });
        
        if (!choice.correct) {
            // Reveal the correct answer when wrong is selected
            setTimeout(() => {
                revealCorrectAnswerReading(choices);
            }, 1200);
        } else {
            setTimeout(() => {
                currentQuestion++;
                if (currentQuestion < questionOrder.length) {
                    renderQuestion();
                } else {
                    renderQuestion();
                }
            }, 1200);
        }
    }
    
    function revealCorrectAnswerReading(choices) {
        // Find and highlight the correct answer button
        choices.forEach((c, idx) => {
            const btn = document.getElementById('btn' + idx);
            if (c.correct && btn) {
                btn.classList.add('correct');
                btn.style.backgroundColor = '#22c55e';
                btn.style.boxShadow = '0 0 20px rgba(34, 197, 94, 0.6)';
            }
        });
        
        // After showing the correct answer, proceed to next question
        setTimeout(() => {
            currentQuestion++;
            if (currentQuestion < questionOrder.length) {
                renderQuestion();
            } else {
                renderQuestion();
            }
        }, 2000);
    }

    function showLevelComplete() {
        let stars = 0;
        if (score >= 50) stars = 5;
        else if (score >= 40) stars = 4;
        else if (score >= 30) stars = 3;
        else if (score >= 20) stars = 2;
        else if (score >= 10) stars = 1;
        else stars = 0;

        totalScore += score;
        totalStars += stars;
        try { sessionStorage.setItem(GAME_KEY + '_totalScore', String(totalScore)); } catch(e) {}
        try { sessionStorage.setItem(GAME_KEY + '_totalStars', String(totalStars)); } catch(e) {}

    const itemKey = `readingcompre_level_${currentLevel + 1}`;
    recordLessonCompletion('games', itemKey); 

        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'save_score.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.send('stars=' + encodeURIComponent(stars) + '&score=' + encodeURIComponent(score));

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
    

    function startLevel(levelIdx) {
        lives = 3;
        currentLevel = levelIdx;
        // reset only the per-level score (score) — totalScore remains cumulative
        score = 0;
        currentQuestion = 0;

        // build question order, shuffle and limit to 5 questions per level
        questionOrder = Array.from({length: levels[currentLevel].length}, (_, i) => i);
        shuffle(questionOrder);
        questionOrder = questionOrder.slice(0, 5); // only 5 questions per level

        // show running total (totalScore + current level score) in top bar
        document.querySelector('.container').innerHTML = `
        <div class="top-bar">
            <button class="home-btn" title="Home" onclick="window.location.href='dashboard1.php'"><img src="assest/home.png" alt="Home"></button>
            <div class="level-label" id="levelLabel">Antas: ${currentLevel + 1}</div>
            <div id="heartsDisplay" class="hearts-container"></div> 
            <div class="score-label" id="scoreLabel">Score: ${totalScore}</div>
        </div>
        <div class="game-question" id="gameQuestion" ></div>
        <div class="answer-row" id="answerRow"></div>
        <div style="margin-top: 32px; text-align:center;">
            <a href="minigames.php" style="color: #000000ff; font-weight: 700; text-decoration: none; font-size: 1.1rem;">⬅ Back to Mini-Games</a>
        </div>
    `;
        renderQuestion();
        updateHeartsUI();
    }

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
                    try { sessionStorage.setItem(GAME_KEY + '_totalScore', '0'); } catch(e) {}
                    try { sessionStorage.setItem(GAME_KEY + '_totalStars', '0'); } catch(e) {}
                    totalScore = 0;
                    totalStars = 0;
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