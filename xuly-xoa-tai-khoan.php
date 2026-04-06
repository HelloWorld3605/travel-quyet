<?php
session_start();
require_once 'config/db.php';

// Kiểm tra xem có đang đăng nhập không
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Lệnh xóa User (Các bảng liên kết như Blogs, Blog_Images sẽ tự động xóa theo nếu đã cài CASCADE)
$sql_delete = "DELETE FROM Users WHERE user_id = '$user_id'";

if (mysqli_query($conn, $sql_delete)) {
    // Xóa tài khoản thành công -> Hủy session (Đăng xuất luôn)
    session_destroy();
    
    // Bật thông báo và đá về Trang chủ
    echo "<script>
            alert('Tài khoản của bạn đã được xóa vĩnh viễn khỏi hệ thống. Tạm biệt!'); 
            window.location.href='index.php';
          </script>";
} else {
    // Lỗi nếu có (thường do lỗi constraint CSDL)
    echo "<script>
            alert('Lỗi không thể xóa tài khoản: " . mysqli_error($conn) . "'); 
            window.history.back();
          </script>";
}
?>