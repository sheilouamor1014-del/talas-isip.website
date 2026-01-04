<?php
session_start();
$currentUser = $_SESSION['username'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assest/logo.png" type="image/png">
    <title>Picture Match Game</title>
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
            margin: 0 0 5px 0;
            text-shadow: 2px 2px 0 #fff, 0 2px 8px #38bdf8;
        }
        .game-board-area {
            background-size: contain;
            margin: 0 auto 0 auto;
            max-width: 1100px;
            min-height: 64vh;
            width: 100%;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow: none;
            padding: 0;
        }
        .game-image {
            width: 300px;
            height: 200px;
            object-fit: contain;
            margin: 0 auto 0 auto;
            display: block;
            position: absolute;
            top: 30%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 2;
        }
        .answer-row {
            display: flex;
            justify-content: center;
            gap: 32px;
            position: absolute;
            left: 50%;
            bottom: 150px;
            transform: translateX(-50%);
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
        .answer-btn.wrong { background: #ef4444 !important; }
        @media (max-width: 900px) {
            .container { max-width: 80vh; }
            .game-board-area { max-width: 90vw; }
            .answer-btn { min-width: 90px; font-size: 1rem; }
            .game-image { width: 100px; height: 9100x; }
        }
        .game-board {
            display: grid;
            grid-template-columns: repeat(var(--cols, 4), 1fr);
            gap: 18px;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 32px;
        }
        .card {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #A7F3D0 0%, #FDE68A 100%);
            border-radius: 18px;
            box-shadow: 0 4px 12px rgba(59,130,246,0.10);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
            transition: transform 0.2s, box-shadow 0.2s;
            font-size: 2rem;
            user-select: none;
            perspective: 600px;
        }
        .card.flipped, .card.matched {
            cursor: default;
        }
        .card-inner {
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0; left: 0;
            transition: transform 0.5s;
            transform-style: preserve-3d;
        }
        .card.flipped .card-inner, .card.matched .card-inner {
            transform: rotateY(180deg);
        }
        .card-front, .card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
        }
        .card-front {
            background: #fff;
            transform: rotateY(180deg);
        }
        .card-back {
            background: linear-gradient(135deg, #A7F3D0 0%, #FDE68A 100%);
        }
        .card-front img {
            width: 70px;
            height: 70px;
            object-fit: contain;
        }
        .score-bar {
            font-size: 1.1rem;
            color: #A855F7;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .moves-bar {
            font-size: 1.1rem;
            color: #22C55E;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .timer-bar {
            font-size: 1.1rem;
            color: #F43F5E;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .reset-btn {
            padding: 8px 18px;
            background: #A855F7;
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(168,85,247,0.10);
            transition: background 0.2s;
        }
        .reset-btn:hover {
            background: #F43F5E;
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
            .container { padding: 5px; }
            .game-board { gap: 8px; }
            .card { width: 60px; height: 60px; font-size: 1.1rem; }
            .card-front img { width: 40px; height: 40px; }
        }
        .voice-btn {
            background: linear-gradient(135deg, #bae6fd 0%, #7dd3fc 100%);
            border: none;
            border-radius: 50%;
            width: 48px;
            height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-left: 10px;
            cursor: pointer;
            font-size: 2rem;
            color: #1d4ed8;
            box-shadow: 0 2px 8px rgba(0,0,0,0.10);
            vertical-align: middle;
        }
        .voice-btn:active {
            background: #38bdf8;
            color: #fff;
        }
        .choice-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .choice-box {
            background-color: #ffffff09;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            overflow: hidden;
            cursor: pointer;
            border: 5px solid transparent;
            transition: all 0.2s ease-in-out;
        }

        .choice-box:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        /* Description popup overlay */
        .desc-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
        }
        .desc-popup {
            /* child-friendly pastel gradient background */
            background: linear-gradient(135deg, #FFF8B5 0%, #FFD6E0 100%);
            border-radius: 16px;
            padding: 20px 22px;
            max-width: 520px;
            width: calc(100% - 40px);
            box-shadow: 0 12px 40px rgba(2, 6, 23, 0.08);
            text-align: left;
            color: #0f172a;
            /* Slide-in from right animation */
            transform: translateX(100%);
            opacity: 0;
            animation: slideInRight 2s cubic-bezier(.2,.9,.2,1) forwards;
        }
        @keyframes slideInRight {
            from { transform: translateX(150%); opacity: 0; }
            to   { transform: translateX(5%); opacity: 1; }
        }
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to   { transform: translateX(100%); opacity: 0; }
        }
        .desc-popup.slide-out {
            animation: slideOutRight 320ms cubic-bezier(.4,.0,.2,1) forwards;
        }
        .desc-popup h3 { margin: 0 0 8px 0; font-size: 1.4rem; color: #0f172a; }
        .desc-popup p { margin: 0 0 12px 0; color: #000000ff; line-height: 1.45; }
        .desc-close {
            background: linear-gradient(90deg,#34d399,#60a5fa);
            border: none;
            color: #fff;
            padding: 8px 14px;
            border-radius: 10px;
            font-weight: 800;
            cursor: pointer;
        }
        .hearts-container { font-size: 2rem; color: #ef4444; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        display: flex;
        gap: 8px;
        align-items: center;
        margin-right: 60px; 
        justify-content: center;
        flex-grow: 1;}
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
            <button class="home-btn" title="Home" onclick="window.location.href='dashboard1.php'">
                <img src="assest/home.png" alt="Home">
            </button>
            <div class="level-label" id="levelLabel">Antas: 1</div>
            <div id="heartsDisplay" class="hearts-container">❤️❤️❤️</div>
            <div class="score-label" id="scoreLabel">Score: 0</div>
        </div>
        <div class="game-question" id="gameQuestion" style="position:relative;z-index:3;">
            Ano ang tawag sa larawang ito
            <button class="voice-btn" id="voiceBtn" title="Pakinggan ang tanong"><span>&#128264;</span></button>
            <audio id="voiceAudio" preload="auto"></audio>
            <audio id="correctAudio" preload="auto"></audio>
            <audio id="incorrectAudio" preload="auto"></audio>
        </div>
        <div class="game-board-area">
            
            <div class="game-questions" id="gameQuestions" style="position:relative;z-index:3;">
        </div>
        <div style="margin-top: 0px; text-align:center;">
            <a href="minigames.php" style="color: #000000ff; font-weight: 700; text-decoration: none; font-size: 1.1rem;">‚ Back to Mini-Games</a>
        </div>
    </div>
    <script>
   
    const currentUser = <?php echo json_encode($currentUser); ?>;
    
    const GAME_KEY = 'picture_match';

    // Levels and questions (unchanged)
    const levels = [
        [ // Level 1
            { img: 'assest/picture_match/kabayo.png', question: 'Piliin ang tamang pangalan sa larawan', audio: 'voiceover/piliin.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'kabayo', class: 'kayumanggi', correct: true }, { text: 'daga', class: 'asul', correct: false }, { text: 'pusa', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/langgam.png', question: 'Ano ang kulay ng larawang ito?', audio: 'voiceover/1.2.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'lila', class: 'lila', correct: false }, { text: 'asul', class: 'asul', correct: false }, { text: 'kayumanggi', class: 'kayumanggi', correct: true } ] },
            { img: 'assest/picture_match/eroplano.png', question: 'Sasakyang lumilipad sa himpapawid?', audio: 'voiceover/lumilipad.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'jeep', class: 'asul', correct: false }, { text: 'eroplano', class: 'lila', correct: true }, { text: 'bisiklita', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/picture_match/elepante.png', question: 'Ano ang tawag sa hayop na ito?', audio: 'voiceover/1.4.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'elepante', class: 'asul', correct: true }, { text: 'kabayo', class: 'kayumanggi', correct: false }, { text: 'pusa', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/yoyo.png', question: 'Laruan ng umiikot sa tali', audio: 'voiceover/laruan.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'elepante', class: 'asul', correct: false }, { text: 'Yoyo', class: 'kayumanggi', correct: true }, { text: 'pusa', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/vinta.png', question: 'Piliin ang tamang pangalan sa larawan', audio: 'voiceover/piliin.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'vinta', class: 'kayumanggi', correct: true }, { text: 'sasakyan', class: 'asul', correct: false }, { text: 'bangka', class: 'lila', correct: false } ] }
        ],
        [ // Level 2
            { img: 'assest/picture_match/bata.png', question: 'Piliin ang tamang pangalan sa larawan', audio: 'voiceover/piliin.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'bata', class: 'asul', correct: true }, { text: 'matanda', class: 'lila', correct: false }, { text: 'guro', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/picture_match/niyog.png', question: 'Ano ang tawag sa punong ito?', audio: 'voiceover/1.5.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'niyog', class: 'kayumanggi', correct: true }, { text: 'mangga', class: 'lila', correct: false }, { text: 'ubas', class: 'asul', correct: false } ] },
            { img: 'assest/picture_match/xylophone.png', question: 'Ito ay uri ng instrumentong pangmusika', audio: 'voiceover/musika.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'payong', class: 'asul', correct: false }, { text: 'xylophone', class: 'kayumanggi', correct: true }, { text: 'laruan', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/isda.png', question: 'Anong hayop ang nabubuhay sa tubig?', audio: 'voiceover/nabubuhay.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'Isda', class: 'asul', correct: true }, { text: 'ipis', class: 'kayumanggi', correct: false }, { text: 'unggoy', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/tsinelas.png', question: 'Ano ang tawag sa kasuotan sa paa?', audio: 'voiceover/1.7.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'tsinelas', class: 'kayumanggi', correct: true }, { text: 'sapatos', class: 'asul', correct: false }, { text: 'medyas', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/ibon.png', question: 'Piliin ang tamang pangalan sa larawan', audio: 'voiceover/piliin.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'ibon', class: 'asul', correct: true }, { text: 'kabayo', class: 'kayumanggi', correct: false }, { text: 'aso', class: 'lila', correct: false } ] }
        ],
        [ // Level 3
            { img: 'assest/picture_match/radyo.png', question: 'Piliin ang tamang pangalan sa larawan', audio: 'voiceover/piliin.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'radyo', class: 'kayumanggi', correct: true }, { text: 'telepono', class: 'asul', correct: false }, { text: 'telebisyon', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/keso.png', question: 'Isang uri ng pagkain na gawa sa gatas?', audio: 'voiceover/l3 q2.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'keso', class: 'asul', correct: true }, { text: 'mangga', class: 'lila', correct: false }, { text: 'isda', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/picture_match/kandila.png', question: 'Ginagamit na ilaw kapag brownout', audio: 'voiceover/l3 q3.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'kandila', class: 'asul', correct: true }, { text: 'mangga', class: 'lila', correct: false }, { text: 'isda', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/picture_match/ubas.png', question: 'Maliit na prutas na kulay lila o berde.', audio: 'voiceover/l3 q4.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'Ubas', class: 'asul', correct: true }, { text: 'mangga', class: 'lila', correct: false }, { text: 'isda', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/picture_match/yoyo.png', question: 'Piliin ang tamang pangalan sa larawan', audio: 'voiceover/piliin.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'yoyo', class: 'lila', correct: true }, { text: 'bola', class: 'asul', correct: false }, { text: 'goma', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/picture_match/zebra.png', question: 'Ano ang tawag sa hayop na ito?', audio: 'voiceover/1.4.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'zebra', class: 'asul', correct: true }, { text: 'kabayo', class: 'kayumanggi', correct: false }, { text: 'pusa', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/bulaklak.png', question: 'Ano ang tawag sa bagay na ito?', audio: 'voiceover/1.9.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'bulaklak', class: 'kayumanggi', correct: true }, { text: 'dahon', class: 'asul', correct: false }, { text: 'sanga', class: 'lila', correct: false } ] }
        ],
        [ // Level 4
            { img: 'assest/picture_match/aso.png', question: 'Piliin ang tamang pangalan sa larawan', audio: 'voiceover/piliin.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'aso', class: 'kayumanggi', correct: true }, { text: 'pusa', class: 'lila', correct: false }, { text: 'ibon', class: 'asul', correct: false } ] },
            { img: 'assest/picture_match/pusa.png', question: 'Ano ang tawag sa hayop na ito?', audio: 'voiceover/1.4.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'pusa', class: 'lila', correct: true }, { text: 'aso', class: 'kayumanggi', correct: false }, { text: 'kabayo', class: 'asul', correct: false } ] },
            { img: 'assest/picture_match/lapis.png', question: 'Pang-sulat na gawa sa kahoy at tingga.', audio: 'voiceover/l4 q3.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'Lapis', class: 'kayumanggi', correct: true }, { text: 'Krayola', class: 'asul', correct: false }, { text: 'pambura', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/saging.png', question: 'Ano ang kulay ng prutas na ito?', audio: 'voiceover/1.3.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'dilaw', class: 'kayumanggi', correct: true }, { text: 'berde', class: 'asul', correct: false }, { text: 'pula', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/laruan.png', question: 'Ano ang tawag sa bagay na ito?', audio: 'voiceover/1.9.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'laruan', class: 'asul', correct: true }, { text: 'bola', class: 'kayumanggi', correct: false }, { text: 'goma', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/bola.png', question: 'Piliin ang tamang pangalan sa larawan', audio: 'voiceover/piliin.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'bola', class: 'asul', correct: true }, { text: 'laruan', class: 'kayumanggi', correct: false }, { text: 'goma', class: 'lila', correct: false } ] }
        ],
        [ // Level 5
            { img: 'assest/picture_match/payong.png', question: 'Gamit na panangga sa ulan o araw', audio: 'voiceover/l5 q1.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'Payong', class: 'kayumanggi', correct: true }, { text: 'mesa', class: 'asul', correct: false }, { text: 'silya', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/misa.png', question: 'Ano ang tawag sa bagay na ito?', audio: 'voiceover/1.9.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'mesa', class: 'asul', correct: true }, { text: 'kaldero', class: 'kayumanggi', correct: false }, { text: 'silya', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/walis.png', question: 'Gamit sa paglilinis ng sahig.', audio: 'voiceover/l5 q3.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'Walis', class: 'lila', correct: true }, { text: 'mesa', class: 'asul', correct: false }, { text: 'kaldero', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/picture_match/telepono.png', question: 'Gamit sa pakikipag-usap', audio: 'voiceover/l5 q3.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac',  choices: [ { text: 'aklat', class: 'asul', correct: true }, { text: 'gatas', class: 'kayumanggi', correct: false }, { text: 'larawan', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/aklat.png', question: 'Ano ang tawag sa bagay na ito?', audio: 'voiceover/1.9.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac',  choices: [ { text: 'aklat', class: 'asul', correct: true }, { text: 'gatas', class: 'kayumanggi', correct: false }, { text: 'larawan', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/gatas.png', question: 'Piliin ang tamang pangalan sa larawan', audio: 'voiceover/piliin.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' ,choices: [ { text: 'gatas', class: 'kayumanggi', correct: true }, { text: 'aklat', class: 'asul', correct: false }, { text: 'rosas', class: 'lila', correct: false } ] }
        ],
        [ // Level 6
            { img: 'assest/gatas.png', question: 'Anong titik ang nagsisimula sa salitang "Gatas"', audio: 'voiceover/l6 q1.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'G', class: 'kayumanggi', correct: true }, { text: 'K', class: 'asul', correct: false }, { text: 'H', class: 'lila', correct: false } ] },
            { img: 'assest/num1.png', question: 'Ano ang tagalog ng bilang ng nasa larawan? ', audio: 'voiceover/l6 q2.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'Tatlo', class: 'lila', correct: false }, { text: 'Apat', class: 'asul', correct: false }, { text: 'Isa', class: 'kayumanggi', correct: true } ] },
            { img: 'assest/num5.png', question: 'Ano ang tagalog ng bilang ng nasa larawan? ', audio: 'voiceover/l6 q2.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'Lima', class: 'kayumanggi', correct: true }, { text: 'Anim', class: 'asul', correct: false }, { text: 'Pito', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/elepante.png', question: 'Ano ang tawag sa hayop na ito?', audio: 'voiceover/1.4.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'elepante', class: 'asul', correct: true }, { text: 'kabayo', class: 'kayumanggi', correct: false }, { text: 'pusa', class: 'lila', correct: false } ] },
            { img: 'assest/3apple.png', question: 'Ilang mansanas ang nasa larawan', audio: 'voiceover/l6 q5.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac',  choices: [ { text: 'Tatlo', class: 'asul', correct: true }, { text: 'Dalawa', class: 'kayumanggi', correct: false }, { text: 'Isa', class: 'lila', correct: false } ] },
            { img: 'assest/4stars.png', question: 'Ilang bituin ang makikita sa larawan', audio: 'voiceover/l6 q6.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' ,choices: [ { text: 'Apat', class: 'kayumanggi', correct: true }, { text: 'Tatlo', class: 'asul', correct: false }, { text: 'Lima', class: 'lila', correct: false } ] }
        ],
        [ // Level 7
            { img: 'assest/picture_match/kandila.png', question: 'Ginagamit na ilaw kapag brownout', audio: 'voiceover/l3 q3.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'kandila', class: 'asul', correct: true }, { text: 'mangga', class: 'lila', correct: false }, { text: 'isda', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/picture_match/langgam.png', question: 'Ano ang kulay ng larawang ito?', audio: 'voiceover/1.2.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'lila', class: 'lila', correct: false }, { text: 'asul', class: 'asul', correct: false }, { text: 'kayumanggi', class: 'kayumanggi', correct: true } ] },
            { img: 'assest/picture_match/eroplano.png', question: 'Sasakyang lumilipad sa himpapawid?', audio: 'voiceover/lumilipad.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'jeep', class: 'asul', correct: false }, { text: 'eroplano', class: 'lila', correct: true }, { text: 'bisiklita', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/picture_match/yoyo.png', question: 'Piliin ang tamang pangalan sa larawan', audio: 'voiceover/piliin.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'yoyo', class: 'lila', correct: true }, { text: 'bola', class: 'asul', correct: false }, { text: 'goma', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/picture_match/zebra.png', question: 'Ano ang tawag sa hayop na ito?', audio: 'voiceover/1.4.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'zebra', class: 'asul', correct: true }, { text: 'kabayo', class: 'kayumanggi', correct: false }, { text: 'pusa', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/bulaklak.png', question: 'Ano ang tawag sa bagay na ito?', audio: 'voiceover/1.9.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'bulaklak', class: 'kayumanggi', correct: true }, { text: 'dahon', class: 'asul', correct: false }, { text: 'sanga', class: 'lila', correct: false } ] } 
        ],
        [ // Level 8
            { img: 'assest/picture_match/keso.png', question: 'Isang uri ng pagkain na gawa sa gatas?', audio: 'voiceover/l3 q2.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'keso', class: 'asul', correct: true }, { text: 'mangga', class: 'lila', correct: false }, { text: 'isda', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/picture_match/ubas.png', question: 'Maliit na prutas na kulay lila o berde.', audio: 'voiceover/l3 q4.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'Ubas', class: 'asul', correct: true }, { text: 'mangga', class: 'lila', correct: false }, { text: 'isda', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/gatas.png', question: 'Anong titik ang nagsisimula sa salitang "Gatas"', audio: 'voiceover/l6 q1.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'G', class: 'kayumanggi', correct: true }, { text: 'K', class: 'asul', correct: false }, { text: 'H', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/walis.png', question: 'Gamit sa paglilinis ng sahig.', audio: 'voiceover/l5 q3.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'Walis', class: 'lila', correct: true }, { text: 'mesa', class: 'asul', correct: false }, { text: 'kaldero', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/picture_match/isda.png', question: 'Anong hayop ang nabubuhay sa tubig?', audio: 'voiceover/nabubuhay.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'Isda', class: 'asul', correct: true }, { text: 'ipis', class: 'kayumanggi', correct: false }, { text: 'unggoy', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/bola.png', question: 'Piliin ang tamang pangalan sa larawan', audio: 'voiceover/piliin.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'bola', class: 'asul', correct: true }, { text: 'laruan', class: 'kayumanggi', correct: false }, { text: 'goma', class: 'lila', correct: false } ] }
        ],
        [ // Level 9
            { img: 'assest/picture_match/saging.png', question: 'Ano ang kulay ng prutas na ito?', audio: 'voiceover/1.3.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'dilaw', class: 'kayumanggi', correct: true }, { text: 'berde', class: 'asul', correct: false }, { text: 'pula', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/aklat.png', question: 'Ano ang tawag sa bagay na ito?', audio: 'voiceover/1.9.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac',  choices: [ { text: 'aklat', class: 'asul', correct: true }, { text: 'gatas', class: 'kayumanggi', correct: false }, { text: 'larawan', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/niyog.png', question: 'Ano ang tawag sa punong ito?', audio: 'voiceover/1.5.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'niyog', class: 'kayumanggi', correct: true }, { text: 'mangga', class: 'lila', correct: false }, { text: 'ubas', class: 'asul', correct: false } ] },
            { img: 'assest/picture_match/aso.png', question: 'Piliin ang tamang pangalan sa larawan', audio: 'voiceover/piliin.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'aso', class: 'kayumanggi', correct: true }, { text: 'pusa', class: 'lila', correct: false }, { text: 'ibon', class: 'asul', correct: false } ] },
            { img: 'assest/num1.png', question: 'Ano ang tagalog ng bilang ng nasa larawan? ', audio: 'voiceover/l6 q2.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'Tatlo', class: 'lila', correct: false }, { text: 'Apat', class: 'asul', correct: false }, { text: 'Isa', class: 'kayumanggi', correct: true } ] },
            { img: 'assest/4stars.png', question: 'Ilang bituin ang makikita sa larawan', audio: 'voiceover/l6 q6.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' ,choices: [ { text: 'Apat', class: 'kayumanggi', correct: true }, { text: 'Tatlo', class: 'asul', correct: false }, { text: 'Lima', class: 'lila', correct: false } ] }
        ],
        [ // Level 10
            { img: 'assest/3apple.png', question: 'Ilang mansanas ang nasa larawan', audio: 'voiceover/l6 q5.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac',  choices: [ { text: 'Tatlo', class: 'asul', correct: true }, { text: 'Dalawa', class: 'kayumanggi', correct: false }, { text: 'Isa', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/misa.png', question: 'Ano ang tawag sa bagay na ito?', audio: 'voiceover/1.9.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'mesa', class: 'asul', correct: true }, { text: 'kaldero', class: 'kayumanggi', correct: false }, { text: 'silya', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/telepono.png', question: 'Gamit sa pakikipag-usap', audio: 'voiceover/l5 q3.aac', correctAudio: 'voiceover/wow.aac', incorrectAudio: 'voiceover/mali.aac',  choices: [ { text: 'aklat', class: 'asul', correct: true }, { text: 'gatas', class: 'kayumanggi', correct: false }, { text: 'larawan', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/vinta.png', question: 'Piliin ang tamang pangalan sa larawan', audio: 'voiceover/piliin.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'vinta', class: 'kayumanggi', correct: true }, { text: 'sasakyan', class: 'asul', correct: false }, { text: 'bangka', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/xylophone.png', question: 'Ito ay uri ng instrumentong pangmusika', audio: 'voiceover/musika.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' , choices: [ { text: 'payong', class: 'asul', correct: false }, { text: 'xylophone', class: 'kayumanggi', correct: true }, { text: 'laruan', class: 'lila', correct: false } ] },
            { img: 'assest/picture_match/gatas.png', question: 'Piliin ang tamang pangalan sa larawan', audio: 'voiceover/piliin.aac', correctAudio: 'voiceover/tama.aac', incorrectAudio: 'voiceover/mali.aac' ,choices: [ { text: 'gatas', class: 'kayumanggi', correct: true }, { text: 'aklat', class: 'asul', correct: false }, { text: 'rosas', class: 'lila', correct: false } ] }
        ]
    ];
    const descriptions = [
        [ // Level 1 Descriptions
            { title: 'Kabayo ', text: 'Ang kabayo ay isang malaking na hayop na mabilis tumakbo at madalas sinasakyan ng tao!', descAudio: 'voiceover/picturematch/kabayo.mp3' },
            { title: 'Langgam', text: 'Ang langgam ay maliit na insekto na kilala sa pagiging masipag. Sila ay palaging nagtatrabaho nang sama-sama.', descAudio: 'voiceover/picturematch/langgam.mp3' },
            { title: 'Eroplano', text: 'Ang eroplano isang sasakyan na lumilipad sa himpapawid at ginagamit sa pagbyahe ng tao o cargo sa malalayong lugar.', descAudio: 'voiceover/picturematch/eroplano.mp3' },
            { title: 'Elepante', text: 'Ang elepante ay isang malaking hayop na may mahaba at malakas ang nguso na tinatawag na trunk.', descAudio: 'voiceover/picturematch/elepante.mp3' },
            { title: 'Yoyo', text: 'Ang yoyo ay isang maliit na laruan na umiikot sa dulo ng tali kapag ibinaba at inaangat mo ito', descAudio: 'voiceover/picturematch/yoyo.mp3' },
            { title: 'Vinta', text: 'Ang vinta ay isang tradisyonal na bangka ng Mindanao, kilala sa makulay nitong layag. Ginagamit ito sa pangingisda at paglalakbay.', descAudio: 'voiceover/picturematch/vintaaa.mp3' }
        ],
        [ // Level 2 Descriptions
            { title: 'Bata', text: 'Bata isang batang tao na mas bata sa edad karaniwang naglalaro at nag-aaral', descAudio: 'voiceover/picturematch/bata.mp3' },
            { title: 'Niyog', text: 'Isang mataas na puno na may mahahabang dahon at nagbubunga ng niyog ginagamit sa pagkain at inumin', descAudio: 'voiceover/picturematch/niyog.mp3' },
            { title: 'Xylophone', text: 'Ang xylophone ay isang instrumentong pang musika na may sunod-sunod na kahoy o metal na pinapalo ang gamit ang maliit na pamalo upang makagawa ng tunog.', descAudio: 'voiceover/picturematch/xylophone.mp3' },
            { title: 'Isda', text: 'Ang isda ay isang hayop na nabubuhay sa tubig at humihinga gamit ang hasang, karaniwan itong may palikpik para sa paglangoy.', descAudio: 'voiceover/picturematch/isda.mp3' },
            { title: 'Tsinelas', text: 'Ang tsinelas ay isang kasuotan sa paa na karaniwang ginagamit sa loob ng bahay o sa simpleng lakaran sa labas.', descAudio: 'voiceover/picturematch/tsinelas.mp3' },
            { title: 'Ibon', text: 'Ang ibon ay isang hayop na may pakpak an balahibo at karaniwang nakakalipad sa himpapawid.', descAudio: 'voiceover/picturematch/ibon.mp3' }
        ],
        [ // Level 3 Descriptions
            { title: 'Radyo', text: 'Isang aparatong ginagamit sa pakikinig ng balita, musika, at iba pang programa.', descAudio: 'voiceover/picturematch/radyo.mp3' },
            { title: 'Keso', text: 'Isang masustansiyang pagkain na gawa sa gatas at may malinamnam na lasa., at iba pang putahe.', descAudio: 'voiceover/picturematch/keso.mp3' },
            { title: 'Kandila', text: 'Isang bagay na ginagamit bilang ilaw kapag walang kuryente o may brownout.', descAudio: 'voiceover/picturematch/kandila.mp3' },
            { title: 'Ubas', text: ' Isang maliit at bilog na prutas na kulay lila o berde, matamis at masarap kainin.', descAudio: 'voiceover/picturematch/ubas.mp3' },
            { title: 'Yoyo', text: 'Isang laruan na umiikot sa tali kapag ibinaba at itinataas gamit ang kamay.', descAudio: 'voiceover/picturematch/yoyo.mp3' },
            { title: 'Zebra', text: ' Isang hayop na kahawig ng kabayo at may itim at puting guhit sa katawan.', descAudio: 'voiceover/picturematch/zebra.mp3' },
            { title: 'Bulaklak', text: 'Isang bahagi ng halaman na makulay at mabango, karaniwang simbolo ng kagandahan.', descAudio: 'voiceover/picturematch/bulaklak.mp3' }
        ],
        [ // Level 4 Descriptions
            { title: 'Aso', text: 'Isang alagang hayop na tapat at ginagamit bilang bantay sa bahay.', descAudio: 'voiceover/picturematch/aso.mp3' },
            { title: 'Pusa', text: 'Isang alagang hayop na malambing, mahilig matulog, at mahusay manghuli ng daga.', descAudio: 'voiceover/picturematch/pusa.mp3' },
            { title: 'Lapis', text: 'Isang kasangkapang pang-sulat na gawa sa kahoy at may tinggang ginagamit sa pagsusulat o pagguhit.', descAudio: 'voiceover/picturematch/lapis.mp3' },
            { title: 'Saging', text: 'Isang prutas na karaniwang kulay dilaw kapag hinog at may matamis na laman.', descAudio: 'voiceover/picturematch/saging.mp3' },
            { title: 'Laruan', text: 'Isang bagay na ginagamit ng mga bata sa paglalaro at pagkakaroon ng kasiyahan.', descAudio: 'voiceover/picturematch/laruan.mp3' },
            { title: 'Bola', text: 'Isang bilog na bagay na ginagamit sa iba-t ibang laro at palakasan.', descAudio: 'voiceover/picturematch/bola.mp3' }
        ],
        [ // Level 5 Descriptions
            { title: 'Payong', text: 'Isang gamit na panangga sa ulan o araw, karaniwang may hawakan at natatabunan ng tela.', descAudio: 'voiceover/picturematch/payong.mp3' },
            { title: 'Mesa', text: 'Isang kasangkapang bahay na may patag na ibabaw, ginagamit sa pagkain, pagsusulat, o pagtatrabaho.', descAudio: 'voiceover/picturematch/misa.mp3' },
            { title: 'Walis', text: 'Isang gamit sa paglilinis ng sahig na karaniwang yari sa walis tingting o walis tambo.', descAudio: 'voiceover/picturematch/walis.mp3' },
            { title: 'Telepono', text: 'Isang gamit na ginagamit sa pakikipag-usap sa ibang tao mula sa malayo.', descAudio: 'voiceover/picturematch/telepono.mp3' },
            { title: 'Aklat', text: ' Isang koleksyon ng pahina na may nakasulat o nakaimprentang impormasyon, ginagamit sa pag-aaral o pagbabasa.', descAudio: 'voiceover/picturematch/aklat.mp3' },
            { title: 'Gatas', text: 'Isang likidong pagkain na galing sa mga hayop tulad ng baka o kambing, masustansiya at karaniwang iniinom o ginagamit sa pagluluto.', descAudio: 'voiceover/picturematch/gatas.mp3' }
        ],
        [ // Level 6 Descriptions
            { title: 'Gatas', text: 'Isang likidong pagkain na galing sa mga hayop tulad ng baka o kambing, masustansiya at karaniwang iniinom o ginagamit sa pagluluto.', descAudio: 'voiceover/picturematch/gatas.mp3' },
            { title: 'Isa', text: 'Ang bilang na “Isa” ay nangangahulugang iisa lamang o nag-iisa.', descAudio: 'voiceover/picturematch/des2.mp3' },
            { title: 'Lima', text: 'Ang bilang 5 ay nangangahulugang lima na bagay.', descAudio: 'voiceover/picturematch/des3.mp3' },
            { title: 'Elepante', text: 'Ang elepante ay isang malaking hayop na may mahaba at malakas ang nguso na tinatawag na trunk.', descAudio: 'voiceover/picturematch/elepante.mp3' },
            { title: 'Mansanas', text: 'Ang mansanas ay isang bilog at masarap na prutas na maaaring pula, berde, o dilaw.', descAudio: 'voiceover/picturematch/des5.mp3' },
            { title: 'Bituin', text: 'Ang bituin ay kumikislap na ilaw sa langit na makikita sa gabi.', descAudio: 'voiceover/picturematch/des6.mp3' }
        ],
        [ // Level 7 Descriptions
            { title: 'Kandila', text: 'Isang bagay na ginagamit bilang ilaw kapag walang kuryente o may brownout.', descAudio: 'voiceover/picturematch/kandila.mp3' },
            { title: 'Langgam', text: 'Ang langgam ay maliit na insekto na kilala sa pagiging masipag. Sila ay palaging nagtatrabaho nang sama-sama.', descAudio: 'voiceover/picturematch/langgam.mp3' },
            { title: 'Eroplano', text: 'Ang eroplano isang sasakyan na lumilipad sa himpapawid at ginagamit sa pagbyahe ng tao o cargo sa malalayong lugar.', descAudio: 'voiceover/picturematch/eroplano.mp3' },
            { title: 'Yoyo', text: 'Isang laruan na umiikot sa tali kapag ibinaba at itinataas gamit ang kamay.', descAudio: 'voiceover/picturematch/yoyo.mp3' },
            { title: 'Zebra', text: ' Isang hayop na kahawig ng kabayo at may itim at puting guhit sa katawan.', descAudio: 'voiceover/picturematch/zebra.mp3' },
            { title: 'Bulaklak', text: 'Isang bahagi ng halaman na makulay at mabango, karaniwang simbolo ng kagandahan.', descAudio: 'voiceover/picturematch/bulaklak.mp3' }
        ],
        [ // Level 8 Descriptions
            { title: 'Keso', text: 'Isang masustansiyang pagkain na gawa sa gatas at may malinamnam na lasa., at iba pang putahe.', descAudio: 'voiceover/picturematch/keso.mp3' },
            { title: 'Ubas', text: ' Isang maliit at bilog na prutas na kulay lila o berde, matamis at masarap kainin.', descAudio: 'voiceover/picturematch/ubas.mp3' },
            { title: 'Gatas', text: 'Isang likidong pagkain na galing sa mga hayop tulad ng baka o kambing, masustansiya at karaniwang iniinom o ginagamit sa pagluluto.', descAudio: 'voiceover/picturematch/gatas.mp3' },
            { title: 'Walis', text: 'Isang gamit sa paglilinis ng sahig na karaniwang yari sa walis tingting o walis tambo.', descAudio: 'voiceover/picturematch/walis.mp3' },
            { title: 'Isda', text: 'Ang isda ay isang hayop na nabubuhay sa tubig at humihinga gamit ang hasang, karaniwan itong may palikpik para sa paglangoy.', descAudio: 'voiceover/picturematch/isda.mp3' },
            { title: 'Bola', text: 'Isang bilog na bagay na ginagamit sa iba-t ibang laro at palakasan.', descAudio: 'voiceover/picturematch/bola.mp3' }
        ],
        [ // Level 9 Descriptions
            { title: 'Saging', text: 'Isang prutas na karaniwang kulay dilaw kapag hinog at may matamis na laman.', descAudio: 'voiceover/picturematch/saging.mp3' },
            { title: 'Aklat', text: ' Isang koleksyon ng pahina na may nakasulat o nakaimprentang impormasyon, ginagamit sa pag-aaral o pagbabasa.', descAudio: 'voiceover/picturematch/aklat.mp3' },
            { title: 'Niyog', text: 'Isang mataas na puno na may mahahabang dahon at nagbubunga ng niyog ginagamit sa pagkain at inumin', descAudio: 'voiceover/picturematch/niyog.mp3' },
            { title: 'Aso', text: 'Isang alagang hayop na tapat at ginagamit bilang bantay sa bahay.', descAudio: 'voiceover/picturematch/aso.mp3' },
            { title: 'Isa', text: 'Ang bilang na “Isa” ay nangangahulugang iisa lamang o nag-iisa.', descAudio: 'voiceover/picturematch/des2.mp3' },
            { title: 'Bituin', text: 'Ang bituin ay kumikislap na ilaw sa langit na makikita sa gabi.', descAudio: 'voiceover/picturematch/des6.mp3' }
        ],
        [ // Level 10 Descriptions
            { title: 'Mansanas', text: 'Ang mansanas ay isang bilog at masarap na prutas na maaaring pula, berde, o dilaw.', descAudio: 'voiceover/picturematch/des5.mp3' },
            { title: 'Mesa', text: 'Isang kasangkapang bahay na may patag na ibabaw, ginagamit sa pagkain, pagsusulat, o pagtatrabaho.', descAudio: 'voiceover/picturematch/misa.mp3' },
            { title: 'Telepono', text: 'Isang gamit na ginagamit sa pakikipag-usap sa ibang tao mula sa malayo.', descAudio: 'voiceover/picturematch/telepono.mp3' },
            { title: 'Vinta', text: 'Ang vinta ay isang tradisyonal na bangka ng Mindanao, kilala sa makulay nitong layag. Ginagamit ito sa pangingisda at paglalakbay.', descAudio: 'voiceover/picturematch/vintaaa.mp3' },
            { title: 'Xylophone', text: 'Ang xylophone ay isang instrumentong pang musika na may sunod-sunod na kahoy o metal na pinapalo ang gamit ang maliit na pamalo upang makagawa ng tunog.', descAudio: 'voiceover/picturematch/xylophone.mp3' },
            { title: 'Gatas', text: 'Isang likidong pagkain na galing sa mga hayop tulad ng baka o kambing, masustansiya at karaniwang iniinom o ginagamit sa pagluluto.', descAudio: 'voiceover/picturematch/gatas.mp3' }
        ]
    ];
    let lives = 3;
    let score = 0;
    let totalScore = 0;
    let totalStars = 0;
    try {
        totalScore = parseInt(sessionStorage.getItem(GAME_KEY + '_totalScore') || '0', 10) || 0;
        totalStars = parseInt(sessionStorage.getItem(GAME_KEY + '_totalStars') || '0', 10) || 0;
    } catch (e) { /* sessionStorage unavailable */ }
    let currentQuestion = 0;
    let questionOrder = [];
    let currentLevel = 0;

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

    function renderLevelSelect() {
        // Keep totals persistent during the session (do not reset here)
        const container = document.querySelector('.container');
    // Read highest unlocked level from localStorage (1-based). Default = 1.
    let unlocked = parseInt(localStorage.getItem(GAME_KEY + '_unlockedLevels') || '1', 10);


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
            const starHtml = `<div style="margin-top:8px;">${[1,2,3,4,5].map(s => `<span style="font-size:1.5rem;color:${s<=savedStars?'#fbbf24':'#e5e7eb'};">★</span>`).join('')}</div>`;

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
            <a href="minigames.php" style="color: #000000ff; font-weight: 700; text-decoration: none; font-size: 1.1rem; "> Back to Mini-Games</a>
        </div>
        `;
        updateHeartsUI();

        window._saveLevelStars = function(levelIndexZeroBased, stars) {
            // Persist per-level stars under the per-game namespace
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

        // If the user just finished a level (currentQuestion reached the end), store stars locally.
        // Compute stars same way as showLevelComplete to keep behavior consistent.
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
        const activeOverlay = document.querySelector('.desc-overlay');
        if (activeOverlay) {
            hideDescriptionPopup(activeOverlay, true); // true to skip animation and force-remove
        }
        
        if (currentQuestion >= questionOrder.length) {
            showLevelComplete();
            return;
        }
        updateLevelIndicator();
        const q = levels[currentLevel][questionOrder[currentQuestion]];
        document.getElementById('gameQuestion').innerHTML = q.question +
            `<button class="voice-btn" id="voiceBtn" title="Pakinggan ang tanong"><span>&#128264;</span></button>
            <audio id="voiceAudio" preload="auto"></audio>
            <audio id="incorrectAudio" preload="auto"></audio>
            <audio id="correctAudio" preload="auto"></audio>`;
        document.getElementById('gameImage').src = q.img;

        // Set up voice button and audio
        const voiceBtn = document.getElementById('voiceBtn');
        const voiceAudio = document.getElementById('voiceAudio');
        const correctAudio = document.getElementById('correctAudio');
        const incorrectAudio = document.getElementById('incorrectAudio');
        if (q.audio) {
            voiceAudio.src = q.audio;
            voiceBtn.onclick = () => {
                voiceAudio.currentTime = 0;
                voiceAudio.play();
            };
            // Auto play on question show
            setTimeout(() => { voiceAudio.currentTime = 0; voiceAudio.play().catch(e => console.warn("Auto-play failed:", e)); }, 300);
        } else {
            voiceBtn.onclick = null;
        }
        if (q.correctAudio) {
            correctAudio.src = q.correctAudio;
        }
        if (q.incorrectAudio) {
            incorrectAudio.src = q.incorrectAudio;
        }


        // Shuffle choices for each question
        const choices = q.choices.slice();
        shuffle(choices);
        const answerRow = document.getElementById('answerRow');
        answerRow.innerHTML = '';
        choices.forEach((choice, idx) => {
            const btn = document.createElement('button');
            btn.className = 'answer-btn ' + choice.class;
            btn.textContent = choice.text;
            btn.id = 'btn' + idx;
            btn.onclick = () => selectAnswer(choice, btn, choices, correctAudio, incorrectAudio);
            answerRow.appendChild(btn);
        });
        
    }
    // Firework effect function
    function showFirework(targetBtn) {
        const rect = targetBtn.getBoundingClientRect();
        const parentRect = document.body.getBoundingClientRect();
        const firework = document.createElement('div');
        firework.className = 'firework';
        firework.style.left = (rect.left + rect.width/2 - parentRect.left) + 'px';
        firework.style.top = (rect.top + rect.height/2 - parentRect.top) + 'px';

        // Create 8 colored dots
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
    
    // --- MODIFIED: Function to show the description popup to include audio and longer timeout ---
   function showDescriptionPopup(descData, onComplete) {
        // Create the overlay container
        const overlay = document.createElement('div');
        overlay.className = 'desc-overlay';

        // Create the popup box
        const popup = document.createElement('div');
        popup.className = 'desc-popup';
        popup.innerHTML = `
            <h3>${descData.title}</h3>
            <p>${descData.text}</p>
            <button class="desc-close">OK</button>
        `;
        
        overlay.appendChild(popup);
        document.body.appendChild(overlay);

        // NEW: Handle description voiceover
        let audioDuration = 0; // ms
        let descAudio = null;

        if (descData.descAudio) {
            try {
                descAudio = new Audio(descData.descAudio);
                descAudio.volume = 1.0;
                // **Store audio object on the overlay for access in hideDescriptionPopup/cleanup**
                overlay.descAudioElement = descAudio; 
                
                descAudio.onloadedmetadata = () => {
                    // Get duration in seconds and convert to ms, add a small buffer (e.g., 500ms)
                    audioDuration = (descAudio.duration * 1000) + 500; 
                };
                
                // On audio end, or after max duration (10s), call onComplete
                const maxDuration = 10000; // max 10 seconds for the popup
                
                const autoHideFunc = () => {
                    // This function is the callback for natural end of audio or timeout
                    hideDescriptionPopup(overlay, true); 
                    if(onComplete) onComplete();
                };

                // **MANUAL SKIP LOGIC (EDITED FOR RELIABLE AUDIO STOP)**
                popup.querySelector('.desc-close').onclick = () => {
                    if (descAudio && !descAudio.paused) {
                         descAudio.pause(); // Stop audio immediately
                    }
                    hideDescriptionPopup(overlay, true); // Force-remove instantly
                    if(onComplete) onComplete(); // <-- PROCEED TO NEXT QUESTION
                };

                descAudio.play().then(() => {
                    // Set timeout for maximum audio duration
                    const autoHideTimeout = setTimeout(autoHideFunc, maxDuration);
                    overlay.dataset.timeoutId = autoHideTimeout;
                    
                    // Set listener for natural audio end
                    descAudio.onended = () => {
                        clearTimeout(autoHideTimeout);
                        autoHideFunc(); 
                    };

                }).catch(e => {
                    console.error("Description audio play failed/blocked:", e);
                    // If audio fails to play, use a shorter default timeout
                    const defaultTextTime = 3000; // 3 seconds for reading the text
                    const autoHideTimeout = setTimeout(autoHideFunc, defaultTextTime);
                    overlay.dataset.timeoutId = autoHideTimeout;
                });

            } catch (e) {
                console.error("Error creating description audio:", e);
                const defaultTextTime = 3000; // 3 seconds for reading the text
                const autoHideTimeout = setTimeout(onComplete, defaultTextTime);
                overlay.dataset.timeoutId = autoHideTimeout;
                
                popup.querySelector('.desc-close').onclick = () => {
                    hideDescriptionPopup(overlay, true);
                    if(onComplete) onComplete();
                };
            }
        } else {
             // No audio available, use short text display time
            const defaultTextTime = 3000;
            const autoHideTimeout = setTimeout(onComplete, defaultTextTime);
            overlay.dataset.timeoutId = autoHideTimeout;
            
            popup.querySelector('.desc-close').onclick = () => {
                hideDescriptionPopup(overlay, true);
                if(onComplete) onComplete();
            };
        }
    }

    function hideDescriptionPopup(overlay, forceRemove = false) {
        if (!overlay) return;
        const popup = overlay.querySelector('.desc-popup');
        
        // Stop any currently playing audio associated with this popup
        if (overlay.descAudioElement && !overlay.descAudioElement.paused) {
             overlay.descAudioElement.pause();
        }

        // Clear the auto-hide timeout
        if (overlay.dataset.timeoutId) {
            clearTimeout(overlay.dataset.timeoutId);
            delete overlay.dataset.timeoutId;
        }

        if (forceRemove) {
            overlay.remove();
        } else {
            // Apply slide-out animation
            if (popup) {
                popup.classList.add('slide-out');
                setTimeout(() => {
                    overlay.remove();
                }, 320); // Match animation duration
            } else {
                 overlay.remove();
            }
        }
    }
    window.hideDescriptionPopup = hideDescriptionPopup; 

    // --- END MODIFIED: Function to show the description popup ---

    function showLevelComplete() {
        // Calculate stars: 5 = perfect, 4 = 40-49, 3 = 30-39, 2 = 20-29, 1 = 10-19, 0 = below 10 (for 5 questions, 10 pts each)
        let stars = 0;
        if (score >= 50) stars = 5;
        else if (score >= 40) stars = 4;
        else if (score >= 30) stars = 3;
        else if (score >= 20) stars = 2;
        else if (score >= 10) stars = 1;
        else stars = 0;

    // Add this level's earned score into the session total and persist it
    totalScore += score;
    totalStars += stars;
    try { sessionStorage.setItem(GAME_KEY + '_totalScore', String(totalScore)); } catch (e) { /* ignore */ }
    try { sessionStorage.setItem(GAME_KEY + '_totalStars', String(totalStars)); } catch (e) { /* ignore */ }
    // update visible label if present
    const topLbl = document.getElementById('scoreLabel');
    if (topLbl) topLbl.textContent = 'Score: ' + totalScore;

        // Send only the current level's stars and score to the server for true running total
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'save_score.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.send('stars=' + encodeURIComponent(stars) + '&score=' + encodeURIComponent(score));

        const itemKey = `picture_match_level_${currentLevel + 1}`;
        recordLessonCompletion('games', itemKey);



        // Modal overlay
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

        // Modal content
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

        // Play a level-specific voiceover if available, otherwise fallback.
        // Example file names: voiceover/level1_complete.aac, voiceover/level2_complete.aac, etc.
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

    // --- MODIFIED: Play correctAudio if the choice is correct and slow down next and show popup ---
    function selectAnswer(choice, btn, choices, correctAudio, incorrectAudio) {
        
        // Disable all buttons immediately
       choices.forEach((c, idx) => {
        const currentBtn = document.getElementById('btn' + idx);
        if (currentBtn) currentBtn.disabled = true;
    });
    
    if (choice.correct) {
        btn.classList.add('correct', 'wiggle');
        showFirework(btn);
        score += 10;
    } else {
        btn.classList.add('wrong', 'wiggle');
        lives--; // Subtract a heart
        updateHeartsUI(); // Update the visual hearts
        
        if (lives <= 0) {
            showGameOverModal();
            return;
        }
    }

    // Always display the running total (session total) in the top bar
    const lbl = document.getElementById('scoreLabel');
    if (lbl) lbl.textContent = 'Score: ' + (totalScore + score);

    const questionIndex = questionOrder[currentQuestion];

    // Helper function to handle moving to the next question and cleanup
    const moveToNextQuestion = () => {
        const activeOverlay = document.querySelector('.desc-overlay');
        if (activeOverlay) hideDescriptionPopup(activeOverlay);
        currentQuestion++;
        renderQuestion();
    };

    if (choice.correct) {
        if (correctAudio && correctAudio.src) {
            correctAudio.currentTime = 0;
            correctAudio.onended = () => {
                const descData = descriptions[currentLevel][questionIndex];
                if (descData) showDescriptionPopup(descData, moveToNextQuestion);
                else moveToNextQuestion();
            };
            correctAudio.play().catch(() => setTimeout(correctAudio.onended, 500));
        } else {
            moveToNextQuestion();
        }
    } else {
        if (incorrectAudio && incorrectAudio.src) {
            incorrectAudio.currentTime = 0;
            incorrectAudio.play();
        }
        setTimeout(moveToNextQuestion, 1200);
    }
}      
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
    // --- END MODIFIED: selectAnswer ---

    function startLevel(levelIdx) {
        const levelScoreKey = GAME_KEY + '_levelScore_' + levelIdx;
        const levelStarsKey = GAME_KEY + '_levelStars_' + levelIdx;

        try {
            // Remove the high score and stars for this level before starting the replay.
            localStorage.removeItem(levelScoreKey);
            localStorage.removeItem(levelStarsKey);
        } catch (e) {
            // Handle case where localStorage might be unavailable (e.g., private browsing)
        }
        lives = 3;
        currentLevel = levelIdx;
        score = 0;
        currentQuestion = 0;
        const availableQuestionsCount = levels[currentLevel].length;
        const questionsToSelect = Math.min(5, availableQuestionsCount); // Select max 5 questions

        // 1. Create an array of all question indices for the current level
        questionOrder = Array.from({length: availableQuestionsCount}, (_, i) => i);
        
        // 2. Shuffle the entire array
        shuffle(questionOrder);
        
        // 3. Trim the array to keep only the first 'questionsToSelect' indices
        questionOrder = questionOrder.slice(0, questionsToSelect);
        document.querySelector('.container').innerHTML = `
        <div class="top-bar">
            <button class="home-btn" title="Home" onclick="window.location.href='dashboard1.php'"><img src="assest/home.png" alt="Home"></button>
            <div class="level-label" id="levelLabel">Antas: ${currentLevel + 1}</div>
            <div id="heartsDisplay" class="hearts-container"></div> 
            <div class="score-label" id="scoreLabel">Score: ${totalScore}</div>
        </div>
            <div class="game-question" id="gameQuestion"></div>
            <div class="game-board-area">
                <img src="" alt=" " class="game-image" id="gameImage">
                <div class="answer-row" id="answerRow"></div>
            </div>
            <div style="margin-top: 2px; text-align:center;">
               <a href="dashboard1.php" style="color: #000000ff; font-weight: 700; text-decoration: none; font-size: 1.1rem;">⬅ Back to Dashboard</a>
            </div>
        `;
        renderQuestion();
        updateHeartsUI();
        
    }

    // When the page loads check if this is a different player than last saved in localStorage.
    // If different, reset progress automatically for the new player.
    window.addEventListener('load', () => {
        try {
            if (currentUser && typeof currentUser === 'string' && currentUser.length > 0) {
                const last = localStorage.getItem(GAME_KEY + '_lastPlayer') || '';
                if (last !== currentUser) {
                    // Reset unlocked levels and per-level stars for the new player (per-game keys only)
                    localStorage.setItem(GAME_KEY + '_unlockedLevels', '1');
                    for (let i = 1; i <= levels.length; i++) {
                        localStorage.removeItem(GAME_KEY + '_level' + i + '_stars');
                    }
                    // Reset session totals for the new player (per-game keys only)
                    try { sessionStorage.setItem(GAME_KEY + '_totalScore', '0'); } catch (e) {}
                    try { sessionStorage.setItem(GAME_KEY + '_totalStars', '0'); } catch (e) {}
                    localStorage.setItem(GAME_KEY + '_lastPlayer', currentUser);
                    // reflect in-memory
                    totalScore = 0;
                    totalStars = 0;
                }
            }
        } catch (e) {
            // ignore localStorage errors
            console.error(e);
        }
        renderLevelSelect();
    });
    function updateLivesUI() {
    const livesDiv = document.getElementById('livesDisplay');
    if (livesDiv) {
        // Shows red hearts for remaining lives and black hearts for lost ones
        livesDiv.textContent = '❤️'.repeat(lives) + '🖤'.repeat(3 - lives);
    }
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