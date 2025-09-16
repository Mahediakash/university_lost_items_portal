<?php
require 'config/db.php';
include 'partials/header.php';

// data fetch
$stmt = $pdo->query("
    SELECT p.*, u.name, u.profile_img 
    FROM posts p 
    JOIN users u ON p.user_id = u.id 
    ORDER BY p.created_at DESC
");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$BASE_URL = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
date_default_timezone_set('Asia/Dhaka');
?>
<div class="container">
    <div class="grid">
        <?php if (!empty($posts)): ?>
            <?php foreach ($posts as $post): ?>
                <a href="<?= $BASE_URL ?>/post_view.php?id=<?= (int)$post['id'] ?>" style="text-decoration:none; color:inherit;">
                    <div class="card">
                        <?php if (!empty($post['image'])): ?>
                            <img src="<?= $BASE_URL ?>/<?= e($post['image']) ?>"
                                 alt="Post Image"
                                 style="max-width:100%; height:auto; max-height:300px; border-radius:8px; object-fit:contain;">
                        <?php endif; ?>

                        <div class="list-item" style="margin-top:10px;">
                            <!-- Profile Image -->
                            <?php if (!empty($post['profile_img'])): ?>
                                <img src="<?= $BASE_URL ?>/uploads/profile/<?= htmlspecialchars($post['profile_img']) ?>"
                                     alt="Profile" class="profile-img">
                            <?php else: ?>
                                <img src="<?= $BASE_URL ?>/uploads/profile/default-avatar.png"
                                     alt="Default" class="profile-img">
                            <?php endif; ?>

                            <div>
                                <h3><?= htmlspecialchars($post['title']) ?></h3>
                                <span class="badge <?= $post['status'] ?>"><?= ucfirst($post['status']) ?></span>
                                <p>Posted by <strong><?= htmlspecialchars($post['name']) ?></strong></p>
                            </div>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center; font-size:18px; color:#555; padding:20px 0;">
                There are no posts available.
            </p>
        <?php endif; ?>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
