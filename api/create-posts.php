<?php
include 'config.php';

$input = json_decode(file_get_contents("php://input"), true);

$user_id = intval($input['user_id']);
$content = $conn->real_escape_string($input['content']);

// Validate input
if (empty($content) || $user_id <= 0) {
    die(json_encode(['success' => false, 'message' => 'Invalid input']));
}

if (strlen($content) > 5000) {
    die(json_encode(['success' => false, 'message' => 'Post content too long']));
}

// Use prepared statement
$stmt = $conn->prepare("INSERT INTO posts (user_id, content) VALUES (?, ?)");
$stmt->bind_param("is", $user_id, $content);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Post created']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to create post']);
}
$stmt->close();
?>