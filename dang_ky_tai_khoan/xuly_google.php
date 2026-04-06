<?php
session_start();
// Bật lỗi để debug
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../config/db.php';
require_once '../config/env.php';
require_once '../includes/jwt_helper.php'; // Đảm bảo file này tồn tại

// ==========================================
// 1. THÔNG TIN CẤU HÌNH GOOGLE
// ==========================================
$clientID = env('GOOGLE_CLIENT_ID', '');
$clientSecret = env('GOOGLE_CLIENT_SECRET', '');
$redirectUri = env('GOOGLE_REDIRECT_URI', 'http://localhost:8080/travel-blog-project1/dang_ky_tai_khoan/xuly_google.php');

if ($clientID === '' || $clientSecret === '') {
    die('Thiếu GOOGLE_CLIENT_ID hoặc GOOGLE_CLIENT_SECRET trong file .env');
}

// ==========================================
// 2. LUỒNG XỬ LÝ OAUTH 2.0
// ==========================================
if (!isset($_GET['code'])) {
    // Nếu chưa có code -> Chuyển sang Google để login
    $authUrl = "https://accounts.google.com/o/oauth2/v2/auth?client_id={$clientID}&redirect_uri={$redirectUri}&response_type=code&scope=email%20profile";
    header("Location: " . filter_var($authUrl, FILTER_SANITIZE_URL));
    exit();
} else {
    // Google đã trả về code -> Đổi lấy Access Token
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://oauth2.googleapis.com/token');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'client_id' => $clientID,
        'client_secret' => $clientSecret,
        'redirect_uri' => $redirectUri,
        'grant_type' => 'authorization_code',
        'code' => $_GET['code']
    ]));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);
    
    $tokenInfo = json_decode($response, true);
    
    if (isset($tokenInfo['access_token'])) {
        // Lấy thông tin người dùng từ Google
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://www.googleapis.com/oauth2/v2/userinfo');
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $tokenInfo['access_token']]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $userInfoResponse = curl_exec($ch);
        curl_close($ch);
        
        $userInfo = json_decode($userInfoResponse, true);
        $email = $userInfo['email'];
        $full_name = $userInfo['name'];
        $avatar_url = $userInfo['picture']; 
        
        // ==========================================
        // 3. XỬ LÝ DATABASE & JWT
        // ==========================================
        $stmt = $conn->prepare("SELECT user_id, role FROM Users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $current_user_id = "";
        $current_role = "";

        if ($result->num_rows > 0) {
            // Đã có tài khoản
            $row = $result->fetch_assoc();
            $current_user_id = $row['user_id'];
            $current_role = $row['role'];
        } else {
            // Tạo tài khoản mới
            $current_user_id = 'US' . rand(100000, 999999);
            $current_role = 'USER';
            
            $stmt_insert = $conn->prepare("INSERT INTO Users (user_id, email, full_name, avatar_url, role, status) VALUES (?, ?, ?, ?, ?, 'ACTIVE')");
            $stmt_insert->bind_param("sssss", $current_user_id, $email, $full_name, $avatar_url, $current_role);
            $stmt_insert->execute();
            $stmt_insert->close();
        }
        $stmt->close();

        // PHÁT THẺ BÀI JWT
        $tokenData = [
            'user_id' => $current_user_id,
            'role' => $current_role,
            'full_name' => $full_name
        ];

        $jwt = JWTHelper::createToken($tokenData, null);
        $cookieLifetime = time() + (10 * 365 * 24 * 60 * 60); // 10 năm
        setcookie("access_token", $jwt, $cookieLifetime, "/", "", false, true);
        
        $_SESSION['user_id'] = $current_user_id; 
        
        header("Location: ../index.php");
        exit();

    } else {
        // Đoạn này sẽ hiện chính xác Google đang báo lỗi gì
        echo "<h3>Lỗi xác thực Google:</h3>";
        echo "<pre>";
        print_r($tokenInfo); // Hiện mảng lỗi
        echo "</pre>";
        echo "Phản hồi gốc từ Google: " . htmlspecialchars($response);
        die();
    }
} // Kết thúc khối else chính
?>