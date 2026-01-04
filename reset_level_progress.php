<?php
session_start();
require_once 'db.php'; 

if (!isset($_SESSION['username'])) {
    http_response_code(401); 
    exit(json_encode(['success' => false, 'message' => 'User not logged in.']));
}

$username = $_SESSION['username'];
$game_key = $_POST['game_key'] ?? ''; 
$level_number = $_POST['level_number'] ?? ''; 

if (empty($game_key) || empty($level_number)) { 
    http_response_code(400); 
    exit(json_encode(['success' => false, 'message' => 'Missing game_key or level_number parameter.']));
}

$item_key = "{$game_key}_level_{$level_number}";
$category = 'games'; 

try {
    $pdo->beginTransaction();

    // 1. DELETE the completion record (Fixes dashboard progress count)
    $stmt = $pdo->prepare("DELETE FROM player_completed_items WHERE username = ? AND item_key = ? AND item_type = ?");
    $stmt->execute([$username, $item_key, $category]); 

    // 2. ⭐ DELETE the score and stars for this specific level (Fixes score/star display)
    // IMPORTANT: IF YOUR TABLE NAME IS DIFFERENT, YOU MUST CHANGE 'player_game_scores' BELOW!
    $stmt = $pdo->prepare("DELETE FROM picture_match_scores WHERE username = ? AND item_key = ?");
    $stmt->execute([$username, $item_key]); 
    // This is the line that resets the score/stars to zero when replaying.

    // 3. Recalculate the total games completed
    $update_query = "
        INSERT INTO player_progress (username, games_completed) 
        VALUES (?, 0) 
        ON DUPLICATE KEY UPDATE 
        games_completed = (
            SELECT COUNT(DISTINCT item_key) 
            FROM player_completed_items 
            WHERE username = ? AND item_type = '{$category}' 
        )
    ";
    $stmt = $pdo->prepare($update_query);
    $stmt->execute([$username, $username]);

    $pdo->commit();

    echo json_encode(['success' => true]);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Progress Reset PDO Error: " . $e->getMessage()); 
    http_response_code(500); 
    exit(json_encode(['success' => false, 'message' => 'Database error during reset. Check server logs for details.']));
} catch (Exception $e) {
    http_response_code(500);
    exit(json_encode(['success' => false, 'message' => 'An unexpected server error occurred.']));
}
?>