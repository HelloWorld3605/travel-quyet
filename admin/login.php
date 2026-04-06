<?php
session_start();
require_once '../config/db.php';
require_once '../includes/jwt_helper.php';

if (isset($_POST['login'])) {
    $user_input = mysqli_real_escape_string($conn, $_POST['email']);
    $password   = $_POST['password'];

    // 1. Truy vấn lấy user theo email (khớp với CSDL của bạn)
    $sql = "SELECT * FROM users WHERE email = '$user_input' AND status = 'ACTIVE' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        // Kiểm tra password: hỗ trợ cả bcrypt lẫn plain text
        $passwordOk = password_verify($password, $row['password']) || ($password === $row['password']);

        if ($passwordOk) {
            if ($row['role'] === 'ADMIN') {
                // Set JWT cookies để auth_middleware nhận ra
                $tokenData = [
                    'user_id' => $row['user_id'],
                    'role'    => $row['role'],
                ];
                $cookieLifetime = time() + (10 * 365 * 24 * 60 * 60); // 10 năm
                $accessToken  = JWTHelper::createToken($tokenData, null);
                $refreshToken = JWTHelper::createRefreshToken($tokenData);
                setcookie("access_token",  $accessToken,  $cookieLifetime, "/", "", false, true);
                setcookie("refresh_token", $refreshToken, $cookieLifetime, "/", "", false, true);

                // Session backup
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id']        = $row['user_id'];
                $_SESSION['admin_name']      = $row['full_name'];
                $_SESSION['admin_role']      = $row['role'];

                header('Location: index.php');
                exit();
            } else {
                $error = "Tài khoản của bạn không có quyền quản trị!";
            }
        } else {
            $error = "Mật khẩu không chính xác!";
        }
    } else {
        $error = "Email không tồn tại hoặc tài khoản bị khóa!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập Quản Trị - Việt Nam Travel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* CSS Reset cơ bản */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        /* Sử dụng Font Segoe UI để giống giao diện mẫu */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.3)), url('../uploads/background.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            width: 100%;
            max-width: 440px;
            padding: 40px;
            border-radius: 28px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            text-align: center;
        }

        /* Phần Logo và Tiêu đề */
        .login-logo {
            background-color: #004675; /* Màu xanh đậm của logo */
            color: #ffffff;
            width: 50px; height: 50px;
            border-radius: 12px;
            display: flex; justify-content: center; align-items: center;
            font-size: 20px;
            margin: 0 auto 16px;
        }

        h1 { color: #1a202c; font-size: 24px; font-weight: 700; margin-bottom: 4px; }
        .subtitle { color: #64748b; font-size: 14px; margin-bottom: 32px; }
        
        h2 { color: #1a202c; font-size: 20px; font-weight: 600; margin-bottom: 24px; }

        /* Styling cho Input */
        .input-group { text-align: left; margin-bottom: 20px; }
        .input-group label { display: block; color: #1a202c; font-weight: 600; font-size: 14px; margin-bottom: 8px; }
        
        .input-wrapper { position: relative; }
        .input-wrapper i { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 14px; }
        
        .input-wrapper input {
            width: 100%;
            padding: 12px 16px 12px 42px; /* Dừa chỗ cho icon bên trái */
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background-color: #f9fafb; /* Nền input xám rất nhạt */
            color: #1a202c;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }
        
        .input-wrapper input:focus { border-color: #004675; }

        /* Nút Đăng nhập */
        .login-btn {
            width: 100%;
            padding: 14px;
            background-color: #004675; /* Màu xanh đậm của nút */
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.2s;
            display: flex; justify-content: center; align-items: center;
            margin-top: 10px;
        }
        
        .login-btn i { margin-left: 8px; font-size: 12px; } /* Icon mũi tên bên phải */
        .login-btn:hover { background-color: #003355; }

        /* Phần Footer */
        .footer-text { font-size: 12px; color: #64748b; margin-top: 32px; line-height: 1.6; }
        .error-msg { color: #e53e3e; font-size: 13px; margin-bottom: 16px; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-logo"><i class="fa-solid fa-earth-asia"></i></div>
    <h1>Việt Nam Travel</h1>
    <p class="subtitle">Hệ thống quản trị nội dung</p>
    
    <h2>Đăng Nhập Quản Trị</h2>

    <?php if(isset($error)): ?>
        <p class="error-msg"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <label>Tên đăng nhập / Email</label>
            <div class="input-wrapper">
                <i class="fa-solid fa-user"></i>
                <input type="email" name="email" placeholder="admin@vietnamtravel.vn" required>
            </div>
        </div>
        
        <div class="input-group">
            <label>Mật khẩu</label>
            <div class="input-wrapper">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" placeholder="••••••••" required>
                <i class="fa-solid fa-eye" style="left: auto; right: 16px; cursor: pointer;"></i>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px; margin-bottom: 24px; color: #1a202c;">
            <label style="cursor: pointer;"><input type="checkbox" style="margin-right: 6px;"> Ghi nhớ đăng nhập</label>
            <a href="#" style="color: #004675; text-decoration: none; font-weight: 600;">Quên mật khẩu?</a>
        </div>

        <button type="submit" name="login" class="login-btn">➜ Đăng nhập</button>
    </form>

    <p class="footer-text">Truy cập bị hạn chế. Chỉ dành cho nhân viên ủy quyền.</p>
</div>

</body>
</html>