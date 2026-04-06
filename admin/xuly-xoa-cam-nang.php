<?php
require_once '../includes/middlewares/admin_middleware.php';
checkAdmin();
require '../config/db.php';

$guide_id = mysqli_real_escape_string($conn, $_GET['id'] ?? '');
if ($guide_id === '') {
    header('Location: cam-nang.php');
    exit();
}

mysqli_query($conn, "DELETE FROM travel_guides WHERE guide_id = '$guide_id'");

header('Location: cam-nang.php?status=deleted');
exit();
