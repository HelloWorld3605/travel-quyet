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

function ensure_follow_notification_type($conn) {
    $table_name = 'notifications';
    $col_q = @mysqli_query($conn, "SHOW COLUMNS FROM notifications LIKE 'type'");
    if (!$col_q || mysqli_num_rows($col_q) === 0) {
        $table_name = 'Notifications';
        $col_q = @mysqli_query($conn, "SHOW COLUMNS FROM Notifications LIKE 'type'");
    }

    if (!$col_q || mysqli_num_rows($col_q) === 0) {
        return false;
    }

    $col = mysqli_fetch_assoc($col_q);
    $type_def = $col['Type'] ?? '';
    if ($type_def === '') {
        return false;
    }

    preg_match_all("/'([^']+)'/", $type_def, $matches);
    $enum_values = $matches[1] ?? [];
    if (empty($enum_values)) {
        return false;
    }

    if (in_array('follow', $enum_values, true)) {
        return true;
    }

    $enum_values[] = 'follow';
    $enum_sql = [];
    foreach ($enum_values as $v) {
        $enum_sql[] = "'" . mysqli_real_escape_string($conn, $v) . "'";
    }

    $alter_sql = "ALTER TABLE `" . $table_name . "` MODIFY COLUMN `type` ENUM(" . implode(',', $enum_sql) . ") NOT NULL";
    return @mysqli_query($conn, $alter_sql) !== false;
}

function insert_follow_notification($conn, $target_user_id, $current_user_id) {
    $target_safe = mysqli_real_escape_string($conn, $target_user_id);
    $actor_safe = mysqli_real_escape_string($conn, $current_user_id);

    $queries = [
        "INSERT INTO notifications (receiver_id, actor_id, blog_id, type, is_read, created_at) VALUES ('$target_safe', '$actor_safe', NULL, 'follow', 0, NOW())",
        "INSERT INTO notifications (receiver_id, actor_id, blog_id, type, created_at) VALUES ('$target_safe', '$actor_safe', NULL, 'follow', NOW())",
        "INSERT INTO notifications (receiver_id, actor_id, blog_id, type, is_read, created_at) VALUES ('$target_safe', '$actor_safe', '0', 'follow', 0, NOW())",
        "INSERT INTO notifications (receiver_id, actor_id, blog_id, type, created_at) VALUES ('$target_safe', '$actor_safe', '0', 'follow', NOW())",
        "INSERT INTO Notifications (receiver_id, actor_id, blog_id, type, is_read, created_at) VALUES ('$target_safe', '$actor_safe', NULL, 'follow', 0, NOW())",
        "INSERT INTO Notifications (receiver_id, actor_id, blog_id, type, created_at) VALUES ('$target_safe', '$actor_safe', NULL, 'follow', NOW())",
        "INSERT INTO Notifications (receiver_id, actor_id, blog_id, type, is_read, created_at) VALUES ('$target_safe', '$actor_safe', '0', 'follow', 0, NOW())",
        "INSERT INTO Notifications (receiver_id, actor_id, blog_id, type, created_at) VALUES ('$target_safe', '$actor_safe', '0', 'follow', NOW())"
    ];

    foreach ($queries as $sql) {
        if (@mysqli_query($conn, $sql)) {
            return true;
        }
    }

    error_log('toggle-follow.php: cannot insert follow notification: ' . mysqli_error($conn));
    return false;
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

ensure_follow_notification_type($conn);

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

    if (user_allows_notification($conn, $target_user_id, 'follow')) {
        insert_follow_notification($conn, $target_user_id, $current_user_id);
    }
}

$count_q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM user_follows WHERE following_id = '$target_user_id'");
$followers_count = $count_q ? (int)(mysqli_fetch_assoc($count_q)['total'] ?? 0) : 0;

echo json_encode([
    'success' => true,
    'is_following' => $is_following,
    'followers_count' => $followers_count
]);
