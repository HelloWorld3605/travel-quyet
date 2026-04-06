<?php
require_once '../includes/middlewares/admin_middleware.php';
checkAdmin();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cam-nang.php');
    exit();
}

$guide_id = mysqli_real_escape_string($conn, $_POST['guide_id'] ?? '');
$title = mysqli_real_escape_string($conn, trim($_POST['title'] ?? ''));
$slug = mysqli_real_escape_string($conn, trim($_POST['slug'] ?? ''));
$summary = mysqli_real_escape_string($conn, trim($_POST['summary'] ?? ''));
$province = mysqli_real_escape_string($conn, trim($_POST['province'] ?? ''));
$region = strtoupper(mysqli_real_escape_string($conn, trim($_POST['region'] ?? 'BAC')));
$best_time = mysqli_real_escape_string($conn, trim($_POST['best_time'] ?? ''));
$cover_image_url = mysqli_real_escape_string($conn, trim($_POST['cover_image_url'] ?? ''));
$status = strtoupper(mysqli_real_escape_string($conn, trim($_POST['status'] ?? 'DRAFT')));
$budget_min = (int)($_POST['budget_min'] ?? 0);
$budget_max = (int)($_POST['budget_max'] ?? 0);

if ($guide_id === '' || $title === '' || $slug === '' || $province === '' || $region === '') {
    die('Du lieu bat buoc dang bi thieu.');
}

if ($status === 'PUBLIC') {
    $status = 'PUBLISHED';
}
if (!in_array($status, ['PUBLISHED', 'DRAFT'], true)) {
    $status = 'DRAFT';
}

if (!in_array($region, ['BAC', 'TRUNG', 'NAM'], true)) {
    $region = 'BAC';
}

if ($budget_max < $budget_min) {
    $tmp = $budget_min;
    $budget_min = $budget_max;
    $budget_max = $tmp;
}

$sql = "UPDATE travel_guides
        SET title = '$title',
            slug = '$slug',
            summary = '$summary',
            province = '$province',
            region = '$region',
            best_time = '$best_time',
            cover_image_url = '$cover_image_url',
            budget_min = $budget_min,
            budget_max = $budget_max,
            status = '$status',
            updated_at = NOW()
        WHERE guide_id = '$guide_id'";

if (mysqli_query($conn, $sql)) {
    header('Location: cam-nang.php?status=updated');
    exit();
}

die('Loi cap nhat cam nang: ' . mysqli_error($conn));
