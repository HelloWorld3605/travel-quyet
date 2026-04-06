<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['btn_save'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    
    // 1. XỬ LÝ UPLOAD ẢNH
    $avatar_query_part = "";
    if (isset($_FILES['avatar_file']) && $_FILES['avatar_file']['error'] == 0) {
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        $file_name = $_FILES['avatar_file']['name'];
        $file_size = $_FILES['avatar_file']['size'];
        $file_tmp = $_FILES['avatar_file']['tmp_name'];
        
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed_ext) && $file_size <= 10485760) {
            $new_file_name = $user_id . '_' . time() . '.' . $file_ext;
            
            $upload_dir = 'uploads/avatars/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $destination = $upload_dir . $new_file_name;
            
            if (move_uploaded_file($file_tmp, $destination)) {
                $avatar_query_part = ", avatar_url = '$destination'";
            }
        } else {
            echo "<script>alert('Lỗi: File ảnh không hợp lệ hoặc lớn hơn 10MB!'); window.history.back();</script>";
            exit();
        }
    }

    // 2. XỬ LÝ ĐỔI MẬT KHẨU
    $password_query_part = "";
    $current_pass = $_POST['current_password'] ?? '';
    $new_pass = $_POST['new_password'] ?? '';
    $confirm_pass = $_POST['confirm_new_password'] ?? '';

    if (!empty($current_pass) && !empty($new_pass)) {
        $stmt_check = $conn->prepare("SELECT password FROM Users WHERE user_id = ?");
        $stmt_check->bind_param("s", $user_id);
        $stmt_check->execute();
        $row = $stmt_check->get_result()->fetch_assoc();

        if (password_verify($current_pass, $row['password'])) {
            if ($new_pass === $confirm_pass) {
                $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
                $password_query_part = ", password = '$new_hash'";
            } else {
                echo "<script>alert('Lỗi: Mật khẩu xác nhận không khớp!'); window.history.back();</script>";
                exit();
            }
        } else {
            echo "<script>alert('Lỗi: Mật khẩu hiện tại không đúng!'); window.history.back();</script>";
            exit();
        }
    }

    // 3. CẬP NHẬT DATABASE (Không còn nhắc đến bio)
    $sql = "UPDATE Users SET full_name = ? $avatar_query_part $password_query_part WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $full_name, $user_id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Cập nhật hồ sơ thành công!'); window.location.href='profile.php';</script>";
    } else {
        echo "<script>alert('Có lỗi xảy ra, vui lòng thử lại!'); window.history.back();</script>";
    }
}
?>