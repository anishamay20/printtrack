<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$id = $conn->real_escape_string($data['username']);
$pw = $data['password'];

$sql = "SELECT * FROM users WHERE username='$id' OR email='$id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    // VERIFY THE HASHED PASSWORD
    if (password_verify($pw, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['shopname'] = $user['shopname'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['firstname'] = $user['firstname'];
        $_SESSION['lastname'] = $user['lastname'];
        
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "INVALID USERNAME OR PASSWORD"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "INVALID USERNAME OR PASSWORD"]);
}
$conn->close();
?>