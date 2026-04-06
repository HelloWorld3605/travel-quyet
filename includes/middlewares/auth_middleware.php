<?php
require_once __DIR__ . '/../jwt_helper.php';

function checkAuth() {
    $cookieLifetime = time() + (10 * 365 * 24 * 60 * 60); // 10 năm

    $issueAccessFromRefresh = function () use ($cookieLifetime) {
        if (!isset($_COOKIE['refresh_token'])) {
            return false;
        }

        $refresh_data = JWTHelper::decodeToken($_COOKIE['refresh_token']);
        if (!$refresh_data) {
            return false;
        }

        // Giữ nguyên toàn bộ dữ liệu (role/full_name...) để tránh mất quyền.
        $newToken = JWTHelper::createToken($refresh_data, null);
        setcookie("access_token", $newToken, $cookieLifetime, "/", "", false, true);
        $_COOKIE['access_token'] = $newToken;
        return $refresh_data;
    };

    // Gọi BASE_URL từ db.php, nếu nhỡ trang nào quên include db.php thì dùng link cứng dự phòng
    $baseUrl = defined('BASE_URL') ? BASE_URL : '/travel-blog-project1/';

    if (!isset($_COOKIE['access_token'])) {
        // Nếu mất Access nhưng còn Refresh Token -> Đổi thẻ mới
        $refreshed = $issueAccessFromRefresh();
        if ($refreshed) {
            return $refreshed;
        }
        // Sửa lỗi: Trỏ trực tiếp bằng URL tuyệt đối
        header("Location: " . $baseUrl . "login.php");
        exit();
    }
    
    $decoded = JWTHelper::decodeToken($_COOKIE['access_token']);
    if (!$decoded) {
        // Access lỗi/hết hạn thì thử refresh trước khi yêu cầu đăng nhập lại.
        $refreshed = $issueAccessFromRefresh();
        if ($refreshed) {
            return $refreshed;
        }

        // Sửa lỗi: Trỏ trực tiếp bằng URL tuyệt đối kèm param
        header("Location: " . $baseUrl . "login.php?error=expired");
        exit();
    }
    return $decoded;
}
?>