<?php
require_once __DIR__ . '/../jwt_helper.php';

function checkAuth() {
    // Gọi BASE_URL từ db.php, nếu nhỡ trang nào quên include db.php thì dùng link cứng dự phòng
    $baseUrl = defined('BASE_URL') ? BASE_URL : '/travel-blog-project1/';

    if (!isset($_COOKIE['access_token'])) {
        // Nếu mất Access nhưng vẫn còn Refresh Token -> Đổi thẻ mới
        if (isset($_COOKIE['refresh_token'])) {
            $refresh_data = JWTHelper::decodeToken($_COOKIE['refresh_token']);
            if ($refresh_data) {
                // Tạo lại Access Token mới cho User
                $newToken = JWTHelper::createToken(['user_id' => $refresh_data['user_id']]);
                setcookie("access_token", $newToken, time() + 3600, "/", "", false, true);
                return $refresh_data;
            }
        }
        // Sửa lỗi: Trỏ trực tiếp bằng URL tuyệt đối
        header("Location: " . $baseUrl . "login.php");
        exit();
    }
    
    $decoded = JWTHelper::decodeToken($_COOKIE['access_token']);
    if (!$decoded) {
        // Sửa lỗi: Trỏ trực tiếp bằng URL tuyệt đối kèm param
        header("Location: " . $baseUrl . "login.php?error=expired");
        exit();
    }
    return $decoded;
}
?>