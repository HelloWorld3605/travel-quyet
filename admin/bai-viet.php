<?php
require_once '../includes/middlewares/admin_middleware.php';
$admin_data = checkAdmin();
include '../config/db.php';
$currentPage = 'bai-viet.php';
include 'includes/header.php';
include 'includes/sidebar.php';

// ===== THÔNG BÁO =====
$msg = $_GET['msg'] ?? '';
$msg_map = [
    'hidden'   => ['text' => 'Đã ẩn bài viết thành công!',    'color' => 'amber'],
    'shown'    => ['text' => 'Đã hiện bài viết thành công!',   'color' => 'emerald'],
    'deleted'  => ['text' => 'Đã xóa bài viết thành công!',    'color' => 'emerald'],
];

// ===== THAM SỐ TÌM KIẾM / LỌC =====
$search   = trim($_GET['search'] ?? '');
$filter   = $_GET['filter'] ?? '';   // PUBLIC | PRIVATE | ''
$per_page = 15;
$page     = max(1, intval($_GET['page'] ?? 1));
$offset   = ($page - 1) * $per_page;

// ===== BUILD WHERE =====
$where = ['1=1'];
if ($search !== '') {
    $s = mysqli_real_escape_string($conn, $search);
    $where[] = "(b.title LIKE '%$s%' OR u.full_name LIKE '%$s%')";
}
if ($filter === 'PUBLIC')  $where[] = "b.privacy_status = 'PUBLIC'";
if ($filter === 'PRIVATE') $where[] = "b.privacy_status = 'PRIVATE'";
$where_sql = implode(' AND ', $where);

function scalar_count_post($conn, $sql) {
    $q = mysqli_query($conn, $sql);
    if (!$q) {
        return 0;
    }
    $row = mysqli_fetch_assoc($q);
    return (int)($row['n'] ?? 0);
}

// ===== ĐẾM TỔNG =====
$total = scalar_count_post($conn, "
    SELECT COUNT(*) as n FROM blogs b JOIN users u ON b.user_id = u.user_id WHERE $where_sql
");
$total_pages = max(1, ceil($total / $per_page));

// ===== THỐNG KÊ NHANH =====
$cnt_public  = scalar_count_post($conn, "SELECT COUNT(*) as n FROM blogs WHERE privacy_status='PUBLIC'");
$cnt_private = scalar_count_post($conn, "SELECT COUNT(*) as n FROM blogs WHERE privacy_status='PRIVATE'");

// ===== QUERY CHÍNH =====
$result = mysqli_query($conn, "
    SELECT b.*, u.full_name, c.name as category_name, l.name as location_name,
           COALESCE((SELECT COUNT(DISTINCT f.user_id) FROM favorites f WHERE f.blog_id = b.blog_id), 0) as heart_count,
           COALESCE((SELECT COUNT(DISTINCT cm.comment_id) FROM comments cm WHERE cm.blog_id = b.blog_id), 0) as cmt_count
    FROM blogs b
    JOIN users u  ON b.user_id     = u.user_id
    JOIN categories c ON b.category_id = c.category_id
    JOIN locations l  ON b.location_id = l.location_id
    WHERE $where_sql
    ORDER BY b.created_at DESC
    LIMIT $per_page OFFSET $offset
");

if (!$result) {
    $result = mysqli_query($conn, "
        SELECT b.*, u.full_name, c.name as category_name, l.name as location_name,
               0 as heart_count,
               0 as cmt_count
        FROM blogs b
        JOIN users u  ON b.user_id     = u.user_id
        JOIN categories c ON b.category_id = c.category_id
        JOIN locations l  ON b.location_id = l.location_id
        WHERE $where_sql
        ORDER BY b.created_at DESC
        LIMIT $per_page OFFSET $offset
    ");
}

function qs($extra = []) {
    $p = array_merge($_GET, $extra);
    if (!array_key_exists('page', $extra)) {
        unset($p['page']);
    }
    return http_build_query(array_filter($p, fn($v) => $v !== ''));
}
?>

<?php if (isset($msg_map[$msg])): $m = $msg_map[$msg]; ?>
<div id="toast" class="fixed top-6 right-6 z-[200] bg-<?php echo $m['color']; ?>-50 border border-<?php echo $m['color']; ?>-200 text-<?php echo $m['color']; ?>-700 px-6 py-4 rounded-2xl shadow-xl flex items-center gap-3 font-black text-xs uppercase tracking-widest">
    <span class="material-symbols-outlined">check_circle</span> <?php echo $m['text']; ?>
</div>
<script>setTimeout(() => document.getElementById('toast')?.remove(), 3000);</script>
<?php endif; ?>

<div class="p-8 font-['Be_Vietnam_Pro'] bg-[#f4f7fe] min-h-screen">

    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-black text-[#004370] tracking-tighter">Quản Lý Bài Viết</h1>
            <p class="text-xs text-slate-400 font-bold mt-1">Kiểm duyệt và quản trị toàn bộ nội dung hệ thống</p>
        </div>
    </div>

    <!-- KPI -->
    <div class="grid grid-cols-3 gap-5 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-11 h-11 bg-blue-50 rounded-xl flex items-center justify-center">
                <span class="material-symbols-outlined text-[#004370]">article</span>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tổng bài viết</p>
                <p class="text-2xl font-black text-[#004370]"><?php echo number_format($cnt_public + $cnt_private); ?></p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-11 h-11 bg-emerald-50 rounded-xl flex items-center justify-center">
                <span class="material-symbols-outlined text-emerald-500">public</span>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Công khai</p>
                <p class="text-2xl font-black text-emerald-600"><?php echo number_format($cnt_public); ?></p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-11 h-11 bg-amber-50 rounded-xl flex items-center justify-center">
                <span class="material-symbols-outlined text-amber-500">lock</span>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Đã ẩn</p>
                <p class="text-2xl font-black text-amber-600"><?php echo number_format($cnt_private); ?></p>
            </div>
        </div>
    </div>

    <!-- Search + Filter -->
    <form method="GET" class="flex gap-3 mb-6 flex-wrap">
        <div class="relative flex-1 min-w-[260px]">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg">search</span>
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                   placeholder="Tìm tiêu đề hoặc tác giả..."
                   class="w-full pl-11 pr-4 py-3 bg-white rounded-2xl text-sm font-medium outline-none border border-slate-200 focus:ring-2 focus:ring-[#d4e3ff]">
        </div>
        <select name="filter" class="px-4 py-3 bg-white rounded-2xl text-sm font-bold border border-slate-200 outline-none focus:ring-2 focus:ring-[#d4e3ff]">
            <option value="">Tất cả trạng thái</option>
            <option value="PUBLIC"  <?php echo $filter === 'PUBLIC'  ? 'selected' : ''; ?>>Công khai</option>
            <option value="PRIVATE" <?php echo $filter === 'PRIVATE' ? 'selected' : ''; ?>>Đã ẩn</option>
        </select>
        <button type="submit" class="px-6 py-3 bg-[#004370] text-white text-xs font-black uppercase tracking-widest rounded-2xl hover:bg-[#003050] transition-colors flex items-center gap-2">
            <span class="material-symbols-outlined text-base">filter_alt</span> Lọc
        </button>
        <?php if ($search || $filter): ?>
        <a href="bai-viet.php" class="px-5 py-3 bg-slate-100 text-slate-500 text-xs font-black uppercase tracking-widest rounded-2xl hover:bg-slate-200 transition-colors flex items-center gap-2">
            <span class="material-symbols-outlined text-base">close</span> Xoá lọc
        </a>
        <?php endif; ?>
        <span class="flex items-center text-xs font-bold text-slate-400 px-2">
            <?php echo number_format($total); ?> kết quả
        </span>
    </form>

    <!-- Bảng -->
    <div class="bg-white rounded-[2rem] border border-slate-100 overflow-hidden shadow-sm mb-6">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Bài viết</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Tác giả</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Trạng thái</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Tương tác</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Ngày đăng</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): 
                    $is_public = $row['privacy_status'] === 'PUBLIC';
                ?>
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-6 py-5">
                        <p class="text-sm font-black text-[#004370] group-hover:text-blue-600 transition-colors truncate max-w-[280px]">
                            <?php echo htmlspecialchars($row['title']); ?>
                        </p>
                        <div class="flex items-center gap-3 mt-1">
                            <span class="text-[10px] text-slate-400 font-bold flex items-center gap-1">
                                <span class="material-symbols-outlined text-[11px]">location_on</span>
                                <?php echo htmlspecialchars($row['location_name']); ?>
                            </span>
                            <span class="bg-blue-50 text-blue-500 text-[9px] font-black px-2 py-0.5 rounded-full uppercase">
                                <?php echo htmlspecialchars($row['category_name']); ?>
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-5 text-sm font-bold text-slate-600">
                        <?php echo htmlspecialchars($row['full_name']); ?>
                    </td>
                    <td class="px-6 py-5 text-center">
                        <?php if ($is_public): ?>
                        <span class="bg-emerald-50 text-emerald-600 text-[9px] font-black px-3 py-1 rounded-full uppercase">Công khai</span>
                        <?php else: ?>
                        <span class="bg-amber-50 text-amber-600 text-[9px] font-black px-3 py-1 rounded-full uppercase">Đã ẩn</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-5 text-center">
                        <div class="flex items-center justify-center gap-3 text-xs font-bold text-slate-400">
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-red-400 text-sm" style="font-variation-settings:'FILL' 1">favorite</span>
                                <?php echo $row['heart_count']; ?>
                            </span>
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-blue-400 text-sm">chat_bubble</span>
                                <?php echo $row['cmt_count']; ?>
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-5 text-center text-xs font-bold text-slate-400">
                        <?php echo date('d/m/Y', strtotime($row['created_at'])); ?>
                    </td>
                    <td class="px-6 py-5 text-right">
                        <div class="flex justify-end gap-2">
                            <!-- Xem -->
                            <a href="xem-bai-viet.php?id=<?php echo $row['blog_id']; ?>"
                               class="w-9 h-9 rounded-xl border border-slate-100 text-slate-400 flex items-center justify-center hover:bg-blue-500 hover:text-white hover:border-blue-500 transition-all"
                               title="Xem chi tiết">
                                <span class="material-symbols-outlined text-lg">visibility</span>
                            </a>
                            <!-- Ẩn / Hiện -->
                            <a href="xuly-bai-viet-admin.php?action=toggle&id=<?php echo $row['blog_id']; ?>&ref=<?php echo urlencode('bai-viet.php?' . qs(['page' => $page])); ?>"
                               class="w-9 h-9 rounded-xl border border-slate-100 flex items-center justify-center transition-all
                                      <?php echo $is_public
                                          ? 'text-amber-500 hover:bg-amber-500 hover:text-white hover:border-amber-500'
                                          : 'text-emerald-500 hover:bg-emerald-500 hover:text-white hover:border-emerald-500'; ?>"
                               title="<?php echo $is_public ? 'Ẩn bài viết' : 'Hiện bài viết'; ?>">
                                <span class="material-symbols-outlined text-lg"><?php echo $is_public ? 'visibility_off' : 'visibility'; ?></span>
                            </a>
                            <!-- Xóa -->
                            <a href="xuly-bai-viet-admin.php?action=delete&id=<?php echo $row['blog_id']; ?>&ref=<?php echo urlencode('bai-viet.php?' . qs(['page' => $page])); ?>"
                               onclick="return confirm('Xóa bài viết này? Hành động không thể hoàn tác!')"
                               class="w-9 h-9 rounded-xl border border-slate-100 text-red-400 flex items-center justify-center hover:bg-red-500 hover:text-white hover:border-red-500 transition-all"
                               title="Xóa bài">
                                <span class="material-symbols-outlined text-lg">delete</span>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="py-20 text-center text-slate-400">
                        <span class="material-symbols-outlined text-5xl block mb-3 opacity-20">search_off</span>
                        <p class="font-bold">Không tìm thấy bài viết nào.</p>
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Phân trang -->
    <?php if ($total_pages > 1): ?>
    <div class="flex items-center justify-center gap-2 pb-6">
        <?php if ($page > 1): ?>
        <a href="?<?php echo qs(['page' => $page - 1]); ?>"
           class="px-4 py-2 bg-white border border-slate-200 text-slate-500 text-sm font-bold rounded-xl hover:border-[#004370] hover:text-[#004370] transition-colors flex items-center gap-1">
            <span class="material-symbols-outlined text-base">chevron_left</span> Trước
        </a>
        <?php endif; ?>
        <?php
        $s = max(1, $page - 2); $e = min($total_pages, $page + 2);
        if ($s > 1) echo "<a href='?".qs(['page'=>1])."' class='px-4 py-2 bg-white border border-slate-200 text-slate-500 text-sm font-bold rounded-xl hover:border-[#004370] hover:text-[#004370]'>1</a>";
        if ($s > 2) echo "<span class='px-2 text-slate-300 font-bold'>...</span>";
        for ($p = $s; $p <= $e; $p++):
        ?>
        <a href="?<?php echo qs(['page' => $p]); ?>"
           class="px-4 py-2 text-sm font-black rounded-xl border transition-colors
                  <?php echo $p === $page ? 'bg-[#004370] text-white border-[#004370]' : 'bg-white border-slate-200 text-slate-500 hover:border-[#004370] hover:text-[#004370]'; ?>">
            <?php echo $p; ?>
        </a>
        <?php endfor;
        if ($e < $total_pages - 1) echo "<span class='px-2 text-slate-300 font-bold'>...</span>";
        if ($e < $total_pages) echo "<a href='?".qs(['page'=>$total_pages])."' class='px-4 py-2 bg-white border border-slate-200 text-slate-500 text-sm font-bold rounded-xl hover:border-[#004370] hover:text-[#004370]'>{$total_pages}</a>";
        ?>
        <?php if ($page < $total_pages): ?>
        <a href="?<?php echo qs(['page' => $page + 1]); ?>"
           class="px-4 py-2 bg-white border border-slate-200 text-slate-500 text-sm font-bold rounded-xl hover:border-[#004370] hover:text-[#004370] transition-colors flex items-center gap-1">
            Sau <span class="material-symbols-outlined text-base">chevron_right</span>
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>