<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: register.php");
    exit();
}
$username = $_SESSION['username'];

require_once 'db.php'; 

$leksyon_total = 4;
$stories_total = 5;
$games_total = 40;

$leksyon_completed = 0;
$stories_completed = 0;
$games_completed = 0;

function tryCountCompleted($pdo, $username, $types) {
    foreach ((array)$types as $t) {
        try {
            $stmt = $pdo->prepare("SELECT COUNT(DISTINCT item_key) FROM player_completed_items WHERE username = ? AND item_type = ?");
            $stmt->execute([$username, $t]);
            $cnt = (int)$stmt->fetchColumn();
            if ($cnt > 0) return $cnt;
        } catch (Exception $e) {
            
        }
    }
    return 0;
}

if (isset($username)) {
    try {
        $leksyon_completed = tryCountCompleted($pdo, $username, ['leksyon', 'lesson', 'lessons']);
        $stories_completed = tryCountCompleted($pdo, $username, ['maikling_kwento', 'stories', 'story', 'stories']);
        $games_completed = tryCountCompleted($pdo, $username, ['mga_laro', 'games', 'game', 'minigames']);

        // If none found in detailed history, try aggregated player_progress table as a fallback
        if ($leksyon_completed === 0 || $stories_completed === 0 || $games_completed === 0) {
            $stmt = $pdo->prepare("SELECT leksyon_completed, stories_completed, games_completed FROM player_progress WHERE username = ?");
            $stmt->execute([$username]);
            if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                if ($leksyon_completed === 0 && isset($row['leksyon_completed'])) $leksyon_completed = (int)$row['leksyon_completed'];
                if ($stories_completed === 0 && isset($row['stories_completed'])) $stories_completed = (int)$row['stories_completed'];
                if ($games_completed === 0 && isset($row['games_completed'])) $games_completed = (int)$row['games_completed'];
            }
        }
    } catch (PDOException $e) {
        // Log and continue with defaults (0)
        error_log("Progress fetch error: " . $e->getMessage());
    }
}

// Calculate percentage completion (safe division)
$leksyon_percent = ($leksyon_total > 0) ? round(($leksyon_completed / $leksyon_total) * 100) : 0;
$stories_percent = ($stories_total > 0) ? round(($stories_completed / $stories_total) * 100) : 0;
$games_percent = ($games_total > 0) ? round(($games_completed / $games_total) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="assest/logo.png" type="image/png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Talas-Isip</title>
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
            width: 100%; /* Changed from 100vw */
            min-height: 100vh; /* Changed from 100vh */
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
            width:100%; /* Changed from 100vw */
            height:100vh;
            object-fit:cover;
            z-index:0;
            pointer-events:none;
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
        /* General scene element styles */
        .buyak, .buyak1, .tree, .tree2, .animated-picture1, .animated-picture2, .animated-picture3, .birds, .character {
            pointer-events: none;
            max-width: none; /* Allow flexible scaling */
            height: auto; /* Maintain aspect ratio */
        }
        .buyak {
            position: absolute;
            right: 11vh;
            width: 300px;
            height: 160px;
            background: none;
            bottom: 15vh;
            z-index: 3; /* bring buyak in front of the tree */
        }
        .buyak1 {
            position: absolute;
            right: 25vh;
            width: 300px;
            height: 180px;
            background: none;
            bottom: 15vh;
            z-index: 3; /* bring buyak in front of the tree */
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
            animation: sway 6s ease-in-out infinite;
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
        .character {
            position: absolute;
            bottom: 28vh;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2;
            width: 340px;
            height: 220px;
        }
        .dashboard-container {
            position: relative;
            z-index: 3;
            width: 100%;
            max-width: 113vh;
            margin: auto;
            background: transparent;
            border-radius: 20px;
            padding: 10px 10px 10px 10px;
            text-align: center;
            box-shadow: none;
            overflow-y: auto;
        }
        .dashboard-title img {
            width: 220px;
            max-width: 90vw;
            height: auto;
            display: block;
            margin: 0 auto;
        }
        .dashboard-title {
            font-size: 2rem;
            font-weight: 900;
            color: #3B82F6;
            margin-bottom: 5px;
            font-family: 'Baloo 2', cursive;
        }
        .dashboard-desc {
            font-size: 1.1rem;
            color: #000000ff;
            margin-bottom: 10px;
        }
        .widgets-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 8px;
            align-items: center;
        }
        .widget-card {
            border-radius: 18px;
            padding: 10px;
            transition: transform 0.2s ease-in-out;
            align-items: center;
            animation: breathe 2.5s ease-in-out infinite;
        }
        .widget-card.red {
            border-radius: 18px;
            padding: 10px;
            transition: transform 0.2s ease-in-out;
            align-items: stretch;
            animation: breathe 2.5s ease-in-out infinite;
            align-items: center;
        }
        .widget-card.yellow {
           border-radius: 18px;
            padding: 10px;
            transition: transform 0.2s ease-in-out;
            align-items: stretch;
            animation: breathe 2.5s ease-in-out infinite;
            align-items: center;
        }
        @keyframes breathe {
            0% { transform: scale(1);}
            50% { transform: scale(1.04);}
            100% { transform: scale(1);}
        }
        .widget-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }
        .widget-header h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #22C55E;
        }
        .widget-header .text-red-700 { color: #F43F5E; }
        .widget-header .text-yellow-700 { color: #FBBF24; }
        .widget-header span {
            font-size: 1.05rem;
            font-weight: 800;
        }
        .widget-header .text-green-500 { color: #4ADE80; }
        .widget-header .text-red-500 { color: #F87171; }
        .widget-header .text-yellow-500 { color: #FBBF24; }
        .widget-value {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 6px;
            color: #22C55E;
        }
        .widget-value.text-red-900 { color: #F43F5E; }
        .widget-value.text-yellow-900 { color: #FBBF24; }
        .widget-description {
            color: #4B5563;
            font-size: 0.95rem;
            margin-top: 6px;
        }
        .activity-list {
            list-style: none;
            padding: 0;
        }
        .activity-list li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            border-top: 1px solid #E9D5FF;
            font-size: 0.95rem;
        }
        .activity-list li:first-child {
            border-top: none;
        }
        .activity-item-text {
            color: #4C1D95;
            font-size: 1rem;
        }
        .activity-item-time {
            color: #A855F7;
            font-size: 0.85rem;
        }
        
        /* --- Responsive Scene Styles for Mobile (max-width 768px) --- */
        @media (max-width: 768px) {
            /* Hide animated clouds on small screens to reduce clutter/cpu usage */
            .animated-picture1, .animated-picture2, .animated-picture3 {
                display: none;
            }
            .birds {
                right: 5vw; /* Adjusted to viewport width */
                width: 250px; /* Reduced size */
                top: 20px;
            }
            .ground {
                height: 35vh; /* Slightly reduced ground height */
                border-top-left-radius: 40px;
                border-top-right-radius: 40px;
            }
            .buyak {
                right: 0; /* Move closer to the edge */
                width: 150px; /* Reduced size */
                height: 80px;
                bottom: 12vh; /* Adjusted position */
            }
            .buyak1 {
                right: 5vw; /* Adjusted to viewport width */
                width: 150px; /* Reduced size */
                height: 90px;
                bottom: 10vh; /* Adjusted position */
            }
            .tree {
                left: -80px; /* Shift mostly off-screen to the left */
                width: 300px; /* Reduced size */
                height: 240px;
                bottom: 5vh; /* Adjusted position */
            }
            .tree2 {
                right: -80px; /* Shift mostly off-screen to the right */
                width: 350px; /* Reduced size */
                height: 450px;
                bottom: 5vh; /* Adjusted position */
            }
            .character {
                bottom: 20vh; /* Adjusted position to sit correctly on the smaller ground */
                width: 200px; /* Reduced size */
                height: 130px;
            }
        }
        
        /* Responsive styles for general dashboard content */
        @media (max-width: 900px) {
            .dashboard-container {
                max-width: 98vw;
                padding: 8px;
            }
            .dashboard-title img {
                width: 180px;
            }
        }
        @media (max-width: 600px) {
            .dashboard-container {
                max-width: 100vw;
                padding: 4px;
                top: 0;
            }
            .dashboard-title img {
                width: 120px;
            }
            .dashboard-title {
                font-size: 1.2rem;
            }
            .dashboard-desc {
                font-size: 0.95rem;
            }
            .widgets-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            .widget-card {
                padding: 10px;
                font-size: 0.95rem;
            }
            .recent-activity {
                padding: 10px;
            }
            .recent-activity h3 {
                font-size: 1rem;
            }
            .activity-list li {
                font-size: 0.85rem;
            }
            /* Character size adjusted in 768px media query, but keeping this one for safety */
            /* .character {
                width: 120px;
                height: 80px;
            } */
        }
        @media (max-width: 400px) {
            .dashboard-title img {
                width: 80px;
            }
            .dashboard-title {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <<div class="scene-bg">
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

    <div class="dashboard-container">
        <div class="dashboard-title">
            <img src="assest/talas-isip.gif" alt="Talas-Isip" loading="lazy" decoding="async">
        </div>
        <div class="dashboard-desc">Welcome, <?= htmlspecialchars($username) ?>!</div>
        <?php
        require_once 'db.php';
        $pmatchStars = 0;
        $pmatchScore = 0;
        if (isset($username)) {
            $stmt = $pdo->prepare("SELECT stars, score FROM picture_match_scores WHERE username = ?");
            $stmt->execute([$username]);
            if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $pmatchStars = $row['stars'];
                $pmatchScore = $row['score'];
            }
        }
        ?>
        
        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 16px; margin-bottom: 24px;">
            <div style="background: linear-gradient(135deg, #FDE68A 0%, #A7F3D0 100%); border-radius: 18px; box-shadow: 0 4px 12px rgba(251,191,36,0.10); padding: 18px 18px; min-width: 160px; text-align: center;">
                <div style="font-size: 1.5rem; font-weight: 900; color: #FBBF24;">⭐</div>
                <div style="font-size: 1.2rem; font-weight: 700, color: #4B5563;">Stars Collected</div>
                <div id="pmatchStars" style="font-size: 1.3rem; font-weight: 900; color: #22C55E; margin-top: 6px;">
                    <?php echo $pmatchStars; ?>
                </div>
            </div>
            <div style="background: linear-gradient(135deg, #A7F3D0 0%, #E9D5FF 100%); border-radius: 18px; box-shadow: 0 4px 12px rgba(167,243,208,0.10); padding: 18px 18px; min-width: 160px; text-align: center;">
                <div style="font-size: 1.5rem; font-weight: 900; color: #A855F7;">🎯</div>
                <div style="font-size: 1.2rem; font-weight: 700, color: #4B5563;">Total Score</div>
                <div id="pmatchScore" style="font-size: 1.3rem; font-weight: 900; color: #3B82F6; margin-top: 6px;">
                    <?php echo $pmatchScore; ?>
                </div>
            </div>
        </div>
        <div style="margin-bottom: 10px;">
            <div style="font-size: 1.5rem; font-weight: 700; color: #4B5563; margin-bottom: 0px;">Progress Tracker</div>
            <div style="background: #f0fff405; border-radius: 12px; padding: 12px 12px; box-shadow: 0 2px 8px rgba(236, 253, 245, 0.02);">
                <div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 16px;">
                    <div style="flex: 1; min-width: 250px;">
                        <div style="font-size: 1.5rem; color: #22C55E; font-weight: 700; margin-bottom: 4px;">Leksyon</div>
                        <div style="background: #A7F3D0; border-radius: 8px; height: 12px; width: 100%;">
                            <div style="background: linear-gradient(90deg, #FBBF24 0%, #22C55E 100%); height: 100%; border-radius: 8px; width: <?php echo $leksyon_percent; ?>%;"></div>
                        </div>
                        <div style="font-size: 1.2rem; color: #000000ff; margin-top: 4px; font-weight: 600;">
                            <?php echo "{$leksyon_percent}% "; ?>
                        </div>
                    </div>
                    <div style="flex: 1; min-width: 250px;">
                        <div style="font-size: 1.5rem; color: #F43F5E; font-weight: 700; margin-bottom: 4px;">Maikling Kwento</div>
                        <div style="background: #FCA5A5; border-radius: 8px; height: 12px; width: 100%;">
                            <div style="background: linear-gradient(90deg, #A855F7 0%, #F43F5E 100%); height: 100%; border-radius: 8px; width: <?php echo $stories_percent; ?>%;"></div>
                        </div>
                        <div style="font-size: 1.2rem; color: #000000ff; margin-top: 4px; font-weight: 600;">
                            <?php echo "{$stories_percent}% "; ?>
                        </div>
                    </div>
                    <div style="flex: 1; min-width: 250px;">
                        <div style="font-size: 1.5rem; color: #FBBF24; font-weight: 700; margin-bottom: 4px;">Mga Laro</div>
                        <div style="background: #FEF9C3; border-radius: 8px; height: 12px; width: 100%;">
                            <div style="background: linear-gradient(90deg, #3B82F6 0%, #FBBF24 100%); height: 100%; border-radius: 8px; width: <?php echo $games_percent; ?>%;"></div>
                        </div>
                        <div style="font-size: 1.2rem; color: #000000ff; margin-top: 4px; font-weight: 600;">
                            <?php echo "{$games_percent}% "; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="widgets-grid">
            <a href="lessons.php" class="widget-link" style="text-decoration:none;">
                <div class="widget-card">
                    <img src="assest/leksyon.png" alt="Lessons" style="width:260px; height:220px; margin-bottom:0px; align-items: center;">
                </div>
            </a>
            <a href="stories.php" class="widget-link" style="text-decoration:none;">
                <div class="widget-card red">
                    <img src="assest/maikling.png" alt="Lessons" style="width:260px; height:225px; margin-bottom:0px; align-items: center;">
                </div>
            </a>
            <a href="minigames.php" class="widget-link" style="text-decoration:none;">
                <div class="widget-card yellow">
                    <img src="assest/laro.png" alt="Lessons" style="width:260px; height:220px; margin-bottom:0px; align-items: center;">
                </div>
            </a>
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