<?php
// Bật lỗi để debug
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $otp_nhap_vao = trim($_POST['otp_nhap_vao']);

    // 1. Tìm tài khoản trong "Phòng chờ" (otp_register)
    $stmt = $conn->prepare("SELECT * FROM otp_register WHERE email = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        die("<script>alert('Lỗi: Không tìm thấy phiên đăng ký!'); window.history.back();</script>");
    }

    $row = $result->fetch_assoc();
    $stmt->close();

    // 2. Kiểm tra xem mã OTP có đúng không?
    if ($otp_nhap_vao !== $row['otp_code']) {
        die("<script>alert('Mã OTP không chính xác. Vui lòng thử lại!'); window.history.back();</script>");
    }

    // 3. Kiểm tra xem mã OTP có bị quá hạn 5 phút chưa?
    if (strtotime($row['expires_at']) < time()) {
        die("<script>alert('Mã OTP đã hết hạn. Vui lòng đăng ký lại!'); window.location.href='dang-ky.html';</script>");
    }

    // ==========================================
    // NẾU OTP ĐÚNG -> BẮT ĐẦU CHUYỂN HỘ KHẨU VÀO BẢNG USERS
    // ==========================================

    // 4. Sinh mã user_id tự động bắt đầu bằng chữ 'US' (để không sập cái bẫy của bảng Users)
    // Tạo ra chuỗi kiểu: US123456 (tổng cộng 8 ký tự, vừa vặn với VARCHAR(10))
    $user_id = 'US' . rand(100000, 999999);

    // 5. Bê toàn bộ dữ liệu từ bảng tạm nhét vào bảng Users gốc
    $stmt_insert = $conn->prepare("INSERT INTO Users (user_id, email, password, full_name, avatar_url, role, status) VALUES (?, ?, ?, ?, ?, 'USER', 'ACTIVE')");
    $stmt_insert->bind_param("sssss", $user_id, $row['email'], $row['password'], $row['full_name'], $row['avatar_url']);

    if ($stmt_insert->execute()) {
        // 6. Xóa dữ liệu rác trong phòng chờ đi cho sạch sẽ
        $stmt_delete = $conn->prepare("DELETE FROM otp_register WHERE email = ?");
        $stmt_delete->bind_param("s", $email);
        $stmt_delete->execute();
        $stmt_delete->close();

        // 7. Thông báo thành công và chuyển hướng về trang Đăng nhập
        echo "
        <script>
            alert('🎉 Chúc mừng! Tài khoản của bạn đã được kích hoạt thành công. Vui lòng đăng nhập!');
            window.location.href = '../login.php'; 
        </script>";
        // Lưu ý: Nhớ đổi 'login.php' thành tên file đăng nhập HTML/PHP thật của bạn nhé.
    } else {
        echo "Lỗi khi chuyển hộ khẩu: " . $conn->error;
    }

    $stmt_insert->close();
    $conn->close();
}
?>