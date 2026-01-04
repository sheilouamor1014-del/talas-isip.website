<?php
session_start();
$currentUser = $_SESSION['username'] ?? '';
?> 
<html lang="en"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assest/logo.png" type="image/png">
    <title>Fill in the Blank Game</title>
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
            margin: 0px auto;
            background: #ffffff06;
            padding: 0;
            min-height: 99vh;
            text-align: center;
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
            margin: 0 0 6px 0;
            text-shadow: 2px 2px 0 #fff, 0 2px 8px #38bdf8;
        }
        .question-image-container {
            text-align: center;
            margin: 18px 0;
        }
        .question-image {
            max-width: 300px;
            max-height: 300px;
            display: inline-block;
            border-radius: 12px;
            box-shadow: 0 0px 0px rgba(0,0,0,0.08);
            top: 30%;
            
        }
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
            .question-image { max-width: 120px; max-height: 90px; }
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
            color: #16181bff;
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
            <button class="home-btn" onclick="window.location.href='dashboard1.php'"><img src="assest/home.png"></button>
            <div class="level-label" id="levelLabel">Antas: 1</div>
            <div id="heartsDisplay" class="hearts-container">❤️❤️❤️</div>
            <div class="score-label" id="scoreLabel">Score: 0</div>
        </div>
        <div class="game-question" id="gameQuestion" ></div>
        <div class="question-image-container">
            <img id="questionImage" class="question-image" src="assest/doktor.png" alt="Question Image">
        </div>
        <div class="answer-row" id="answerRow"></div>
        <div style="margin-top: 32px; text-align:center;">
            <a href="minigames.php" style="color: #000000ff; font-weight: 700; text-decoration: none; font-size: 1.1rem;">⬅ Back to Mini-Games</a>
        </div>
    </div>
    <script>
        const currentUser = <?php echo json_encode($currentUser); ?>;
        const GAME_KEY = 'fill_in_the_blank';
    const levels = [
         [ // Level 1
            { img: 'assest/dog.png', question: 'Ang aso ay __ ng malakas', audio: 'voiceover/fill/ang aso.mp3', choices: [ { text: 'tumatahol', class: 'kayumanggi', correct: true }, { text: 'kumakanta', class: 'asul', correct: false }, { text: 'lumulipad', class: 'lila', correct: false } ] },            
            { img: 'assest/cat.png', question: 'Ang pusa ay mahilig __ ng isda', audio: 'voiceover/fill/ang pusa.mp3', choices: [ { text: 'sumulat', class: 'lila', correct: false }, { text: 'sumayaw', class: 'asul', correct: false }, { text: 'kumain', class: 'kayumanggi', correct: true } ] },
            { img: 'assest/ibon.png', question: 'Ang ibon ay __ sa himpapawid', audio: 'voiceover/fill/ang ibon.mp3', choices: [ { text: 'lumalangoy', class: 'asul', correct: false }, { text: 'lumilipad', class: 'lila', correct: true }, { text: 'naglalakad', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/papa.png', question: 'Si tatay ay umiinom ng __ sa tasa', audio: 'voiceover/fill/si tatay.mp3', choices: [ { text: 'tubig', class: 'asul', correct: true }, { text: 'lapis', class: 'kayumanggi', correct: false }, { text: 'papel', class: 'lila', correct: false } ] },
            { img: 'assest/sun.png', question: 'Ang araw ay __ sa umaga', audio: 'voiceover/fill/ang araw.mp3', choices: [ { text: 'natutulog', class: 'kayumanggi', correct: true }, { text: 'sumisikat', class: 'asul', correct: true }, { text: 'lumulubog', class: 'lila', correct: false } ] },
            { img: 'assest/things/atis.png', question: 'Ang atis ay kulay __ ', audio: 'voiceover/fill/ang atis.mp3', choices: [ { text: 'berde', class: 'kayumanggi', correct: true }, { text: 'itim', class: 'asul', correct: false }, { text: 'asul', class: 'lila', correct: false } ] },
            { img: 'assest/things/bola.png', question: 'Ang bata ay naglalaro ng __', audio: 'voiceover/fill/ang bata.mp3', choices: [ { text: 'kutsilyo', class: 'asul', correct: false }, { text: 'bola', class: 'kayumanggi', correct: true }, { text: 'orasan', class: 'lila', correct: false } ] },
            { img: 'assest/things/keso.png', question: 'Ang keso ay gawa sa __', audio: 'voiceover/fill/ang keso.mp3', choices: [ { text: 'tubig', class: 'kayumanggi', correct: false }, { text: 'kape', class: 'asul', correct: false }, { text: 'gatas', class: 'lila', correct: true } ] },
            { img: 'assest/things/gatas.png', question: 'Ang gatas ay galing sa __', audio: 'voiceover/fill/ang gatas.mp3', choices: [ { text: 'baka', class: 'kayumanggi', correct: true }, { text: 'isda', class: 'lila', correct: false }, { text: 'ibon', class: 'asul', correct: false } ] },
            { img: 'assest/things/lapis.png', question: 'Sinusulat gamit ang __', audio: 'voiceover/fill/sinusulat.mp3', choices: [ { text: 'telepono', class: 'kayumanggi', correct: false }, { text: 'payong', class: 'lila', correct: false }, { text: 'lapis', class: 'asul', correct: true } ] }
        ],
        [ // Level 2
            { img: 'assest/lolo.png', question: 'Si lolo ay naglalakad gamit ang __', audio: 'voiceover/fill/si lolo.mp3', choices: [ { text: 'tungkod', class: 'asul', correct: true }, { text: 'walis', class: 'lila', correct: false }, { text: 'kutsa', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/rainbow.png', question: 'May __ sa langit tuwing umuulan at umaaaraw', audio: 'voiceover/fill/may.mp3', choices: [ { text: 'buwan', class: 'kayumanggi', correct: false }, { text: 'bahaghari', class: 'lila', correct: true }, { text: 'araw', class: 'asul', correct: false } ] },
            { img: 'assest/studying.png', question: 'Nag-aaral si Mark sa __', audio: 'voiceover/fill/nag-aaral.mp3', choices: [ { text: 'bakuran', class: 'asul', correct: false }, { text: 'palenke', class: 'kayumanggi', correct: false }, { text: 'paaralan', class: 'lila', correct: true } ] },
            { img: 'assest/reading.png', question: 'Si ate ay nagbabasa ng __', audio: 'voiceover/fill/si ate.mp3', choices: [ { text: 'lapis', class: 'kayumanggi', correct: false }, { text: 'aklat', class: 'asul', correct: true }, { text: 'tinapay', class: 'lila', correct: false } ] },
            { img: 'assest/teacher.png', question: 'Ang guro ay nagsusulat sa __', audio: 'voiceover/fill/ang guro.mp3', choices: [ { text: 'pisara', class: 'asul', correct: true }, { text: 'mesa', class: 'kayumanggi', correct: false }, { text: 'upuan', class: 'lila', correct: false } ] },
            { img: 'assest/things/maleta.png', question: 'Ang maleta ay ginagamit sa __', audio: 'voiceover/fill/ang maleta.mp3', choices: [ { text: 'paglalakbay', class: 'kayumanggi', correct: true }, { text: 'pagsayaw', class: 'asul', correct: false }, { text: 'pagluluto', class: 'lila', correct: false } ] },
            { img: 'assest/things/notebook.png', question: 'Sinusulat ko ang leksyon sa __', audio: 'voiceover/fill/sinusulat.mp3', choices: [ { text: 'notebook', class: 'lila', correct: true }, { text: 'bola', class: 'asul', correct: false }, { text: 'ubas', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/things/orasan.png', question: 'Tinitingnan natin ang oras sa __', audio: 'voiceover/fill/tinitingnan.mp3', choices: [ { text: 'orasan', class: 'asul', correct: true }, { text: 'kutsara', class: 'kayumanggi', correct: false }, { text: 'bahaghari', class: 'lila', correct: false } ] },
            { img: 'assest/things/payong.png', question: 'Gumagamit ng payong kapag __', audio: 'voiceover/fill/payong.mp3', choices: [ { text: 'umuulan', class: 'kayumanggi', correct: true }, { text: 'sumisikat', class: 'asul', correct: false }, { text: 'pumapala', class: 'lila', correct: false } ] },
            { img: 'assest/things/walis.png', question: 'Ang walis ay ginagamit sa __', audio: 'voiceover/fill/walis.mp3', choices: [ { text: 'paglilinis', class: 'lila', correct: true }, { text: 'pagluluto', class: 'asul', correct: false }, { text: 'pagsulat', class: 'kayumanggi', correct: false } ] }
        ],
        [ // Level 3
            { img: 'assest/tree1.png', question: 'Ang puno ay may mga __ na berde', audio: 'voiceover/fill/ang puno.mp3', choices: [ { text: 'isda', class: 'kayumanggi', correct: false }, { text: 'bato', class: 'asul', correct: false }, { text: 'dahon', class: 'lila', correct: true } ] },
            { img: 'assest/fish.png', question: 'Ang isda ay __ sa tubig', audio: 'voiceover/fill/sa tubig.mp3', choices: [ { text: 'lumilipad', class: 'asul', correct: false }, { text: 'lumalangoy', class: 'lila', correct: true }, { text: 'naglalakad', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/cloud.png', question: 'Ang ulap ay __ sa langit', audio: 'voiceover/fill/ang ulap.mp3', choices: [ { text: 'pula', class: 'lila', correct: false }, { text: 'dilaw', class: 'asul', correct: false }, { text: 'puti', class: 'kayumanggi', correct: true } ] },
            { img: 'assest/moon.png', question: 'Umiilaw ang buwan sa __', audio: 'voiceover/fill/umiilaw.mp3', choices: [ { text: 'gabi', class: 'asul', correct: true }, { text: 'umaga', class: 'kayumanggi', correct: false }, { text: 'hapon', class: 'lila', correct: false } ] },
            { img: 'assest/flower.png', question: 'Ang bulaklak ay may mabangong__', audio: 'voiceover/fill/bulaklak.mp3', choices: [ { text: 'amoy', class: 'kayumanggi', correct: true }, { text: 'tunog', class: 'asul', correct: false }, { text: 'init', class: 'lila', correct: false } ] },
            { img: 'assest/things/telepono.png', question: 'Ang telepono ay ginagamit para __', audio: 'voiceover/fill/telepono.mp3', choices: [ { text: 'tumawag', class: 'kayumanggi', correct: true }, { text: 'sumayaw', class: 'asul', correct: false }, { text: 'lumangoy', class: 'lila', correct: false } ] },
            { img: 'assest/things/ubas.png', question: 'Ang ubas ay __ na prutas', audio: 'voiceover/fill/prutas.mp3', choices: [ { text: 'maliit', class: 'asul', correct: true }, { text: 'malaki', class: 'kayumanggi', correct: false }, { text: 'matulis', class: 'lila', correct: false } ] },
            { img: 'assest/things/jeep.png', question: 'Ang van o jeep ay isang uri ng __', audio: 'voiceover/fill/van o jeep.mp3', choices: [ { text: 'sasakyan', class: 'kayumanggi', correct: true }, { text: 'hayop', class: 'asul', correct: false }, { text: 'gulay', class: 'lila', correct: false } ] },
            { img: 'assest/things/yoyo.png', question: 'Ang yoyo ay isang __', audio: 'voiceover/fill/yoyo.mp3', choices: [ { text: 'laruan', class: 'kayumanggi', correct: true }, { text: 'prutas', class: 'asul', correct: false }, { text: 'kasangkapan', class: 'lila', correct: false } ] },
            { img: 'assest/things/zipper.png', question: 'Ang zipper ay ginagamit sa __ ng damit', audio: 'voiceover/fill/zipper.mp3', choices: [ { text: 'pagsara', class: 'lila', correct: true }, { text: 'pagbukas', class: 'asul', correct: false }, { text: 'pagluluto', class: 'kayumanggi', correct: false } ] }
        ],
        [ // Level 4
            { img: 'assest/farmer.png', question: 'Si tatay ay nagtatrabaho bilang__',  audio: 'voiceover/fill/nagtatrabaho.mp3', choices: [ { text: 'isda', class: 'kayumanggi', correct: false }, { text: 'magsasaka', class: 'lila', correct: true }, { text: 'ibon', class: 'asul', correct: false } ] },
            { img: 'assest/laba.png', question: 'Si nanay ay naglalaba ng mga __',  audio: 'voiceover/fill/naglalaba.mp3', choices: [ { text: 'pusa', class: 'lila', correct: false }, { text: 'kotse', class: 'kayumanggi', correct: false }, { text: 'damit', class: 'asul', correct: true } ] },
            { img: 'assest/pulis.png', question: 'Ang pulis ay nagbabantay ng __',  audio: 'voiceover/fill/pulis.mp3', choices: [ { text: 'tinapay', class: 'kayumanggi', correct: false }, { text: 'katahimikan', class: 'asul', correct: true }, { text: 'lapis', class: 'lila', correct: false } ] },
            { img: 'assest/doktor.png', question: 'Ang doktor ay nag-aalaga ng mga __', audio: 'voiceover/fill/doktor.mp3', choices: [ { text: 'laruan', class: 'asul', correct: false }, { text: 'isda', class: 'kayumanggi', correct: false }, { text: 'may sakit', class: 'lila', correct: true } ] },
            { img: 'assest/things/manga.png', question: 'Ang mangga ay __ na prutas',  audio: 'voiceover/fill/mangga.mp3', choices: [ { text: 'matamis', class: 'kayumanggi', correct: true }, { text: 'maalat', class: 'asul', correct: false }, { text: 'mahaba', class: 'lila', correct: false } ] },
            { img: 'assest/things/elepante.png', question: 'Ang elepante ay isang malaking __',  audio: 'voiceover/fill/elepante.mp3', choices: [ { text: 'hayop', class: 'kayumanggi', correct: true }, { text: 'laro', class: 'asul', correct: false }, { text: 'plato', class: 'lila', correct: false } ] },
            { img: 'assest/things/gatas.png', question: 'Umiinom ng gatas ang __',  audio: 'voiceover/fill/gatas.mp3', choices: [ { text: 'sanggol', class: 'lila', correct: true }, { text: 'kotse', class: 'asul', correct: false }, { text: 'kandila', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/things/kabayo.png', question: 'Ang kabayo ay ginagamit para sa __',  audio: 'voiceover/fill/kabayo.mp3', choices: [ { text: 'pagmamaneho', class: 'asul', correct: false }, { text: 'sakay', class: 'kayumanggi', correct: true }, { text: 'paghurno', class: 'lila', correct: false } ] },
            { img: 'assest/things/langgam.png', question: 'Ang langgam ay isang uri ng __',  audio: 'voiceover/fill/langgam.mp3', choices: [ { text: 'insekto', class: 'lila', correct: true }, { text: 'gulay', class: 'asul', correct: false }, { text: 'prutas', class: 'kayumanggi', correct: false } ] }
        ],
        [ // Level 5
            { img: 'assest/payong.png', question: 'Tuwing umuulan, gumagamit tayo ng __',  audio: 'voiceover/fill/tuwing umuulan.mp3', choices: [ { text: 'payong', class: 'kayumanggi', correct: true }, { text: 'mesa', class: 'asul', correct: false }, { text: 'silya', class: 'lila', correct: false } ] },
            { img: 'assest/praying.png', question: 'Bago matulog, nagdadasal ang bata sa __',  audio: 'voiceover/fill/bago.mp3', choices: [ { text: 'mesa', class: 'asul', correct: false }, { text: 'kaldero', class: 'kayumanggi', correct: false }, { text: 'diyos', class: 'lila', correct: true } ] },
            { img: 'assest/papa.png', question: 'Ang tatay ni Marta ay nagtatrabaho sa __',  audio: 'voiceover/fill/marta.mp3', choices: [ { text: 'mundo', class: 'lila', correct: false }, { text: 'opisina', class: 'asul', correct: true }, { text: 'palengke', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/writing.png', question: 'Si Maria ay sumulat ng liham gamit ang __',  audio: 'voiceover/fill/maria.mp3', choices: [ { text: 'bola', class: 'asul', correct: false }, { text: 'lapis', class: 'kayumanggi', correct: true }, { text: 'sapatos', class: 'lila', correct: false } ] },
            { img: 'assest/chicken.png', question: 'Ang manok ay nangingitlog sa __',  audio: 'voiceover/fill/ang manok.mp3', choices: [ { text: 'gatas', class: 'kayumanggi', correct: false }, { text: 'ilog', class: 'asul', correct: false }, { text: 'pugad', class: 'lila', correct: true } ] },
            { img: 'assest/things/kandila.png', question: 'Gumagamit ng kandila kapag may __',  audio: 'voiceover/fill/kandila.mp3', choices: [ { text: 'brownout', class: 'lila', correct: true }, { text: 'pista', class: 'asul', correct: false }, { text: 'salamin', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/things/relo.png', question: 'Ang relo ay makikita sa __',  audio: 'voiceover/fill/relo.mp3', choices: [ { text: 'kamay', class: 'asul', correct: true }, { text: 'langit', class: 'kayumanggi', correct: false }, { text: 'tubig', class: 'lila', correct: false } ] },
            { img: 'assest/things/xylophone.png', question: 'Ang xylophone ay isang __',  audio: 'voiceover/fill/xylophone.mp3', choices: [ { text: 'instrumento', class: 'kayumanggi', correct: true }, { text: 'gulay', class: 'asul', correct: false }, { text: 'kasangkapan', class: 'lila', correct: false } ] },
            { img: 'assest/things/yoyo.png', question: 'Pinagkakatuwaan ng bata ang __',  audio: 'voiceover/fill/pinagkakatuwaan.mp3', choices: [ { text: 'yoyo', class: 'asul', correct: true }, { text: 'payong', class: 'kayumanggi', correct: false }, { text: 'telepono', class: 'lila', correct: false } ] },
            { img: 'assest/things/zipper.png', question: 'Isara ang damit gamit ang __',  audio: 'voiceover/fill/isara.mp3', choices: [ { text: 'zipper', class: 'lila', correct: true }, { text: 'ubas', class: 'kayumanggi', correct: false }, { text: 'manga', class: 'asul', correct: false } ] }
        ],
        [ // Level 6
            { img: 'assest/dog.png', question: 'Ang aso ay __ ng malakas', audio: 'voiceover/fill/ang aso.mp3', choices: [ { text: 'tumatahol', class: 'kayumanggi', correct: true }, { text: 'kumakanta', class: 'asul', correct: false }, { text: 'lumulipad', class: 'lila', correct: false } ] },            
            { img: 'assest/lolo.png', question: 'Si lolo ay naglalakad gamit ang __', audio: 'voiceover/fill/si lolo.mp3', choices: [ { text: 'tungkod', class: 'asul', correct: true }, { text: 'walis', class: 'lila', correct: false }, { text: 'kutsa', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/tree1.png', question: 'Ang puno ay may mga __ na berde', audio: 'voiceover/fill/ang puno.mp3', choices: [ { text: 'isda', class: 'kayumanggi', correct: false }, { text: 'bato', class: 'asul', correct: false }, { text: 'dahon', class: 'lila', correct: true } ] },
            { img: 'assest/farmer.png', question: 'Si tatay ay nagtatrabaho bilang__',  audio: 'voiceover/fill/nagtatrabaho.mp3', choices: [ { text: 'isda', class: 'kayumanggi', correct: false }, { text: 'magsasaka', class: 'lila', correct: true }, { text: 'ibon', class: 'asul', correct: false } ] },
            { img: 'assest/chicken.png', question: 'Ang manok ay nangingitlog sa __',  audio: 'voiceover/fill/ang manok.mp3', choices: [ { text: 'gatas', class: 'kayumanggi', correct: false }, { text: 'ilog', class: 'asul', correct: false }, { text: 'pugad', class: 'lila', correct: true } ] },
            { img: 'assest/things/zipper.png', question: 'Isara ang damit gamit ang __',  audio: 'voiceover/fill/isara.mp3', choices: [ { text: 'zipper', class: 'lila', correct: true }, { text: 'ubas', class: 'kayumanggi', correct: false }, { text: 'manga', class: 'asul', correct: false } ] },
            { img: 'assest/laba.png', question: 'Si nanay ay naglalaba ng mga __',  audio: 'voiceover/fill/naglalaba.mp3', choices: [ { text: 'pusa', class: 'lila', correct: false }, { text: 'kotse', class: 'kayumanggi', correct: false }, { text: 'damit', class: 'asul', correct: true } ] },
            { img: 'assest/cloud.png', question: 'Ang ulap ay __ sa langit', audio: 'voiceover/fill/ang ulap.mp3', choices: [ { text: 'pula', class: 'lila', correct: false }, { text: 'dilaw', class: 'asul', correct: false }, { text: 'puti', class: 'kayumanggi', correct: true } ] },
            { img: 'assest/things/jeep.png', question: 'Ang van o jeep ay isang uri ng __', audio: 'voiceover/fill/van o jeep.mp3', choices: [ { text: 'sasakyan', class: 'kayumanggi', correct: true }, { text: 'hayop', class: 'asul', correct: false }, { text: 'gulay', class: 'lila', correct: false } ] },
            { img: 'assest/teacher.png', question: 'Ang guro ay nagsusulat sa __', audio: 'voiceover/fill/ang guro.mp3', choices: [ { text: 'pisara', class: 'asul', correct: true }, { text: 'mesa', class: 'kayumanggi', correct: false }, { text: 'upuan', class: 'lila', correct: false } ] }
        ],
        [ // Level 7
            { img: 'assest/ibon.png', question: 'Ang ibon ay __ sa himpapawid', audio: 'voiceover/fill/ang ibon.mp3', choices: [ { text: 'lumalangoy', class: 'asul', correct: false }, { text: 'lumilipad', class: 'lila', correct: true }, { text: 'naglalakad', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/papa.png', question: 'Si tatay ay umiinom ng __ sa tasa', audio: 'voiceover/fill/si tatay.mp3', choices: [ { text: 'tubig', class: 'asul', correct: true }, { text: 'lapis', class: 'kayumanggi', correct: false }, { text: 'papel', class: 'lila', correct: false } ] },
            { img: 'assest/sun.png', question: 'Ang araw ay __ sa umaga', audio: 'voiceover/fill/ang araw.mp3', choices: [ { text: 'natutulog', class: 'kayumanggi', correct: true }, { text: 'sumisikat', class: 'asul', correct: true }, { text: 'lumulubog', class: 'lila', correct: false } ] },
            { img: 'assest/moon.png', question: 'Umiilaw ang buwan sa __', audio: 'voiceover/fill/umiilaw.mp3', choices: [ { text: 'gabi', class: 'asul', correct: true }, { text: 'umaga', class: 'kayumanggi', correct: false }, { text: 'hapon', class: 'lila', correct: false } ] },
            { img: 'assest/flower.png', question: 'Ang bulaklak ay may mabangong__', audio: 'voiceover/fill/bulaklak.mp3', choices: [ { text: 'amoy', class: 'kayumanggi', correct: true }, { text: 'tunog', class: 'asul', correct: false }, { text: 'init', class: 'lila', correct: false } ] },
            { img: 'assest/things/telepono.png', question: 'Ang telepono ay ginagamit para __', audio: 'voiceover/fill/telepono.mp3', choices: [ { text: 'tumawag', class: 'kayumanggi', correct: true }, { text: 'sumayaw', class: 'asul', correct: false }, { text: 'lumangoy', class: 'lila', correct: false } ] },
            { img: 'assest/laba.png', question: 'Si nanay ay naglalaba ng mga __',  audio: 'voiceover/fill/naglalaba.mp3', choices: [ { text: 'pusa', class: 'lila', correct: false }, { text: 'kotse', class: 'kayumanggi', correct: false }, { text: 'damit', class: 'asul', correct: true } ] },
            { img: 'assest/things/orasan.png', question: 'Tinitingnan natin ang oras sa __', audio: 'voiceover/fill/tinitingnan.mp3', choices: [ { text: 'orasan', class: 'asul', correct: true }, { text: 'kutsara', class: 'kayumanggi', correct: false }, { text: 'bahaghari', class: 'lila', correct: false } ] },
            { img: 'assest/things/payong.png', question: 'Gumagamit ng payong kapag __', audio: 'voiceover/fill/payong.mp3', choices: [ { text: 'umuulan', class: 'kayumanggi', correct: true }, { text: 'sumisikat', class: 'asul', correct: false }, { text: 'pumapala', class: 'lila', correct: false } ] },
            { img: 'assest/things/walis.png', question: 'Ang walis ay ginagamit sa __', audio: 'voiceover/fill/walis.mp3', choices: [ { text: 'paglilinis', class: 'lila', correct: true }, { text: 'pagluluto', class: 'asul', correct: false }, { text: 'pagsulat', class: 'kayumanggi', correct: false } ] }
        ],
        [ // Level 8
            { img: 'assest/praying.png', question: 'Bago matulog, nagdadasal ang bata sa __',  audio: 'voiceover/fill/bago.mp3', choices: [ { text: 'mesa', class: 'asul', correct: false }, { text: 'kaldero', class: 'kayumanggi', correct: false }, { text: 'diyos', class: 'lila', correct: true } ] },
            { img: 'assest/papa.png', question: 'Ang tatay ni Marta ay nagtatrabaho sa __',  audio: 'voiceover/fill/marta.mp3', choices: [ { text: 'mundo', class: 'lila', correct: false }, { text: 'opisina', class: 'asul', correct: true }, { text: 'palengke', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/writing.png', question: 'Si Maria ay sumulat ng liham gamit ang __',  audio: 'voiceover/fill/maria.mp3', choices: [ { text: 'bola', class: 'asul', correct: false }, { text: 'lapis', class: 'kayumanggi', correct: true }, { text: 'sapatos', class: 'lila', correct: false } ] },
            { img: 'assest/moon.png', question: 'Umiilaw ang buwan sa __', audio: 'voiceover/fill/umiilaw.mp3', choices: [ { text: 'gabi', class: 'asul', correct: true }, { text: 'umaga', class: 'kayumanggi', correct: false }, { text: 'hapon', class: 'lila', correct: false } ] },
            { img: 'assest/flower.png', question: 'Ang bulaklak ay may mabangong__', audio: 'voiceover/fill/bulaklak.mp3', choices: [ { text: 'amoy', class: 'kayumanggi', correct: true }, { text: 'tunog', class: 'asul', correct: false }, { text: 'init', class: 'lila', correct: false } ] },
            { img: 'assest/things/telepono.png', question: 'Ang telepono ay ginagamit para __', audio: 'voiceover/fill/telepono.mp3', choices: [ { text: 'tumawag', class: 'kayumanggi', correct: true }, { text: 'sumayaw', class: 'asul', correct: false }, { text: 'lumangoy', class: 'lila', correct: false } ] },
            { img: 'assest/things/langgam.png', question: 'Ang langgam ay isang uri ng __',  audio: 'voiceover/fill/langgam.mp3', choices: [ { text: 'insekto', class: 'lila', correct: true }, { text: 'gulay', class: 'asul', correct: false }, { text: 'prutas', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/things/jeep.png', question: 'Ang van o jeep ay isang uri ng __', audio: 'voiceover/fill/van o jeep.mp3', choices: [ { text: 'sasakyan', class: 'kayumanggi', correct: true }, { text: 'hayop', class: 'asul', correct: false }, { text: 'gulay', class: 'lila', correct: false } ] },
            { img: 'assest/cloud.png', question: 'Ang ulap ay __ sa langit', audio: 'voiceover/fill/ang ulap.mp3', choices: [ { text: 'pula', class: 'lila', correct: false }, { text: 'dilaw', class: 'asul', correct: false }, { text: 'puti', class: 'kayumanggi', correct: true } ] },
            { img: 'assest/things/zipper.png', question: 'Ang zipper ay ginagamit sa __ ng damit', audio: 'voiceover/fill/zipper.mp3', choices: [ { text: 'pagsara', class: 'lila', correct: true }, { text: 'pagbukas', class: 'asul', correct: false }, { text: 'pagluluto', class: 'kayumanggi', correct: false } ] }
        ],
        [ // Level 9
            { img: 'assest/lolo.png', question: 'Si lolo ay naglalakad gamit ang __', audio: 'voiceover/fill/si lolo.mp3', choices: [ { text: 'tungkod', class: 'asul', correct: true }, { text: 'walis', class: 'lila', correct: false }, { text: 'kutsa', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/rainbow.png', question: 'May __ sa langit tuwing umuulan at umaaaraw', audio: 'voiceover/fill/may.mp3', choices: [ { text: 'buwan', class: 'kayumanggi', correct: false }, { text: 'bahaghari', class: 'lila', correct: true }, { text: 'araw', class: 'asul', correct: false } ] },
            { img: 'assest/studying.png', question: 'Nag-aaral si Mark sa __', audio: 'voiceover/fill/nag-aaral.mp3', choices: [ { text: 'bakuran', class: 'asul', correct: false }, { text: 'palenke', class: 'kayumanggi', correct: false }, { text: 'paaralan', class: 'lila', correct: true } ] },
            { img: 'assest/reading.png', question: 'Si ate ay nagbabasa ng __', audio: 'voiceover/fill/si ate.mp3', choices: [ { text: 'lapis', class: 'kayumanggi', correct: false }, { text: 'aklat', class: 'asul', correct: true }, { text: 'tinapay', class: 'lila', correct: false } ] },
            { img: 'assest/teacher.png', question: 'Ang guro ay nagsusulat sa __', audio: 'voiceover/fill/ang guro.mp3', choices: [ { text: 'pisara', class: 'asul', correct: true }, { text: 'mesa', class: 'kayumanggi', correct: false }, { text: 'upuan', class: 'lila', correct: false } ] },
            { img: 'assest/things/maleta.png', question: 'Ang maleta ay ginagamit sa __', audio: 'voiceover/fill/ang maleta.mp3', choices: [ { text: 'paglalakbay', class: 'kayumanggi', correct: true }, { text: 'pagsayaw', class: 'asul', correct: false }, { text: 'pagluluto', class: 'lila', correct: false } ] },
            { img: 'assest/things/notebook.png', question: 'Sinusulat ko ang leksyon sa __', audio: 'voiceover/fill/sinusulat.mp3', choices: [ { text: 'notebook', class: 'lila', correct: true }, { text: 'bola', class: 'asul', correct: false }, { text: 'ubas', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/things/orasan.png', question: 'Tinitingnan natin ang oras sa __', audio: 'voiceover/fill/tinitingnan.mp3', choices: [ { text: 'orasan', class: 'asul', correct: true }, { text: 'kutsara', class: 'kayumanggi', correct: false }, { text: 'bahaghari', class: 'lila', correct: false } ] },
            { img: 'assest/things/payong.png', question: 'Gumagamit ng payong kapag __', audio: 'voiceover/fill/payong.mp3', choices: [ { text: 'umuulan', class: 'kayumanggi', correct: true }, { text: 'sumisikat', class: 'asul', correct: false }, { text: 'pumapala', class: 'lila', correct: false } ] },
            { img: 'assest/things/walis.png', question: 'Ang walis ay ginagamit sa __', audio: 'voiceover/fill/walis.mp3', choices: [ { text: 'paglilinis', class: 'lila', correct: true }, { text: 'pagluluto', class: 'asul', correct: false }, { text: 'pagsulat', class: 'kayumanggi', correct: false } ] }
        ],
        [ // Level 10
            { img: 'assest/farmer.png', question: 'Si tatay ay nagtatrabaho bilang__',  audio: 'voiceover/fill/nagtatrabaho.mp3', choices: [ { text: 'isda', class: 'kayumanggi', correct: false }, { text: 'magsasaka', class: 'lila', correct: true }, { text: 'ibon', class: 'asul', correct: false } ] },
            { img: 'assest/laba.png', question: 'Si nanay ay naglalaba ng mga __',  audio: 'voiceover/fill/naglalaba.mp3', choices: [ { text: 'pusa', class: 'lila', correct: false }, { text: 'kotse', class: 'kayumanggi', correct: false }, { text: 'damit', class: 'asul', correct: true } ] },
            { img: 'assest/pulis.png', question: 'Ang pulis ay nagbabantay ng __',  audio: 'voiceover/fill/pulis.mp3', choices: [ { text: 'tinapay', class: 'kayumanggi', correct: false }, { text: 'katahimikan', class: 'asul', correct: true }, { text: 'lapis', class: 'lila', correct: false } ] },
            { img: 'assest/doktor.png', question: 'Ang doktor ay nag-aalaga ng mga __', audio: 'voiceover/fill/doktor.mp3', choices: [ { text: 'laruan', class: 'asul', correct: false }, { text: 'isda', class: 'kayumanggi', correct: false }, { text: 'may sakit', class: 'lila', correct: true } ] },
            { img: 'assest/things/manga.png', question: 'Ang mangga ay __ na prutas',  audio: 'voiceover/fill/mangga.mp3', choices: [ { text: 'matamis', class: 'kayumanggi', correct: true }, { text: 'maalat', class: 'asul', correct: false }, { text: 'mahaba', class: 'lila', correct: false } ] },
            { img: 'assest/things/elepante.png', question: 'Ang elepante ay isang malaking __',  audio: 'voiceover/fill/elepante.mp3', choices: [ { text: 'hayop', class: 'kayumanggi', correct: true }, { text: 'laro', class: 'asul', correct: false }, { text: 'plato', class: 'lila', correct: false } ] },
            { img: 'assest/things/gatas.png', question: 'Umiinom ng gatas ang __',  audio: 'voiceover/fill/gatas.mp3', choices: [ { text: 'sanggol', class: 'lila', correct: true }, { text: 'kotse', class: 'asul', correct: false }, { text: 'kandila', class: 'kayumanggi', correct: false } ] },
            { img: 'assest/things/kabayo.png', question: 'Ang kabayo ay ginagamit para sa __',  audio: 'voiceover/fill/kabayo.mp3', choices: [ { text: 'pagmamaneho', class: 'asul', correct: false }, { text: 'sakay', class: 'kayumanggi', correct: true }, { text: 'paghurno', class: 'lila', correct: false } ] },
            { img: 'assest/things/langgam.png', question: 'Ang langgam ay isang uri ng __',  audio: 'voiceover/fill/langgam.mp3', choices: [ { text: 'insekto', class: 'lila', correct: true }, { text: 'gulay', class: 'asul', correct: false }, { text: 'prutas', class: 'kayumanggi', correct: false } ] }
        ]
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
                console.log(`Progress recorded for ${item_key}!`);
            } else {
            console.error("Failed to record progress:", data.message);
        }
    })
    .catch(error => {
        console.error("Error connecting to server:", error);
    });
}
    let lives = 3;
    let score = 0;
    let totalScore = parseInt(sessionStorage.getItem(GAME_KEY + '_totalScore') || '0', 10);
    let totalStars = parseInt(sessionStorage.getItem(GAME_KEY + '_totalStars') || '0', 10);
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
    function updateHeartsUI() {
        const heartStr = '❤️'.repeat(lives) + '🖤'.repeat(3 - lives);
        document.getElementById('heartsDisplay').textContent = heartStr;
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
            <a href="minigames.php" style="color: #000000ff; font-weight: 700; text-decoration: none; font-size: 1.1rem; ">⬅ Back to Mini-Games</a>
        </div>
        `;

       

        // Helper to save level stars when a level is completed.
        // Other parts of the code (showLevelComplete) send score to server,
        // but this client-side helper stores earned stars per level locally so the selection UI can show them.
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
        if (currentQuestion >= questionOrder.length) {
            showLevelComplete();
            return;
        }
        updateLevelIndicator();
        const q = levels[currentLevel][questionOrder[currentQuestion]];
        if (q.audio) {
            questionAudio.src = q.audio;
            questionAudio.load(); // Ensure the audio source is set and ready
            questionAudio.play().catch(e => {
                console.warn("Autoplay blocked for question audio. Waiting for user interaction.", e);
            });
        }
    
        
        document.getElementById('gameQuestion').textContent = q.question;
        document.getElementById('questionImage').src = q.img ? q.img : "assest/fill_blank/default.png";
        document.getElementById('gameQuestion').textContent = q.question;
        document.getElementById('questionImage').src = q.img ? q.img : "assest/fill_blank/default.png";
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
            btn.onclick = () => selectAnswer(choice, btn, choices);
            answerRow.appendChild(btn);
        });
        // MODIFIED: Ensure top bar score is always the running total here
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
    
    // START OF ADDED CODE: Incorrect Answer Voiceover
    const wrongAudio = new Audio('voiceover/mali.aac'); // Assuming 'voiceover/try_again.aac' for the incorrect sound
    wrongAudio.preload = 'auto';
    wrongAudio.volume = 0.9;
    // END OF ADDED CODE

    let questionAudio = new Audio();
    questionAudio.volume = 0.9;
    questionAudio.preload = 'auto';

    function nextQuestionFlow() {
        currentQuestion++;
        // Check if there are more questions or if the level is complete
        if (currentQuestion < questionOrder.length) {
            renderQuestion();
        } else {
            renderQuestion(); 
        }
    }


    function selectAnswer(choice, btn, choices) {
        questionAudio.pause();
        questionAudio.currentTime = 0;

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
            lives--; // Deduct life
            updateHeartsUI();
            try {
                wrongAudio.currentTime = 0;
                wrongAudio.play().catch(()=>{ /* autoplay blocked - ignore */ });
            } catch (e) { /* ignore */ }
            // END OF MODIFIED CODE
        }
        if (choice.correct) {
            score += 10;
        } else {
            score = Math.max(0, score);
           
        }
        // Always display the running total (session total) in the top bar
        const lbl = document.getElementById('scoreLabel');
        // MODIFIED LINE: Update score label with running total
        if (lbl) lbl.textContent = 'Score: ' + (totalScore + score); 
        // Disable all buttons after answer
        choices.forEach((c, idx) => {
            const el = document.getElementById('btn' + idx);
            if (el) el.disabled = true;
        });
        
        if (lives <= 0) {
                setTimeout(() => showGameOverModal(), 500);
            } else if (!choice.correct) {
                // Reveal the correct answer when wrong is selected
                setTimeout(() => {
                    revealCorrectAnswerFillBlank(choices);
                }, 1200);
            } else {
                // Allow them to try again or move on? 
                // Requirement: "restart level if 0 hearts", so we usually move to next question if lives > 0
                setTimeout(() => {
                    currentQuestion++;
                    renderQuestion();
                }, 1200);
            }
    }
    
    function revealCorrectAnswerFillBlank(choices) {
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
            renderQuestion();
        }, 2000);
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

    function showLevelComplete() {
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
    
    const itemKey = `fill_in_the_blank_level_${currentLevel + 1}`;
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
        score = 0;
        currentQuestion = 0;
        questionOrder = Array.from({length: levels[currentLevel].length}, (_, i) => i);
        shuffle(questionOrder);
        questionOrder = questionOrder.slice(0, 5);
        
        document.querySelector('.container').innerHTML = `
            <div class="top-bar">
                <button class="home-btn" onclick="window.location.href='dashboard1.php'"><img src="assest/home.png"></button>
                <div class="level-label" id="levelLabel">Antas: ${currentLevel + 1}</div>
                <div id="heartsDisplay" class="hearts-container"></div>
                <div class="score-label" id="scoreLabel">Score: ${totalScore}</div>
            </div>
            <div class="game-question" id="gameQuestion"></div>
            <div class="question-image-container">
                <img id="questionImage" class="question-image" src="assest/doktor.png" alt="Question Image">
            </div>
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
                    try { sessionStorage.setItem(GAME_KEY + '_totalScore', '0'); } catch (e) {}
                    try { sessionStorage.setItem(GAME_KEY + '_totalStars', '0'); } catch (e) {}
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