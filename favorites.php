<?php
session_start();
include 'config/db.php';
include 'includes/helpers.php';
include 'includes/middlewares/auth_middleware.php';
checkAuth();

$currentPage = 'favorites.php';
include 'includes/header.php';

$u_id = $_SESSION['user_id'];

// Lấy thông tin user
$query_me = mysqli_query($conn, "SELECT * FROM Users WHERE user_id = '$u_id'");
$me = mysqli_fetch_assoc($query_me);
$avatar_src = get_img_url($me['avatar_url'],
    'https://ui-avatars.com/api/?name=' . urlencode($me['full_name']) . '&background=004370&color=fff'
);

// Thống kê
$query_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM Blogs WHERE user_id = '$u_id'");
$total_posts = mysqli_fetch_assoc($query_count)['total'];

$query_likes = mysqli_query($conn, "SELECT COUNT(*) as total FROM favorites f JOIN Blogs b ON f.blog_id = b.blog_id WHERE b.user_id = '$u_id'");
$total_likes = mysqli_fetch_assoc($query_likes)['total'];

// Lấy bài đã lưu
$query_fav = mysqli_query($conn, "
    SELECT b.*, u.full_name, u.avatar_url as author_avatar,
           c.name as cat_name, l.name as loc_name, i.image_url,
           f.created_at as saved_at
    FROM favorites f
    JOIN Blogs b ON f.blog_id = b.blog_id
    JOIN Users u ON b.user_id = u.user_id
    JOIN Categories c ON b.category_id = c.category_id
    JOIN Locations l ON b.location_id = l.location_id
    LEFT JOIN blog_images i ON b.blog_id = i.blog_id AND i.is_cover = 1
    WHERE f.user_id = '$u_id'
    ORDER BY f.created_at DESC
");
?>

<div class="bg-[#f8fafc] min-h-screen font-['Be_Vietnam_Pro'] pb-20">

    <!-- Cover + Profile Card -->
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
                    </div>
                    <div>
                        <h1 class="text-4xl font-black text-[#004370] tracking-tighter mb-2"><?php echo htmlspecialchars($me['full_name']); ?></h1>
                        <p class="text-[#717781] text-sm font-medium mb-4 italic"><?php echo htmlspecialchars($me['email']); ?></p>
                        <span class="inline-flex items-center gap-2 bg-[#d4e3ff] text-[#004370] text-[10px] font-black px-5 py-2.5 rounded-2xl uppercase tracking-[0.2em]">
                            <span class="w-2 h-2 bg-[#13ecda] rounded-full"></span> NGƯỜI SÁNG TẠO NỘI DUNG
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-[1400px] mx-auto px-10 mt-12 grid grid-cols-12 gap-10">

        <!-- Sidebar -->
        <aside class="col-span-3 space-y-8">
            <div class="bg-white rounded-[2.5rem] p-5 shadow-sm border border-slate-100">
                <nav class="flex flex-col space-y-2 p-2 bg-slate-50 rounded-[2rem]">
                    <a href="profile.php" class="flex items-center gap-4 px-6 py-4 rounded-2xl font-black text-[12px] uppercase tracking-widest transition-all text-slate-500 hover:bg-white hover:text-[#004370]">
                        <span class="material-symbols-outlined text-xl">article</span><span>BÀI VIẾT CỦA TÔI</span>
                    </a>
                    <a href="favorites.php" class="flex items-center gap-4 px-6 py-4 rounded-2xl font-black text-[12px] uppercase tracking-widest transition-all bg-[#eefcfb] text-[#004370] shadow-sm">
                        <span class="material-symbols-outlined text-xl">favorite</span><span>BÀI VIẾT YÊU THÍCH</span>
                    </a>
                    <a href="settings.php" class="flex items-center gap-4 px-6 py-4 rounded-2xl font-black text-[12px] uppercase tracking-widest transition-all text-slate-500 hover:bg-white hover:text-[#004370]">
                        <span class="material-symbols-outlined text-xl">settings</span><span>CÀI ĐẶT TÀI KHOẢN</span>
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
                        <span class="text-lg font-black text-[#1e293b]"><?php echo number_format($total_likes); ?></span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="col-span-9 space-y-10">
            <header class="mb-8 px-2">
                <h1 class="text-3xl font-black text-[#1e293b] tracking-tight mb-2 italic">Bài viết đã lưu</h1>
                <p class="text-slate-400 font-bold text-sm">Khám phá lại những hành trình tuyệt vời bạn đã lựa chọn.</p>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <?php if (mysqli_num_rows($query_fav) > 0):
                while ($post = mysqli_fetch_assoc($query_fav)):
                    $cover_src   = get_img_url($post['image_url']);
                    $author_avatar = get_img_url($post['author_avatar'],
                        'https://ui-avatars.com/api/?name=' . urlencode($post['full_name']) . '&background=004370&color=fff'
                    );
            ?>
                <article class="group site-sync-card relative bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-xl hover:shadow-[#004370]/10 border border-slate-100 transition-all duration-500 hover:-translate-y-2">
                    <div class="site-sync-media relative overflow-hidden">
                        <?php if (!empty($cover_src)): ?>
                            <img src="<?php echo htmlspecialchars($cover_src); ?>"
                                 class="w-full h-full object-cover transition-transform duration-[1.5s] group-hover:scale-110" alt="">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200">
                                <span class="material-symbols-outlined text-slate-300 text-6xl">landscape</span>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($post['cost_per_person'])): ?>
                            <div class="absolute top-5 right-5 z-10">
                                <span class="px-4 py-2 bg-[#004370]/90 backdrop-blur-sm text-white text-[10px] font-black rounded-xl uppercase tracking-widest shadow-sm italic">
                                    ~ <?php echo number_format($post['cost_per_person']); ?> VNĐ
                                </span>
                            </div>
                        <?php endif; ?>

                        <!-- Nút bỏ lưu -->
                        <button onclick="toggleFavorite('<?php echo $post['blog_id']; ?>', this)"
                                data-saved="1"
                                class="fav-btn absolute top-5 left-5 w-10 h-10 bg-white/95 backdrop-blur-sm rounded-full flex items-center justify-center text-red-500 shadow-sm active:scale-90 transition-transform hover:bg-red-50">
                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">favorite</span>
                        </button>
                    </div>

                    <div class="p-8">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="material-symbols-outlined text-[#004370] text-[18px]">location_on</span>
                            <span class="text-[10px] font-black text-[#004370] uppercase tracking-[0.2em]"><?php echo htmlspecialchars($post['loc_name']); ?></span>
                        </div>
                        <h2 class="text-xl font-black text-[#004370] mb-8 leading-tight group-hover:text-[#13ecda] transition-colors line-clamp-2">
                            <?php echo htmlspecialchars($post['title']); ?>
                        </h2>
                        <div class="flex items-center justify-between pt-6 border-t border-slate-50">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-slate-200 overflow-hidden flex-shrink-0">
                                    <img src="<?php echo htmlspecialchars($author_avatar); ?>" class="w-full h-full object-cover" alt="">
                                </div>
                                <span class="text-[11px] font-bold text-slate-400">Bởi <span class="text-[#004370] font-black"><?php echo htmlspecialchars($post['full_name']); ?></span></span>
                            </div>
                            <a href="post-detail.php?id=<?php echo $post['blog_id']; ?>"
                               class="text-[11px] font-black text-[#004370] hover:text-[#13ecda] transition-colors flex items-center gap-1 uppercase tracking-widest">
                                Đọc tiếp <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endwhile;
            else: ?>
                <div class="col-span-2 text-center py-20 bg-slate-50 rounded-[3rem] border-2 border-dashed border-slate-200">
                    <span class="material-symbols-outlined text-slate-300 text-6xl block mb-4">favorite_border</span>
                    <p class="text-slate-400 font-bold">Bạn chưa lưu bài viết nào.</p>
                    <a href="index.php" class="text-[#004370] font-black underline mt-2 block">Khám phá ngay</a>
                </div>
            <?php endif; ?>
            </div>
        </main>
    </div>
</div>

<script>
function toggleFavorite(blogId, btn) {
    fetch('toggle-favorite.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'blog_id=' + blogId
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) return;
        if (!data.is_saved) {
            // Bỏ lưu → xóa card khỏi danh sách
            btn.closest('article').style.transition = 'opacity 0.3s, transform 0.3s';
            btn.closest('article').style.opacity = '0';
            btn.closest('article').style.transform = 'scale(0.95)';
            setTimeout(() => btn.closest('article').remove(), 300);
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>