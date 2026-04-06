<?php
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $username  = mysqli_real_escape_string($conn, $_POST['username']);
    $role      = mysqli_real_escape_string($conn, $_POST['role']);
    
    // MÃ HÓA MẬT KHẨU (Quan trọng!)
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Mặc định trạng thái là ACTIVE cho admin mới
    $status = 'ACTIVE';

    $sql = "INSERT INTO Users (full_name, email, username, password, role, status, created_at) 
            VALUES ('$full_name', '$email', '$username', '$password', '$role', '$status', NOW())";

    if (mysqli_query($conn, $sql)) {
        header("Location: nguoi-dung.php?status=success");
        exit();
    } else {
        echo "Lỗi hệ thống: " . mysqli_error($conn);
    }
}
?>