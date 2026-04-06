<?php
require_once '../includes/middlewares/admin_middleware.php';
checkAdmin();
include '../config/db.php';

$action = $_GET['action'] ?? '';
$id     = mysqli_real_escape_string($conn, $_GET['id'] ?? '');
$ref    = $_GET['ref'] ?? 'bai-viet.php';

if (empty($id)) { header("Location: bai-viet.php"); exit(); }

if ($action === 'toggle') {
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT privacy_status FROM Blogs WHERE blog_id = '$id'"));
    if ($row) {
        $new_status = ($row['privacy_status'] === 'PUBLIC') ? 'PRIVATE' : 'PUBLIC';
        mysqli_query($conn, "UPDATE Blogs SET privacy_status = '$new_status' WHERE blog_id = '$id'");
        $msg = ($new_status === 'PRIVATE') ? 'hidden' : 'shown';
        $ref .= (str_contains($ref, '?') ? '&' : '?') . "msg=$msg";
    }
}

if ($action === 'delete') {
    // Xóa ảnh, comments, favorites trước
    mysqli_query($conn, "DELETE FROM blog_images WHERE blog_id = '$id'");
    mysqli_query($conn, "DELETE FROM comments WHERE blog_id = '$id'");
    mysqli_query($conn, "DELETE FROM favorites WHERE blog_id = '$id'");
    mysqli_query($conn, "DELETE FROM Blogs WHERE blog_id = '$id'");
    $ref = 'bai-viet.php?msg=deleted';
}

header("Location: $ref");
exit();