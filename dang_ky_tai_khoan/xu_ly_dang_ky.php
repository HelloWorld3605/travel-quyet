<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Nhúng thư viện PHPMailer (lùi 1 bước ra ngoài thư mục dang_ky_tai_khoan, rồi chui vào includes)
require '../includes/PHPMailer/Exception.php';
require '../includes/PHPMailer/PHPMailer.php';
require '../includes/PHPMailer/SMTP.php';
// Bật thông báo lỗi để debug
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Nhận dữ liệu text (Đã sửa cho khớp 100% name HTML)
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $full_name = trim($_POST['fullname'] ?? ''); 

    // 2. Validate cơ bản
    if (empty($email) || empty($password) || empty($full_name)) {
        die("<script>alert('Vui lòng điền đầy đủ thông tin!'); window.history.back();</script>");
    }

    // 3. Kiểm tra Email có tồn tại trong bảng Users gốc chưa
    $stmt_check = $conn->prepare("SELECT user_id FROM Users WHERE email = ?");
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $stmt_check->store_result();
    if ($stmt_check->num_rows > 0) {
        die("<script>alert('Lỗi: Email này đã được đăng ký!'); window.history.back();</script>");
    }
    $stmt_check->close();

    // 4. Xử lý Upload Ảnh Đại Diện (Avatar)
    $avatar_url = null;
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/avatars/';
        // Tự động tạo thư mục nếu chưa có
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true); 
        }
        
        // Lấy đuôi file và đổi tên để không bị trùng
        $file_ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
        $allowed_exts = ['jpg', 'jpeg', 'png', 'svg'];
        
        if (in_array($file_ext, $allowed_exts)) {
            $new_filename = uniqid('avatar_') . '.' . $file_ext;
            $target_path = $upload_dir . $new_filename;
            
            // Di chuyển file từ bộ nhớ tạm vào thư mục
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $target_path)) {
                $avatar_url = $target_path; // Lưu đường dẫn để nhét vào Database
            }
        }
    }

    // 5. Chuẩn bị dữ liệu an toàn & Sinh OTP
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $otp_code = (string)rand(100000, 999999);
    $expires_at = date("Y-m-d H:i:s", strtotime('+5 minutes'));

    // 6. Xóa OTP cũ (nếu có) và ném vào bảng otp_register
    $stmt_delete = $conn->prepare("DELETE FROM otp_register WHERE email = ?");
    $stmt_delete->bind_param("s", $email);
    $stmt_delete->execute();
    $stmt_delete->close();

    $stmt_insert = $conn->prepare("INSERT INTO otp_register (email, password, full_name, avatar_url, otp_code, expires_at) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt_insert->bind_param("ssssss", $email, $hashed_password, $full_name, $avatar_url, $otp_code, $expires_at);

    if ($stmt_insert->execute()) {
        // Bắt đầu gọi anh bồi bàn PHPMailer ra làm việc
        $mail = new PHPMailer(true);
        try {
            // Cấu hình "chìa khóa" Google của bạn
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'quankaka146@gmail.com'; // ĐIỀN EMAIL CỦA BẠN VÀO ĐÂY
            $mail->Password   = 'sjizhkrdslnheyro';        // ĐIỀN MẬT KHẨU 16 CHỮ CÁI VÀO ĐÂY (viết liền, không khoảng trắng)
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;
            $mail->CharSet    = 'UTF-8';

            // Thiết lập người gửi và người nhận
            $mail->setFrom('quankaka146@gmail.com', 'Việt Nam Travel'); // ĐIỀN EMAIL CỦA BẠN
            $mail->addAddress($email, $full_name); // Gửi đến cái email mà khách hàng vừa nhập trên giao diện

            // Nội dung Email
            $mail->isHTML(true);
            $mail->Subject = 'Mã xác nhận đăng ký tài khoản - Việt Nam Travel';
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'>
                    <h2 style='color: #004370; text-align: center;'>Chào mừng đến với Việt Nam Travel!</h2>
                    <p>Chào <b>{$full_name}</b>,</p>
                    <p>Cảm ơn bạn đã đăng ký tài khoản. Để hoàn tất, vui lòng sử dụng mã xác nhận gồm 6 chữ số dưới đây:</p>
                    <div style='text-align: center; margin: 30px 0;'>
                        <span style='font-size: 30px; font-weight: bold; color: #e53e3e; letter-spacing: 5px; background: #f7f9fb; padding: 15px 30px; border-radius: 10px; border: 2px dashed #e53e3e;'>
                            {$otp_code}
                        </span>
                    </div>
                    <p style='color: #718096; font-size: 14px; text-align: center;'><i>Mã này sẽ hết hạn sau 5 phút. Vui lòng không chia sẻ mã này cho bất kỳ ai.</i></p>
                </div>
            ";

            // Ra lệnh gửi!
            $mail->send();

            // Gửi xong thì mới hiện form nhập OTP ra màn hình (Lúc này màn hình tuyệt đối giấu nhẹm mã OTP)
            echo '
            <script src="https://cdn.tailwindcss.com"></script>
            <div class="min-h-screen bg-[#f7f9fb] flex items-center justify-center p-6">
                <div class="bg-white p-10 rounded-[2rem] shadow-xl max-w-md w-full text-center">
                    <h2 class="text-2xl font-black text-[#004370] mb-2">Kiểm tra Hòm Thư!</h2>
                    <p class="text-slate-500 text-sm mb-6">Chúng tôi vừa gửi một mã OTP gồm 6 chữ số đến email <b class="text-[#004370]">' . $email . '</b>.</p>
                    <form action="xac_thuc_otp.php" method="POST" class="space-y-4">
                        <input type="hidden" name="email" value="' . $email . '">
                        <input type="text" name="otp_nhap_vao" placeholder="Nhập 6 số vào đây" required maxlength="6"
                            class="w-full bg-[#f2f4f6] border-none rounded-xl py-4 px-6 text-center text-xl font-black tracking-widest outline-none focus:ring-2 focus:ring-[#004370]">
                        <button type="submit" class="w-full bg-[#004370] text-white py-4 rounded-xl font-black uppercase tracking-widest hover:bg-[#003050] transition-all">
                            Xác thực ngay
                        </button>
                    </form>
                    <div class="mt-6 border-t border-slate-100 pt-6">
    <p class="text-xs text-slate-500 font-bold mb-3">Chưa nhận được mã hoặc mã hết hạn?</p>
    <form action="gui_lai_otp.php" method="POST">
        <input type="hidden" name="email" value="' . $email . '">
        <button type="submit" class="text-[#004370] text-sm font-black hover:text-red-500 transition-colors uppercase tracking-widest">
            Gửi lại mã mới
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

    $stmt_insert->close();
    $conn->close();
}
?>