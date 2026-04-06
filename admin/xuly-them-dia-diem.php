<?php
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    
    // 1. Kiểm tra rỗng
    if (empty($name)) {
        header("Location: them-dia-diem.php?error=empty");
        exit();
    }

    // 2. Kiểm tra xem tỉnh này đã có chưa
    $check_dup = mysqli_query($conn, "SELECT * FROM Locations WHERE name = '$name'");
    if (mysqli_num_rows($check_dup) > 0) {
        header("Location: them-dia-diem.php?error=exists");
        exit();
    }

    // 3. Tự động sinh ID nối tiếp (Giống mục Danh mục)
    $query_id = mysqli_query($conn, "SELECT location_id FROM Locations ORDER BY location_id DESC LIMIT 1");
    if (mysqli_num_rows($query_id) > 0) {
        $row = mysqli_fetch_assoc($query_id);
        $last_id = $row['location_id']; 
        preg_match('/^([a-zA-Z]+)(\d+)$/', $last_id, $matches);
        if (count($matches) == 3) {
            $prefix = $matches[1];
            $number = (int)$matches[2] + 1;
            $id = $prefix . str_pad($number, strlen($matches[2]), '0', STR_PAD_LEFT); 
        } else {
            $id = 'LO_' . time(); 
        }
    } else {
        $id = 'LO01'; // ID đầu tiên nếu bảng trống
    }

    // 4. INSERT với ID tự sinh và is_active = 1 (Hoạt động)
    $sql = "INSERT INTO Locations (location_id, name, is_active) VALUES ('$id', '$name', 1)";

    if (mysqli_query($conn, $sql)) {
        header("Location: dia-diem.php?status=success");
        exit();
    } else {
        echo "Lỗi: " . mysqli_error($conn);
    }
} else {
    header("Location: them-dia-diem.php");
}
?>