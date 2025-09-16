<?php
session_start();
include 'config/db.php'; // This file creates $pdo
include 'partials/header.php';

// For testing, assuming logged-in user ID = 1
if(isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = 1; // For testing
}

// Fetch user info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle profile image upload
if(isset($_POST['update_image'])){
    if(isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] === 0){
        $file = $_FILES['profile_img'];
        $fileName = $file['name'];
        $fileTmp = $file['tmp_name'];
        $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png','gif'];

        if(in_array(strtolower($fileExt), $allowed)){
            $newName = uniqid()."_Profile.".$fileExt;
            move_uploaded_file($fileTmp, "uploads/profile/".$newName);

            /// Update database
            $update = $pdo->prepare("UPDATE users SET profile_img = ? WHERE id = ?");
            $update->execute([$newName, $user_id]);

            // Update session immediately
            if(isset($_SESSION['user'])) {
                $_SESSION['user']['profile_img'] = $newName;
            }

            // Refresh page
            header("Location: profile.php");
            exit;

        } else {
            $error = "Only JPG, PNG, GIF files are allowed.";
        }
    } else {
        $error = "Please select a valid file.";
    }
}

$BASE_URL = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile Page</title>
    <style>
        /* Base body styling */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #0b0f31; /* Dark background */
            color: #e0e0e0;            /* Light text */
            margin: 0;
        }

        /* Profile card styling */
        .profile-card {
            background: #1e1e2f; /* Dark card background */
            padding: 30px 25px;
            border-radius: 15px;
            max-width: 400px;
            margin: auto;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .profile-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.7);
        }

        /* Profile image */
        .profile-card img.profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #5f6bbb; /* Accent border */
            display: block;
            margin: 0 auto 15px auto;
            transition: transform 0.3s;
        }

        .profile-card img.profile-img:hover {
            transform: scale(1.05);
        }

        /* Info text */
        .profile-card .info {
            margin: 12px 0;
            padding: 5px 10px;
            background: #2a2a3d; /* Slightly lighter dark */
            border-radius: 8px;
            transition: background 0.2s;
        }

        .profile-card .info strong {
            color: #d5ddff; /* Accent for labels */
        }

        /* File input & button styling */
        .profile-card input[type=file] {
            display: block;
            width: 100%;
            margin: 15px 0;
            padding: 8px;
            border-radius: 8px;
            border: none;
            background: #2a2a3d;
            color: #e0e0e0;
        }

        .profile-card button {
            display: block;
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(90deg, #1a2252, #5f6bbb);
            color: #ffffff;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }

        .profile-card button:hover {
            background: linear-gradient(90deg, #5f6bbb, #1a2252);
            transform: scale(1.03);
        }

        /* Dark mode headings */
        .profile-card h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #ffffff;
            font-size: 24px;
        }
    </style>

</head>
<body>

<div class="profile-card">
    <h2>Profile</h2>
    <?php if (!empty($user['profile_img'])): ?>
        <img src="uploads/profile/<?= htmlspecialchars($user['profile_img']) ?>" alt="Profile" class="profile-img">
    <?php else: ?>
        <img src="uploads/default-avatar.png" alt="Default" class="profile-img">
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="profile_img" required>
        <button type="submit" name="update_image">Update Image</button>
    </form>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <div class="info"><strong>Name:</strong> <?= htmlspecialchars($user['name']); ?></div>
    <div class="info"><strong>Student ID:</strong> <?= htmlspecialchars($user['student_id']); ?></div>
    <div class="info"><strong>Email:</strong> <?= htmlspecialchars($user['email']); ?></div>
    <div class="info"><strong>Phone:</strong> <?= htmlspecialchars($user['phone']); ?></div>
    <div class="info"><strong>Role:</strong> <?= htmlspecialchars($user['role']); ?></div>
    <div class="info"><strong>Joined:</strong> <?= htmlspecialchars($user['created_at']); ?></div>
</div>

<!-- Back to Home button -->
<div style="max-width:400px; margin:20px auto; text-align:center;">
    <a href="index.php"
       style="display:inline-block; padding:10px 20px; background:#4caf50; color:#fff; border-radius:8px; text-decoration:none; font-weight:bold; transition:0.3s;">
        ← Back to Home
    </a>
</div>


</body>
</html>
