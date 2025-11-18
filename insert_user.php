<?php
$host = "localhost";
$user = "root";     
$pass = "";         
$db   = "watch_gallery"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// User data
$username = "admin";
$email = "admin@example.com";
$password_plain = "123456";  // normal password jo user ko chahiye
$role = "admin";

// Password hash
$hashed = password_hash($password_plain, PASSWORD_BCRYPT);

// Insert query
$stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $username, $email, $hashed, $role);

if ($stmt->execute()) {
    echo "User inserted successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
