<?php
session_start();
require_once '../config/db.php';
require_once '../includes/jwt_helper.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // Kiểm tra mật khẩu
    // Hỗ trợ cả bcrypt hash lẫn plain text (dữ liệu mẫu)
    $passwordOk = $user && (password_verify($password, $user['password']) || $password === $user['password']);
    if ($passwordOk) {
        
        // Tạo dữ liệu cho Token
        $tokenData = [
            'user_id' => $user['user_id'],
            'role' => $user['role'], 
            'full_name' => $user['full_name']
        ];

        // Tạo Access Token (1 tiếng) và Refresh Token (7 ngày)
        $accessToken = JWTHelper::createToken($tokenData, 3600); 
        $refreshToken = JWTHelper::createRefreshToken(['user_id' => $user['user_id']]);

        // Lưu Cookie bảo mật
        setcookie("access_token", $accessToken, time() + 3600, "/", "", false, true);
        setcookie("refresh_token", $refreshToken, time() + 604800, "/", "", false, true);
        
        // Lưu Session
        $_SESSION['user_id'] = $user['user_id']; 

        // CHUYỂN HƯỚNG TRỰC TIẾP VỀ TRANG CHỦ (Không bật Alert)
        header("Location: ../index.php");
        exit();

    } else {
        // Sai pass thì vẫn bật alert để báo lỗi rồi quay lại
        echo "<script>alert('Sai Email hoặc Mật khẩu!'); window.history.back();</script>";
    }
}
?>