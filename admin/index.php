<?php
require_once '../includes/middlewares/admin_middleware.php';
checkAdmin();

include '../config/db.php';

$currentPage = 'dashboard';
include 'includes/header.php';
include 'includes/sidebar.php';

function an_query($conn, $sql) {
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        die("<div class='p-4 bg-red-100 text-red-700 rounded-lg'>Lỗi SQL: " . mysqli_error($conn) . "<br>Câu lệnh: $sql</div>");
    }
    return $result;
}

// 1. Thống kê tổng số
$total_posts     = (int) mysqli_fetch_assoc(an_query($conn, "SELECT COUNT(*) AS cnt FROM `blogs`"))['cnt'];
$total_users     = (int) mysqli_fetch_assoc(an_query($conn, "SELECT COUNT(*) AS cnt FROM `users`"))['cnt'];
$total_comments  = (int) mysqli_fetch_assoc(an_query($conn, "SELECT COUNT(*) AS cnt FROM `comments`"))['cnt'];
$total_locations = (int) mysqli_fetch_assoc(an_query($conn, "SELECT COUNT(*) AS cnt FROM `locations`"))['cnt'];

// 2. Địa điểm mới nhất
$res_loc = an_query($conn, "SELECT location_id, name, is_active FROM `locations` ORDER BY location_id DESC LIMIT 3");
$locations = mysqli_fetch_all($res_loc, MYSQLI_ASSOC);

// 3. Bình luận gần đây
$res_cmt = an_query($conn, "
    SELECT c.comment_id, c.content, c.created_at,
           u.full_name,
           b.title AS blog_title
    FROM `comments` c
    LEFT JOIN `users` u ON c.user_id = u.user_id
    LEFT JOIN `blogs` b ON c.blog_id = b.blog_id
    ORDER BY c.created_at DESC
    LIMIT 5
");
$comments = mysqli_fetch_all($res_cmt, MYSQLI_ASSOC);

// 4. Dữ liệu biểu đồ: bài viết + bình luận theo 6 tháng gần nhất
$chart_labels  = [];
$chart_blogs   = [];
$chart_comments = [];

for ($i = 5; $i >= 0; $i--) {
    $month = date('m', strtotime("-$i months"));
    $year  = date('Y', strtotime("-$i months"));
    $label = date('t/m', strtotime("-$i months")); // vd: 03/2026

    // Đếm bài viết tháng đó (dùng cột created_at của blogs)
    $r1 = mysqli_fetch_assoc(an_query($conn,
        "SELECT COUNT(*) AS cnt FROM `blogs`
         WHERE MONTH(created_at) = $month AND YEAR(created_at) = $year"
    ));
    // Đếm bình luận tháng đó
    $r2 = mysqli_fetch_assoc(an_query($conn,
        "SELECT COUNT(*) AS cnt FROM `comments`
         WHERE MONTH(created_at) = $month AND YEAR(created_at) = $year"
    ));

    $chart_labels[]   = date('M Y', strtotime("-$i months")); // vd: Mar 2026
    $chart_blogs[]    = (int)$r1['cnt'];
    $chart_comments[] = (int)$r2['cnt'];
}

// Encode cho JS
$js_labels   = json_encode($chart_labels);
$js_blogs    = json_encode($chart_blogs);
$js_comments = json_encode($chart_comments);
?>

<header class="h-16 border-b border-slate-200 bg-white/80 backdrop-blur-md sticky top-0 z-10 px-8 flex items-center justify-between">
    <h2 class="text-xl font-bold tracking-tight text-[#004370]">Tổng quan Dashboard</h2>
    <p class="text-sm font-medium text-slate-500"><?php echo date('l, d/m/Y'); ?></p>
</header>

<div class="p-8 font-['Be_Vietnam_Pro'] bg-[#f4f7fe] min-h-screen">

    <!-- Thống kê -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center mb-4">
                <span class="material-symbols-outlined">article</span>
            </div>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Bài viết</p>
            <h3 class="text-2xl font-black mt-1 text-[#004370]"><?php echo number_format($total_posts); ?></h3>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center mb-4">
                <span class="material-symbols-outlined">group</span>
            </div>
            <p class="text-blue-500 text-xs font-bold uppercase tracking-widest">Người dùng</p>
            <h3 class="text-2xl font-black mt-1 text-blue-600"><?php echo number_format($total_users); ?></h3>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center mb-4">
                <span class="material-symbols-outlined">forum</span>
            </div>
            <p class="text-emerald-500 text-xs font-bold uppercase tracking-widest">Bình luận</p>
            <h3 class="text-2xl font-black mt-1 text-emerald-600"><?php echo number_format($total_comments); ?></h3>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-cyan-50 text-cyan-500 flex items-center justify-center mb-4">
                <span class="material-symbols-outlined">place</span>
            </div>
            <p class="text-cyan-500 text-xs font-bold uppercase tracking-widest">Địa điểm</p>
            <h3 class="text-2xl font-black mt-1 text-cyan-600"><?php echo number_format($total_locations); ?></h3>
        </div>
    </div>

    <!-- Biểu đồ + Địa điểm -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">

        <!-- Biểu đồ thật -->
        <div class="lg:col-span-2 bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
            <h4 class="text-lg font-black text-[#004370] mb-1 flex items-center gap-2">
                <span class="material-symbols-outlined text-orange-400">monitoring</span>
                Xu hướng hệ thống
            </h4>
            <p class="text-xs text-slate-400 font-medium mb-6">Bài viết &amp; bình luận trong 6 tháng gần nhất</p>

            <!-- Legend -->
            <div class="flex gap-6 mb-4">
                <div class="flex items-center gap-2 text-xs font-bold text-slate-500">
                    <span class="w-3 h-3 rounded-full bg-[#004370] inline-block"></span> Bài viết
                </div>
                <div class="flex items-center gap-2 text-xs font-bold text-slate-500">
                    <span class="w-3 h-3 rounded-full bg-emerald-400 inline-block"></span> Bình luận
                </div>
            </div>

            <div class="relative h-56">
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        <!-- Địa điểm mới nhất -->
        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
            <h4 class="text-lg font-black text-[#004370] mb-6 flex items-center gap-2">
                <span class="material-symbols-outlined text-cyan-400">place</span>
                Địa điểm mới nhất
            </h4>
            <div class="space-y-6">
                <?php if (empty($locations)): ?>
                    <p class="text-xs text-slate-400 font-bold text-center py-6">Chưa có địa điểm nào.</p>
                <?php else: ?>
                <?php foreach ($locations as $loc): ?>
                <div class="flex items-center gap-4 group cursor-pointer">
                    <div class="w-12 h-12 rounded-2xl bg-cyan-50 text-cyan-500 flex items-center justify-center group-hover:bg-[#004370] group-hover:text-white transition-all shrink-0">
                        <span class="material-symbols-outlined">map</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-black text-[#004370] truncate group-hover:text-cyan-500 transition-colors">
                            <?php echo htmlspecialchars($loc['name']); ?>
                        </p>
                        <?php if ((int)$loc['is_active'] === 1): ?>
                            <span class="text-[10px] font-black uppercase tracking-widest text-emerald-500">● Đang hoạt động</span>
                        <?php else: ?>
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-300">● Tạm ngưng</span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- Bình luận gần đây -->
    <div class="bg-white rounded-[2.5rem] border border-slate-100 overflow-hidden shadow-sm">
        <div class="px-10 py-6 border-b border-slate-50 flex justify-between items-center">
            <h4 class="font-black text-[#004370] flex items-center gap-2">
                <span class="material-symbols-outlined text-emerald-400">forum</span>
                Bình luận gần đây
            </h4>
            <a href="binh-luan.php" class="text-[11px] font-black text-blue-500 hover:underline uppercase tracking-widest">Xem tất cả →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left" style="min-width: 700px;">
                <thead class="bg-slate-50 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                    <tr>
                        <th class="px-10 py-4 w-[180px]">Người dùng</th>
                        <th class="px-6 py-4 w-[180px]">Bài viết</th>
                        <th class="px-6 py-4">Nội dung</th>
                        <th class="px-6 py-4 text-center w-[120px]">Ngày gửi</th>
                        <th class="px-10 py-4 text-right w-[100px]">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php if (empty($comments)): ?>
                    <tr>
                        <td colspan="5" class="px-10 py-12 text-center text-slate-400 text-sm font-bold">
                            <span class="material-symbols-outlined text-3xl block mb-2 opacity-20">forum</span>
                            Chưa có bình luận nào.
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($comments as $cmt):
                        $dt   = new DateTime($cmt['created_at']);
                        $date = $dt->format('d/m/Y');
                        $time = $dt->format('H:i');
                        $rawId = $cmt['comment_id'];
                    ?>
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-10 py-5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-[#004370] flex items-center justify-center text-[11px] font-black text-white uppercase shrink-0">
                                    <?php echo mb_substr($cmt['full_name'] ?? '?', 0, 1); ?>
                                </div>
                                <span class="text-sm font-bold text-[#004370] whitespace-nowrap">
                                    <?php echo htmlspecialchars($cmt['full_name'] ?? 'Ẩn danh'); ?>
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-5 max-w-[180px]">
                            <span class="text-xs font-bold text-blue-500 italic line-clamp-1 block"
                                  title="<?php echo htmlspecialchars($cmt['blog_title'] ?? ''); ?>">
                                <?php echo htmlspecialchars(mb_strimwidth($cmt['blog_title'] ?? 'Không rõ', 0, 30, '...')); ?>
                            </span>
                        </td>
                        <td class="px-6 py-5">
                            <p class="text-sm text-slate-600 font-medium line-clamp-1 max-w-[260px]">
                                "<?php echo htmlspecialchars($cmt['content']); ?>"
                            </p>
                        </td>
                        <td class="px-6 py-5 text-center whitespace-nowrap">
                            <span class="text-[11px] font-bold text-slate-400">
                                <?php echo $date; ?><br>
                                <span class="text-[10px] opacity-50"><?php echo $time; ?></span>
                            </span>
                        </td>
                        <td class="px-10 py-5 text-right whitespace-nowrap">
                            <div class="flex justify-end gap-2">
                                <a href="binh-luan.php" title="Xem"
                                   class="w-8 h-8 rounded-xl border border-slate-100 text-blue-400 hover:bg-blue-50 transition-all flex items-center justify-center">
                                    <span class="material-symbols-outlined text-base">visibility</span>
                                </a>
                                <a href="xuly-binh-luan-admin.php?action=delete&id=<?php echo urlencode($rawId); ?>"
                                   onclick="return confirm('Xóa bình luận này?')"
                                   title="Xóa"
                                   class="w-8 h-8 rounded-xl border border-slate-100 text-red-400 hover:bg-red-50 transition-all flex items-center justify-center">
                                    <span class="material-symbols-outlined text-base">delete</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels   = <?php echo $js_labels; ?>;
const blogs    = <?php echo $js_blogs; ?>;
const comments = <?php echo $js_comments; ?>;

const ctx = document.getElementById('trendChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [
            {
                label: 'Bài viết',
                data: blogs,
                backgroundColor: 'rgba(0, 67, 112, 0.85)',
                borderRadius: 8,
                borderSkipped: false,
            },
            {
                label: 'Bình luận',
                data: comments,
                backgroundColor: 'rgba(52, 211, 153, 0.85)',
                borderRadius: 8,
                borderSkipped: false,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#004370',
                titleFont: { family: 'Be Vietnam Pro', weight: 'bold', size: 12 },
                bodyFont:  { family: 'Be Vietnam Pro', size: 12 },
                padding: 12,
                cornerRadius: 12,
            }
        },
        scales: {
            x: {
                grid: { display: false },
                ticks: {
                    font: { family: 'Be Vietnam Pro', weight: 'bold', size: 11 },
                    color: '#94a3b8'
                }
            },
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0,0,0,0.04)' },
                ticks: {
                    font: { family: 'Be Vietnam Pro', weight: 'bold', size: 11 },
                    color: '#94a3b8',
                    precision: 0
                }
            }
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>