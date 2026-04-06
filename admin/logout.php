<?php
session_start();
session_destroy(); // Hủy toàn bộ phiên làm việc
header("Location: login.php"); // Đá về trang đăng nhập
exit();
?>