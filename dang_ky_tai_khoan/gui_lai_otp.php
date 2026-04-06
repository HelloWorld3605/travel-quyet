<?php
// Bật lỗi để debug
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Gọi các thư viện cần thiết (Nhớ giữ đúng đường dẫn lùi 1 thư mục nhé)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../config/db.php';
require '../includes/PHPMailer/Exception.php';
require '../includes/PHPMailer/PHPMailer.php';
require '../includes/PHPMailer/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');

    if (empty($email)) {
        die("<script>alert('Lỗi: Không tìm thấy email!'); window.history.back();</script>");
    }

    // 1. Kiểm tra xem email này có đang nằm trong "Phòng chờ" (otp_register) không
    $stmt_check = $conn->prepare("SELECT full_name FROM otp_register WHERE email = ?");
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if ($result->num_rows === 0) {
        die("<script>alert('Lỗi: Không tìm thấy phiên đăng ký hoặc bạn đã xác thực rồi!'); window.location.href='../register.php';</script>");
    }
    
    $row = $result->fetch_assoc();
    $full_name = $row['full_name'];
    $stmt_check->close();

    // 2. Tạo mã OTP mới và gia hạn thêm 5 phút
    $new_otp_code = (string)rand(100000, 999999);
    $new_expires_at = date("Y-m-d H:i:s", strtotime('+5 minutes'));

    // 3. Cập nhật mã mới vào Database
    $stmt_update = $conn->prepare("UPDATE otp_register SET otp_code = ?, expires_at = ? WHERE email = ?");
    $stmt_update->bind_param("sss", $new_otp_code, $new_expires_at, $email);
    
    if ($stmt_update->execute()) {
        // 4. Gửi email mã mới bằng PHPMailer
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            
            // ⚠️ CHÚ Ý: ĐIỀN LẠI EMAIL VÀ MẬT KHẨU 16 CHỮ CÁI CỦA BẠN VÀO ĐÂY NHƯ FILE TRƯỚC
            $mail->Username   = 'quankaka146@gmail.com'; 
            $mail->Password   = 'sjizhkrdslnheyro';        
            
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;
            $mail->CharSet    = 'UTF-8';

            $mail->setFrom('quankaka146@gmail.com', 'Việt Nam Travel');
            $mail->addAddress($email, $full_name);

            $mail->isHTML(true);
            $mail->Subject = '[Gửi lại] Mã xác nhận đăng ký tài khoản mới';
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'>
                    <h2 style='color: #004370; text-align: center;'>Mã xác nhận mới của bạn</h2>
                    <p>Chào <b>{$full_name}</b>,</p>
                    <p>Theo yêu cầu của bạn, chúng tôi đã tạo một mã OTP mới. Vui lòng sử dụng mã gồm 6 chữ số dưới đây để hoàn tất đăng ký:</p>
                    <div style='text-align: center; margin: 30px 0;'>
                        <span style='font-size: 30px; font-weight: bold; color: #e53e3e; letter-spacing: 5px; background: #f7f9fb; padding: 15px 30px; border-radius: 10px; border: 2px dashed #e53e3e;'>
                            {$new_otp_code}
                        </span>
                    </div>
                    <p style='color: #718096; font-size: 14px; text-align: center;'><i>Mã này sẽ hết hạn sau 5 phút.</i></p>
                </div>
            ";

            $mail->send();

            // 5. Hiển thị lại giao diện nhập OTP (Giống hệt file trước, kèm thông báo đã gửi lại)
            echo '
            <script src="https://cdn.tailwindcss.com"></script>
            <div class="min-h-screen bg-[#f7f9fb] flex items-center justify-center p-6">
                <div class="bg-white p-10 rounded-[2rem] shadow-xl max-w-md w-full text-center border-t-4 border-green-500">
                    <h2 class="text-2xl font-black text-[#004370] mb-2">Đã gửi mã mới!</h2>
                    <p class="text-slate-500 text-sm mb-6">Một mã OTP mới đã được gửi đến <b class="text-[#004370]">' . $email . '</b>.</p>
                    
                    <form action="xac_thuc_otp.php" method="POST" class="space-y-4">
                        <input type="hidden" name="email" value="' . $email . '">
                        <input type="text" name="otp_nhap_vao" placeholder="Nhập 6 số vào đây" required maxlength="6"
                            class="w-full bg-[#f2f4f6] border-none rounded-xl py-4 px-6 text-center text-xl font-black tracking-widest outline-none focus:ring-2 focus:ring-[#004370]">
                        <button type="submit" class="w-full bg-[#004370] text-white py-4 rounded-xl font-black uppercase tracking-widest hover:bg-[#003050] transition-all">
                            Xác thực ngay
                        </button>
                    </form>

                    <div class="mt-6 border-t border-slate-100 pt-6">
                        <form action="gui_lai_otp.php" method="POST">
                            <input type="hidden" name="email" value="' . $email . '">
                            <button type="submit" class="text-slate-400 text-sm font-bold hover:text-[#004370] transition-colors underline">
                                Vẫn chưa nhận được? Gửi lại mã
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            ';

        } catch (Exception $e) {
            echo "<script>alert('Lỗi: Không thể gửi email. Chi tiết: {$mail->ErrorInfo}'); window.history.back();</script>";
        }
    } else {
        echo "Lỗi Backend: " . $conn->error;
    }

    $stmt_update->close();
    $conn->close();
}
?>