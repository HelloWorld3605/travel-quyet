<?php
require_once '../config/db.php';

// 1. Kiểm tra xem có nhận được ID truyền qua URL không
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // 2. Thực hiện lệnh xóa trong CSDL
    $sql = "DELETE FROM Locations WHERE location_id = '$id'";

    if (mysqli_query($conn, $sql)) {
        // 3. Nếu xóa thành công, quay lại trang danh sách kèm thông báo
        header("Location: dia-diem.php?status=deleted");
        exit();
    } else {
        // Nếu lỗi (thường là do địa điểm này đang được dùng ở bảng Blog)
        echo "Không thể xóa địa điểm này vì đang có bài viết liên quan! <br> Lỗi: " . mysqli_error($conn);
    }
} else {
    header("Location: dia-diem.php");
    exit();
}
?>