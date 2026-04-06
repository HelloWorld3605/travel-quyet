<?php
require_once '../includes/middlewares/admin_middleware.php';
checkAdmin();
include '../config/db.php';

$action = $_GET['action'] ?? '';
$id     = mysqli_real_escape_string($conn, $_GET['id'] ?? '');
$ref    = $_GET['ref'] ?? 'nguoi-dung.php';

if (empty($id)) { header("Location: nguoi-dung.php"); exit(); }

// Không cho tự thao tác chính mình
$current_admin = $_SESSION['user_id'] ?? $_SESSION['admin_id'] ?? '';
if ($id === $current_admin) { header("Location: nguoi-dung.php"); exit(); }

// Không cho xóa/khóa Admin khác
$target = mysqli_fetch_assoc(mysqli_query($conn, "SELECT role, status FROM users WHERE user_id = '$id'"));
if (!$target) { header("Location: nguoi-dung.php"); exit(); }

if ($action === 'toggle_lock') {
    if ($target['role'] === 'ADMIN') { header("Location: nguoi-dung.php"); exit(); }
    $new_status = ($target['status'] === 'BANNED') ? 'ACTIVE' : 'BANNED';
    mysqli_query($conn, "UPDATE users SET status = '$new_status' WHERE user_id = '$id'");
    $msg = ($new_status === 'BANNED') ? 'locked' : 'unlocked';
    $ref .= (str_contains($ref, '?') ? '&' : '?') . "msg=$msg";
}

if ($action === 'delete') {
    if ($target['role'] === 'ADMIN') { header("Location: nguoi-dung.php"); exit(); }
    // Xóa toàn bộ dữ liệu liên quan
    $blogs = mysqli_query($conn, "SELECT blog_id FROM blogs WHERE user_id = '$id'");
    while ($b = mysqli_fetch_assoc($blogs)) {
        $bid = $b['blog_id'];
        mysqli_query($conn, "DELETE FROM blog_images WHERE blog_id = '$bid'");
        mysqli_query($conn, "DELETE FROM comments   WHERE blog_id = '$bid'");
        mysqli_query($conn, "DELETE FROM favorites  WHERE blog_id = '$bid'");
        mysqli_query($conn, "DELETE FROM blogs      WHERE blog_id = '$bid'");
    }
    mysqli_query($conn, "DELETE FROM comments  WHERE user_id = '$id'");
    mysqli_query($conn, "DELETE FROM favorites WHERE user_id = '$id'");
    mysqli_query($conn, "DELETE FROM users     WHERE user_id = '$id'");
    $ref = 'nguoi-dung.php?msg=deleted';
}

header("Location: $ref");
exit();