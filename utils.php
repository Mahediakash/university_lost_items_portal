<?php
function is_logged_in() {
    return isset($_SESSION['user']);
}


function current_user() {
    return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}


function is_admin() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}


function redirect($path) {
    header("Location: $path");
    exit;
}


function e($str) { // escape
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}


/**
 * @throws Exception
 */
function handle_image_upload($file, $targetDir, $allowed = ['jpg','jpeg','png','gif']) {
    if (empty($file['name'])) return null;


    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }


    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        throw new Exception('Invalid file type. Allowed: jpg, jpeg, png, gif');
    }


    $basename = bin2hex(random_bytes(8)) . '.' . $ext;
    $dest = rtrim($targetDir, '/').'/'.$basename;


    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new Exception('Failed to upload file');
    }


    return $basename; // store filename only
}