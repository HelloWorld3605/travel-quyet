<?php
session_start();
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['admin_id'];
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    // 1. Kiểm tra mật khẩu mới và xác nhận có khớp không
    if ($new_pass !== $confirm_pass) {
        header("Location: doi-mat-khau.php?error=mismatch");
        exit();
    }

    // 2. Lấy mật khẩu hiện tại trong CSDL
    $sql = "SELECT password FROM Users WHERE user_id = '$user_id'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    // 3. Kiểm tra mật khẩu cũ có đúng không
    if (password_verify($old_pass, $user['password'])) {
        // 4. Nếu đúng thì mã hóa mật khẩu mới và cập nhật
        $hashed_new_pass = password_hash($new_pass, PASSWORD_DEFAULT);
        $update_sql = "UPDATE Users SET password = '$hashed_new_pass' WHERE user_id = '$user_id'";
        
        if (mysqli_query($conn, $update_sql)) {
            header("Location: nguoi-dung.php?status=pw_updated");
        }
    } else {
        header("Location: doi-mat-khau.php?error=wrong");
    }
}
?>