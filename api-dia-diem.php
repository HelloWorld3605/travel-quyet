<?php
// API trả về JSON, không có giao diện HTML
header('Content-Type: application/json; charset=utf-8');
require_once 'config/db.php';

// Nhận từ khóa tìm kiếm (Ví dụ: q=Hà)
$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';

// Mấu chốt: CHỈ lấy các địa điểm CÒN HOẠT ĐỘNG (is_active = 1)
// Nếu Admin ẩn tỉnh đó đi (is_active = 0), nó sẽ không hiện ra ở đây nữa
$sql = "SELECT location_id, name FROM Locations 
        WHERE name LIKE '%$search%' AND is_active = 1 
        ORDER BY name ASC 
        LIMIT 10"; // Giới hạn 10 kết quả gợi ý

$result = mysqli_query($conn, $sql);
$locations = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $locations[] = [
            'id' => $row['location_id'],
            'name' => $row['name']
        ];
    }
}

// Trả về dữ liệu dạng JSON cho Javascript đọc
echo json_encode($locations);
?>