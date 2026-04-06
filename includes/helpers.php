<?php
/**
 * Chuẩn hóa đường dẫn ảnh từ DB ra URL đầy đủ
 * Xử lý cả 2 trường hợp DB lưu:
 *   - "cover_xxx.jpg"          → BASE_URL . "uploads/cover_xxx.jpg"
 *   - "uploads/cover_xxx.jpg"  → BASE_URL . "uploads/cover_xxx.jpg"
 */
function get_img_url($image_url, $default = '') {
    if (empty($image_url)) return $default;
    // Nếu đã là URL đầy đủ (http/https) thì trả về luôn
    if (str_starts_with($image_url, 'http')) return $image_url;
    // Xóa hết ../ , uploads/ , / ở đầu rồi thêm lại đúng 1 lần
    $clean = $image_url;
    $clean = str_replace('../', '', $clean);      // bỏ ../
    $clean = str_replace('uploads/', '', $clean); // bỏ uploads/
    $clean = ltrim($clean, '/');                  // bỏ / thừa đầu
    return BASE_URL . 'uploads/' . $clean;
}