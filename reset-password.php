<?php
session_start();
require_once 'config/db.php';

$message = "";

if (isset($_GET['token']) && isset($_GET['email'])) {
    $token = mysqli_real_escape_string($conn, $_GET['token']);
    $email = mysqli_real_escape_string($conn, $_GET['email']);

    // Kiểm tra xem Token có khớp và còn hạn không
    $stmt = $conn->prepare("SELECT user_id FROM Users WHERE email = ? AND reset_token = ? AND reset_expires > NOW()");
    $stmt->bind_param("ss", $email, $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        if (isset($_POST['update_password'])) {
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];

            // Kiểm tra mật khẩu có trùng khớp không
            if ($password === $confirm_password) {
                $new_pass_hash = password_hash($password, PASSWORD_DEFAULT);
                
                // Cập nhật mật khẩu mới và XÓA Token
                $update = $conn->prepare("UPDATE Users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE email = ?");
                $update->bind_param("ss", $new_pass_hash, $email);
                $update->execute();
                
                // Hiển thị thông báo thành công và redirect
                echo "<script>alert('Đổi mật khẩu thành công! Bạn có thể đăng nhập ngay.'); window.location.href='login.php';</script>";
                exit();
            } else {
                $message = "<div class='text-red-500 bg-red-50 p-4 rounded-xl text-sm font-bold mb-6'>Mật khẩu xác nhận không trùng khớp! Vui lòng thử lại.</div>";
            }
        }
    } else {
        die("Link không hợp lệ hoặc đã hết hạn!");
    }
} else {
    die("Dữ liệu truy cập không hợp lệ!");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu mới | Việt Nam Travel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <style>body { font-family: 'Be Vietnam Pro', sans-serif; }</style>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white w-full max-w-md rounded-[2.5rem] p-8 md:p-12 shadow-xl shadow-slate-200/50 border border-slate-100">
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-cyan-50 rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm border border-cyan-100">
                <span class="material-symbols-outlined text-[#004370] text-5xl">lock_reset</span>
            </div>
            <p class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-1">VIỆT NAM TRAVEL</p>
            <h1 class="text-3xl font-black text-[#004370] tracking-tighter mb-2 uppercase">Đặt lại mật khẩu</h1>
            <p class="text-sm font-medium text-slate-500">Vui lòng nhập mật khẩu mới và xác nhận.</p>
        </div>

        <?php echo $message; ?>

        <form action="" method="POST" class="space-y-5">
            <div>
                <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Mật khẩu mới</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-5 top-1/2 -translate-y-1/2 text-slate-400">lock</span>
                    <input type="password" name="password" required placeholder="•••••••••" 
                           class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-14 py-4 text-sm font-bold text-slate-700 outline-none focus:ring-2 focus:ring-[#004370]/20 focus:border-[#004370] transition-all">
                    <span class="material-symbols-outlined absolute right-5 top-1/2 -translate-y-1/2 text-slate-400 cursor-pointer hover:text-[#004370]">visibility</span>
                </div>
            </div>
            <div>
                <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Nhập lại mật khẩu</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-5 top-1/2 -translate-y-1/2 text-slate-400">lock</span>
                    <input type="password" name="confirm_password" required placeholder="•••••••••" 
                           class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-14 py-4 text-sm font-bold text-slate-700 outline-none focus:ring-2 focus:ring-[#004370]/20 focus:border-[#004370] transition-all">
                </div>
            </div>

            <button type="submit" name="update_password" 
                    class="w-full bg-[#004370] hover:bg-slate-800 text-white rounded-2xl py-4 text-xs font-black uppercase tracking-widest transition-all shadow-lg shadow-[#004370]/20 mt-4 flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-sm">key</span> Cập nhật mật khẩu
            </button>
        </form>

        <div class="mt-8 text-center">
            <a href="login.php" class="text-sm font-bold text-slate-400 hover:text-[#004370] transition-colors flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-sm">arrow_back</span>Quay lại Đăng nhập
            </a>
        </div>
    </div>

</body>
</html>