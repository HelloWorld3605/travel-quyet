<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Nhảy ra ngoài tìm middleware
require_once __DIR__ . '/../../includes/middlewares/admin_middleware.php';
$admin_data = checkAdmin(); 
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Quản trị Travel Blog - Dashboard</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;700;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { "primary": "#13ecda", "background-light": "#f6f8f8" },
                    fontFamily: { "display": ["Be Vietnam Pro"] }
                },
            },
        }
    </script>
    <link rel="stylesheet" href="../assets/css/admin-style.css"/>
    <style>
        body { font-family: 'Be Vietnam Pro', Inter, sans-serif; }
        .sidebar-active { background-color: rgba(19, 236, 218, 0.15); border-left: 4px solid var(--primary); }
    </style>
</head>
<body class="text-slate-900 font-display" style="background: var(--body-bg);">
<div class="flex h-screen overflow-hidden">