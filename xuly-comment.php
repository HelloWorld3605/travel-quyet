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
$action = $_POST['action'] ?? '';

// ---- THÊM BÌNH LUẬN ----
if ($action === 'add') {
    $blog_id   = mysqli_real_escape_string($conn, $_POST['blog_id'] ?? '');
    $content   = trim(mysqli_real_escape_string($conn, $_POST['content'] ?? ''));
    $parent_id = !empty($_POST['parent_id']) ? mysqli_real_escape_string($conn, $_POST['parent_id']) : null;

    if (empty($blog_id) || empty($content)) {
        echo json_encode(['success' => false, 'message' => 'Thiếu dữ liệu']);
        exit();
    }

    $comment_id = 'CM' . strtoupper(bin2hex(random_bytes(4))); 
    $parent_val = $parent_id ? "'$parent_id'" : "NULL";

    $insert = mysqli_query($conn, "
        INSERT INTO comments (comment_id, blog_id, user_id, content, parent_id, created_at)
        VALUES ('$comment_id', '$blog_id', '$u_id', '$content', $parent_val, NOW())
    ");

    if (!$insert) {
        echo json_encode(['success' => false, 'message' => 'Lỗi INSERT: ' . mysqli_error($conn)]);
        exit();
    }

    // ==========================================
    // BẮT ĐẦU LOGIC THÊM THÔNG BÁO (NOTIFICATION)
    // ==========================================
    $type = $parent_id ? 'reply' : 'comment';
    $receiver_id = '';

    if ($type === 'comment') {
        // Nếu là comment mới -> Lấy ID của tác giả bài viết
        $q_blog = mysqli_query($conn, "SELECT user_id FROM Blogs WHERE blog_id = '$blog_id'");
        if ($q_blog && mysqli_num_rows($q_blog) > 0) {
            $receiver_id = mysqli_fetch_assoc($q_blog)['user_id'];
        }
    } else {
        // Nếu là reply -> Lấy ID của người viết bình luận gốc
        $q_parent = mysqli_query($conn, "SELECT user_id FROM comments WHERE comment_id = '$parent_id'");
        if ($q_parent && mysqli_num_rows($q_parent) > 0) {
            $receiver_id = mysqli_fetch_assoc($q_parent)['user_id'];
        }
    }

    // Chỉ chèn thông báo nếu người nhận KHÁC người đang thao tác (Tự comment bài mình thì khỏi báo)
    if (!empty($receiver_id) && $receiver_id !== $u_id) {
        if (user_allows_notification($conn, $receiver_id, $type)) {
            $sql_notif = "INSERT INTO Notifications (receiver_id, actor_id, blog_id, type, created_at) 
                          VALUES ('$receiver_id', '$u_id', '$blog_id', '$type', NOW())";
            mysqli_query($conn, $sql_notif);
        }
    }
    // ==========================================
    // KẾT THÚC LOGIC THÔNG BÁO
    // ==========================================

    $res = mysqli_query($conn, "
        SELECT c.*, u.full_name, u.avatar_url
        FROM comments c
        JOIN Users u ON c.user_id = u.user_id
        WHERE c.comment_id = '$comment_id'
    ");
    $comment = mysqli_fetch_assoc($res);

    if (!$comment) {
        echo json_encode(['success' => false, 'message' => 'Không lấy được comment: ' . mysqli_error($conn)]);
        exit();
    }

    $raw_avatar = $comment['avatar_url'];
    if (!empty($raw_avatar)) {
        $clean_avatar = str_replace('../', '', $raw_avatar);
        $avatar_url = (strpos($clean_avatar, 'http') === 0) ? $clean_avatar : (strpos($clean_avatar, 'uploads/') === 0 ? $clean_avatar : 'uploads/' . $clean_avatar);
    } else {
        $avatar_url = 'https://ui-avatars.com/api/?name=' . urlencode($comment['full_name']) . '&background=004370&color=fff';
    }

    echo json_encode([
        'success' => true,
        'comment' => [
            'comment_id' => $comment['comment_id'],
            'content'    => htmlspecialchars($comment['content']),
            'parent_id'  => $comment['parent_id'],
            'user_id'    => $comment['user_id'],
            'full_name'  => htmlspecialchars($comment['full_name']),
            'avatar_url' => $avatar_url,
            'created_at' => date('d/m/Y H:i', strtotime($comment['created_at'])),
            'timestamp'  => strtotime($comment['created_at']),
            'is_owner'   => true,
        ]
    ]);
    exit();
}

// ---- SỬA BÌNH LUẬN ----
if ($action === 'edit') {
    $comment_id = mysqli_real_escape_string($conn, $_POST['comment_id'] ?? '');
    $content    = trim(mysqli_real_escape_string($conn, $_POST['content'] ?? ''));

    if (empty($comment_id) || empty($content)) {
        echo json_encode(['success' => false, 'message' => 'Thiếu dữ liệu']);
        exit();
    }

    $check = mysqli_query($conn, "SELECT * FROM comments WHERE comment_id = '$comment_id' AND user_id = '$u_id'");
    if (mysqli_num_rows($check) === 0) {
        echo json_encode(['success' => false, 'message' => 'Không có quyền']);
        exit();
    }

    mysqli_query($conn, "UPDATE comments SET content = '$content' WHERE comment_id = '$comment_id'");
    echo json_encode(['success' => true, 'content' => htmlspecialchars($content)]);
    exit();
}

// ---- XÓA BÌNH LUẬN ----
if ($action === 'delete') {
    $comment_id = mysqli_real_escape_string($conn, $_POST['comment_id'] ?? '');

    $check = mysqli_query($conn, "SELECT * FROM comments WHERE comment_id = '$comment_id' AND user_id = '$u_id'");
    if (mysqli_num_rows($check) === 0) {
        echo json_encode(['success' => false, 'message' => 'Không có quyền']);
        exit();
    }

    mysqli_query($conn, "DELETE FROM comments WHERE parent_id = '$comment_id'");
    mysqli_query($conn, "DELETE FROM comments WHERE comment_id = '$comment_id'");

    echo json_encode(['success' => true]);
    exit();
}

echo json_encode(['success' => false, 'message' => 'Action không hợp lệ']);