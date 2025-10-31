<?php
include 'config.php';

$query = "
    SELECT posts.id, posts.user_id, posts.content, posts.created_at, users.name, users.email
    FROM posts
    JOIN users ON posts.user_id = users.id
    ORDER BY posts.id DESC
    LIMIT 50
";

$result = $conn->query($query);
$posts = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $posts[] = [
            'id' => $row['id'],
            'user_id' => $row['user_id'],
            'name' => htmlspecialchars($row['name']),
            'email' => htmlspecialchars($row['email']),
            'content' => htmlspecialchars($row['content']),
            'created_at' => date('M d, Y h:i A', strtotime($row['created_at']))
        ];
    }
}

echo json_encode(['success' => true, 'posts' => $posts]);
?>
