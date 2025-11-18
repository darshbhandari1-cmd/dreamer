<?php
session_start();
include 'conn.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $message = "Passwords do not match.";
    } else {
        $check = $conn->query("SELECT id FROM users WHERE email='$email'");
        if ($check->num_rows > 0) {
            $message = "Email already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $conn->query("INSERT INTO users (email, password) VALUES ('$email', '$hash')");
            $_SESSION['user_email'] = $email;
            header('Location: login.php');
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #ff9a9e, #fad0c4);
        margin: 0;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .register-box {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        width: 100%;
        max-width: 370px;
        text-align: center;
    }

    .register-box h2 {
        margin-bottom: 20px;
        color: #333;
    }

    .register-box input {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
    }

    .register-box button {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 8px;
        background: #ff758c;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }
    .register-box button:hover {
        background: #e94e77;
    }

    .register-box a {
        display: block;
        margin-top: 15px;
        text-decoration: none;
        color: #ff758c;
        font-weight: bold;
    }
    .register-box a:hover {
        text-decoration: underline;
    }

    .message {
        color: red;
        margin-bottom: 15px;
    }
</style>
</head>
<body>

<div class="register-box">
    <h2>Create Account</h2>
    <?= $message ? "<p class='message'>$message</p>" : '' ?>
    <form method="post">
        <input type="username" name ="username" placeholder="Username" required > 
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit">Register</button>
    </form>
    <a href="login.php">Already have an account? Login</a>
    <a href="index.php" class="home-button">← Back to Home</a>
</div>

</body>
</html>
