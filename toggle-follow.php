<?php
session_start();
require_once 'config/db.php';

header('Content-Type: application/json; charset=utf-8');

function ensure_follow_table($conn) {
    $create_sql = "
        CREATE TABLE IF NOT EXISTS user_follows (
            id INT(11) NOT NULL AUTO_INCREMENT,
            follower_id VARCHAR(20) NOT NULL,
            following_id VARCHAR(20) NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY uq_user_follows_pair (follower_id, following_id),
            KEY idx_user_follows_follower (follower_id),
            KEY idx_user_follows_following (following_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";

    return mysqli_query($conn, $create_sql) !== false;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập.']);
    exit();
}

$current_user_id = mysqli_real_escape_string($conn, $_SESSION['user_id']);
$target_user_id = mysqli_real_escape_string($conn, trim($_POST['target_user_id'] ?? ''));

if ($target_user_id === '') {
    echo json_encode(['success' => false, 'message' => 'Thiếu người dùng cần theo dõi.']);
    exit();
}

if ($target_user_id === $current_user_id) {
    echo json_encode(['success' => false, 'message' => 'Bạn không thể tự theo dõi chính mình.']);
    exit();
}

if (!ensure_follow_table($conn)) {
    echo json_encode(['success' => false, 'message' => 'Không thể khởi tạo bảng theo dõi.']);
    exit();
}

$target_exists_q = mysqli_query($conn, "SELECT 1 FROM users WHERE user_id = '$target_user_id' LIMIT 1");
if (!$target_exists_q || mysqli_num_rows($target_exists_q) === 0) {
    echo json_encode(['success' => false, 'message' => 'Người dùng không tồn tại.']);
    exit();
}

$exists_q = mysqli_query($conn, "
    SELECT id FROM user_follows
    WHERE follower_id = '$current_user_id' AND following_id = '$target_user_id'
    LIMIT 1
");

if ($exists_q && mysqli_num_rows($exists_q) > 0) {
    mysqli_query($conn, "
        DELETE FROM user_follows
        WHERE follower_id = '$current_user_id' AND following_id = '$target_user_id'
    ");
    $is_following = false;
} else {
    $insert_ok = mysqli_query($conn, "
        INSERT INTO user_follows (id, follower_id, following_id, created_at)
        SELECT COALESCE(MAX(id), 0) + 1, '$current_user_id', '$target_user_id', NOW()
        FROM user_follows
    ");

    // Fallback when table is empty and select-insert may fail on some SQL modes
    if (!$insert_ok) {
        $insert_ok = mysqli_query($conn, "
            INSERT INTO user_follows (id, follower_id, following_id, created_at)
            VALUES (1, '$current_user_id', '$target_user_id', NOW())
        ");
    }

    if (!$insert_ok) {
        // Last fallback for environments where id is AUTO_INCREMENT
        $insert_ok = mysqli_query($conn, "
            INSERT INTO user_follows (follower_id, following_id, created_at)
            VALUES ('$current_user_id', '$target_user_id', NOW())
        ");
    }

    if (!$insert_ok) {
        echo json_encode(['success' => false, 'message' => 'Không thể theo dõi lúc này.']);
        exit();
    }

    $is_following = true;

    // Tạo thông báo follow (không tự gửi cho chính mình)
    mysqli_query($conn, "
        INSERT INTO notifications (receiver_id, actor_id, blog_id, type, is_read, created_at)
        VALUES ('$target_user_id', '$current_user_id', NULL, 'follow', 0, NOW())
    ");
}

$count_q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM user_follows WHERE following_id = '$target_user_id'");
$followers_count = $count_q ? (int)(mysqli_fetch_assoc($count_q)['total'] ?? 0) : 0;

echo json_encode([
    'success' => true,
    'is_following' => $is_following,
    'followers_count' => $followers_count
]);
