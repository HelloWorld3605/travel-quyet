<?php
setcookie("access_token", "", time() - 3600, "/"); // Xóa Cookie JWT
session_start();
session_destroy(); // Xóa sạch Session
header("Location: index.php");
exit();
?>