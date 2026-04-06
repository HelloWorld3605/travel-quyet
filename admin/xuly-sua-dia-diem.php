<?php
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = mysqli_real_escape_string($conn, $_POST['location_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $is_active = mysqli_real_escape_string($conn, $_POST['is_active']);

    $sql = "UPDATE Locations SET name = '$name', is_active = '$is_active' WHERE location_id = '$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: dia-diem.php?status=updated");
        exit();
    } else {
        echo "Lỗi cập nhật: " . mysqli_error($conn);
    }
}
?>