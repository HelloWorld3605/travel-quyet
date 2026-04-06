<?php
include 'includes/check-login.php';
include '../config/db.php';

if (isset($_GET['id'])) {
    $blog_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Câu lệnh xóa bài viết theo ID
    $sql = "DELETE FROM Blogs WHERE blog_id = '$blog_id'";
    
    if (mysqli_query($conn, $sql)) {
        // Xóa xong quay về danh sách với thông báo thành công
        header("Location: bai-viet.php?status=deleted");
    } else {
        echo "Lỗi khi xóa: " . mysqli_error($conn);
    }
}
?>