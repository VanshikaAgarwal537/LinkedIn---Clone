<?php
include 'config.php';

$input = json_decode(file_get_contents("php://input"), true);

$name = $conn->real_escape_string($input['name']);
$email = $conn->real_escape_string($input['email']);
$password = password_hash($input['password'], PASSWORD_DEFAULT);

// Validate input
if (empty($name) || empty($email) || empty($input['password'])) {
    die(json_encode(['success' => false, 'message' => 'All fields are required']));
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die(json_encode(['success' => false, 'message' => 'Invalid email format']));
}

if (strlen($input['password']) < 6) {
    die(json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']));
}

// Check if email exists
$check = $conn->query("SELECT id FROM users WHERE email='$email'");
if ($check->num_rows > 0) {
    die(json_encode(['success' => false, 'message' => 'Email already registered']));
}

// Insert user
if ($conn->query("INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')")) {
    echo json_encode(['success' => true, 'message' => 'Signup successful']);
} else {
    echo json_encode(['success' => false, 'message' => 'Signup failed']);
}
?>