<?php
require_once __DIR__ . '/auth_middleware.php';

function checkAdmin() {
    $user = checkAuth(); // Kiểm tra đăng nhập trước
    if ($user['role'] !== 'ADMIN') {
        echo "<script>alert('Bạn không có quyền truy cập khu vực này!'); window.location.href='index.php';</script>";
        exit();
    }
    return $user;
}
?>