<?php
/**
 * xuly-doi-mat-khau.php
 * Xử lý đổi mật khẩu + gửi email xác nhận cho user
 */
session_start();
require_once 'config/db.php';

// 1. Bảo vệ: Chỉ cho phép user đã đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: settings.php");
    exit();
}

$user_id         = $_SESSION['user_id'];
$current_pw      = $_POST['current_password']  ?? '';
$new_pw          = $_POST['new_password']       ?? '';
$confirm_pw      = $_POST['confirm_password']   ?? '';

// ─── Helper: redirect về settings.php kèm thông báo ───────────────────────
function redirect_with_msg(string $type, string $msg) {
    $_SESSION['pw_msg']  = $msg;
    $_SESSION['pw_type'] = $type; // 'success' | 'error'
    header("Location: settings.php");
    exit();
}

// 2. Validate cơ bản
if (empty($current_pw) || empty($new_pw) || empty($confirm_pw)) {
    redirect_with_msg('error', 'Vui lòng điền đầy đủ các trường mật khẩu.');
}

if ($new_pw !== $confirm_pw) {
    redirect_with_msg('error', 'Mật khẩu mới và xác nhận mật khẩu không khớp.');
}

if (strlen($new_pw) < 8) {
    redirect_with_msg('error', 'Mật khẩu mới phải có ít nhất 8 ký tự.');
}

if ($new_pw === $current_pw) {
    redirect_with_msg('error', 'Mật khẩu mới không được trùng với mật khẩu cũ.');
}

// 3. Lấy thông tin user từ DB
$stmt = $conn->prepare("SELECT full_name, email, password FROM Users WHERE user_id = ?");
$stmt->bind_param("s", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    redirect_with_msg('error', 'Không tìm thấy tài khoản. Vui lòng đăng nhập lại.');
}

// 4. Kiểm tra mật khẩu hiện tại
if (!password_verify($current_pw, $user['password'])) {
    redirect_with_msg('error', 'Mật khẩu hiện tại không đúng.');
}

// 5. Hash mật khẩu mới & cập nhật DB
$new_hash = password_hash($new_pw, PASSWORD_BCRYPT);
$stmt2 = $conn->prepare("UPDATE Users SET password = ? WHERE user_id = ?");
$stmt2->bind_param("ss", $new_hash, $user_id);

if (!$stmt2->execute()) {
    redirect_with_msg('error', 'Có lỗi khi lưu mật khẩu. Vui lòng thử lại.');
}
$stmt2->close();

// 6. Gửi email xác nhận
$to       = $user['email'];
$name     = $user['full_name'];
$subject  = '=?UTF-8?B?' . base64_encode('[Việt Nam Travel] Mật khẩu của bạn đã được thay đổi') . '?=';
$datetime = date('d/m/Y H:i:s');

$body = "
<!DOCTYPE html>
<html lang='vi'>
<head><meta charset='UTF-8'></head>
<body style='font-family: Be Vietnam Pro, Arial, sans-serif; background:#f7f9fb; padding:40px 0;'>
  <div style='max-width:560px; margin:0 auto; background:white; border-radius:24px; overflow:hidden; box-shadow:0 4px 24px rgba(0,67,112,0.08);'>
    
    <!-- Header -->
    <div style='background:linear-gradient(135deg,#004370,#0077b6); padding:36px 40px; text-align:center;'>
      <div style='font-size:28px; margin-bottom:8px;'>✈️</div>
      <h1 style='color:white; margin:0; font-size:20px; font-weight:900; letter-spacing:2px; text-transform:uppercase;'>Việt Nam Travel</h1>
    </div>

    <!-- Body -->
    <div style='padding:40px;'>
      <h2 style='color:#004370; font-size:22px; font-weight:900; margin:0 0 8px;'>Mật khẩu đã được thay đổi 🔐</h2>
      <p style='color:#64748b; font-size:14px; margin:0 0 24px;'>Xin chào <strong style='color:#004370;'>{$name}</strong>,</p>
      
      <div style='background:#f0f9ff; border-left:4px solid #004370; border-radius:12px; padding:20px 24px; margin-bottom:28px;'>
        <p style='margin:0; color:#0369a1; font-size:13px; font-weight:700;'>
          ✅ Mật khẩu tài khoản của bạn đã được cập nhật thành công lúc:<br>
          <span style='font-size:15px; color:#004370;'>{$datetime}</span>
        </p>
      </div>

      <p style='color:#64748b; font-size:13px; line-height:1.7;'>
        Nếu bạn <strong>không thực hiện thao tác này</strong>, tài khoản của bạn có thể đang bị xâm phạm. 
        Hãy liên hệ với chúng tôi ngay lập tức hoặc đổi lại mật khẩu.
      </p>

      <a href='http://localhost/travel-blog-project1/settings.php' 
         style='display:inline-block; margin-top:20px; background:#004370; color:white; text-decoration:none; 
                padding:14px 28px; border-radius:12px; font-weight:900; font-size:12px; letter-spacing:1px; text-transform:uppercase;'>
        Đi đến cài đặt tài khoản →
      </a>
    </div>

    <!-- Footer -->
    <div style='background:#f8fafc; padding:20px 40px; text-align:center; border-top:1px solid #f1f5f9;'>
      <p style='color:#94a3b8; font-size:11px; margin:0;'>
        © 2025 Việt Nam Travel · Email này được gửi tự động, vui lòng không reply.
      </p>
    </div>
  </div>
</body>
</html>
";

$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$headers .= "From: Việt Nam Travel <no-reply@vietnamtravel.local>\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// Gửi mail (thành công hay không cũng không block việc đổi password)
@mail($to, $subject, $body, $headers);

// 7. Thành công
redirect_with_msg('success', '✅ Mật khẩu đã được cập nhật thành công! Email xác nhận đã được gửi đến ' . htmlspecialchars($to));
