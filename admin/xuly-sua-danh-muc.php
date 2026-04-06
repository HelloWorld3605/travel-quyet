<?php
// 1. Kết nối CSDL
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = mysqli_real_escape_string($conn, $_POST['category_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);

    // 2. Kiểm tra rỗng
    if (empty($name)) {
        header("Location: sua-danh-muc.php?id=$id&error=empty");
        exit();
    }

    // 3. Kiểm tra trùng tên (Chỉ tìm các danh mục KHÁC với ID hiện tại)
    $check_dup = mysqli_query($conn, "SELECT * FROM Categories WHERE name = '$name' AND category_id != '$id'");
    if (mysqli_num_rows($check_dup) > 0) {
        header("Location: sua-danh-muc.php?id=$id&error=exists");
        exit();
    }

    // 4. Thực hiện lệnh UPDATE (Không đụng chạm gì đến ID nên không sợ bị Constraint mắng)
    $sql = "UPDATE Categories SET name = '$name' WHERE category_id = '$id'";

    if (mysqli_query($conn, $sql)) {
        // Tận dụng lại thông báo success màu xanh lấp lánh ở trang danh mục
        header("Location: danh-muc.php?status=success");
        exit();
    } else {
        echo "Lỗi SQL: " . mysqli_error($conn);
    }
} else {
    header("Location: danh-muc.php");
    exit();
}
?>