<?php
session_start();
require 'config/db.php';
require 'utils.php'; // is_logged_in(), e() etc.

$post_id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$post_id) {
    header("Location: index.php");
    exit;
}

// Fetch post + user info
$stmt = $pdo->prepare("
    SELECT p.*, u.name, u.profile_img 
    FROM posts p 
    JOIN users u ON p.user_id = u.id 
    WHERE p.id = ?
");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    echo "<p>Post not found.</p>";
    exit;
}

// ---------------- Handle Post Actions ----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_logged_in()) {
    // Delete Post
    if (isset($_POST['action']) && $_POST['action'] === 'delete_post' && $_SESSION['user_id'] == $post['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM posts WHERE id=? AND user_id=?");
        $stmt->execute([$post_id, $_SESSION['user_id']]);
        header("Location: index.php");
        exit;
    }

    // Edit Post
    if (isset($_POST['action']) && $_POST['action'] === 'edit_post' && $_SESSION['user_id'] == $post['user_id']) {
        $upload_dir = __DIR__ . "/uploads/posts/";
        $new_title = trim($_POST['title']);
        $new_description = trim($_POST['description']);
        $new_image = $post['image']; // keep old image if no new one

        // If new image uploaded
        if (!empty($_FILES['image']['name'])) {
            $upload_dir = __DIR__ . "/uploads/posts/";
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $filename = time() . "_" . basename($_FILES['image']['name']);
            $target_file = $upload_dir . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                // Save the relative path so it matches create.php
                $new_image = "uploads/posts/" . $filename;
            }
        }


        $stmt = $pdo->prepare("UPDATE posts SET title=?, description=?, image=? WHERE id=? AND user_id=?");
        $stmt->execute([$new_title, $new_description, $new_image, $post_id, $_SESSION['user_id']]);

        header("Location: post_view.php?id=".$post_id);
        exit;
    }

}


// ---------------- Handle Comment Actions ----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_logged_in()) {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $comment_id = isset($_POST['comment_id']) ? $_POST['comment_id'] : null;
    $comment = trim(isset($_POST['comment']) ? $_POST['comment'] : '');


    // Create Comment / Reply
    if ($action === 'create' && $comment !== '') {
        // If parent_id exists use it, otherwise NULL
        $parent_id = isset($_POST['parent_id']) && $_POST['parent_id'] !== ''
            ? (int)$_POST['parent_id']
            : null;

        $stmt = $pdo->prepare("
        INSERT INTO comments (post_id, user_id, comment, parent_id, created_at) 
        VALUES (?, ?, ?, ?, NOW())
    ");
        $stmt->execute([
            $post_id,
            $_SESSION['user_id'],
            $comment,
            $parent_id
        ]);

        header("Location: post_view.php?id=" . $post_id);
        exit;
    }


    // Edit Comment
    if ($action === 'edit' && $comment_id && $comment !== '') {
        $stmt = $pdo->prepare("UPDATE comments SET comment=? WHERE id=? AND user_id=?");
        $stmt->execute([$comment, $comment_id, $_SESSION['user_id']]);
        header("Location: post_view.php?id=".$post_id."#comment-".$comment_id);
        exit;
    }

    // Delete Comment
    if ($action === 'delete' && $comment_id) {
        $stmt = $pdo->prepare("DELETE FROM comments WHERE id=? AND user_id=?");
        $stmt->execute([$comment_id, $_SESSION['user_id']]);
        header("Location: post_view.php?id=".$post_id);
        exit;
    }
}

// Fetch comments
$stmt = $pdo->prepare("
    SELECT c.*, u.name, u.profile_img 
    FROM comments c 
    JOIN users u ON c.user_id = u.id 
    WHERE c.post_id = ? 
    ORDER BY c.created_at ASC
");
$stmt->execute([$post_id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

$BASE_URL = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
date_default_timezone_set('Asia/Dhaka');

?>
<link rel="stylesheet" href="<?php echo $BASE_URL; ?>/css/style.css">

<?php include 'partials/header.php'; ?>

<main class="container">
    <!-- Post Card -->
    <div class="card post-card">
        <h2><?= e($post['title']) ?></h2>
        <span class="badge <?= $post['status'] ?>"><?= ucfirst(e($post['status'])) ?></span>

        <!-- User Info -->
        <div class="list-item" style="margin:10px 0;">
            <img src="<?= $BASE_URL ?>/uploads/profile/<?= e($post['profile_img']) ?>" class="avatar" alt="User">
            <div>
                <strong><?= e($post['name']) ?></strong><br>
                <small><?= date("M d, Y", strtotime($post['created_at'])) ?></small>
            </div>
        </div>

        <!-- Post Image -->
        <div style="text-align:center; margin:15px 0;">
            <?php if (!empty($post['image'])): ?>
                <img src="<?= $BASE_URL ?>/<?= e($post['image']) ?>"
                     alt="Post Image"
                     style="max-width:100%; height:auto; max-height:300px; border-radius:8px; object-fit:contain;">
            <?php endif; ?>
        </div>


        <!-- Post Description -->
        <p class="post-description"><?= nl2br(e($post['description'])) ?></p>
        <?php if (is_logged_in() && $_SESSION['user_id'] == $post['user_id']): ?>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="action" value="delete_post">
                <button type="submit" class="button small danger" onclick="return confirm('Are you sure you want to delete this post?')">Delete Post</button>
            </form>

            <button type="button" class="button small edit-post-btn">Edit Post</button>

            <!-- Hidden Edit Form -->
            <form method="POST" id="edit-post-form" enctype="multipart/form-data" style="display:none; margin-top:12px;">
                <input type="text" name="title" class="input" value="<?= e($post['title']) ?>" required>
                <textarea name="description" class="input" required><?= e($post['description']) ?></textarea>

                <!-- Image Upload -->
                <div style="margin:8px 0;">
                    <label>Update Image:</label>
                    <input type="file" name="image" accept="image/*" class="input">
                    <?php if ($post['image']): ?>
                        <p>Current Image:</p>
                        <img src="<?= $BASE_URL ?>/<?= e($post['image']) ?>" alt="Post image" style="max-width:150px; margin-top:5px;">
                    <?php endif; ?>
                </div>

                <input type="hidden" name="action" value="edit_post">
                <button type="submit" class="button">Update Post</button>
            </form>
        <?php endif; ?>
    </div>

    <!-- Comments Section -->
    <h3>Comments</h3>

    <!-- New Comment Form -->
    <?php if (is_logged_in()): ?>
        <form method="POST" class="comment-form" style="margin-bottom:20px;">
            <textarea name="comment" class="input" placeholder="Write a comment..." required></textarea>
            <input type="hidden" name="action" value="create">
            <button type="submit" class="button">Comment</button>
        </form>
    <?php else: ?>
        <p><a href="login.php">Login</a> to comment.</p>
    <?php endif; ?>

    <?php foreach ($comments as $c): ?>
        <?php if (empty($c['parent_id'])): ?>
            <div class="card list-item main-comment" id="comment-<?= $c['id'] ?>">
                <img src="<?= $BASE_URL ?>/uploads/profile/<?= e($c['profile_img']) ?>" class="profile-img" alt="User">
                <div>
                    <strong><?= e($c['name']) ?></strong><br>
                    <small><?= date("M d, Y H:i", strtotime($c['created_at'])) ?></small>
                    <p><?= nl2br(e($c['comment'])) ?></p>

                    <!-- Edit/Delete Buttons -->
                    <?php if (is_logged_in() && $_SESSION['user_id'] == $c['user_id']): ?>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="comment_id" value="<?= $c['id'] ?>">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" class="button small danger" onclick="return confirm('Delete this comment?')">Delete</button>
                        </form>

                        <button type="button" class="button small edit-btn" data-comment-id="<?= $c['id'] ?>">Edit</button>

                        <!-- Hidden Edit Form -->
                        <form method="POST" id="edit-form-<?= $c['id'] ?>" style="display:none; margin-top:8px;">
                            <textarea name="comment" class="input" required><?= e($c['comment']) ?></textarea>
                            <input type="hidden" name="comment_id" value="<?= $c['id'] ?>">
                            <input type="hidden" name="action" value="edit">
                            <button type="submit" class="button">Update</button>
                        </form>
                    <?php endif; ?>

                    <!-- Reply Button -->
                    <?php if (is_logged_in()): ?>
                        <button type="button" class="reply-btn" data-comment-id="<?= $c['id'] ?>">Reply</button>
                        <form method="POST" class="reply-form" id="reply-form-<?= $c['id'] ?>" style="display:none; margin-top:8px;">
                            <textarea name="comment" class="input" placeholder="Write a reply..." required></textarea>
                            <input type="hidden" name="parent_id" value="<?= $c['id'] ?>">
                            <input type="hidden" name="action" value="create">
                            <button type="submit" class="button">Reply</button>
                        </form>
                    <?php else: ?>
                        <p style="margin-top:8px;"><a href="login.php">Login</a> to reply.</p>
                    <?php endif; ?>

                    <!-- Replies -->
                    <?php foreach ($comments as $reply): ?>
                        <?php if ($reply['parent_id'] == $c['id']): ?>
                            <div class="card list-item reply-comment" style="margin-left:40px; margin-top:8px;" id="comment-<?= $reply['id'] ?>">
                                <img src="<?= $BASE_URL ?>/uploads/profile/<?= e($reply['profile_img']) ?>" class="profile-img" alt="User">
                                <div>
                                    <strong><?= e($reply['name']) ?></strong><br>
                                    <small><?= date("M d, Y H:i", strtotime($reply['created_at'])) ?></small>
                                    <p><?= nl2br(e($reply['comment'])) ?></p>
                                    <!-- Edit/Delete for reply -->
                                    <?php if (is_logged_in() && $_SESSION['user_id'] == $reply['user_id']): ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="comment_id" value="<?= $reply['id'] ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <button type="submit" class="button small danger" onclick="return confirm('Delete this reply?')">Delete</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>


    <!-- JS to toggle reply/edit forms -->
    <script>
        document.querySelectorAll('.reply-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const form = document.getElementById('reply-form-' + btn.dataset.commentId);
                form.style.display = form.style.display === 'none' ? 'block' : 'none';
            });
        });

        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const form = document.getElementById('edit-form-' + btn.dataset.commentId);
                form.style.display = form.style.display === 'none' ? 'block' : 'none';
            });
        });

        document.querySelectorAll('.edit-post-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const form = document.getElementById('edit-post-form');
                form.style.display = form.style.display === 'none' ? 'block' : 'none';
            });
        });
    </script>
</main>
