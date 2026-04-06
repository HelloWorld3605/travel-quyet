<?php
include '../config/db.php';
$currentPage = 'cam-nang.php';
include 'includes/header.php';
include 'includes/sidebar.php';

if (!isset($_GET['id']) || trim($_GET['id']) === '') {
    header('Location: cam-nang.php');
    exit();
}

$guide_id = mysqli_real_escape_string($conn, $_GET['id']);
$sql = "SELECT * FROM travel_guides WHERE guide_id = '$guide_id' LIMIT 1";
$res = mysqli_query($conn, $sql);
$guide = $res ? mysqli_fetch_assoc($res) : null;

if (!$guide) {
    header('Location: cam-nang.php');
    exit();
}
?>

<div class="p-10 font-['Be_Vietnam_Pro'] bg-[#f4f7fe] min-h-screen">
    <div class="mb-10">
        <a href="cam-nang.php" class="flex items-center gap-2 text-slate-400 hover:text-[#004370] transition-colors mb-4 group text-xs font-black uppercase tracking-widest">
            <span class="material-symbols-outlined text-lg group-hover:-translate-x-1 transition-transform">arrow_back</span>
            Quay lại danh sách
        </a>
        <h1 class="text-3xl font-black text-[#004370] tracking-tighter uppercase">Chỉnh sửa cẩm nang</h1>
    </div>

    <form action="xuly-sua-cam-nang.php" method="POST">
        <input type="hidden" name="guide_id" value="<?php echo htmlspecialchars($guide['guide_id']); ?>">

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-10 max-w-5xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Tiêu đề</label>
                    <input type="text" name="title" required value="<?php echo htmlspecialchars($guide['title']); ?>" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100 transition-all">
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Slug</label>
                    <input type="text" name="slug" required value="<?php echo htmlspecialchars($guide['slug']); ?>" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100 transition-all">
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Tỉnh thành</label>
                    <input type="text" name="province" required value="<?php echo htmlspecialchars($guide['province']); ?>" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100 transition-all">
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Vùng</label>
                    <select name="region" required class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none cursor-pointer focus:ring-2 focus:ring-cyan-100">
                        <?php $rg = strtoupper((string)$guide['region']); ?>
                        <option value="BAC" <?php echo ($rg === 'BAC') ? 'selected' : ''; ?>>Miền Bắc</option>
                        <option value="TRUNG" <?php echo ($rg === 'TRUNG') ? 'selected' : ''; ?>>Miền Trung</option>
                        <option value="NAM" <?php echo ($rg === 'NAM') ? 'selected' : ''; ?>>Miền Nam</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Thời điểm đẹp</label>
                    <input type="text" name="best_time" value="<?php echo htmlspecialchars($guide['best_time'] ?? ''); ?>" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100 transition-all">
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">URL ảnh cover</label>
                    <input type="text" name="cover_image_url" value="<?php echo htmlspecialchars($guide['cover_image_url'] ?? ''); ?>" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100 transition-all">
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Ngân sách tối thiểu</label>
                    <input type="number" name="budget_min" min="0" value="<?php echo (int)$guide['budget_min']; ?>" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100 transition-all">
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Ngân sách tối đa</label>
                    <input type="number" name="budget_max" min="0" value="<?php echo (int)$guide['budget_max']; ?>" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100 transition-all">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Tóm tắt</label>
                    <textarea name="summary" rows="5" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-medium text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100 transition-all"><?php echo htmlspecialchars($guide['summary']); ?></textarea>
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Trạng thái</label>
                    <select name="status" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none cursor-pointer focus:ring-2 focus:ring-cyan-100">
                        <?php $st = strtoupper((string)$guide['status']); ?>
                        <option value="PUBLISHED" <?php echo ($st === 'PUBLISHED') ? 'selected' : ''; ?>>Công khai</option>
                        <option value="DRAFT" <?php echo ($st === 'DRAFT') ? 'selected' : ''; ?>>Nháp</option>
                    </select>
                </div>
            </div>

            <div class="mt-10 pt-8 border-t border-slate-50 flex justify-end items-center gap-6">
                <a href="cam-nang.php" class="text-[11px] font-black text-slate-400 hover:text-red-500 transition-colors uppercase tracking-widest">Hủy thay đổi</a>
                <button type="submit" class="bg-[#004370] text-white px-10 py-4 rounded-2xl font-black text-xs uppercase tracking-widest flex items-center gap-3 shadow-xl hover:bg-slate-800 transition-all">
                    <span class="material-symbols-outlined">update</span>
                    CẬP NHẬT NGAY
                </button>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
