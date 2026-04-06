<?php
require_once '../config/db.php';

// Lưu ý: user_id phải bắt đầu bằng 'US' theo ràng buộc CHECK của bạn
$user_id   = "US888"; 
$full_name = "Mai Tâm Admin";
$email     = "admin@travelblog.vn";
$password  = password_hash("123456", PASSWORD_DEFAULT);
$role      = "ADMIN";
$status    = "ACTIVE";

$sql = "INSERT INTO Users (user_id, email, password, full_name, role, status) 
        VALUES ('$user_id', '$email', '$password', '$full_name', '$role', '$status')";

if (mysqli_query($conn, $sql)) {
    echo "✅ Khởi tạo Admin thành công! Hãy xoá file này ngay.";
} else {
    echo "Lỗi: " . mysqli_error($conn);
}
?>