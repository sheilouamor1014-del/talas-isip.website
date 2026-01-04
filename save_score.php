<?php
session_start();
require_once 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit();
}

$username = $_SESSION['username'];
$stars = isset($_POST['stars']) ? intval($_POST['stars']) : 0;
$score = isset($_POST['score']) ? intval($_POST['score']) : 0;

try {
    $sql = "INSERT INTO picture_match_scores (username, stars, score) VALUES (?, ?, ?) 
            ON DUPLICATE KEY UPDATE stars = stars + VALUES(stars), score = score + VALUES(score)";
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([$username, $stars, $score]);
    if ($result) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'DB error']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>