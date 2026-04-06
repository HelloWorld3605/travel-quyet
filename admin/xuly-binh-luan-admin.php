<?php
require_once '../includes/middlewares/admin_middleware.php';
checkAdmin();
include '../config/db.php';

$action = $_GET['action'] ?? '';
// KHÔNG ép kiểu int vì comment_id là VARCHAR
$id = mysqli_real_escape_string($conn, $_GET['id'] ?? '');

if (empty($id)) {
    header("Location: binh-luan.php");
    exit();
}

if ($action === 'delete') {
    // Xóa reply con trước, rồi xóa bình luận chính
    mysqli_query($conn, "DELETE FROM comments WHERE parent_id = '$id'");
    mysqli_query($conn, "DELETE FROM comments WHERE comment_id = '$id'");
    header("Location: binh-luan.php?msg=deleted");
    exit();
}

header("Location: binh-luan.php");
exit();