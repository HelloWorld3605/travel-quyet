<?php
session_start();
require_once 'config/db.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (isset($_POST['btn_create'])) {
    try {
        $user_id  = $_SESSION['user_id'];
        $title    = mysqli_real_escape_string($conn, $_POST['title']);
        $content  = mysqli_real_escape_string($conn, $_POST['content']);
        $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
        $location_id = mysqli_real_escape_string($conn, $_POST['location_id']);
        $cost     = !empty($_POST['cost']) ? (int)$_POST['cost'] : 0;

        $blog_id  = 'BLG_' . substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 6);

        // 1. LƯU BLOG
        $sql_blog = "INSERT INTO blogs 
                        (blog_id, user_id, title, content, category_id, location_id, cost_per_person, privacy_status, created_at) 
                     VALUES 
                        ('$blog_id', '$user_id', '$title', '$content', '$category_id', '$location_id', '$cost', 'PUBLIC', NOW())";
        mysqli_query($conn, $sql_blog);

        // 2. XỬ LÝ ẢNH BÌA (is_cover = 1)
        if (isset($_FILES['blog_image']) && $_FILES['blog_image']['error'] == 0) {
            $ext        = strtolower(pathinfo($_FILES['blog_image']['name'], PATHINFO_EXTENSION));
            $cover_name = 'cover_' . time() . '_' . rand(100, 999) . '.' . $ext;
            $cover_path = 'uploads/' . $cover_name;

            if (move_uploaded_file($_FILES['blog_image']['tmp_name'], $cover_path)) {
                $image_id = 'IMG_' . bin2hex(random_bytes(6));
                $sql_cover = "INSERT INTO blog_images (image_id, blog_id, image_url, is_cover, created_at) 
                              VALUES ('$image_id', '$blog_id', '$cover_name', 1, NOW())";
                mysqli_query($conn, $sql_cover);
            }
        }

        // 3. XỬ LÝ ALBUM ẢNH NHIỀU FILE (is_cover = 0)
        // Kiểm tra xem mảng album có dữ liệu hợp lệ không
        if (isset($_FILES['album']) && !empty($_FILES['album']['name'][0])) {
            $files      = $_FILES['album'];
            $file_count = count($files['name']);

            for ($i = 0; $i < $file_count; $i++) {
                if ($files['error'][$i] == 0) {
                    $ext        = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
                    $album_name = 'album_' . time() . '_' . rand(100, 999) . '_' . $i . '.' . $ext;
                    $album_path = 'uploads/' . $album_name;

                    if (move_uploaded_file($files['tmp_name'][$i], $album_path)) {
                        $image_id  = 'IMG_' . uniqid();
                        $sql_album = "INSERT INTO blog_images (image_id, blog_id, image_url, is_cover, created_at) 
                                      VALUES ('$image_id', '$blog_id', '$album_name', 0, NOW())";
                        mysqli_query($conn, $sql_album);
                    }
                }
            }
        }

        echo "<script>alert('Đăng bài thành công! Hành trình của bạn đã được ghi lại.'); window.location.href='post-detail.php?id=$blog_id';</script>";

    } catch (mysqli_sql_exception $e) {
        $error_msg = $e->getMessage();

        if (strpos($error_msg, 'chk_blogs_content') !== false) {
            echo "<script>alert('Lỗi: Bài viết quá ngắn, vui lòng viết thêm nhé!'); window.history.back();</script>";
        } elseif (strpos($error_msg, 'chk_img_url') !== false) {
            echo "<script>alert('Lỗi: Định dạng file ảnh không được hỗ trợ! Vui lòng dùng jpg, jpeg, png, webp.'); window.history.back();</script>";
        } else {
            echo "<script>alert('Lỗi CSDL: " . addslashes($error_msg) . "'); window.history.back();</script>";
        }
    }
}
?>