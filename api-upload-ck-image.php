<?php
/**
 * API Upload ảnh cho CKEditor 5
 * CKEditor gửi file lên qua POST field tên "upload"
 * Server trả về JSON: { "url": "..." } nếu thành công
 *                      { "error": { "message": "..." } } nếu lỗi
 */
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Chỉ cho phép user đã đăng nhập upload
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => ['message' => 'Bạn cần đăng nhập để upload ảnh.']]);
    exit;
}

// Kiểm tra có file gửi lên không
if (!isset($_FILES['upload']) || $_FILES['upload']['error'] !== UPLOAD_ERR_OK) {
    $err_code = $_FILES['upload']['error'] ?? -1;
    echo json_encode(['error' => ['message' => 'Không nhận được file. Mã lỗi: ' . $err_code]]);
    exit;
}

$file     = $_FILES['upload'];
$ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowed  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

// Kiểm tra định dạng
if (!in_array($ext, $allowed)) {
    echo json_encode(['error' => ['message' => 'Chỉ chấp nhận ảnh: jpg, jpeg, png, gif, webp.']]);
    exit;
}

// Kiểm tra kích thước (tối đa 5MB)
if ($file['size'] > 5 * 1024 * 1024) {
    echo json_encode(['error' => ['message' => 'Ảnh quá lớn. Tối đa 5MB.']]);
    exit;
}

// Tạo tên file duy nhất
$new_name  = 'ck_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
$upload_dir = __DIR__ . '/uploads/';
$dest      = $upload_dir . $new_name;

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if (move_uploaded_file($file['tmp_name'], $dest)) {
    // Xây dựng URL public để CKEditor hiển thị ảnh
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host     = $_SERVER['HTTP_HOST'];
    // Lấy base path của project (xử lý trường hợp chạy trong subfolder)
    $script_dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $base_url   = $protocol . '://' . $host . $script_dir;
    $image_url  = rtrim($base_url, '/') . '/uploads/' . $new_name;

    echo json_encode(['url' => $image_url]);
} else {
    echo json_encode(['error' => ['message' => 'Không thể lưu file. Kiểm tra quyền thư mục uploads/.']]);
}
