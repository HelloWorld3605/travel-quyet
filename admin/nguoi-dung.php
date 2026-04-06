<?php
require_once '../includes/middlewares/admin_middleware.php';
$admin_data = checkAdmin();
include '../config/db.php';
$currentPage = 'nguoi-dung.php';
include 'includes/header.php';
include 'includes/sidebar.php';

// ===== THÔNG BÁO =====
$msg = $_GET['msg'] ?? '';
$msg_map = [
    'locked'    => ['text' => 'Đã khóa tài khoản thành công!',   'color' => 'amber'],
    'unlocked'  => ['text' => 'Đã mở khóa tài khoản thành công!','color' => 'emerald'],
    'deleted'   => ['text' => 'Đã xóa tài khoản thành công!',    'color' => 'emerald'],
];

// ===== THAM SỐ =====
$search  = trim($_GET['search'] ?? '');
$filter  = $_GET['filter'] ?? '';   // ACTIVE | LOCKED | ADMIN | USER
$per_page = 10;
$page    = max(1, intval($_GET['page'] ?? 1));
$offset  = ($page - 1) * $per_page;

// ===== WHERE =====
$where = ['1=1'];
if ($search !== '') {
    $s = mysqli_real_escape_string($conn, $search);
    $where[] = "(u.full_name LIKE '%$s%' OR u.email LIKE '%$s%')";
}
if ($filter === 'ACTIVE') $where[] = "u.status = 'ACTIVE'";
if ($filter === 'LOCKED') $where[] = "u.status IN ('LOCKED','BANNED')";
if ($filter === 'ADMIN')  $where[] = "u.role = 'ADMIN'";
if ($filter === 'USER')   $where[] = "u.role = 'USER'";
$where_sql = implode(' AND ', $where);

function table_exists($conn, $table_name) {
    $safe = mysqli_real_escape_string($conn, $table_name);
    $q = mysqli_query($conn, "SHOW TABLES LIKE '$safe'");
    return $q && mysqli_num_rows($q) > 0;
}

function scalar_count($conn, $sql) {
    $q = mysqli_query($conn, $sql);
    if (!$q) {
        return 0;
    }
    $row = mysqli_fetch_assoc($q);
    return (int)($row['n'] ?? 0);
}

// ===== THỐNG KÊ =====
$cnt_total   = scalar_count($conn, "SELECT COUNT(*) as n FROM users");
$cnt_active  = scalar_count($conn, "SELECT COUNT(*) as n FROM users WHERE status='ACTIVE'");
$cnt_locked  = scalar_count($conn, "SELECT COUNT(*) as n FROM users WHERE status IN ('LOCKED','BANNED')");
$cnt_admin   = scalar_count($conn, "SELECT COUNT(*) as n FROM users WHERE role='ADMIN'");

// ===== ĐẾM TỔNG =====
$total = scalar_count($conn, "SELECT COUNT(*) as n FROM users u WHERE $where_sql");
$total_pages = max(1, ceil($total / $per_page));

// ===== QUERY CHÍNH =====
$has_blogs_table = table_exists($conn, 'blogs');
$has_favorites_table = table_exists($conn, 'favorites');

$post_count_expr = $has_blogs_table
    ? "COALESCE((SELECT COUNT(*) FROM blogs b WHERE b.user_id = u.user_id), 0)"
    : "0";

$like_count_expr = $has_favorites_table
    ? "COALESCE((SELECT COUNT(*) FROM favorites f WHERE f.user_id = u.user_id), 0)"
    : "0";

$result = mysqli_query($conn, "
    SELECT u.*,
           $post_count_expr as post_count,
           $like_count_expr as like_count
    FROM users u
    WHERE $where_sql
    ORDER BY u.created_at DESC
    LIMIT $per_page OFFSET $offset
");

if (!$result) {
    $result = mysqli_query($conn, "
        SELECT u.*, 0 as post_count, 0 as like_count
        FROM users u
        WHERE $where_sql
        ORDER BY u.created_at DESC
        LIMIT $per_page OFFSET $offset
    ");
}

function qs2($extra = []) {
    $p = array_merge($_GET, $extra);
    if (!array_key_exists('page', $extra)) {
        unset($p['page']);
    }
    return http_build_query(array_filter($p, fn($v) => $v !== ''));
}

$current_admin_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'] ?? '';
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
            <h1 class="text-3xl font-black text-[#004370] tracking-tighter">Quản Lý Người Dùng</h1>
            <p class="text-xs text-slate-400 font-bold mt-1">Kiểm soát tài khoản và quyền truy cập hệ thống</p>
        </div>
        <a href="them-nguoi-dung.php"
           class="px-5 py-3 bg-[#004370] text-white text-xs font-black uppercase tracking-widest rounded-2xl hover:bg-[#003050] transition-colors flex items-center gap-2">
            <span class="material-symbols-outlined text-base">person_add</span> Thêm người dùng
        </a>
    </div>

    <!-- KPI -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-5 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-11 h-11 bg-blue-50 rounded-xl flex items-center justify-center">
                <span class="material-symbols-outlined text-[#004370]">group</span>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tổng tài khoản</p>
                <p class="text-2xl font-black text-[#004370]"><?php echo number_format($cnt_total); ?></p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-11 h-11 bg-emerald-50 rounded-xl flex items-center justify-center">
                <span class="material-symbols-outlined text-emerald-500">check_circle</span>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Đang hoạt động</p>
                <p class="text-2xl font-black text-emerald-600"><?php echo number_format($cnt_active); ?></p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-11 h-11 bg-red-50 rounded-xl flex items-center justify-center">
                <span class="material-symbols-outlined text-red-500">lock</span>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Đã khóa</p>
                <p class="text-2xl font-black text-red-500"><?php echo number_format($cnt_locked); ?></p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-11 h-11 bg-purple-50 rounded-xl flex items-center justify-center">
                <span class="material-symbols-outlined text-purple-500">admin_panel_settings</span>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Quản trị viên</p>
                <p class="text-2xl font-black text-purple-600"><?php echo number_format($cnt_admin); ?></p>
            </div>
        </div>
    </div>

    <!-- Search + Filter -->
    <form method="GET" class="flex gap-3 mb-6 flex-wrap">
        <div class="relative flex-1 min-w-[260px]">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg">search</span>
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                   placeholder="Tìm tên hoặc email..."
                   class="w-full pl-11 pr-4 py-3 bg-white rounded-2xl text-sm font-medium outline-none border border-slate-200 focus:ring-2 focus:ring-[#d4e3ff]">
        </div>
        <select name="filter" class="px-4 py-3 bg-white rounded-2xl text-sm font-bold border border-slate-200 outline-none focus:ring-2 focus:ring-[#d4e3ff]">
            <option value="">Tất cả</option>
            <option value="ACTIVE" <?php echo $filter === 'ACTIVE' ? 'selected' : ''; ?>>Đang hoạt động</option>
            <option value="LOCKED" <?php echo $filter === 'LOCKED' ? 'selected' : ''; ?>>Đã khóa</option>
            <option value="ADMIN"  <?php echo $filter === 'ADMIN'  ? 'selected' : ''; ?>>Quản trị viên</option>
            <option value="USER"   <?php echo $filter === 'USER'   ? 'selected' : ''; ?>>Người dùng</option>
        </select>
        <button type="submit" class="px-6 py-3 bg-[#004370] text-white text-xs font-black uppercase tracking-widest rounded-2xl hover:bg-[#003050] transition-colors flex items-center gap-2">
            <span class="material-symbols-outlined text-base">filter_alt</span> Lọc
        </button>
        <?php if ($search || $filter): ?>
        <a href="nguoi-dung.php" class="px-5 py-3 bg-slate-100 text-slate-500 text-xs font-black uppercase tracking-widest rounded-2xl hover:bg-slate-200 transition-colors flex items-center gap-2">
            <span class="material-symbols-outlined text-base">close</span> Xoá lọc
        </a>
        <?php endif; ?>
        <span class="flex items-center text-xs font-bold text-slate-400 px-2"><?php echo number_format($total); ?> kết quả</span>
    </form>

    <!-- Bảng -->
    <div class="bg-white rounded-[2rem] border border-slate-100 overflow-hidden shadow-sm mb-6">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Thành viên</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Email</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Vai trò</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Trạng thái</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Hoạt động</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Ngày tham gia</th>
                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)):
                    $is_locked  = in_array($row['status'], ['LOCKED', 'BANNED'], true);
                    $is_admin   = ($row['role']   === 'ADMIN');
                    $is_self    = ($row['user_id'] === $current_admin_id);
                ?>
                <tr class="hover:bg-slate-50/50 transition-colors <?php echo $is_locked ? 'opacity-60' : ''; ?>">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-[#d4e3ff] flex items-center justify-center text-[#004370] text-sm font-black uppercase flex-shrink-0">
                                <?php echo mb_substr($row['full_name'], 0, 1, 'UTF-8'); ?>
                            </div>
                            <div>
                                <p class="text-sm font-black text-slate-700">
                                    <?php echo htmlspecialchars($row['full_name']); ?>
                                    <?php if ($is_self): ?>
                                    <span class="text-[9px] bg-blue-50 text-blue-500 px-2 py-0.5 rounded-full ml-1">Bạn</span>
                                    <?php endif; ?>
                                </p>
                                <p class="text-[10px] text-slate-400"><?php echo htmlspecialchars($row['user_id']); ?></p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500"><?php echo htmlspecialchars($row['email']); ?></td>
                    <td class="px-6 py-4 text-center">
                        <?php if ($is_admin): ?>
                        <span class="bg-purple-50 text-purple-600 text-[9px] font-black px-3 py-1 rounded-full uppercase">Admin</span>
                        <?php else: ?>
                        <span class="bg-slate-100 text-slate-500 text-[9px] font-black px-3 py-1 rounded-full uppercase">User</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <?php if ($is_locked): ?>
                        <span class="bg-red-50 text-red-500 text-[9px] font-black px-3 py-1 rounded-full uppercase flex items-center justify-center gap-1 w-fit mx-auto">
                            <span class="material-symbols-outlined text-[10px]">lock</span> Đã khóa
                        </span>
                        <?php else: ?>
                        <span class="bg-emerald-50 text-emerald-600 text-[9px] font-black px-3 py-1 rounded-full uppercase flex items-center justify-center gap-1 w-fit mx-auto">
                            <span class="material-symbols-outlined text-[10px]">check_circle</span> Hoạt động
                        </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-3 text-xs font-bold text-slate-400">
                            <span class="flex items-center gap-1" title="Bài viết">
                                <span class="material-symbols-outlined text-blue-400 text-sm">article</span>
                                <?php echo $row['post_count']; ?>
                            </span>
                            <span class="flex items-center gap-1" title="Lượt thích">
                                <span class="material-symbols-outlined text-red-400 text-sm" style="font-variation-settings:'FILL' 1">favorite</span>
                                <?php echo $row['like_count']; ?>
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center text-xs font-bold text-slate-400">
                        <?php echo date('d/m/Y', strtotime($row['created_at'])); ?>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <?php if (!$is_self): ?>
                        <div class="flex justify-end gap-2">
                            <!-- Khóa / Mở khóa -->
                            <a href="xuly-nguoi-dung-admin.php?action=toggle_lock&id=<?php echo $row['user_id']; ?>&ref=<?php echo urlencode('nguoi-dung.php?' . qs2(['page' => $page])); ?>"
                               onclick="return confirm('<?php echo $is_locked ? 'Mở khóa tài khoản này?' : 'Khóa tài khoản này? Người dùng sẽ không thể đăng nhập!'; ?>')"
                               class="w-9 h-9 rounded-xl border border-slate-100 flex items-center justify-center transition-all
                                      <?php echo $is_locked
                                          ? 'text-emerald-500 hover:bg-emerald-500 hover:text-white hover:border-emerald-500'
                                          : 'text-amber-500 hover:bg-amber-500 hover:text-white hover:border-amber-500'; ?>"
                               title="<?php echo $is_locked ? 'Mở khóa' : 'Khóa tài khoản'; ?>">
                                <span class="material-symbols-outlined text-lg"><?php echo $is_locked ? 'lock_open' : 'lock'; ?></span>
                            </a>
                            <!-- Xóa -->
                            <?php if (!$is_admin): ?>
                            <a href="xuly-nguoi-dung-admin.php?action=delete&id=<?php echo $row['user_id']; ?>&ref=<?php echo urlencode('nguoi-dung.php?' . qs2(['page' => $page])); ?>"
                               onclick="return confirm('Xóa tài khoản <?php echo htmlspecialchars(addslashes($row['full_name'])); ?>? Tất cả bài viết và dữ liệu liên quan sẽ bị xóa!')"
                               class="w-9 h-9 rounded-xl border border-slate-100 text-red-400 flex items-center justify-center hover:bg-red-500 hover:text-white hover:border-red-500 transition-all"
                               title="Xóa tài khoản">
                                <span class="material-symbols-outlined text-lg">delete</span>
                            </a>
                            <?php else: ?>
                            <div class="w-9 h-9 rounded-xl border border-slate-100 text-slate-200 flex items-center justify-center cursor-not-allowed" title="Không thể xóa Admin">
                                <span class="material-symbols-outlined text-lg">delete</span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <span class="text-[10px] text-slate-300 font-bold italic">Tài khoản của bạn</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="py-20 text-center text-slate-400">
                        <span class="material-symbols-outlined text-5xl block mb-3 opacity-20">group_off</span>
                        <p class="font-bold">Không tìm thấy người dùng nào.</p>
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
        <a href="?<?php echo qs2(['page' => $page - 1]); ?>"
           class="px-4 py-2 bg-white border border-slate-200 text-slate-500 text-sm font-bold rounded-xl hover:border-[#004370] hover:text-[#004370] transition-colors flex items-center gap-1">
            <span class="material-symbols-outlined text-base">chevron_left</span> Trước
        </a>
        <?php endif; ?>
        <?php
        $s = max(1, $page - 2); $e = min($total_pages, $page + 2);
        if ($s > 1) echo "<a href='?".qs2(['page'=>1])."' class='px-4 py-2 bg-white border border-slate-200 text-slate-500 text-sm font-bold rounded-xl hover:border-[#004370] hover:text-[#004370]'>1</a>";
        if ($s > 2) echo "<span class='px-2 text-slate-300 font-bold'>...</span>";
        for ($p = $s; $p <= $e; $p++):
        ?>
        <a href="?<?php echo qs2(['page' => $p]); ?>"
           class="px-4 py-2 text-sm font-black rounded-xl border transition-colors
                  <?php echo $p === $page ? 'bg-[#004370] text-white border-[#004370]' : 'bg-white border-slate-200 text-slate-500 hover:border-[#004370] hover:text-[#004370]'; ?>">
            <?php echo $p; ?>
        </a>
        <?php endfor;
        if ($e < $total_pages - 1) echo "<span class='px-2 text-slate-300 font-bold'>...</span>";
        if ($e < $total_pages) echo "<a href='?".qs2(['page'=>$total_pages])."' class='px-4 py-2 bg-white border border-slate-200 text-slate-500 text-sm font-bold rounded-xl hover:border-[#004370] hover:text-[#004370]'>{$total_pages}</a>";
        ?>
        <?php if ($page < $total_pages): ?>
        <a href="?<?php echo qs2(['page' => $page + 1]); ?>"
           class="px-4 py-2 bg-white border border-slate-200 text-slate-500 text-sm font-bold rounded-xl hover:border-[#004370] hover:text-[#004370] transition-colors flex items-center gap-1">
            Sau <span class="material-symbols-outlined text-base">chevron_right</span>
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>