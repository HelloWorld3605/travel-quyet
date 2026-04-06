<?php 
    include 'config/db.php'; 
    include 'includes/helpers.php';
    include 'includes/middlewares/auth_middleware.php';
    
    // Đảm bảo session được start
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    
    checkAuth();

    if (!isset($_SESSION['user_id'])) { 
        header("Location: " . BASE_URL . "login.php?error=expired"); 
        exit(); 
    }

    $currentPage = 'profile.php';
    include 'includes/header.php'; 

    $current_user_id = $_SESSION['user_id']; // Đây là bạn (người đang đăng nhập)

    // 1. XÁC ĐỊNH ID CỦA TRANG CẦN HIỂN THỊ
    if (isset($_GET['id']) && !empty($_GET['id'])) {
        $profile_id = mysqli_real_escape_string($conn, $_GET['id']);
    } else {
        $profile_id = $current_user_id; // Không có ID thì tự xem nhà mình
    }

    // 2. BIẾN KIỂM SOÁT QUYỀN (Rất quan trọng để ẩn/hiện giao diện)
    $is_my_profile = ($profile_id === $current_user_id);

    // 3. TRUY VẤN THÔNG TIN CHỦ TRANG
    $query_user = mysqli_query($conn, "SELECT * FROM users WHERE user_id = '$profile_id'");
    if (!$query_user) {
        error_log('profile.php user query failed: ' . mysqli_error($conn));
    }
    $user_info = $query_user ? mysqli_fetch_assoc($query_user) : null;

    if (!$user_info) {
        echo "<script>alert('Người dùng này không tồn tại!'); window.location.href='index.php';</script>";
        exit();
    }

    // 4. CHỈ LẤY BÀI VIẾT PUBLIC NẾU ĐANG XEM NHÀ NGƯỜI KHÁC
    $privacy_condition = $is_my_profile ? "" : " AND b.privacy_status = 'PUBLIC'";

    $query_likes = mysqli_query($conn, "
        SELECT COUNT(*) as total_likes
        FROM favorites f
        JOIN blogs b
            ON f.blog_id COLLATE utf8mb4_0900_ai_ci = b.blog_id
        WHERE b.user_id = '$profile_id' $privacy_condition
    ");
    if (!$query_likes) {
        error_log('profile.php likes query failed: ' . mysqli_error($conn));
    }
    $likes_result = $query_likes ? mysqli_fetch_assoc($query_likes) : [];
    $total_likes = $likes_result['total_likes'] ?? 0;

    $query_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM blogs b WHERE b.user_id = '$profile_id' $privacy_condition");
    if (!$query_count) {
        error_log('profile.php count query failed: ' . mysqli_error($conn));
    }
    $count_result = $query_count ? mysqli_fetch_assoc($query_count) : [];
    $total_posts = $count_result['total'] ?? 0;

    // Xử lý avatar của chủ trang
    $avatar_src = get_img_url(
        $user_info['avatar_url'],
        'https://ui-avatars.com/api/?name=' . urlencode($user_info['full_name']) . '&background=004370&color=fff'
    );
?>

<div class="flex-1 bg-[#f8fafc] font-['Be_Vietnam_Pro'] pb-20">
    
    <div class="relative w-full">
        <div class="h-[300px] w-full bg-slate-200 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=1600" class="w-full h-full object-cover">
        </div>
        <div class="max-w-[1400px] mx-auto px-10">
            <div class="bg-white rounded-[2.5rem] p-10 -mt-24 relative z-10 shadow-sm border border-slate-100 flex justify-between items-end">
                <div class="flex gap-10 items-center">
                    <div class="relative">
                        <img src="<?php echo htmlspecialchars($avatar_src); ?>"
                             class="w-40 h-40 rounded-[3rem] border-8 border-white shadow-2xl object-cover" alt="Avatar">
                        
                        <?php if ($is_my_profile): ?>
                        <div class="absolute bottom-3 right-3 bg-[#1e293b] text-white p-2.5 rounded-2xl shadow-lg cursor-pointer hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-base">photo_camera</span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h1 class="text-4xl font-black text-[#004370] tracking-tighter mb-2"><?php echo htmlspecialchars($user_info['full_name']); ?></h1>
                        <p class="text-[#717781] text-sm font-medium mb-4 italic"><?php echo htmlspecialchars($user_info['email']); ?></p>
                        <span class="inline-flex items-center gap-2 bg-[#d4e3ff] text-[#004370] text-[10px] font-black px-5 py-2.5 rounded-2xl uppercase tracking-[0.2em]">
                            <span class="w-2 h-2 bg-[#13ecda] rounded-full"></span> NGƯỜI SÁNG TẠO NỘI DUNG
                        </span>
                    </div>
                </div>
                
                <div class="flex gap-5">
                    <?php if ($is_my_profile): ?>
                        <a href="edit-profile.php" class="px-8 py-4 border border-[#004370]/10 rounded-full text-[11px] font-black text-slate-500 uppercase tracking-widest hover:bg-slate-50 transition-all flex items-center gap-2">
                            <span class="material-symbols-outlined text-lg">edit_note</span> CHỈNH SỬA HỒ SƠ
                        </a>
                        <a href="create-post.php" class="px-8 py-4 bg-[#1e293b] rounded-full text-[11px] font-black text-white uppercase tracking-widest hover:bg-slate-800 transition-all shadow-xl flex items-center gap-2">
                            <span class="material-symbols-outlined text-lg">add</span> ĐĂNG BÀI MỚI
                        </a>
                    <?php else: ?>
                        <button class="px-8 py-4 bg-[#004370] rounded-full text-[11px] font-black text-white uppercase tracking-widest hover:bg-[#003050] transition-all shadow-xl flex items-center gap-2 cursor-pointer">
                            <span class="material-symbols-outlined text-lg">person_add</span> THEO DÕI
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-[1400px] mx-auto px-10 mt-12 grid grid-cols-12 gap-10">
        
        <aside class="col-span-3 space-y-8">
            <?php if ($is_my_profile): ?>
            <div class="bg-white rounded-[2.5rem] p-5 shadow-sm border border-slate-100">
                <nav class="flex flex-col space-y-2 p-2 bg-slate-50 rounded-[2rem]">
                    <a href="profile.php" class="flex items-center gap-4 px-6 py-4 rounded-2xl font-black text-[12px] uppercase tracking-widest transition-all bg-[#eefcfb] text-[#004370] shadow-sm">
                        <span class="material-symbols-outlined text-xl">article</span><span>BÀI VIẾT CỦA TÔI</span>
                    </a>
                    <a href="favorites.php" class="flex items-center gap-4 px-6 py-4 rounded-2xl font-black text-[12px] uppercase tracking-widest transition-all text-slate-500 hover:bg-white">
                        <span class="material-symbols-outlined text-xl">favorite</span><span>BÀI VIẾT YÊU THÍCH</span>
                    </a>
                    <a href="settings.php" class="flex items-center gap-4 px-6 py-4 rounded-2xl font-black text-[12px] uppercase tracking-widest transition-all text-slate-500 hover:bg-white">
                        <span class="material-symbols-outlined text-xl">settings</span><span>CÀI ĐẶT TÀI KHOẢN</span>
                    </a>
                </nav>
            </div>
            <?php endif; ?>

            <div class="bg-[#eefcfb] rounded-[2.5rem] p-10 border border-[#d1f7f4]">
                <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-8">Số liệu thống kê</h4>
                <div class="space-y-6">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-slate-500">Tổng bài viết <?php echo !$is_my_profile ? 'công khai' : ''; ?></span>
                        <span class="text-lg font-black text-[#1e293b]"><?php echo $total_posts; ?></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-slate-500">Lượt yêu thích</span>
                        <span class="text-lg font-black text-[#1e293b]"><?php echo number_format($total_likes); ?></span>
                    </div>
                </div>
            </div>
        </aside>

        <main class="col-span-9 space-y-10">
            <div class="flex justify-between items-end mb-4 px-2">
                <h3 class="text-2xl font-black text-[#1e293b] italic">
                    <?php echo $is_my_profile ? 'Bài viết của tôi' : 'Bài viết của ' . htmlspecialchars($user_info['full_name']); ?>
                </h3>
                
                <?php if ($is_my_profile): ?>
                <div class="flex items-center gap-3 text-xs font-bold text-slate-400">
                    Lọc theo:
                    <select class="bg-transparent text-[#1e293b] font-black outline-none cursor-pointer border-b-2 border-slate-100 pb-1">
                        <option>Tất cả trạng thái</option>
                        <option>PUBLIC</option>
                        <option>PRIVATE</option>
                    </select>
                </div>
                <?php endif; ?>
            </div>

            <div class="grid grid-cols-2 gap-8">
            <?php
                // Truy vấn danh sách bài viết (Đã kèm điều kiện Public/Private ở trên)
                $query_posts = mysqli_query($conn, "
                    SELECT b.*, i.image_url
                    FROM blogs b
                    LEFT JOIN blog_images i ON b.blog_id = i.blog_id AND i.is_cover = 1
                    WHERE b.user_id = '$profile_id' $privacy_condition
                    ORDER BY b.created_at DESC
                ");
                if (!$query_posts) {
                    error_log('profile.php posts query failed: ' . mysqli_error($conn));
                }
                
                if ($query_posts && mysqli_num_rows($query_posts) > 0):
                    while ($post = mysqli_fetch_assoc($query_posts)):
                        $cover_src = get_img_url($post['image_url']);
            ?>
                <div class="bg-white rounded-[2.5rem] overflow-hidden border border-slate-100 shadow-sm group hover:-translate-y-1 transition-transform duration-300">
                    <a href="post-detail.php?id=<?php echo $post['blog_id']; ?>" class="block">
                        <div class="h-48 relative overflow-hidden bg-slate-100">
                            <?php if (!empty($cover_src)): ?>
                                <img src="<?php echo htmlspecialchars($cover_src); ?>" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center">
                                    <span class="material-symbols-outlined text-slate-300 text-5xl">image</span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($is_my_profile): ?>
                            <span class="absolute top-4 right-4 text-[10px] font-black px-3 py-1.5 rounded-xl uppercase
                                <?php echo ($post['privacy_status'] === 'PUBLIC') ? 'bg-emerald-50 text-emerald-500' : 'bg-slate-100 text-slate-400'; ?>">
                                <?php echo ($post['privacy_status'] === 'PUBLIC') ? '🌐 Công khai' : '🔒 Riêng tư'; ?>
                            </span>
                            <?php endif; ?>
                        </div>
                    </a>

                    <div class="p-6">
                        <h4 class="text-base font-black text-[#1e293b] mb-2 leading-tight line-clamp-2">
                            <?php echo htmlspecialchars($post['title']); ?>
                        </h4>
                        <p class="text-xs text-slate-400 mb-5">
                            <?php echo date('d/m/Y', strtotime($post['created_at'])); ?>
                        </p>

                        <div class="flex gap-2 border-t border-slate-50 pt-4">
                            <a href="post-detail.php?id=<?php echo $post['blog_id']; ?>"
                               class="flex-1 flex items-center justify-center gap-1 py-2 rounded-xl bg-slate-50 text-slate-500 text-[10px] font-black uppercase hover:bg-slate-100 transition-colors">
                                <span class="material-symbols-outlined text-sm">visibility</span> Xem
                            </a>
                            
                            <?php if ($is_my_profile): ?>
                                <a href="edit-post.php?id=<?php echo $post['blog_id']; ?>"
                                   class="flex-1 flex items-center justify-center gap-1 py-2 rounded-xl bg-[#d4e3ff] text-[#004370] text-[10px] font-black uppercase hover:bg-blue-200 transition-colors">
                                    <span class="material-symbols-outlined text-sm">edit</span> Sửa
                                </a>
                                
                                <form method="POST" action="xuly-bai-viet.php" class="flex-1">
                                    <input type="hidden" name="action" value="toggle_privacy">
                                    <input type="hidden" name="blog_id" value="<?php echo $post['blog_id']; ?>">
                                    <input type="hidden" name="redirect" value="profile.php">
                                    <button type="submit" class="w-full flex items-center justify-center gap-1 py-2 rounded-xl text-[10px] font-black uppercase transition-colors
                                        <?php echo ($post['privacy_status'] === 'PUBLIC') ? 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100' : 'bg-orange-50 text-orange-500 hover:bg-orange-100'; ?>">
                                        <span class="material-symbols-outlined text-sm"><?php echo ($post['privacy_status'] === 'PUBLIC') ? 'lock' : 'public'; ?></span>
                                        <?php echo ($post['privacy_status'] === 'PUBLIC') ? 'Ẩn' : 'Hiện'; ?>
                                    </button>
                                </form>
                                
                                <form method="POST" action="xuly-bai-viet.php" class="flex-1" onsubmit="return confirm('Xóa bài viết này?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="blog_id" value="<?php echo $post['blog_id']; ?>">
                                    <button type="submit" class="w-full flex items-center justify-center gap-1 py-2 rounded-xl bg-red-50 text-red-500 text-[10px] font-black uppercase hover:bg-red-100 transition-colors">
                                        <span class="material-symbols-outlined text-sm">delete</span> Xóa
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php 
                    endwhile;
                else: 
            ?>
                <div class="col-span-2 text-center py-20 bg-slate-50 rounded-[3rem] border-2 border-dashed border-slate-200">
                    <span class="material-symbols-outlined text-slate-300 text-6xl block mb-4">article</span>
                    <p class="text-slate-400 font-bold">
                        <?php echo $is_my_profile ? 'Bạn chưa có bài viết nào.' : 'Người dùng này chưa có bài viết công khai nào.'; ?>
                    </p>
                    <?php if ($is_my_profile): ?>
                        <a href="create-post.php" class="text-[#004370] font-black underline mt-2 block hover:text-blue-600">Đăng bài ngay</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            </div>
        </main>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
