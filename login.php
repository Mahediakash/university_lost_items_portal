<?php
global $pdo;
session_start();
require 'config/db.php';
$message = '';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        // পুরো user array session এ রাখুন
        $_SESSION['user'] = $user;

        header("Location: index.php");
        exit;
    } else {
        $message = "❌ Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="logbody">
<div class="login-container">
    <div class="login-card">
        <h2>Student Login</h2>
        <?php if(!empty($message)): ?>
            <p class="login-error"><?= $message ?></p>
        <?php endif; ?>

        <form method="POST" class="login-form">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <p class="signup-text">No account? <a href="register.php">Register here</a></p>
    </div>
</div>
</body>
</html>

