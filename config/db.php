
<?php

$host = "127.0.0.1";
$user = "root";
$pass = "123456";
$dbname = "test"; 
$port = 3306; // Cổng MySQL thực tế (đã xác nhận bằng netstat)

// Đưa thêm biến $port vào làm tham số thứ 5
$conn = mysqli_connect($host, $user, $pass, $dbname, $port);
define('BASE_URL', 'http://localhost/travel-blog-project1/');
if (!$conn) {
    die("Kết nối database thất bại: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
?>