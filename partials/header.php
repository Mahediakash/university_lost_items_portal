<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../utils.php';

// Current folder (e.g. /university-items-lost-portal)
$BASE_URL = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>University Lost & Found</title>
    <link rel="stylesheet" href="<?php echo $BASE_URL; ?>/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="headercontainer nav">
        <a class="logo" href="<?php echo $BASE_URL; ?>/index.php">ULF Portal</a>
        <nav>
            <a href="<?php echo $BASE_URL; ?>/index.php">Home</a>

            <?php if (is_logged_in()): ?>
                <a href="<?php echo $BASE_URL; ?>/post_create.php" class="btn">New Post</a>

                <!-- Profile Picture -->
                <a href="<?php echo $BASE_URL; ?>/profile.php" class="profile-link">
                    <?php if (!empty($_SESSION['user']['profile_img'])): ?>
                        <img src="<?php echo $BASE_URL; ?>/uploads/profile/<?php echo htmlspecialchars($_SESSION['user']['profile_img']); ?>"
                             alt="Profile" class="profile-img">
                    <?php else: ?>
                        <img src="<?php echo $BASE_URL; ?>/images/default-avatar.png"
                             alt="Profile" class="profile-img">
                    <?php endif; ?>
                </a>

                <?php if (is_admin()): ?>
                    <a href="<?php echo $BASE_URL; ?>/admin_dashboard.php">Admin</a>
                <?php endif; ?>

                <a href="<?php echo $BASE_URL; ?>/logout.php">Logout</a>

            <?php else: ?>
                <!-- Show only if NOT logged in -->
                <a href="<?php echo $BASE_URL; ?>/login.php">Login</a>
                <a href="<?php echo $BASE_URL; ?>/register.php" class="btn">Sign Up</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container">
