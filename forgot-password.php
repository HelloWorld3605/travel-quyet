<?php
require_once 'config/db.php';
require_once 'includes/PHPMailer/Exception.php';
require_once 'includes/PHPMailer/PHPMailer.php';
require_once 'includes/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (isset($_POST['reset_request'])) {
    $email = $_POST['email'];
    $token = bin2hex(random_bytes(32)); // Tạo mã Token ngẫu nhiên
  

    // 1. Kiểm tra Email
    $stmt = $conn->prepare("SELECT user_id FROM Users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        // 2. Lưu Token vào DB
       // Bỏ luôn cái biến $expires đi
// Cho MySQL tự cộng thêm 15 phút từ giờ hiện tại của nó (NOW)
$update = $conn->prepare("UPDATE Users SET reset_token = ?, reset_expires = DATE_ADD(NOW(), INTERVAL 15 MINUTE) WHERE email = ?");
$update->bind_param("ss", $token, $email); // Giờ chỉ còn 2 biến là token và email (ss)
        $update->execute();

        // 3. Gửi Email bằng PHPMailer
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->CharSet = 'UTF-8';
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'quankaka146@gmail.com'; // Email của Quân
            $mail->Password   = 'sjizhkrdslnheyro';   // Mật khẩu ứng dụng Google
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('no-reply@vietnamtravel.vn', 'Viet Nam Travel');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Khôi phục mật khẩu - Viet Nam Travel';
            
            $resetLink = "http://localhost:8080/travel-blog-project1/reset-password.php?token=$token&email=$email";
            $mail->Body    = "Chào bạn, hãy bấm vào link sau để đặt lại mật khẩu (Link hết hạn sau 15 phút): <br> <a href='$resetLink'>$resetLink</a>";

            $mail->send();
            echo "<script>alert('Vui lòng kiểm tra email của bạn!');</script>";
        } catch (Exception $e) {
            echo "Lỗi gửi mail: {$mail->ErrorInfo}";
        }
    } else {
        echo "<script>alert('Email không tồn tại trên hệ thống!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu - Việt Nam Travel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Be Vietnam Pro', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-[#f7f9fb] text-[#191c1e] overflow-x-hidden">

    <div class="min-h-screen w-full flex items-center justify-center p-6 lg:p-12">
        
        <div class="flex w-full max-w-7xl bg-white rounded-[3.5rem] shadow-[0_40px_80px_-20px_rgba(0,67,112,0.12)] overflow-hidden">
            
            <div class="hidden lg:flex lg:w-1/2 relative min-h-[700px]">
                <img src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=1600" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-br from-[#004370]/90 via-[#004370]/40 to-transparent"></div>
                
                <div class="relative h-full flex flex-col justify-start p-20 text-white z-10">
                    <span class="bg-[#13ecda]/20 text-white border border-[#13ecda]/30 px-5 py-2 rounded-2xl text-[10px] font-black uppercase tracking-[0.3em] mb-8 w-max">HỖ TRỢ TÀI KHOẢN</span>
                    <h1 class="text-6xl font-black leading-[1.1] mb-6 max-w-xl tracking-tighter drop-shadow-lg">
                        Đừng lo lắng, chúng tôi sẽ giúp bạn.
                    </h1>
                    <p class="text-lg font-medium opacity-90 leading-relaxed max-w-lg italic">
                        Chỉ cần nhập email của bạn, một liên kết đặt lại mật khẩu sẽ được gửi đi trong tích tắc để bạn sớm trở lại hành trình.
                    </p>
                </div>
            </div>

            <div class="w-full lg:w-1/2 flex items-center justify-center p-10 lg:p-20 bg-white">
                
                <div class="max-w-[450px] w-full">
                    <div class="w-16 h-16 bg-[#eefcfb] rounded-[1.2rem] flex items-center justify-center mb-10 shadow-sm border border-[#13ecda]/20">
                        <span class="material-symbols-outlined text-[#004370] text-3xl font-black">lock_reset</span>
                    </div>
                    
                    <h2 class="text-5xl font-black text-[#004370] mb-4 tracking-tighter">Quên mật khẩu?</h2>
                    <p class="text-slate-400 text-base font-bold mb-12 leading-relaxed">
                        Nhập địa chỉ email đã đăng ký. Chúng tôi sẽ gửi hướng dẫn đặt lại mật khẩu cho bạn.
                    </p>

                    <form action="" method="POST" class="space-y-6">
                        <div>
                            <label class="block text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-4">Địa chỉ Email</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-6 top-1/2 -translate-y-1/2 text-slate-400">mail</span>
                                <input type="email" name="email" placeholder="email@example.com" required
                                    class="w-full bg-[#f2f4f6] border-none rounded-[1.5rem] py-5 pl-14 pr-6 outline-none focus:ring-2 focus:ring-[#d4e3ff] transition-all text-sm font-black text-[#004370]">
                            </div>
                        </div>

                        <button type="submit" name="reset_request" class="w-full bg-[#004370] text-white py-5 mt-4 rounded-[1.5rem] font-black text-sm shadow-xl shadow-[#004370]/20 hover:bg-[#003050] transition-all uppercase tracking-[0.2em] active:scale-95 flex items-center justify-center gap-4">
                            Khôi phục mật khẩu <span class="material-symbols-outlined text-[18px]">send</span>
                        </button>
                    </form>

                    <div class="mt-12 text-center">
                        <a href="login.php" class="inline-flex items-center gap-3 text-[11px] font-black text-slate-400 hover:text-[#004370] transition-colors uppercase tracking-[0.2em] group">
                            <span class="material-symbols-outlined text-[18px] group-hover:-translate-x-1 transition-transform">arrow_back</span> Quay lại Đăng nhập
                        </a>
                    </div>

                    <p class="text-center mt-20 text-[10px] font-bold text-slate-300 uppercase tracking-[0.3em]">
                        Cần hỗ trợ thêm? <a href="#" class="text-slate-400 hover:text-[#13ecda] transition-colors font-black ml-1">Liên hệ CSKH</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>