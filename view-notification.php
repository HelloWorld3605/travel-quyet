<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$notif_id = mysqli_real_escape_string($conn, $_GET['id']);
$u_id = $_SESSION['user_id'];

// 1. Lấy blog_id của thông báo này
$query = mysqli_query($conn, "SELECT blog_id FROM Notifications WHERE id = '$notif_id' AND receiver_id = '$u_id'");
$data = mysqli_fetch_assoc($query);

if ($data && !empty($data['blog_id']) && $data['blog_id'] != '0') {
    // 2. Đánh dấu đã đọc
    mysqli_query($conn, "UPDATE Notifications SET is_read = 1 WHERE id = '$notif_id'");

    // 3. Chuyển hướng tới trang chi tiết bài viết
    $blog_id = $data['blog_id'];
    header("Location: post-detail.php?id=$blog_id");
    exit();
} else {
    // Nếu vẫn lỗi không có blog_id thì mới cho về trang chủ
    header("Location: index.php");
    exit();
}