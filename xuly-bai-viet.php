<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); exit();
}

$u_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';
$blog_id = isset($_POST['blog_id']) ? mysqli_real_escape_string($conn, $_POST['blog_id']) : '';

// Kiểm tra chủ bài
$res_check = mysqli_query($conn, "SELECT * FROM Blogs WHERE blog_id = '$blog_id' AND user_id = '$u_id'");
if (mysqli_num_rows($res_check) === 0) {
    echo "<script>alert('Bạn không có quyền thực hiện thao tác này!'); window.history.back();</script>";
    exit();
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // ---- XÓA BÀI ----
    if ($action === 'delete') {
        mysqli_query($conn, "DELETE FROM blog_images WHERE blog_id = '$blog_id'");
        mysqli_query($conn, "DELETE FROM Blogs WHERE blog_id = '$blog_id' AND user_id = '$u_id'");
        echo "<script>alert('Đã xóa bài viết thành công.'); window.location.href='profile.php';</script>";
        exit();
    }

    // ---- TOGGLE PUBLIC / PRIVATE ----
    if ($action === 'toggle_privacy') {
        $post = mysqli_fetch_assoc($res_check);
        $new_status = ($post['privacy_status'] === 'PUBLIC') ? 'PRIVATE' : 'PUBLIC';
        mysqli_query($conn, "UPDATE Blogs SET privacy_status = '$new_status' WHERE blog_id = '$blog_id' AND user_id = '$u_id'");
        $redirect = isset($_POST['redirect']) ? $_POST['redirect'] : 'profile.php';
        header("Location: $redirect");
        exit();
    }

    // ---- CHỈNH SỬA BÀI ----
    if ($action === 'edit') {
        $title   = mysqli_real_escape_string($conn, $_POST['title']);
        $content = mysqli_real_escape_string($conn, $_POST['content']);
        $cat_id  = mysqli_real_escape_string($conn, $_POST['category_id']);
        $cost    = !empty($_POST['cost']) ? (int)$_POST['cost'] : 0;
        $privacy = in_array($_POST['privacy_status'], ['PUBLIC', 'PRIVATE']) ? $_POST['privacy_status'] : 'PUBLIC';

        mysqli_query($conn, "
            UPDATE Blogs SET 
                title = '$title',
                content = '$content',
                category_id = '$cat_id',
                cost_per_person = '$cost',
                privacy_status = '$privacy'
            WHERE blog_id = '$blog_id' AND user_id = '$u_id'
        ");

        // Thay ảnh bìa nếu có upload mới
        if (isset($_FILES['blog_image']) && $_FILES['blog_image']['error'] == UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $ext = strtolower(pathinfo($_FILES['blog_image']['name'], PATHINFO_EXTENSION));

            if (in_array($ext, $allowed)) {
                // Chỉ lưu tên file (không có 'uploads/') để nhất quán với DB cũ
                $cover_name = 'cover_' . time() . '_' . rand(100, 999) . '.' . $ext;

                if (move_uploaded_file($_FILES['blog_image']['tmp_name'], 'uploads/' . $cover_name)) {
                    mysqli_query($conn, "DELETE FROM blog_images WHERE blog_id = '$blog_id' AND is_cover = 1");
                    $image_id = 'IMG_' . bin2hex(random_bytes(6));
                    // ✅ Chỉ lưu tên file thuần, không có 'uploads/'
                    mysqli_query($conn, "
                        INSERT INTO blog_images (image_id, blog_id, image_url, is_cover, created_at)
                        VALUES ('$image_id', '$blog_id', '$cover_name', 1, NOW())
                    ");
                }
            }
        }

        echo "<script>alert('Cập nhật bài viết thành công!'); window.location.href='post-detail.php?id=$blog_id';</script>";
        exit();
    }

} catch (mysqli_sql_exception $e) {
    echo "<script>alert('Lỗi CSDL: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
}
?>