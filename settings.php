<?php 
    session_start();
    require_once 'config/db.php'; // Bắt buộc phải có cái này TRƯỚC khi gọi header

    function ensure_user_settings_table($conn) {
        $sql = "
            CREATE TABLE IF NOT EXISTS user_settings (
                user_id VARCHAR(20) NOT NULL,
                profile_visibility ENUM('PUBLIC','PRIVATE') NOT NULL DEFAULT 'PUBLIC',
                show_email_profile TINYINT(1) NOT NULL DEFAULT 0,
                notify_like TINYINT(1) NOT NULL DEFAULT 1,
                notify_comment TINYINT(1) NOT NULL DEFAULT 1,
                notify_follow TINYINT(1) NOT NULL DEFAULT 1,
                updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (user_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";

        return mysqli_query($conn, $sql) !== false;
    }

    // 1. Kiểm tra đăng nhập, nếu chưa đăng nhập thì đá ra trang login
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    $user_id = $_SESSION['user_id'];

    if (!ensure_user_settings_table($conn)) {
        error_log('settings.php: cannot ensure user_settings table: ' . mysqli_error($conn));
    }

    $basic_msg = '';
    $basic_msg_type = 'error';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_basic_settings') {
        $full_name = trim($_POST['full_name'] ?? '');
        $profile_visibility = (($_POST['profile_visibility'] ?? 'PUBLIC') === 'PRIVATE') ? 'PRIVATE' : 'PUBLIC';
        $show_email_profile = isset($_POST['show_email_profile']) ? 1 : 0;
        $notify_like = isset($_POST['notify_like']) ? 1 : 0;
        $notify_comment = isset($_POST['notify_comment']) ? 1 : 0;
        $notify_follow = isset($_POST['notify_follow']) ? 1 : 0;

        if ($full_name === '') {
            $basic_msg = 'Họ và tên không được để trống.';
            $basic_msg_type = 'error';
        } else {
            $stmt_update_user = $conn->prepare("UPDATE users SET full_name = ? WHERE user_id = ?");
            $stmt_update_user->bind_param("ss", $full_name, $user_id);
            $ok_user = $stmt_update_user->execute();

            $stmt_settings = $conn->prepare("\n                INSERT INTO user_settings (user_id, profile_visibility, show_email_profile, notify_like, notify_comment, notify_follow)\n                VALUES (?, ?, ?, ?, ?, ?)\n                ON DUPLICATE KEY UPDATE\n                    profile_visibility = VALUES(profile_visibility),\n                    show_email_profile = VALUES(show_email_profile),\n                    notify_like = VALUES(notify_like),\n                    notify_comment = VALUES(notify_comment),\n                    notify_follow = VALUES(notify_follow)\n            ");
            $stmt_settings->bind_param("ssiiii", $user_id, $profile_visibility, $show_email_profile, $notify_like, $notify_comment, $notify_follow);
            $ok_settings = $stmt_settings->execute();

            if ($ok_user && $ok_settings) {
                $basic_msg = 'Đã lưu cài đặt cơ bản thành công.';
                $basic_msg_type = 'success';
            } else {
                $basic_msg = 'Không thể lưu cài đặt lúc này. Vui lòng thử lại.';
                $basic_msg_type = 'error';
            }
        }
    }

    // 2. Kéo dữ liệu chính chủ của User từ Database
    $stmt = $conn->prepare("SELECT full_name, email, avatar_url, role, password FROM users WHERE user_id = ?");
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    $settings = [
        'profile_visibility' => 'PUBLIC',
        'show_email_profile' => 0,
        'notify_like' => 1,
        'notify_comment' => 1,
        'notify_follow' => 1,
    ];

    $settings_q = mysqli_query($conn, "SELECT profile_visibility, show_email_profile, notify_like, notify_comment, notify_follow FROM user_settings WHERE user_id = '" . mysqli_real_escape_string($conn, $user_id) . "' LIMIT 1");
    if ($settings_q && mysqli_num_rows($settings_q) > 0) {
        $settings_db = mysqli_fetch_assoc($settings_q);
        $settings['profile_visibility'] = (($settings_db['profile_visibility'] ?? 'PUBLIC') === 'PRIVATE') ? 'PRIVATE' : 'PUBLIC';
        $settings['show_email_profile'] = (int)($settings_db['show_email_profile'] ?? 0);
        $settings['notify_like'] = (int)($settings_db['notify_like'] ?? 1);
        $settings['notify_comment'] = (int)($settings_db['notify_comment'] ?? 1);
        $settings['notify_follow'] = (int)($settings_db['notify_follow'] ?? 1);
    }

    // Xử lý đường dẫn ảnh đại diện (gọt ../ nếu có)
    $clean_avatar = str_replace('../', '', $user['avatar_url']);
    $avatar = !empty($clean_avatar) ? $clean_avatar : 'assets/img/profile.png';

    // 3. Đếm tổng số bài viết thực tế của user này
    $query_posts = mysqli_query($conn, "SELECT COUNT(*) as total_posts FROM blogs WHERE user_id = '$user_id'");
    $post_data = mysqli_fetch_assoc($query_posts);
    $total_posts = $post_data['total_posts'];

    // 4. Khai báo trang hiện tại và nạp Header (Giờ thì $conn đã sẵn sàng!)
    $currentPage = 'settings.php'; 
    include 'includes/header.php'; 
?>

<div class="bg-[#f8fafc] min-h-screen font-['Be_Vietnam_Pro'] pb-20">
    
    <div class="relative w-full">
        <div class="h-[300px] w-full bg-slate-200 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=1600" class="w-full h-full object-cover">
        </div>
        
        <div class="max-w-[1400px] mx-auto px-10">
            <div class="bg-white rounded-[2.5rem] p-10 -mt-24 relative z-10 shadow-sm border border-slate-100 flex justify-between items-end">
                <div class="flex gap-10 items-center">
                    <div class="relative">
                        <img src="<?php echo htmlspecialchars($avatar); ?>" class="w-40 h-40 rounded-[3rem] border-8 border-white shadow-2xl object-cover bg-white">
                    </div>
                    <div>
                        <h1 class="text-4xl font-black text-[#004370] tracking-tighter mb-2"><?php echo htmlspecialchars($user['full_name']); ?></h1>
                        <p class="text-[#717781] text-sm font-medium mb-4 italic"><?php echo htmlspecialchars($user['email']); ?></p>
                        <span class="inline-flex items-center gap-2 bg-[#d4e3ff] text-[#004370] text-[10px] font-black px-5 py-2.5 rounded-2xl uppercase tracking-[0.2em]">
                            <span class="w-2 h-2 bg-[#13ecda] rounded-full"></span> 
                            <?php echo htmlspecialchars($user['role'] ?? 'NGƯỜI DÙNG'); ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-[1400px] mx-auto px-10 mt-12 grid grid-cols-12 gap-10">
        
        <aside class="col-span-3 space-y-8">
            <div class="bg-white rounded-[2.5rem] p-5 shadow-sm border border-slate-100">
                <nav class="flex flex-col space-y-2 p-2 bg-slate-50 rounded-[2rem]">
                    
                    <a href="profile.php" 
                       class="flex items-center gap-4 px-6 py-4 rounded-2xl font-black text-[12px] uppercase tracking-widest transition-all duration-300 
                       <?php echo ($currentPage == 'profile.php') ? 'bg-[#eefcfb] text-[#004370] shadow-sm translate-x-1' : 'text-slate-500 hover:bg-white hover:text-[#004370]'; ?>">
                        <span class="material-symbols-outlined text-xl">article</span>
                        <span>BÀI VIẾT CỦA TÔI</span>
                    </a>

                    <a href="favorites.php" 
                       class="flex items-center gap-4 px-6 py-4 rounded-2xl font-black text-[12px] uppercase tracking-widest transition-all duration-300 
                       <?php echo ($currentPage == 'favorites.php') ? 'bg-[#eefcfb] text-[#004370] shadow-sm translate-x-1' : 'text-slate-500 hover:bg-white hover:text-[#004370]'; ?>">
                        <span class="material-symbols-outlined text-xl">favorite</span>
                        <span>BÀI VIẾT YÊU THÍCH</span>
                    </a>

                    <a href="settings.php" 
                       class="flex items-center gap-4 px-6 py-4 rounded-2xl font-black text-[12px] uppercase tracking-widest transition-all duration-300 
                       <?php echo ($currentPage == 'settings.php') ? 'bg-[#eefcfb] text-[#004370] shadow-sm translate-x-1' : 'text-slate-500 hover:bg-white hover:text-[#004370]'; ?>">
                        <span class="material-symbols-outlined text-xl">settings</span>
                        <span>CÀI ĐẶT TÀI KHOẢN</span>
                    </a>
                    
                </nav>
            </div>
            <div class="bg-[#eefcfb] rounded-[2.5rem] p-10 border border-[#d1f7f4]">
                <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-8">Số liệu thống kê</h4>
                <div class="space-y-6">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-slate-500">Tổng bài viết</span>
                        <span class="text-lg font-black text-[#1e293b]"><?php echo $total_posts; ?></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-slate-500">Lượt yêu thích</span>
                        <span class="text-lg font-black text-[#1e293b]">0</span>
                    </div>
                </div>
            </div>
        </aside>

        <main class="col-span-9 space-y-8">
            <h3 class="text-2xl font-black text-[#1e293b] italic mb-6 px-2">Cài đặt tài khoản</h3>

            <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-slate-100">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-[#d4e3ff] rounded-2xl flex items-center justify-center text-[#004370]">
                        <span class="material-symbols-outlined">manage_accounts</span>
                    </div>
                    <div>
                        <h4 class="text-lg font-black text-[#1e293b]">Thông tin cơ bản</h4>
                        <p class="text-xs text-slate-400 font-medium">Cập nhật hồ sơ và tuỳ chọn riêng tư cơ bản</p>
                    </div>
                </div>

                <?php if (!empty($basic_msg)): ?>
                <div class="mb-6 flex items-start gap-3 px-5 py-4 rounded-2xl <?php echo $basic_msg_type === 'success' ? 'bg-emerald-50 border border-emerald-200' : 'bg-red-50 border border-red-200'; ?>">
                    <span class="material-symbols-outlined text-xl mt-0.5 <?php echo $basic_msg_type === 'success' ? 'text-emerald-500' : 'text-red-500'; ?>">
                        <?php echo $basic_msg_type === 'success' ? 'check_circle' : 'error'; ?>
                    </span>
                    <p class="text-sm font-bold <?php echo $basic_msg_type === 'success' ? 'text-emerald-700' : 'text-red-700'; ?>"><?php echo htmlspecialchars($basic_msg); ?></p>
                </div>
                <?php endif; ?>

                <form method="POST" class="space-y-8">
                    <input type="hidden" name="action" value="save_basic_settings">

                    <div class="grid grid-cols-2 gap-6">
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Họ và tên hiển thị</label>
                            <input type="text" name="full_name" required value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" class="w-full bg-[#f2f4f6] border-none rounded-xl py-3.5 px-5 text-sm font-bold text-[#004370] focus:ring-2 focus:ring-[#d4e3ff] outline-none transition-all">
                        </div>

                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Trạng thái hồ sơ</label>
                            <select name="profile_visibility" class="w-full bg-[#f2f4f6] border-none rounded-xl py-3.5 px-5 text-sm font-bold text-[#004370] focus:ring-2 focus:ring-[#d4e3ff] outline-none transition-all">
                                <option value="PUBLIC" <?php echo ($settings['profile_visibility'] === 'PUBLIC') ? 'selected' : ''; ?>>Công khai</option>
                                <option value="PRIVATE" <?php echo ($settings['profile_visibility'] === 'PRIVATE') ? 'selected' : ''; ?>>Riêng tư</option>
                            </select>
                        </div>
                    </div>

                    <div class="bg-slate-50 border border-slate-100 rounded-2xl p-5">
                        <h5 class="text-xs font-black uppercase tracking-widest text-slate-500 mb-4">Thông tin riêng tư</h5>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between gap-4">
                                <span class="font-bold text-slate-500">Mã người dùng</span>
                                <span class="font-black text-[#1e293b]"><?php echo htmlspecialchars($user_id); ?></span>
                            </div>
                            <div class="flex justify-between gap-4">
                                <span class="font-bold text-slate-500">Email đăng nhập</span>
                                <span class="font-black text-[#1e293b]"><?php echo htmlspecialchars($user['email'] ?? ''); ?></span>
                            </div>
                        </div>

                        <label class="mt-5 flex items-center justify-between p-4 bg-white rounded-xl border border-slate-200 cursor-pointer">
                            <div>
                                <p class="text-sm font-black text-[#1e293b]">Hiển thị email trên hồ sơ</p>
                                <p class="text-[11px] text-slate-500">Nếu bật, người khác có thể thấy email tại trang profile của bạn</p>
                            </div>
                            <input type="checkbox" name="show_email_profile" <?php echo !empty($settings['show_email_profile']) ? 'checked' : ''; ?> class="w-10 h-5 bg-slate-200 rounded-full appearance-none checked:bg-[#13ecda] relative cursor-pointer transition-all before:content-[''] before:absolute before:w-4 before:h-4 before:bg-white before:rounded-full before:top-0.5 before:left-0.5 checked:before:left-5 before:transition-all">
                        </label>
                    </div>

                    <div class="bg-slate-50 border border-slate-100 rounded-2xl p-5">
                        <h5 class="text-xs font-black uppercase tracking-widest text-slate-500 mb-4">Thông báo cơ bản</h5>
                        <div class="space-y-3">
                            <label class="flex items-center justify-between p-4 bg-white rounded-xl border border-slate-200 cursor-pointer">
                                <div>
                                    <p class="text-sm font-black text-[#1e293b]">Thông báo khi được yêu thích</p>
                                    <p class="text-[11px] text-slate-500">Nhận thông báo khi có người thả yêu thích bài viết của bạn</p>
                                </div>
                                <input type="checkbox" name="notify_like" <?php echo !empty($settings['notify_like']) ? 'checked' : ''; ?> class="w-10 h-5 bg-slate-200 rounded-full appearance-none checked:bg-[#13ecda] relative cursor-pointer transition-all before:content-[''] before:absolute before:w-4 before:h-4 before:bg-white before:rounded-full before:top-0.5 before:left-0.5 checked:before:left-5 before:transition-all">
                            </label>

                            <label class="flex items-center justify-between p-4 bg-white rounded-xl border border-slate-200 cursor-pointer">
                                <div>
                                    <p class="text-sm font-black text-[#1e293b]">Thông báo bình luận</p>
                                    <p class="text-[11px] text-slate-500">Nhận thông báo khi có bình luận mới trong bài viết của bạn</p>
                                </div>
                                <input type="checkbox" name="notify_comment" <?php echo !empty($settings['notify_comment']) ? 'checked' : ''; ?> class="w-10 h-5 bg-slate-200 rounded-full appearance-none checked:bg-[#13ecda] relative cursor-pointer transition-all before:content-[''] before:absolute before:w-4 before:h-4 before:bg-white before:rounded-full before:top-0.5 before:left-0.5 checked:before:left-5 before:transition-all">
                            </label>

                            <label class="flex items-center justify-between p-4 bg-white rounded-xl border border-slate-200 cursor-pointer">
                                <div>
                                    <p class="text-sm font-black text-[#1e293b]">Thông báo theo dõi</p>
                                    <p class="text-[11px] text-slate-500">Nhận thông báo khi có người theo dõi bạn</p>
                                </div>
                                <input type="checkbox" name="notify_follow" <?php echo !empty($settings['notify_follow']) ? 'checked' : ''; ?> class="w-10 h-5 bg-slate-200 rounded-full appearance-none checked:bg-[#13ecda] relative cursor-pointer transition-all before:content-[''] before:absolute before:w-4 before:h-4 before:bg-white before:rounded-full before:top-0.5 before:left-0.5 checked:before:left-5 before:transition-all">
                            </label>
                        </div>
                    </div>

                    <div>
                        <button type="submit" class="bg-[#004370] text-white px-8 py-3.5 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-slate-800 transition-all shadow-lg shadow-[#004370]/10">Lưu cài đặt cơ bản</button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-slate-100">
                <?php
                // Hiển thị thông báo sau khi đổi mật khẩu
                if (!empty($_SESSION['pw_msg'])):
                    $msg_type = $_SESSION['pw_type'] ?? 'error';
                    $msg_text = $_SESSION['pw_msg'];
                    unset($_SESSION['pw_msg'], $_SESSION['pw_type']);
                    $is_success = $msg_type === 'success';
                ?>
                <div class="mb-6 flex items-start gap-3 px-5 py-4 rounded-2xl
                    <?php echo $is_success ? 'bg-emerald-50 border border-emerald-200' : 'bg-red-50 border border-red-200'; ?>">
                    <span class="material-symbols-outlined text-xl mt-0.5
                        <?php echo $is_success ? 'text-emerald-500' : 'text-red-500'; ?>">
                        <?php echo $is_success ? 'check_circle' : 'error'; ?>
                    </span>
                    <p class="text-sm font-bold <?php echo $is_success ? 'text-emerald-700' : 'text-red-700'; ?>">
                        <?php echo htmlspecialchars($msg_text); ?>
                    </p>
                </div>
                <?php endif; ?>
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-[#004370]">
                        <span class="material-symbols-outlined">lock_reset</span>
                    </div>
                    <div>
                        <h4 class="text-lg font-black text-[#1e293b]">Đổi mật khẩu</h4>
                        <p class="text-xs text-slate-400 font-medium">Cập nhật mật khẩu mới để bảo mật tài khoản</p>
                    </div>
                </div>

                <?php 
                // Kiểm tra xem user có mật khẩu không (Nếu rỗng/NULL tức là đăng nhập bằng Google)
                if (!empty($user['password'])): 
                ?>
                    <form action="xuly-doi-mat-khau.php" method="POST" class="grid grid-cols-2 gap-6">
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Mật khẩu hiện tại</label>
                            <input type="password" name="current_password" required class="w-full bg-[#f2f4f6] border-none rounded-xl py-3.5 px-5 text-sm font-bold text-[#004370] focus:ring-2 focus:ring-[#d4e3ff] outline-none transition-all">
                        </div>
                        <div class="hidden md:block"></div> 
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Mật khẩu mới</label>
                            <input type="password" name="new_password" required class="w-full bg-[#f2f4f6] border-none rounded-xl py-3.5 px-5 text-sm font-bold text-[#004370] focus:ring-2 focus:ring-[#d4e3ff] outline-none transition-all">
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Xác nhận mật khẩu mới</label>
                            <input type="password" name="confirm_password" required class="w-full bg-[#f2f4f6] border-none rounded-xl py-3.5 px-5 text-sm font-bold text-[#004370] focus:ring-2 focus:ring-[#d4e3ff] outline-none transition-all">
                        </div>
                        <div class="col-span-2 pt-2">
                            <button type="submit" class="bg-[#004370] text-white px-8 py-3.5 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-slate-800 transition-all shadow-lg shadow-[#004370]/10">Cập nhật mật khẩu</button>
                        </div>
                    </form>
                
                <?php else: ?>
                    <div class="bg-[#f0f9ff] border border-[#bae6fd] rounded-2xl p-6 flex items-start gap-4">
                        <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shrink-0 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" class="w-5 h-5">
    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
</svg>
                        </div>
                        <div>
                            <h5 class="text-[#0369a1] font-black text-sm mb-1">Tài khoản liên kết Google</h5>
                            <p class="text-xs font-medium text-slate-500 leading-relaxed">Bạn đang sử dụng tài khoản Google để đăng nhập vào hệ thống. Mật khẩu của bạn được bảo vệ an toàn bởi Google nên không cần thiết lập tại đây.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="bg-red-50 rounded-[2.5rem] p-10 border border-red-100">
    <h4 class="text-sm font-black text-red-600 uppercase tracking-widest mb-2">Vùng nguy hiểm</h4>
    <p class="text-xs text-red-400 font-medium mb-6">Xóa tài khoản là thao tác không thể hoàn tác. Mọi bài viết và dữ liệu của bạn sẽ bị xóa vĩnh viễn.</p>
    
    <button onclick="confirmDeleteAccount()" class="bg-white border border-red-200 text-red-600 px-8 py-3.5 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all shadow-sm">
        Xóa vĩnh viễn tài khoản
    </button>
</div>

<script>
    function confirmDeleteAccount() {
        // Bật hộp thoại cảnh báo
        let isConfirm = confirm("⚠️ CẢNH BÁO TỐI KHẨN: Thao tác này KHÔNG THỂ hoàn tác!\n\nToàn bộ thông tin tài khoản, hình ảnh và các bài đăng của bạn sẽ bị xóa sạch khỏi hệ thống.\n\nBạn có CHẮC CHẮN muốn xóa tài khoản không?");
        
        // Nếu người dùng chọn "OK" (Đồng ý)
        if (isConfirm) {
            window.location.href = 'xuly-xoa-tai-khoan.php'; // Chuyển hướng sang file xử lý xóa
        }
    }
</script>
        </main>
    </div>
</div>

<?php include 'includes/footer.php'; ?>