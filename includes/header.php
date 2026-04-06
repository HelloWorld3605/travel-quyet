<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_logged_in = isset($_SESSION['user_id']);
$user_data = null;
$unread_count = 0;
$notifications = [];

if ($is_logged_in) {
    $u_id = $_SESSION['user_id'];
    
    // 1. Lấy thông tin User hiện tại
    $query_user = mysqli_query($conn, "SELECT full_name, avatar_url FROM users WHERE user_id = '$u_id'");
    $user_data = mysqli_fetch_assoc($query_user);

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
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        body { font-family: 'Be Vietnam Pro', sans-serif; }

        .header { background-color: #244c75; }
        
        /* Chỉnh thanh cuộn cho mượt */
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    </style>
</head>
<body class="bg-surface text-on-surface">

<nav class="header fixed top-0 w-full z-50 backdrop-blur-md shadow-sm border-none">
    <div class="flex justify-between items-center pl-8 pr-8 py-3 w-full font-be-vietnam-pro text-sm font-medium">
        
        <a href="index.php" class="flex items-center gap-2 text-[26px] font-[900] text-white uppercase tracking-tight hover:text-[#13ecda] transition-colors whitespace-nowrap drop-shadow-lg group">
            <span class="material-symbols-outlined text-[32px] md:text-[36px] group-hover:-translate-y-1 group-hover:translate-x-1 transition-transform duration-300" style="font-variation-settings: 'FILL' 1;">flight_takeoff</span>
            VIỆT NAM TRAVEL
        </a>
        
        <div class="hidden md:flex space-x-8 items-center">
            <a href="index.php" class="text-slate-500 font-bold hover:text-sky-700 transition-all">Trang chủ</a>
            <a href="explore.php" class="text-slate-500 font-bold hover:text-sky-700 transition-all">Khám phá</a>
            <a href="create-post.php" class="text-slate-500 font-bold hover:text-sky-700 transition-all">Tạo bài viết</a>
        </div>

        <div class="flex items-center space-x-4">
            <div class="relative hidden sm:block">
                <input class="bg-surface-container-low border-none rounded-full px-4 py-1.5 text-sm w-64" placeholder="Tìm kiếm hành trình..." type="text"/>
                <span class="material-symbols-outlined absolute right-3 top-1.5 text-outline text-lg">search</span>
            </div>

            <div class="relative group cursor-pointer">
                <button class="text-slate-600 relative p-1 mt-1">
                    <span class="material-symbols-outlined">notifications</span>
                    <?php if($unread_count > 0): ?>
                        <span class="absolute top-0 right-0 bg-red-500 text-white text-[9px] font-black w-4 h-4 rounded-full flex items-center justify-center border-2 border-white">
                            <?php echo $unread_count > 9 ? '9+' : $unread_count; ?>
                        </span>
                    <?php endif; ?>
                </button>

    <div class="absolute right-[-60px] md:right-0 top-full mt-3 w-80 bg-white rounded-2xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 border border-slate-100 overflow-hidden">
                    
                    <div class="px-4 py-3 border-b border-slate-50 flex justify-between items-center bg-slate-50/50">
                        <h3 class="font-black text-[#004370]">Thông báo</h3>
                        <a href="mark-all-read.php" class="text-[10px] font-black text-sky-500 hover:text-sky-700 uppercase tracking-widest transition-colors">
                            Đánh dấu tất cả đã đọc
                        </a>
                    </div>
    
    <div class="max-h-[350px] overflow-y-auto custom-scrollbar">
        <?php if($is_logged_in && !empty($notifications)): ?>
            <?php foreach($notifications as $notif): 
                $actor_avatar = !empty($notif['actor_avatar']) ? str_replace('../', '', $notif['actor_avatar']) : 'assets/img/profile.png';
                $bg_class = ($notif['is_read'] == 0) ? 'bg-sky-50/50' : 'bg-white';
                
                $action_text = '';
                if($notif['type'] == 'like') $action_text = 'đã yêu thích bài viết của bạn:';
                if($notif['type'] == 'comment') $action_text = 'đã bình luận về bài viết:';
                if($notif['type'] == 'reply') $action_text = 'đã trả lời bình luận của bạn trong:';
            ?>
                <a href="view-notification.php?id=<?php echo $notif['id']; ?>" class="flex gap-3 p-4 hover:bg-slate-50 transition-colors border-b border-slate-50 <?php echo $bg_class; ?>">
                    <img src="<?php echo $actor_avatar; ?>" class="w-10 h-10 rounded-full object-cover shrink-0 border border-slate-100">
                    <div class="flex-1">
                        <p class="text-xs text-slate-600 leading-relaxed">
                            <span class="font-black text-[#004370]"><?php echo htmlspecialchars($notif['actor_name']); ?></span> 
                            <?php echo $action_text; ?> 
                            <span class="font-bold">"<?php echo htmlspecialchars($notif['blog_title']); ?>"</span>
                        </p>
                        <p class="text-[10px] text-sky-600 font-bold mt-1"><?php echo date('H:i d/m', strtotime($notif['created_at'])); ?></p>
                    </div>
                    <?php if($notif['is_read'] == 0): ?>
                        <div class="w-2.5 h-2.5 bg-sky-500 rounded-full mt-1.5 shrink-0"></div>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>

        <?php elseif(!$is_logged_in): ?>
            <div class="p-8 text-center text-slate-400">
                <span class="material-symbols-outlined text-4xl mb-2 opacity-50">lock</span>
                <p class="text-xs font-bold">Vui lòng đăng nhập để xem thông báo</p>
            </div>
        <?php else: ?>
            <div class="p-8 text-center text-slate-400">
                <span class="material-symbols-outlined text-4xl mb-2 opacity-50">notifications_paused</span>
                <p class="text-xs font-bold">Bạn chưa có thông báo nào</p>
            </div>
        <?php endif; ?>
    </div>
</div>
            </div>
            <button class="text-slate-600"><span class="material-symbols-outlined">bookmark</span></button>

            <div class="relative group cursor-pointer ml-2">
                <div class="h-9 w-9 rounded-full overflow-hidden border border-primary/20 transition-transform duration-300 group-hover:scale-110 shadow-sm">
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

                <div class="absolute right-0 top-full mt-3 w-56 bg-white rounded-2xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 p-2 border border-slate-100">
                    
                    <?php if ($is_logged_in): ?>
                        <div class="px-4 py-3 border-b border-slate-50 mb-1">
                            <p class="text-[10px] font-black text-primary uppercase tracking-widest">Xin chào</p>
                            <p class="text-sm font-black text-slate-700 truncate"><?php echo $user_data['full_name']; ?></p>
                        </div>
                        
                        <a href="profile.php" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-slate-600 hover:bg-sky-50 hover:text-sky-700 rounded-xl transition-colors no-underline">
                            <span class="material-symbols-outlined text-[18px]">account_circle</span> Hồ sơ cá nhân
                        </a>
                        
                        <a href="logout.php" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-red-500 hover:bg-red-50 rounded-xl transition-colors mt-1 no-underline">
                            <span class="material-symbols-outlined text-[18px]">logout</span> Đăng xuất
                        </a>

                    <?php else: ?>
                        <a href="login.php" class="flex items-center gap-3 px-4 py-3 text-sm font-[900] text-sky-900 hover:bg-sky-50 hover:text-sky-700 rounded-xl transition-colors no-underline">
                            <span class="material-symbols-outlined text-[18px]">login</span> Đăng nhập
                        </a>
                        
                        <a href="register.php" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-slate-500 hover:text-sky-900 hover:bg-slate-50 rounded-xl transition-colors mt-1 no-underline">
                            <span class="material-symbols-outlined text-[18px]">person_add</span> Đăng ký
                        </a>
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>
    </div>
</nav>

<div class="pt-16">