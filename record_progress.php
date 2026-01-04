<?php
session_start();
require_once 'db.php'; 

if (!isset($_SESSION['username'])) {
    http_response_code(401); // Unauthorized
    exit(json_encode(['success' => false, 'message' => 'User not logged in.']));
}

$username = $_SESSION['username'];
$category = $_POST['category'] ?? ''; 
$item_key = $_POST['item_key'] ?? ''; 
// NEW: Get score and stars from the POST data
$score = (int)($_POST['score'] ?? 0);
$stars = (int)($_POST['stars'] ?? 0); 

if (empty($category) || empty($item_key)) { 
    http_response_code(400); // Bad Request
    exit(json_encode(['success' => false, 'message' => 'Missing parameters.']));
}

try {
    $pdo->beginTransaction();
    
    // 1. Record/Check Level Completion (Only runs if the item is not yet in the table)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM player_completed_items WHERE username = ? AND item_key = ?");
    $stmt->execute([$username, $item_key]); 
    
    if ($stmt->fetchColumn() == 0) {
        $stmt = $pdo->prepare("INSERT INTO player_completed_items (username, item_type, item_key) VALUES (?, ?, ?)");
        $stmt->execute([$username, $category, $item_key]); 
        
        // Update aggregated progress (games_completed count)
        $update_query = "
            INSERT INTO player_progress (username, {$category}_completed, stories_completed, games_completed) 
            VALUES (?, 1, 0, 0) 
            ON DUPLICATE KEY UPDATE 
            {$category}_completed = (
                SELECT COUNT(DISTINCT item_key) 
                FROM player_completed_items 
                WHERE username = ? AND item_type = ?
            )
        ";
        $stmt = $pdo->prepare($update_query);
        $stmt->execute([$username, $username, $category]);
    }
    
    // 2. ⭐ NEW: Save/Update High Score and Stars
    // This logic ensures only the highest score/stars are kept for the level.
    if ($category === 'games' && $score >= 0) {
        $save_score_query = "
            INSERT INTO picture_match_scores (username, item_key, score, stars)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
            score = GREATEST(score, VALUES(score)),
            stars = GREATEST(stars, VALUES(stars))
        ";
        $stmt_score = $pdo->prepare($save_score_query);
        $stmt_score->execute([$username, $item_key, $score, $stars]);
    }

    $pdo->commit();
    echo json_encode(['success' => true]);

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Progress Record Error: " . $e->getMessage());
    http_response_code(500);
    exit(json_encode(['success' => false, 'message' => 'Server error during save.']));
}
?>