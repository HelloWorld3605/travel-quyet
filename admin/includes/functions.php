<?php
/**
 * Hàm tự động sinh ID tiếp theo (VD: US012 -> US013)
 * @param mysqli $conn Biến kết nối CSDL
 * @param string $tableName Tên bảng cần lấy ID
 * @param string $columnName Tên cột ID
 * @param string $prefix Tiền tố (VD: 'CA', 'LO', 'US')
 * @return string ID mới
 */
function generateNextID($conn, $tableName, $columnName, $prefix) {
    // Lấy ID lớn nhất hiện tại trong bảng
    $sql = "SELECT $columnName FROM $tableName WHERE $columnName LIKE '$prefix%' ORDER BY $columnName DESC LIMIT 1";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $lastID = $row[$columnName]; // Ví dụ: CA030
        
        // Cắt bỏ phần chữ (CA), lấy phần số (030) và tăng thêm 1
        $number = (int)substr($lastID, strlen($prefix)) + 1;
        
        // Ghép lại với tiền tố và bù số 0 cho đủ 3 chữ số (VD: 31 -> 031)
        return $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
    } else {
        // Nếu bảng trống, bắt đầu từ 001
        return $prefix . "001";
    }
}
?>