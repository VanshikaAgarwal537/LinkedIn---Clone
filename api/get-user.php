<?php
include 'config.php';

$input = json_decode(file_get_contents("php://input"), true);

$user_id = intval($input['user_id']);
$post_id = intval($input['post_id']);

// Validate input
if ($user_id <= 0 || $post_id <= 0) {
    die(json_encode(['success' => false, 'message' => 'Invalid input']));
}

// Check if user already liked this post
$check = $conn->query("SELECT id FROM likes WHERE user_id=$user_id AND post_id=$post_id");

if ($check->num_rows > 0) {
    // Unlike
    $conn->query("DELETE FROM likes WHERE user_id=$user_id AND post_id=$post_id");
    echo json_encode(['success' => true, 'message' => 'Post unliked', 'liked' => false]);
} else {
    // Like
    $stmt = $conn->prepare("INSERT INTO likes (user_id, post_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $post_id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Post liked', 'liked' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error liking post']);
    }
    $stmt->close();
}
?>