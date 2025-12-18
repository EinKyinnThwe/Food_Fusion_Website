<?php
session_start();
require_once 'include/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'User not logged in']);
    exit;
}

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postId = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);

    if ($postId) {
        try {
            // Check if user already liked the post
            $stmt = $pdo->prepare("SELECT * FROM post_likes WHERE post_id = ? AND user_id = ?");
            $stmt->execute([$postId, $userId]);
            $liked = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($liked) {
                // Unlike the post
                $stmt = $pdo->prepare("DELETE FROM post_likes WHERE post_id = ? AND user_id = ?");
                $stmt->execute([$postId, $userId]);
                $liked = false;
            } else {
                // Like the post
                $stmt = $pdo->prepare("INSERT INTO post_likes (post_id, user_id) VALUES (?, ?)");
                $stmt->execute([$postId, $userId]);
                $liked = true;
            }

            // Get total likes
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM post_likes WHERE post_id = ?");
            $stmt->execute([$postId]);
            $likes = $stmt->fetchColumn();

            echo json_encode(['success' => true, 'likes' => $likes, 'liked' => $liked]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid post ID']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}
?>