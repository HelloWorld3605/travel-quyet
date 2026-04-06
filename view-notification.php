<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$notif_id = mysqli_real_escape_string($conn, $_GET['id']);
$u_id = $_SESSION['user_id'];

// 1. Lấy thông tin thông báo này
$query = mysqli_query($conn, "SELECT blog_id, actor_id, type FROM notifications WHERE id = '$notif_id' AND receiver_id = '$u_id'");
$data = $query ? mysqli_fetch_assoc($query) : null;

if ($data) {
    // 2. Đánh dấu đã đọc
    mysqli_query($conn, "UPDATE notifications SET is_read = 1 WHERE id = '$notif_id'");

    // 3. Follow -> chuyển sang trang hồ sơ người vừa follow
    if (($data['type'] ?? '') === 'follow' && !empty($data['actor_id'])) {
        header("Location: profile.php?id=" . urlencode($data['actor_id']));
        exit();
    }

    // 4. like/comment/reply -> chuyển hướng tới trang chi tiết bài viết
    $blog_id = $data['blog_id'];
    if (!empty($blog_id) && $blog_id !== '0') {
        header("Location: post-detail.php?id=" . urlencode($blog_id));
        exit();
    }
}

// Fallback nếu thông báo không hợp lệ
header("Location: index.php");
exit();