<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_logged_in = isset($_SESSION['user_id']);
$current_page = basename($_SERVER['PHP_SELF'] ?? '');
$user_data = null;
$is_admin_user = false;
$unread_count = 0;
$notifications = [];

if ($is_logged_in) {
    $u_id = $_SESSION['user_id'];
    
    // 1. Lấy thông tin User hiện tại
    $query_user = mysqli_query($conn, "SELECT full_name, avatar_url, role FROM users WHERE user_id = '$u_id'");
    $user_data = mysqli_fetch_assoc($query_user);
    $is_admin_user = (($user_data['role'] ?? '') === 'ADMIN');

    // 2. Đếm số thông báo chưa đọc
    // Lưu ý: Tạm thêm dấu @ hoặc kiểm tra bảng tồn tại để tránh lỗi nếu Sếp chưa kịp chạy SQL ở Bước 1
    $query_unread = @mysqli_query($conn, "SELECT COUNT(*) as unread FROM notifications WHERE receiver_id = '$u_id' AND is_read = 0");
    if($query_unread) {
        $unread_data = mysqli_fetch_assoc($query_unread);
        $unread_count = $unread_data['unread'];

        // 3. Lấy 5 thông báo mới nhất (Nối bảng users để lấy tên người tương tác, nối bảng blogs để lấy tiêu đề bài)
        $sql_notif = "SELECT n.*, u.full_name as actor_name, u.avatar_url as actor_avatar, b.title as blog_title 
                      FROM notifications n 
                      JOIN users u ON n.actor_id = u.user_id COLLATE utf8mb4_unicode_ci
                      LEFT JOIN blogs b ON n.blog_id = b.blog_id COLLATE utf8mb4_unicode_ci
                      WHERE n.receiver_id = '$u_id' 
                      ORDER BY n.created_at DESC LIMIT 5";
        $query_notif = mysqli_query($conn, $sql_notif);
        while($row = mysqli_fetch_assoc($query_notif)){
            $notifications[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html class="light" lang="vi">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <script>
        (function () {
            var storageKey = 'travel-theme';
            var theme = 'light';

            try {
                var savedTheme = localStorage.getItem(storageKey);
                if (savedTheme === 'light' || savedTheme === 'dark') {
                    theme = savedTheme;
                } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    theme = 'dark';
                }
            } catch (error) {}

            document.documentElement.classList.remove('light', 'dark');
            document.documentElement.classList.add(theme);
        })();
    </script>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@100;300;400;500;600;700;800;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
          tailwind.config = {
            darkMode: "class",
            theme: {
              extend: {
                colors: {
                  "primary": "#004370",
                  "surface-container-low": "#f2f4f6",
                  "outline": "#717781",
                  "on-surface": "#191c1e",
                },
                fontFamily: { "sans": ["Be Vietnam Pro"] }
              },
            },
          }
    </script>
    <style>
        :root {
            --header-bg: #ffffff;
            --header-border: #e2e8f0;
            --header-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
            --header-logo: #004370;
            --header-text: #475569;
            --header-text-strong: #0f172a;
            --header-hover: #004370;
            --header-hover-bg: rgba(212, 227, 255, 0.58);
            --header-input-bg: rgba(241, 245, 249, 0.95);
            --header-input-text: #0f172a;
            --header-input-placeholder: #94a3b8;
            --header-control-bg: rgba(255, 255, 255, 0.75);
            --header-control-border: rgba(203, 213, 225, 0.9);
            --header-panel-bg: rgba(255, 255, 255, 0.98);
            --header-panel-border: rgba(226, 232, 240, 0.9);
            --header-panel-muted: #64748b;
            --header-unread-bg: rgba(224, 242, 254, 0.72);
        }

        html.dark {
            --header-bg: #0b1220;
            --header-border: #1f2937;
            --header-shadow: 0 20px 48px rgba(2, 6, 23, 0.42);
            --header-logo: #f8fafc;
            --header-text: rgba(226, 232, 240, 0.88);
            --header-text-strong: #f8fafc;
            --header-hover: #67e8f9;
            --header-hover-bg: rgba(103, 232, 249, 0.12);
            --header-input-bg: rgba(51, 65, 85, 0.45);
            --header-input-text: #e2e8f0;
            --header-input-placeholder: rgba(226, 232, 240, 0.55);
            --header-control-bg: rgba(15, 23, 42, 0.32);
            --header-control-border: rgba(148, 163, 184, 0.2);
            --header-panel-bg: rgba(10, 20, 34, 0.98);
            --header-panel-border: rgba(71, 85, 105, 0.55);
            --header-panel-muted: #cbd5e1;
            --header-unread-bg: rgba(8, 47, 73, 0.75);
        }

        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        body { font-family: 'Be Vietnam Pro', sans-serif; }

        .site-header {
            background: var(--header-bg) !important;
            border-bottom: 1px solid var(--header-border) !important;
            box-shadow: var(--header-shadow);
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
            z-index: 80 !important;
        }

        .site-logo {
            color: var(--header-logo) !important;
        }

        .site-nav-link {
            color: var(--header-text) !important;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .site-nav-link:hover,
        .site-nav-link.is-active {
            color: var(--header-hover) !important;
        }

        .site-nav-link.is-active {
            transform: translateY(-1px);
        }

        .header-search {
            background: var(--header-input-bg) !important;
            color: var(--header-input-text) !important;
            border: 1px solid transparent !important;
        }

        .header-search::placeholder {
            color: var(--header-input-placeholder) !important;
        }

        .header-search:focus {
            border-color: var(--header-control-border) !important;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.12) !important;
        }

        .header-search-icon {
            color: var(--header-input-placeholder) !important;
        }

        .header-icon-btn,
        .header-theme-btn {
            color: var(--header-text) !important;
            background: transparent;
            border: 1px solid transparent;
            border-radius: 9999px;
            width: 2.5rem;
            height: 2.5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }

        .header-icon-btn:hover,
        .header-theme-btn:hover {
            color: var(--header-hover) !important;
            background: var(--header-hover-bg) !important;
            border-color: var(--header-control-border) !important;
            transform: translateY(-1px);
        }

        .header-avatar-frame {
            border: 1px solid var(--header-control-border) !important;
            background: var(--header-control-bg) !important;
        }

        .header-panel {
            background: var(--header-panel-bg) !important;
            border: 1px solid var(--header-panel-border) !important;
        }

        .header-panel-section {
            border-color: var(--header-panel-border) !important;
        }

        .header-panel-title {
            color: var(--header-text-strong) !important;
        }

        .header-panel-muted {
            color: var(--header-panel-muted) !important;
        }

        .header-panel-accent {
            color: var(--header-hover) !important;
        }

        .header-panel-item {
            border-color: var(--header-panel-border) !important;
        }

        .header-panel-item:hover {
            background: var(--header-hover-bg) !important;
        }

        .header-panel-item-unread {
            background: var(--header-unread-bg) !important;
        }

        .header-panel-link {
            color: var(--header-panel-muted) !important;
        }

        .header-panel-link:hover {
            background: var(--header-hover-bg) !important;
            color: var(--header-hover) !important;
        }

        .header-panel-link-danger {
            color: #ef4444 !important;
        }

        .header-panel-link-danger:hover {
            background: rgba(239, 68, 68, 0.12) !important;
            color: #dc2626 !important;
        }

        /* Shared card style to keep card UI consistent with index */
        .site-sync-card {
            border: 8px solid #ffffff !important;
            border-radius: 0 !important;
            overflow: hidden;
            max-width: 340px;
            width: 100%;
            margin-left: auto;
            margin-right: auto;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .site-sync-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 24px 40px rgba(15, 23, 42, 0.2);
        }

        .site-sync-media {
            position: relative;
            aspect-ratio: 1 / 1;
            overflow: hidden;
            background: #e2e8f0;
        }

        .site-sync-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s ease;
        }

        .site-sync-card:hover .site-sync-media img {
            transform: scale(1.1);
        }

        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        html.dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; }
    </style>
</head>
<body class="bg-surface text-on-surface">

<nav class="site-header fixed top-0 w-full z-50">
    <div class="flex justify-between items-center pl-8 pr-8 py-3 w-full font-be-vietnam-pro text-sm font-medium">
        
        <a href="index.php" class="site-logo flex items-center gap-2 text-[26px] font-[900] uppercase tracking-tight hover:text-[#13ecda] transition-colors whitespace-nowrap group">
            <span class="material-symbols-outlined text-[32px] md:text-[36px] group-hover:-translate-y-1 group-hover:translate-x-1 transition-transform duration-300" style="font-variation-settings: 'FILL' 1;">flight_takeoff</span>
            VIỆT NAM TRAVEL
        </a>
        
        <div class="hidden md:flex space-x-8 items-center">
            <a href="index.php" class="site-nav-link font-bold <?php echo $current_page === 'index.php' ? 'is-active' : ''; ?>">Trang chủ</a>
            <a href="explore.php" class="site-nav-link font-bold <?php echo $current_page === 'explore.php' ? 'is-active' : ''; ?>">Khám phá</a>
            <a href="create-post.php" class="site-nav-link font-bold <?php echo $current_page === 'create-post.php' ? 'is-active' : ''; ?>">Tạo bài viết</a>
        </div>

        <div class="flex items-center space-x-4">
            <button id="theme-toggle" type="button" class="header-theme-btn" aria-label="Đổi giao diện">
                <span id="theme-toggle-icon" class="material-symbols-outlined text-[20px]">dark_mode</span>
            </button>

            <div class="relative group cursor-pointer">
                <button class="header-icon-btn relative">
                    <span class="material-symbols-outlined">notifications</span>
                    <?php if($unread_count > 0): ?>
                        <span class="absolute top-0 right-0 bg-red-500 text-white text-[9px] font-black w-4 h-4 rounded-full flex items-center justify-center border-2 border-white">
                            <?php echo $unread_count > 9 ? '9+' : $unread_count; ?>
                        </span>
                    <?php endif; ?>
                </button>

    <div class="header-panel absolute right-[-60px] md:right-0 top-full mt-3 w-80 rounded-2xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 overflow-hidden">
                    
                    <div class="header-panel-section px-4 py-3 border-b flex justify-between items-center">
                        <h3 class="header-panel-title font-black">Thông báo</h3>
                        <a href="mark-all-read.php" class="header-panel-accent text-[10px] font-black uppercase tracking-widest transition-colors">
                            Đánh dấu tất cả đã đọc
                        </a>
                    </div>
    
    <div class="max-h-[350px] overflow-y-auto custom-scrollbar">
        <?php if($is_logged_in && !empty($notifications)): ?>
            <?php foreach($notifications as $notif): 
                $actor_avatar = !empty($notif['actor_avatar']) ? str_replace('../', '', $notif['actor_avatar']) : 'assets/img/profile.png';
                $bg_class = ($notif['is_read'] == 0) ? 'header-panel-item-unread' : '';
                
                $action_text = '';
                if($notif['type'] == 'like') $action_text = 'đã yêu thích bài viết của bạn:';
                if($notif['type'] == 'comment') $action_text = 'đã bình luận về bài viết:';
                if($notif['type'] == 'reply') $action_text = 'đã trả lời bình luận của bạn trong:';
                if($notif['type'] == 'follow') $action_text = 'đã theo dõi bạn';
            ?>
                <a href="view-notification.php?id=<?php echo $notif['id']; ?>" class="header-panel-item flex gap-3 p-4 transition-colors border-b <?php echo $bg_class; ?>">
                    <img src="<?php echo $actor_avatar; ?>" class="w-10 h-10 rounded-full object-cover shrink-0 border border-slate-100">
                    <div class="flex-1">
                        <p class="header-panel-muted text-xs leading-relaxed">
                            <span class="header-panel-accent font-black"><?php echo htmlspecialchars($notif['actor_name']); ?></span> 
                            <?php echo $action_text; ?>
                            <?php if (in_array($notif['type'], ['like', 'comment', 'reply'], true) && !empty($notif['blog_title'])): ?>
                                <span class="header-panel-title font-bold"> "<?php echo htmlspecialchars($notif['blog_title']); ?>"</span>
                            <?php endif; ?>
                        </p>
                        <p class="header-panel-accent text-[10px] font-bold mt-1"><?php echo date('H:i d/m', strtotime($notif['created_at'])); ?></p>
                    </div>
                    <?php if($notif['is_read'] == 0): ?>
                        <div class="w-2.5 h-2.5 bg-sky-500 rounded-full mt-1.5 shrink-0"></div>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>

        <?php elseif(!$is_logged_in): ?>
            <div class="header-panel-muted p-8 text-center">
                <span class="material-symbols-outlined text-4xl mb-2 opacity-50">lock</span>
                <p class="text-xs font-bold">Vui lòng đăng nhập để xem thông báo</p>
            </div>
        <?php else: ?>
            <div class="header-panel-muted p-8 text-center">
                <span class="material-symbols-outlined text-4xl mb-2 opacity-50">notifications_paused</span>
                <p class="text-xs font-bold">Bạn chưa có thông báo nào</p>
            </div>
        <?php endif; ?>
    </div>
</div>
            </div>
            <div class="relative group cursor-pointer ml-2">
                <div class="header-avatar-frame h-9 w-9 rounded-full overflow-hidden transition-transform duration-300 group-hover:scale-110 shadow-sm">
                    <img alt="User avatar" class="w-full h-full object-cover bg-white" 
     src="<?php 
        if ($is_logged_in && !empty($user_data['avatar_url'])) {
            $clean_path = str_replace('../', '', $user_data['avatar_url']);
            echo (strpos($clean_path, 'http') === 0) ? $clean_path : (strpos($clean_path, 'uploads/') === 0 ? $clean_path : 'uploads/' . $clean_path);
        } else {
            $guest_name = ($is_logged_in && !empty($user_data['full_name'])) ? $user_data['full_name'] : 'Guest';
            echo 'https://ui-avatars.com/api/?name=' . urlencode($guest_name) . '&background=004370&color=fff';
        }
     ?>">
                </div>

                <div class="header-panel absolute right-0 top-full mt-3 w-56 rounded-2xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 p-2">
                    
                    <?php if ($is_logged_in): ?>
                        <div class="header-panel-section px-4 py-3 border-b mb-1">
                            <p class="header-panel-accent text-[10px] font-black uppercase tracking-widest">Xin chào</p>
                            <p class="header-panel-title text-sm font-black truncate"><?php echo $user_data['full_name']; ?></p>
                        </div>

                        <?php if ($is_admin_user): ?>
                        <a href="admin/index.php" class="header-panel-link flex items-center gap-3 px-4 py-2.5 text-sm font-bold rounded-xl transition-colors no-underline">
                            <span class="material-symbols-outlined text-[18px]">admin_panel_settings</span> Trang quản trị
                        </a>
                        <?php endif; ?>
                        
                        <a href="profile.php" class="header-panel-link flex items-center gap-3 px-4 py-2.5 text-sm font-bold rounded-xl transition-colors no-underline">
                            <span class="material-symbols-outlined text-[18px]">account_circle</span> Hồ sơ cá nhân
                        </a>

                        <a href="settings.php" class="header-panel-link flex items-center gap-3 px-4 py-2.5 text-sm font-bold rounded-xl transition-colors no-underline">
                            <span class="material-symbols-outlined text-[18px]">settings</span> Cài đặt tài khoản
                        </a>
                        
                        <a href="logout.php" class="header-panel-link header-panel-link-danger flex items-center gap-3 px-4 py-2.5 text-sm font-bold rounded-xl transition-colors mt-1 no-underline">
                            <span class="material-symbols-outlined text-[18px]">logout</span> Đăng xuất
                        </a>

                    <?php else: ?>
                        <a href="login.php" class="header-panel-link flex items-center gap-3 px-4 py-3 text-sm font-[900] rounded-xl transition-colors no-underline">
                            <span class="material-symbols-outlined text-[18px]">login</span> Đăng nhập
                        </a>
                        
                        <a href="register.php" class="header-panel-link flex items-center gap-3 px-4 py-3 text-sm font-bold rounded-xl transition-colors mt-1 no-underline">
                            <span class="material-symbols-outlined text-[18px]">person_add</span> Đăng ký
                        </a>
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>
    </div>
</nav>

<div class="pt-16">
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var storageKey = 'travel-theme';
        var root = document.documentElement;
        var themeToggle = document.getElementById('theme-toggle');
        var themeToggleIcon = document.getElementById('theme-toggle-icon');

        function syncThemeToggle() {
            if (!themeToggle || !themeToggleIcon) {
                return;
            }

            var isDark = root.classList.contains('dark');
            var label = isDark ? 'Chuyển sang light mode' : 'Chuyển sang dark mode';
            themeToggle.setAttribute('aria-label', label);
            themeToggle.setAttribute('title', label);
            themeToggleIcon.textContent = isDark ? 'light_mode' : 'dark_mode';
        }

        syncThemeToggle();

        if (themeToggle) {
            themeToggle.addEventListener('click', function () {
                var nextTheme = root.classList.contains('dark') ? 'light' : 'dark';
                root.classList.remove('light', 'dark');
                root.classList.add(nextTheme);

                try {
                    localStorage.setItem(storageKey, nextTheme);
                } catch (error) {}

                syncThemeToggle();
            });
        }
    });
</script>
