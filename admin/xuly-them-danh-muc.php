<?php
// 1. Kết nối CSDL
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);

    // 2. Kiểm tra rỗng
    if (empty($name)) {
        header("Location: them-danh-muc.php?error=empty");
        exit();
    }

    // 3. Kiểm tra trùng tên (Vì cột name cài UNIQUE)
    $check_dup = mysqli_query($conn, "SELECT * FROM Categories WHERE name = '$name'");
    if (mysqli_num_rows($check_dup) > 0) {
        header("Location: them-danh-muc.php?error=exists");
        exit();
    }

    // 4. THUẬT TOÁN TỰ ĐỘNG TẠO ID NỐI TIẾP (Phù hợp với Constraint)
    // Tìm ID cuối cùng trong bảng (Ví dụ: DM04, DM005...)
    $query_id = mysqli_query($conn, "SELECT category_id FROM Categories ORDER BY category_id DESC LIMIT 1");
    
    if (mysqli_num_rows($query_id) > 0) {
        $row = mysqli_fetch_assoc($query_id);
        $last_id = $row['category_id']; 
        
        // Tách phần chữ và phần số (VD: 'DM04' -> Chữ là 'DM', Số là '04')
        preg_match('/^([a-zA-Z]+)(\d+)$/', $last_id, $matches);
        
        if (count($matches) == 3) {
            $prefix = $matches[1]; // Lấy chữ 'DM'
            $number = (int)$matches[2]; // Lấy số 4
            $length = strlen($matches[2]); // Lấy độ dài số (Độ dài là 2)
            
            $new_number = $number + 1; // Cộng lên thành 5
            
            // Đắp lại số 0 cho đủ độ dài (Thành '05') và ghép lại với 'DM' -> 'DM05'
            $id = $prefix . str_pad($new_number, $length, '0', STR_PAD_LEFT); 
        } else {
            // Nếu format ID trong DB của bạn khác chuẩn trên, báo lỗi để mình sửa lại thuật toán
            die("Lỗi: Không nhận diện được định dạng ID cũ trong Database!");
        }
    } else {
        // TRƯỜNG HỢP BẢNG TRỐNG: 
        // Quân sửa lại chỗ này cho đúng với độ dài bạn cài trong Database nhé (VD: DM01 hoặc DM001)
        $id = 'DM001'; 
    }

    // 5. Thực hiện lệnh INSERT
    $sql = "INSERT INTO Categories (category_id, name) VALUES ('$id', '$name')";

    if (mysqli_query($conn, $sql)) {
        // Thành công: Quay lại trang danh sách
        header("Location: danh-muc.php?status=success");
        exit();
    } else {
        echo "Lỗi SQL: " . mysqli_error($conn);
    }
} else {
    header("Location: them-danh-muc.php");
    exit();
}
?>