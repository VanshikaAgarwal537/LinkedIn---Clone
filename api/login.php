<?php
include 'config.php';

$input = json_decode(file_get_contents("php://input"), true);

$email = $conn->real_escape_string($input['email']);
$password = $input['password'];

// Validate input
if (empty($email) || empty($password)) {
    die(json_encode(['success' => false, 'message' => 'Email and password required']));
}

// Use prepared statement for security
$stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_name'] = $row['name'];
        echo json_encode([
            'success' => true,
            'message' => 'Login successful',
            'user' => [
                'id' => $row['id'],
                'name' => $row['name'],
                'email' => $row['email']
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid password']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'User not found']);
}
$stmt->close();
?>