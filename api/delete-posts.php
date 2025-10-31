<?php
include 'config.php';

$input = json_decode(file_get_contents("php://input"), true);

$post_id = intval($input['post_id']);
$user_id = intval($input['user_id']);

// Verify user owns the post
$stmt = $conn->prepare("SELECT id FROM posts WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $post_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $delete = $conn->query("DELETE FROM posts WHERE id=$post_id");
    if ($delete) {
        echo json_encode(['success' => true, 'message' => 'Post deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting post']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
}
$stmt->close();
?>