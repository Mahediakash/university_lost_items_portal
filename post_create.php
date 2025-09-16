<?php
session_start();
require 'config/db.php';

// If user not logged in, redirect to login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $user_id = $_SESSION['user']['id'];

    $image = null;

    if (!empty($_FILES['image']['name'])) {
        // Absolute path to project uploads folder
        $targetDir = __DIR__ . "/uploads/posts/";

        // Create directory if it doesn't exist
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        // Unique filename
        $imageName = uniqid() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $imageName;

        // Move file
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            // Save relative path (works in <img src="">)
            $image = "uploads/posts/" . $imageName;
        }
    }

    // DB insert
    $stmt = $pdo->prepare("
        INSERT INTO posts (user_id, title, description, image, created_at) 
        VALUES (?, ?, ?, ?, NOW())
    ");
    if ($stmt->execute([$user_id, $title, $description, $image])) {
        $message = "✅ Post created successfully!";
    } else {
        $message = "❌ Failed to create post!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create New Lost Item Post</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="postbody">
<div class="form-container">
    <div class="form-card">
        <h2 class="form-title">Create New Lost Item Post</h2>
        <p class="message"><?php echo $message; ?></p>
        <form method="POST" enctype="multipart/form-data" class="post-form">
            <div class="form-group">
                <input type="text" name="title" placeholder="Item Title" required class="input-field-post">
            </div>
            <div class="form-group">
                <textarea name="description" placeholder="Describe the item..." required class="input-field-post textarea"></textarea>
            </div>
            <div class="form-group file-upload">
                <label for="image" class="file-label">📷 Upload Image</label>
                <input type="file" name="image" id="image" class="file-input">
                <span class="file-chosen">No file chosen</span>
            </div>
            <button type="submit" class="submit-btn">Post</button>
        </form>
        <p class="back-link"><a href="index.php">⬅ Back to Home</a></p>
    </div>
</div>

<script>
    // Show chosen file name
    const fileInput = document.getElementById('image');
    const fileChosen = document.querySelector('.file-chosen');
    fileInput.addEventListener('change', function() {
        fileChosen.textContent = this.files[0] ? this.files[0].name : 'No file chosen';
    });
</script>
</body>
</html>

