<?php
session_start();
require_once 'config/db.php';

if (isset($_SESSION['user_id'])) {
    $u_id = $_SESSION['user_id'];
    // Sửa tất cả thông báo của người này thành đã đọc trong 1 nốt nhạc
    mysqli_query($conn, "UPDATE Notifications SET is_read = 1 WHERE receiver_id = '$u_id'");
}

// Quay lại trang cũ hoặc về trang chủ
if (isset($_SERVER['HTTP_REFERER'])) {
    header("Location: " . $_SERVER['HTTP_REFERER']);
} else {
    header("Location: index.php");
}
exit();