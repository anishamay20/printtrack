<?php
include 'db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) { echo json_encode(["success" => false, "message" => "No data received"]); exit; }

$firstname = $conn->real_escape_string($data['firstname']);
$middlename = $conn->real_escape_string($data['middlename']);
$lastname = $conn->real_escape_string($data['lastname']);
$shopname = $conn->real_escape_string($data['shopname']);
$username = $conn->real_escape_string($data['username']);
$email = $conn->real_escape_string($data['email']);
$phone = $conn->real_escape_string($data['phone']);
$role = $conn->real_escape_string($data['role']);
// HASH THE PASSWORD FOR SECURITY
$password = password_hash($data['password'], PASSWORD_DEFAULT);

$check = $conn->query("SELECT id FROM users WHERE username='$username' OR email='$email'");
if ($check->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "USERNAME OR EMAIL TAKEN"]); exit;
}

$sql = "INSERT INTO users (firstname, middlename, lastname, shopname, username, email, phone, role, password) 
        VALUES ('$firstname', '$middlename', '$lastname', '$shopname', '$username', '$email', '$phone', '$role', '$password')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Error: " . $conn->error]);
}
$conn->close();
?>