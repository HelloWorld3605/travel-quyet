<?php
include '../config/db.php';
$currentPage = 'cam-nang.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$sql = "SELECT guide_id, title, slug, province, region, budget_min, budget_max, status, updated_at
        FROM travel_guides
        ORDER BY updated_at DESC";
$result = mysqli_query($conn, $sql);

$total_sql = "SELECT COUNT(*) AS total FROM travel_guides";
$total_res = mysqli_query($conn, $total_sql);
$total_data = $total_res ? mysqli_fetch_assoc($total_res) : ['total' => 0];
$total_count = (int)($total_data['total'] ?? 0);

function status_badge($status)
{
    $s = strtoupper((string)$status);
    if ($s === 'PUBLISHED') {
        return ['Công khai', 'bg-emerald-50 text-emerald-600'];
    }
    return ['Nháp', 'bg-slate-100 text-slate-500'];
}
?>

<?php if (isset($_GET['status'])): ?>
    <div id="notification" class="fixed top-10 right-10 z-50 transform translate-y-0 transition-all duration-500">
        <?php if ($_GET['status'] === 'deleted'): ?>
            <div class="bg-red-50 border border-red-100 text-red-500 px-8 py-4 rounded-[2rem] shadow-2xl flex items-center gap-3">
                <span class="material-symbols-outlined font-black">delete_sweep</span>
                <span class="text-xs font-black uppercase tracking-widest">Đã xóa cẩm nang thành công!</span>
            </div>
        <?php elseif ($_GET['status'] === 'updated'): ?>
            <div class="bg-blue-50 border border-blue-100 text-blue-600 px-8 py-4 rounded-[2rem] shadow-2xl flex items-center gap-3">
                <span class="material-symbols-outlined font-black">edit_note</span>
                <span class="text-xs font-black uppercase tracking-widest">Đã cập nhật cẩm nang thành công!</span>
            </div>
        <?php elseif ($_GET['status'] === 'success'): ?>
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-8 py-4 rounded-[2rem] shadow-2xl flex items-center gap-3">
                <span class="material-symbols-outlined font-black">check_circle</span>
                <span class="text-xs font-black uppercase tracking-widest">Đã thêm cẩm nang thành công!</span>
            </div>
        <?php endif; ?>
    </div>

    <script>
        setTimeout(() => {
            const notify = document.getElementById('notification');
            if (notify) {
                notify.style.opacity = '0';
                notify.style.transform = 'translateY(-20px)';
                setTimeout(() => notify.remove(), 500);
            }
        }, 3000);
    </script>
<?php endif; ?>

<div class="p-10 font-['Be_Vietnam_Pro'] bg-[#f4f7fe] min-h-screen">
    <div class="flex justify-between items-center mb-10">
        <div>
            <h1 class="text-3xl font-black text-[#004370] tracking-tighter">Quản lý Cẩm nang</h1>
            <p class="text-slate-400 text-sm font-medium mt-1">Danh sách cẩm nang du lịch theo vùng miền.</p>
        </div>
        <div class="flex items-center gap-4">
            <a href="them-cam-nang.php" class="bg-[#004370] text-white px-6 py-3.5 rounded-2xl font-black text-xs uppercase tracking-widest flex items-center gap-2 hover:bg-slate-800 transition-all shadow-lg">
                <span class="material-symbols-outlined text-lg">add</span>
                Thêm cẩm nang
            </a>
            <div class="bg-white px-8 py-4 rounded-3xl shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center text-[#004370]">
                    <span class="material-symbols-outlined">menu_book</span>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tổng cẩm nang</p>
                    <h3 class="text-2xl font-black text-[#004370]"><?php echo $total_count; ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-10 py-8 border-b border-slate-50 flex items-center justify-between">
            <h3 class="flex items-center gap-3 text-lg font-black text-[#004370]">
                <span class="material-symbols-outlined text-blue-500">list_alt</span>
                Danh sách Cẩm nang
            </h3>
        </div>

        <div class="overflow-x-auto px-6 pb-6">
            <table class="w-full">
                <thead>
                    <tr class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                        <th class="px-6 py-6 text-left">Tiêu đề</th>
                        <th class="px-6 py-6 text-left">Tỉnh thành</th>
                        <th class="px-6 py-6 text-left">Ngân sách</th>
                        <th class="px-6 py-6 text-center">Trạng thái</th>
                        <th class="px-6 py-6 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php if ($result && mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <?php [$status_text, $status_class] = status_badge($row['status']); ?>
                            <tr class="group hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-6">
                                    <p class="text-[15px] font-black text-[#004370] line-clamp-1"><?php echo htmlspecialchars($row['title']); ?></p>
                                    <p class="text-[11px] text-slate-400 font-bold mt-1">/<?php echo htmlspecialchars($row['slug']); ?></p>
                                </td>
                                <td class="px-6 py-6 text-sm font-bold text-slate-600"><?php echo htmlspecialchars($row['province']); ?></td>
                                <td class="px-6 py-6 text-sm font-bold text-slate-600">
                                    <?php echo number_format((int)$row['budget_min']); ?> - <?php echo number_format((int)$row['budget_max']); ?>
                                </td>
                                <td class="px-6 py-6 text-center">
                                    <span class="inline-flex items-center justify-center whitespace-nowrap px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest <?php echo $status_class; ?>">
                                        <?php echo $status_text; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-6 text-right">
                                    <div class="flex justify-end gap-3">
                                        <a href="xem-cam-nang.php?id=<?php echo urlencode($row['guide_id']); ?>" class="w-9 h-9 rounded-xl flex items-center justify-center border border-slate-100 text-emerald-600 hover:bg-emerald-500 hover:text-white transition-all" title="Xem">
                                            <span class="material-symbols-outlined text-lg">visibility</span>
                                        </a>
                                        <a href="sua-cam-nang.php?id=<?php echo urlencode($row['guide_id']); ?>" class="w-9 h-9 rounded-xl flex items-center justify-center border border-slate-100 text-blue-500 hover:bg-blue-500 hover:text-white transition-all" title="Sua">
                                            <span class="material-symbols-outlined text-lg">edit</span>
                                        </a>
                                        <a href="xuly-xoa-cam-nang.php?id=<?php echo urlencode($row['guide_id']); ?>" onclick="return confirm('Xóa cẩm nang này?')" class="w-9 h-9 rounded-xl flex items-center justify-center border border-slate-100 text-red-500 hover:bg-red-500 hover:text-white transition-all" title="Xoa">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="py-20 text-center text-slate-400 font-bold italic">Chưa có dữ liệu cẩm nang.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
