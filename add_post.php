<?php
session_start();
require_once 'include/config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$userId = $_SESSION['user_id'];

$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$image = $_FILES['image'] ?? null;

if (empty($title) || empty($description)) {
    echo json_encode(['success' => false, 'error' => 'Title and description are required']);
    exit;
}

try {
    $imageUrl = null;
    if ($image && $image['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        $imageName = uniqid() . '.' . pathinfo($image['name'], PATHINFO_EXTENSION);
        $imagePath = $uploadDir . $imageName;
        if (move_uploaded_file($image['tmp_name'], $imagePath)) {
            $imageUrl = $imagePath;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO community_posts (userid, title, description, image_url, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$userId, $title, $description, $imageUrl]);
    $postId = $pdo->lastInsertId();

    $stmt = $pdo->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'post' => [
            'id' => $postId,
            'title' => $title,
            'description' => $description,
            'image_url' => $imageUrl,
            'created_at' => date('Y-m-d H:i:s'),
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name']
        ]
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
?>