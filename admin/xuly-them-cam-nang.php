<?php
require_once '../includes/middlewares/admin_middleware.php';
checkAdmin();
require '../config/db.php';

function vn_slug($text)
{
    $text = trim((string)$text);
    $text = strtolower($text);
    $converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
    if ($converted !== false) {
        $text = $converted;
    }
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

function save_uploaded_images($filesBySection, $sectionType)
{
    $saved = [];
    if (!isset($filesBySection['name'][$sectionType]) || !is_array($filesBySection['name'][$sectionType])) {
        return $saved;
    }

    $targetDir = __DIR__ . '/../uploads/guides/sections/';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $names = $filesBySection['name'][$sectionType];
    $tmpNames = $filesBySection['tmp_name'][$sectionType];
    $errors = $filesBySection['error'][$sectionType];

    for ($i = 0; $i < count($names); $i++) {
        if (($errors[$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            continue;
        }

        $originalName = (string)$names[$i];
        $tmpName = (string)$tmpNames[$i];
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt, true)) {
            continue;
        }

        $newName = 'section_' . strtolower($sectionType) . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $targetPath = $targetDir . $newName;
        if (is_uploaded_file($tmpName) && move_uploaded_file($tmpName, $targetPath)) {
            $saved[] = 'uploads/guides/sections/' . $newName;
        }
    }

    return $saved;
}

function save_cover_image($file)
{
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return '';
    }

    $targetDir = __DIR__ . '/../uploads/guides/covers/';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $originalName = (string)($file['name'] ?? '');
    $tmpName = (string)($file['tmp_name'] ?? '');
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    if (!in_array($ext, $allowedExt, true)) {
        return '';
    }

    $newName = 'guide_cover_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $targetPath = $targetDir . $newName;
    if (is_uploaded_file($tmpName) && move_uploaded_file($tmpName, $targetPath)) {
        return 'uploads/guides/covers/' . $newName;
    }

    return '';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cam-nang.php');
    exit();
}

$title = mysqli_real_escape_string($conn, trim($_POST['title'] ?? ''));
$slug_input = trim($_POST['slug'] ?? '');
$summary = mysqli_real_escape_string($conn, trim($_POST['summary'] ?? ''));
$cover_image_url = '';
$province = mysqli_real_escape_string($conn, trim($_POST['province'] ?? ''));
$region = strtoupper(trim($_POST['region'] ?? 'BAC'));
$best_time = mysqli_real_escape_string($conn, trim($_POST['best_time'] ?? ''));
$status = strtoupper(trim($_POST['status'] ?? 'DRAFT'));
$budget_min = (int)($_POST['budget_min'] ?? 0);
$budget_max = (int)($_POST['budget_max'] ?? 0);

$section_headings = $_POST['section_heading'] ?? [];
$section_bodies = $_POST['section_body'] ?? [];
$section_files = $_FILES['section_images'] ?? null;
$faq_question = mysqli_real_escape_string($conn, trim($_POST['faq_question'] ?? ''));
$faq_answer = mysqli_real_escape_string($conn, trim($_POST['faq_answer'] ?? ''));

$sectionConfigs = [
    'TONG_QUAN' => 'Tổng quan',
    'DI_CHUYEN' => 'Di chuyển',
    'LUU_TRU' => 'Lưu trú',
    'AN_UONG' => 'Ăn uống',
    'LICH_TRINH' => 'Lịch trình',
    'CHI_PHI' => 'Chi phí',
    'LUU_Y' => 'Lưu ý',
];

if ($title === '' || $summary === '' || $province === '') {
    header('Location: them-cam-nang.php?error=empty');
    exit();
}

if (!in_array($region, ['BAC', 'TRUNG', 'NAM'], true)) {
    $region = 'BAC';
}
if ($status === 'PUBLIC') {
    $status = 'PUBLISHED';
}
if (!in_array($status, ['DRAFT', 'PUBLISHED'], true)) {
    $status = 'DRAFT';
}
if ($budget_min < 0) {
    $budget_min = 0;
}
if ($budget_max < 0) {
    $budget_max = 0;
}
if ($budget_max > 0 && $budget_max < $budget_min) {
    $tmp = $budget_max;
    $budget_max = $budget_min;
    $budget_min = $tmp;
}

$slug_base = vn_slug($slug_input !== '' ? $slug_input : html_entity_decode($title, ENT_QUOTES, 'UTF-8'));
if ($slug_base === '') {
    $slug_base = 'cam-nang-' . time();
}

$slug = $slug_base;
$seq = 2;
while (true) {
    $safe_slug = mysqli_real_escape_string($conn, $slug);
    $check_slug = mysqli_query($conn, "SELECT guide_id FROM travel_guides WHERE slug = '$safe_slug' LIMIT 1");
    if ($check_slug && mysqli_num_rows($check_slug) === 0) {
        break;
    }
    $slug = $slug_base . '-' . $seq;
    $seq++;
}

$res_last = mysqli_query($conn, "SELECT guide_id FROM travel_guides ORDER BY guide_id DESC LIMIT 1");
if ($res_last && mysqli_num_rows($res_last) > 0) {
    $last_id = mysqli_fetch_assoc($res_last)['guide_id'];
    if (preg_match('/^GD(\d+)$/', $last_id, $m)) {
        $guide_id = 'GD' . str_pad(((int)$m[1]) + 1, 4, '0', STR_PAD_LEFT);
    } else {
        $guide_id = 'GD' . date('His');
    }
} else {
    $guide_id = 'GD0001';
}

$created_by = mysqli_real_escape_string($conn, $_SESSION['admin_id'] ?? ($_SESSION['user_id'] ?? 'ADMIN'));
$safe_slug = mysqli_real_escape_string($conn, $slug);
$cover_image_url = save_cover_image($_FILES['cover_image_file'] ?? []);
$safe_cover = mysqli_real_escape_string($conn, $cover_image_url);

$sql_insert = "INSERT INTO travel_guides
    (guide_id, title, slug, summary, cover_image_url, province, region, best_time, budget_min, budget_max, status, created_by)
    VALUES
    ('$guide_id', '$title', '$safe_slug', '$summary', '$safe_cover', '$province', '$region', '$best_time', $budget_min, $budget_max, '$status', '$created_by')";

if (!mysqli_query($conn, $sql_insert)) {
    die('Lỗi thêm cẩm nang: ' . mysqli_error($conn));
}

foreach ($sectionConfigs as $sectionType => $defaultLabel) {
    $rawHeading = trim((string)($section_headings[$sectionType] ?? ''));
    $rawBody = trim((string)($section_bodies[$sectionType] ?? ''));

    if ($rawBody === '') {
        continue;
    }

    $safeHeading = mysqli_real_escape_string($conn, $rawHeading !== '' ? $rawHeading : $defaultLabel);
    $safeBody = mysqli_real_escape_string($conn, $rawBody);
    $sortOrder = array_search($sectionType, array_keys($sectionConfigs), true) + 1;

    mysqli_query($conn, "INSERT INTO travel_guide_sections (guide_id, section_type, heading, image_url, body, sort_order)
                         VALUES ('$guide_id', '$sectionType', '$safeHeading', '', '$safeBody', $sortOrder)");

    $sectionId = (int)mysqli_insert_id($conn);
    $uploadedImages = $section_files ? save_uploaded_images($section_files, $sectionType) : [];
    if (!empty($uploadedImages)) {
        $firstImage = mysqli_real_escape_string($conn, $uploadedImages[0]);
        mysqli_query($conn, "UPDATE travel_guide_sections SET image_url = '$firstImage' WHERE section_id = $sectionId");

        $imgSort = 1;
        foreach ($uploadedImages as $img) {
            $safeImg = mysqli_real_escape_string($conn, $img);
            mysqli_query($conn, "INSERT INTO travel_guide_section_images (section_id, image_url, sort_order)
                                 VALUES ($sectionId, '$safeImg', $imgSort)");
            $imgSort++;
        }
    }
}

if ($faq_question !== '' && $faq_answer !== '') {
    mysqli_query($conn, "INSERT INTO travel_guide_faqs (guide_id, question, answer, sort_order)
                         VALUES ('$guide_id', '$faq_question', '$faq_answer', 1)");
}

header('Location: cam-nang.php?status=success');
exit();
