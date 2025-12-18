<?php
session_start();
include 'include/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=community.php");
    exit;
}

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postId = filter_input(INPUT_POST, 'postid', FILTER_VALIDATE_INT);
    $comment = filter_input(INPUT_POST, 'comment', FILTER_SANITIZE_STRING);

    if ($postId && $comment) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO comments (postid, userid, comment, created_at)
                VALUES (?, ?, ?, NOW())
            ");
            $stmt->execute([$postId, $userId, $comment]);

            $commentId = $pdo->lastInsertId();
            $stmt = $pdo->prepare("
                SELECT c.id, c.comment, c.created_at, u.first_name, u.last_name
                FROM comments c
                JOIN users u ON c.userid = u.id
                WHERE c.id = ?
            ");
            $stmt->execute([$commentId]);
            $comment = $stmt->fetch(PDO::FETCH_ASSOC);

            echo json_encode(['success' => true, 'comment' => $comment]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid or incomplete input data']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}
?>