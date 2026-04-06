<?php
require_once '../config/db.php';

if (isset($_GET['id'])) {
    // 1. Lấy ID từ URL và làm sạch dữ liệu
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // 2. Thực hiện lệnh xóa
    $sql = "DELETE FROM Categories WHERE category_id = '$id'";

    if (mysqli_query($conn, $sql)) {
        // 3. Xóa thành công thì quay về trang danh sách
        header("Location: danh-muc.php?status=deleted");
        exit();
    } else {
        // 4. Lỗi (Thường là do lỗi ràng buộc khóa ngoại - Integrity constraint violation)
        echo "<script>
                alert('Không thể xóa danh mục này vì đang có bài viết thuộc danh mục này!');
                window.location.href='danh-muc.php';
              </script>";
    }
} else {
    header("Location: danh-muc.php");
    exit();
}
?>