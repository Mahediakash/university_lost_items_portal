<?php
session_start();
require 'config/db.php';

$error = ''; // Default error

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST['student_id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE student_id=? OR email=?");
        $check->execute([$student_id, $email]);

        if ($check->rowCount() > 0) {
            $error = "Student ID or Email already exists!";
        } else {
            $profile_img = null;
            if (!empty($_FILES['profile_img']['name'])) {
                $targetDir = "uploads/profile/";
                if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

                $fileName = uniqid() . "_" . basename($_FILES['profile_img']['name']);
                $targetFile = $targetDir . $fileName;

                if (move_uploaded_file($_FILES['profile_img']['tmp_name'], $targetFile)) {
                    $profile_img = $fileName;
                }
            }

            $stmt = $pdo->prepare("INSERT INTO users (student_id, name, email, phone, password, profile_img, role)VALUES (?, ?, ?, ?, ?, ?, 'student')");
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $stmt->execute([$student_id, $name, $email, $phone, $hashedPassword, $profile_img]);

            $_SESSION['success'] = "Registration successful! You can login now.";
            header("Location: login.php");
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
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="logbody">
<div class="register-container">
    <div class="login-card">
        <h2>Student Registration</h2>
        <?php if (!empty($error)): ?>
            <p style="color:red;"><?= $error ?></p>
        <?php endif; ?>
        <form class="login-form" method="post" action="register.php" enctype="multipart/form-data">
            <input type="text" name="student_id" placeholder="Student ID" required>
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="Phone" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <label>Profile Image:</label>
            <input type="file" name="profile_img" accept="image/*">
            <button class="btn-login" type="submit">Register</button>
        </form>
        <p class="signup-text">Already registered? <a href="login.php">Login here</a></p>
    </div>
</div>
</body>
</html>
