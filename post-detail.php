<?php
session_start();
require_once 'config/db.php';
// Giả sử bạn có file helpers chứa hàm get_img_url, nếu không hãy thay bằng logic của bạn
function get_img_url($path, $default = '') {
    if (empty($path)) return $default;
    if (strpos($path, 'http') === 0) return $path; // Ảnh lấy từ link ngoài (ví dụ Avatar)
    
    // Nếu đường dẫn trong DB chưa có chữ 'uploads/', tự động gắn thêm vào
    if (strpos($path, 'uploads/') === false) {
        return 'uploads/' . $path;
    }
    return $path; 
}

$blog_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';
if (empty($blog_id)) { header("Location: index.php"); exit(); }

$current_user = $_SESSION['user_id'] ?? '';

// 1. Truy vấn chi tiết bài viết
$sql = "
    SELECT b.*, u.full_name, u.avatar_url, c.name as cat_name, l.name as loc_name
    FROM Blogs b
    JOIN Users u ON b.user_id = u.user_id
    JOIN Categories c ON b.category_id = c.category_id
    JOIN Locations l ON b.location_id = l.location_id
    WHERE b.blog_id = '$blog_id'
    AND (b.privacy_status = 'PUBLIC' OR b.user_id = '$current_user')
";
$res = mysqli_query($conn, $sql);
$post = mysqli_fetch_assoc($res);

if (!$post) { 
    echo "<script>alert('Bài viết không tồn tại hoặc đã bị ẩn.'); window.location.href='index.php';</script>"; 
    exit(); 
}

// 2. Lấy danh sách ảnh (Cover + Album)
$sql_imgs = "SELECT * FROM blog_images WHERE blog_id = '$blog_id' ORDER BY is_cover DESC";
$res_imgs = mysqli_query($conn, $sql_imgs);
$cover_img = null;
$album_imgs = [];
while ($img = mysqli_fetch_assoc($res_imgs)) {
    if ($img['is_cover'] == 1) $cover_img = get_img_url($img['image_url']);
    else $album_imgs[] = get_img_url($img['image_url']);
}

// 3. Xử lý thông tin tác giả và quyền sở hữu
$avatar_src = get_img_url($post['avatar_url'], 'https://ui-avatars.com/api/?name=' . urlencode($post['full_name']) . '&background=004370&color=fff');
$is_owner = ($current_user === $post['user_id']);

// 4. Đếm lượt tim & Trạng thái đã lưu
$res_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM favorites WHERE blog_id = '$blog_id'");
$total_hearts = mysqli_fetch_assoc($res_count)['total'];
$is_saved = false;
if (!empty($current_user)) {
    $res_saved = mysqli_query($conn, "SELECT 1 FROM favorites WHERE user_id = '$current_user' AND blog_id = '$blog_id'");
    $is_saved = mysqli_num_rows($res_saved) > 0;
}

// 5. Xử lý Bình luận (Cây thư mục)
$res_cmt = mysqli_query($conn, "
    SELECT c.*, u.full_name, u.avatar_url
    FROM comments c
    JOIN Users u ON c.user_id = u.user_id
    WHERE c.blog_id = '$blog_id'
    ORDER BY c.created_at ASC
");
$all_comments = [];
while ($row = mysqli_fetch_assoc($res_cmt)) {
    $all_comments[$row['comment_id']] = $row;
    $all_comments[$row['comment_id']]['replies'] = [];
}
$comment_tree = [];
foreach ($all_comments as $cid => &$cmt) {
    if (!empty($cmt['parent_id']) && isset($all_comments[$cmt['parent_id']])) {
        $all_comments[$cmt['parent_id']]['replies'][] = &$cmt;
    } else { $comment_tree[] = &$cmt; }
}
unset($cmt);
$total_comments = count($all_comments);

include 'includes/header.php';
?>

<main class="pt-0 pb-20 bg-surface">
    <header class="relative w-full h-[calc(100svh-4rem)] min-h-[calc(100svh-4rem)] overflow-hidden">
        <?php if ($cover_img): ?>
            <img src="<?php echo htmlspecialchars($cover_img); ?>" class="w-full h-full object-cover" alt="Cover Image">
        <?php else: ?>
            <div class="w-full h-full bg-slate-300"></div>
        <?php endif; ?>
        
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
        
        <div class="absolute bottom-0 left-0 right-0 p-8 md:p-16 max-w-7xl mx-auto">
            <span class="inline-block px-3 py-1 mb-4 rounded-full bg-secondary-container text-on-secondary-container text-xs font-bold tracking-widest uppercase">
                <?php echo htmlspecialchars($post['cat_name']); ?>
            </span>
            <h1 class="text-4xl md:text-6xl font-bold text-white tracking-tight leading-tight mb-6">
                <?php echo htmlspecialchars($post['title']); ?>
            </h1>
            
            <div class="flex flex-wrap items-center gap-6 text-white/90">
                <div class="flex items-center gap-3">
                    <img src="<?php echo htmlspecialchars($avatar_src); ?>" class="w-12 h-12 rounded-full border-2 border-white/20 object-cover">
                    <div>
                        <p class="text-sm font-semibold"><?php echo htmlspecialchars($post['full_name']); ?></p>
                        <p class="text-xs opacity-80"><?php echo date('d/m/Y', strtotime($post['created_at'])); ?></p>
                    </div>
                </div>
                <div class="h-8 w-px bg-white/20 hidden md:block"></div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary-fixed-dim">location_on</span>
                    <span class="text-sm"><?php echo htmlspecialchars($post['loc_name']); ?></span>
                </div>
                <?php if (!empty($post['cost_per_person'])): ?>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary-fixed-dim">payments</span>
                    <span class="text-sm">~ <?php echo number_format($post['cost_per_person']); ?> VNĐ</span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 mt-16">
        <article class="lg:col-span-8">
            <div class="prose prose-slate max-w-none prose-lg text-on-surface-variant leading-relaxed font-body bg-white p-8 md:p-12 rounded-[2.5rem] shadow-sm border border-slate-100">
                <?php echo $post['content']; ?>

                <?php if (!empty($album_imgs)): ?>
                <div class="my-12 grid grid-cols-2 gap-4">
                    <?php foreach ($album_imgs as $index => $img): ?>
                        <div class="<?php echo ($index == 0) ? 'col-span-2 h-[400px]' : 'h-[300px]'; ?> overflow-hidden rounded-xl">
                            <img src="<?php echo htmlspecialchars($img); ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="mt-16 pt-12 border-t border-slate-200">
                <div class="flex items-center justify-between mb-10">
                    <h3 class="text-2xl font-bold text-primary">Bình luận (<?php echo $total_comments; ?>)</h3>
                    <div class="flex items-center gap-4">
                        <?php if (!empty($current_user)): ?>
                        <button id="fav-btn" onclick="toggleFavorite('<?php echo $post['blog_id']; ?>')"
                                class="flex items-center gap-2 px-6 py-2.5 rounded-full font-semibold text-sm shadow-lg transition-all active:scale-95
                                <?php echo $is_saved ? 'bg-red-500 text-white shadow-red-200' : 'bg-surface-container-high text-primary hover:bg-red-50 hover:text-red-500'; ?>">
                            <span class="material-symbols-outlined text-sm" id="fav-icon" style="font-variation-settings: 'FILL' <?php echo $is_saved ? '1' : '0'; ?>;">favorite</span>
                            <span id="fav-count"><?php echo $total_hearts; ?></span> Yêu thích
                        </button>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (!empty($current_user)): ?>
                <div class="flex gap-4 mb-12">
                    <img src="<?php echo htmlspecialchars($_SESSION['avatar'] ?? 'assets/img/profile.png'); ?>" class="w-12 h-12 rounded-full flex-shrink-0 object-cover">
                    <div class="flex-grow">
                        <textarea id="main-comment-input" class="w-full p-4 rounded-xl bg-white border border-slate-200 focus:ring-2 focus:ring-primary/20 outline-none transition-all resize-none" placeholder="Chia sẻ cảm nhận của bạn..." rows="3"></textarea>
                        <div class="flex justify-end mt-2">
                            <button onclick="submitComment(null)" class="px-8 py-2 rounded-full bg-primary text-white font-medium text-sm hover:bg-primary-container transition-colors shadow-md">Gửi bình luận</button>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="bg-slate-50 p-6 rounded-2xl text-center mb-10 text-sm font-medium text-slate-500">
                    Vui lòng <a href="login.php" class="text-primary underline">Đăng nhập</a> để tham gia bình luận.
                </div>
                <?php endif; ?>

                <div id="comments-list" class="space-y-6">
                    <?php foreach ($comment_tree as $cmt): ?>
                        <div class="flex gap-4 p-6 rounded-2xl bg-white border border-slate-50 shadow-sm" id="cmt-<?php echo $cmt['comment_id']; ?>">
                            <img src="<?php echo get_img_url($cmt['avatar_url'], 'https://ui-avatars.com/api/?name='.urlencode($cmt['full_name'])); ?>" class="w-10 h-10 rounded-full flex-shrink-0 object-cover">
                            <div class="flex-grow">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-bold text-primary"><?php echo htmlspecialchars($cmt['full_name']); ?></span>
                                    <span class="text-xs text-slate-400">• <?php echo date('d/m/Y', strtotime($cmt['created_at'])); ?></span>
                                </div>
                                <p class="text-slate-600 text-sm leading-relaxed"><?php echo htmlspecialchars($cmt['content']); ?></p>
                                <div class="mt-3 flex items-center gap-4 text-xs font-semibold text-primary">
                                    <button onclick="showReplyBox('<?php echo $cmt['comment_id']; ?>')" class="hover:underline">Phản hồi</button>
                                    <?php if($current_user == $cmt['user_id']): ?>
                                        <button onclick="deleteComment('<?php echo $cmt['comment_id']; ?>')" class="text-red-400 hover:underline">Xóa</button>
                                    <?php endif; ?>
                                </div>
                                <div class="reply-box hidden mt-4" id="reply-box-<?php echo $cmt['comment_id']; ?>">
                                    <textarea class="w-full p-3 rounded-lg border border-slate-100 text-sm outline-none bg-slate-50" placeholder="Viết phản hồi..." rows="2"></textarea>
                                    <div class="flex justify-end gap-2 mt-2">
                                        <button onclick="hideReplyBox('<?php echo $cmt['comment_id']; ?>')" class="text-xs font-bold text-slate-400">Hủy</button>
                                        <button onclick="submitComment('<?php echo $cmt['comment_id']; ?>')" class="px-4 py-1 bg-primary text-white rounded-lg text-xs font-bold">Gửi</button>
                                    </div>
                                </div>
                                <?php foreach ($cmt['replies'] as $reply): ?>
                                    <div class="mt-6 flex gap-3 border-l-2 border-slate-100 pl-4">
                                        <img src="<?php echo get_img_url($reply['avatar_url']); ?>" class="w-8 h-8 rounded-full object-cover">
                                        <div>
                                            <div class="flex items-center gap-2 mb-0.5">
                                                <span class="font-bold text-primary text-xs"><?php echo htmlspecialchars($reply['full_name']); ?></span>
                                                <span class="text-[10px] text-slate-300"><?php echo date('d/m/Y', strtotime($reply['created_at'])); ?></span>
                                            </div>
                                            <p class="text-slate-500 text-xs"><?php echo htmlspecialchars($reply['content']); ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </article>

        <aside class="lg:col-span-4 space-y-12">
            <section class="p-8 rounded-[2rem] bg-primary text-white shadow-xl shadow-primary/20">
                <h4 class="text-xs font-black uppercase tracking-[0.2em] opacity-60 mb-6">Người đăng bài</h4>
                <div class="flex items-center gap-4 mb-6">
                    <img src="<?php echo htmlspecialchars($avatar_src); ?>" class="w-16 h-16 rounded-2xl border-4 border-white/10 object-cover">
                    <div>
                        <p class="text-lg font-bold"><?php echo htmlspecialchars($post['full_name']); ?></p>
                        <p class="text-xs opacity-70">Travel Blogger</p>
                    </div>
                </div>
               <a href="profile.php?id=<?php echo $post['user_id']; ?>" 
   class="block text-center w-full py-3 bg-white/10 hover:bg-white/20 rounded-xl text-xs font-black uppercase tracking-widest transition-all">
    XEM TẤT CẢ BÀI VIẾT
</a>
            </section>

            <section>
                <h4 class="text-xl font-bold text-primary mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary">explore</span>
                    Bài viết liên quan
                </h4>
                <div class="space-y-6">
                    <p class="text-xs text-slate-400 italic">Đang cập nhật thêm bài viết từ <?php echo htmlspecialchars($post['loc_name']); ?>...</p>
                </div>
            </section>
        </aside>
    </div>
</main>

<script>
const BLOG_ID = '<?php echo $blog_id; ?>';

function showReplyBox(cid) { document.getElementById('reply-box-'+cid).classList.remove('hidden'); }
function hideReplyBox(cid) { document.getElementById('reply-box-'+cid).classList.add('hidden'); }

function toggleFavorite(id) {
    fetch('toggle-favorite.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'blog_id='+id
    }).then(r => r.json()).then(data => {
        if(!data.success) { location.href='login.php'; return; }
        location.reload(); // Tạm thời reload để cập nhật UI nhanh
    });
}

function submitComment(parentId) {
    let textarea = parentId ? document.querySelector('#reply-box-'+parentId+' textarea') : document.getElementById('main-comment-input');
    const content = textarea.value.trim();
    if(!content) return;

    const fd = new FormData();
    fd.append('action', 'add');
    fd.append('blog_id', BLOG_ID);
    fd.append('content', content);
    if(parentId) fd.append('parent_id', parentId);

    fetch('xuly-comment.php', { method: 'POST', body: fd })
    .then(r => r.json()).then(data => {
        if(data.success) location.reload();
        else alert(data.message);
    });
}

function deleteComment(cid) {
    if(!confirm('Xóa bình luận này?')) return;
    const fd = new FormData();
    fd.append('action', 'delete');
    fd.append('comment_id', cid);
    fetch('xuly-comment.php', { method: 'POST', body: fd })
    .then(r => r.json()).then(data => { if(data.success) location.reload(); });
}
</script>

<?php include 'includes/footer.php'; ?>