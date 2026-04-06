<?php
session_start();
require_once 'config/db.php';
header('Content-Type: application/json');

function user_allows_notification($conn, $receiver_id, $type) {
    $receiver_safe = mysqli_real_escape_string($conn, $receiver_id);
    $column = '';

    if ($type === 'follow') {
        $column = 'notify_follow';
    } elseif ($type === 'like') {
        $column = 'notify_like';
    } elseif ($type === 'comment' || $type === 'reply') {
        $column = 'notify_comment';
    }

    if ($column === '') {
        return true;
    }

    $q = mysqli_query($conn, "SELECT $column AS val FROM user_settings WHERE user_id = '$receiver_safe' LIMIT 1");
    if (!$q || mysqli_num_rows($q) === 0) {
        return true;
    }

    $row = mysqli_fetch_assoc($q);
    return (int)($row['val'] ?? 1) === 1;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Chưa đăng nhập']);
    exit();
}

$u_id   = $_SESSION['user_id'];
$blog_id = isset($_POST['blog_id']) ? mysqli_real_escape_string($conn, $_POST['blog_id']) : '';

if (empty($blog_id)) {
    echo json_encode(['success' => false, 'message' => 'Thiếu blog_id']);
    exit();
}

// Kiểm tra đã lưu chưa
$check = mysqli_query($conn, "SELECT * FROM favorites WHERE user_id = '$u_id' AND blog_id = '$blog_id'");

if (mysqli_num_rows($check) > 0) {
    // Đã lưu → bỏ lưu
    mysqli_query($conn, "DELETE FROM favorites WHERE user_id = '$u_id' AND blog_id = '$blog_id'");
    $is_saved = false;
} else {
    // Chưa lưu → thêm vào
    mysqli_query($conn, "INSERT INTO favorites (user_id, blog_id, created_at) VALUES ('$u_id', '$blog_id', NOW())");
    // LOGIC THÔNG BÁO KHI THẢ TIM
        // 1. Tìm chủ nhân của bài viết
        $q_blog = mysqli_query($conn, "SELECT user_id FROM Blogs WHERE blog_id = '$blog_id'");
        if ($q_blog && mysqli_num_rows($q_blog) > 0) {
            $receiver_id = mysqli_fetch_assoc($q_blog)['user_id'];
            
            // 2. Chèn thông báo nếu người thả tim không phải là chủ bài viết
            if ($receiver_id !== $u_id) {
                // Kiểm tra xem đã thông báo like này trước đó chưa (tránh spam khi user bấm like/unlike liên tục)
                $check_notif = mysqli_query($conn, "SELECT * FROM Notifications WHERE receiver_id = '$receiver_id' AND actor_id = '$u_id' AND blog_id = '$blog_id' AND type = 'like'");
                if (mysqli_num_rows($check_notif) == 0 && user_allows_notification($conn, $receiver_id, 'like')) {
                    mysqli_query($conn, "INSERT INTO Notifications (receiver_id, actor_id, blog_id, type, created_at) VALUES ('$receiver_id', '$u_id', '$blog_id', 'like', NOW())");
                }
            }
        }
    $is_saved = true;
}

// Đếm tổng lượt tim của bài
$count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM favorites WHERE blog_id = '$blog_id'");
$total = mysqli_fetch_assoc($count_res)['total'];

echo json_encode([
    'success'  => true,
    'is_saved' => $is_saved,
    'total'    => $total,
]);