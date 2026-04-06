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

$sections = [];
$faqs = [];

$res_sections = mysqli_query($conn, "SELECT section_type, heading, body, sort_order FROM travel_guide_sections WHERE guide_id = '$guide_id' ORDER BY sort_order ASC, section_id ASC");
if ($res_sections) {
    while ($row = mysqli_fetch_assoc($res_sections)) {
        $sections[] = $row;
    }
}

$res_faq = mysqli_query($conn, "SELECT question, answer, sort_order FROM travel_guide_faqs WHERE guide_id = '$guide_id' ORDER BY sort_order ASC, faq_id ASC");
if ($res_faq) {
    while ($row = mysqli_fetch_assoc($res_faq)) {
        $faqs[] = $row;
    }
}
?>

<div class="p-10 font-['Be_Vietnam_Pro'] bg-[#f4f7fe] min-h-screen">
    <div class="mb-10">
        <a href="cam-nang.php" class="flex items-center gap-2 text-slate-400 hover:text-[#004370] transition-colors mb-4 group text-xs font-black uppercase tracking-widest">
            <span class="material-symbols-outlined text-lg group-hover:-translate-x-1 transition-transform">arrow_back</span>
            Quay lại danh sách
        </a>
        <h1 class="text-3xl font-black text-[#004370] tracking-tighter uppercase">Xem cẩm nang</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-4 bg-white rounded-[2rem] border border-slate-100 p-7 shadow-sm">
            <h3 class="text-sm font-black uppercase tracking-[0.18em] text-slate-400 mb-5">Thông tin chính</h3>
            <div class="space-y-3 text-sm">
                <p><span class="font-black text-[#004370]">Tiêu đề:</span> <?php echo htmlspecialchars($guide['title']); ?></p>
                <p><span class="font-black text-[#004370]">Slug:</span> <?php echo htmlspecialchars($guide['slug']); ?></p>
                <p><span class="font-black text-[#004370]">Tỉnh:</span> <?php echo htmlspecialchars($guide['province']); ?></p>
                <p><span class="font-black text-[#004370]">Vùng:</span> <?php echo htmlspecialchars($guide['region']); ?></p>
                <p><span class="font-black text-[#004370]">Thời điểm đẹp:</span> <?php echo htmlspecialchars($guide['best_time'] ?? ''); ?></p>
                <p><span class="font-black text-[#004370]">Ngân sách:</span> <?php echo number_format((int)$guide['budget_min']); ?> - <?php echo number_format((int)$guide['budget_max']); ?></p>
                <p><span class="font-black text-[#004370]">Trạng thái:</span> <?php echo htmlspecialchars($guide['status']); ?></p>
            </div>
            <div class="mt-6">
                <a href="sua-cam-nang.php?id=<?php echo urlencode($guide['guide_id']); ?>" class="inline-flex items-center gap-2 bg-[#004370] text-white px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-slate-800 transition-colors">
                    <span class="material-symbols-outlined text-[16px]">edit</span> Sửa cẩm nang
                </a>
            </div>
        </div>

        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-[2rem] border border-slate-100 p-7 shadow-sm">
                <h3 class="text-lg font-black text-[#004370] mb-3">Tóm tắt</h3>
                <p class="text-slate-600 leading-relaxed font-medium whitespace-pre-line"><?php echo htmlspecialchars($guide['summary']); ?></p>
            </div>

            <div class="bg-white rounded-[2rem] border border-slate-100 p-7 shadow-sm">
                <h3 class="text-lg font-black text-[#004370] mb-4">Nội dung các phần (<?php echo count($sections); ?>)</h3>
                <?php if (!empty($sections)): ?>
                    <div class="space-y-4">
                        <?php foreach ($sections as $sec): ?>
                            <div class="border border-slate-100 rounded-xl p-4 bg-slate-50/60">
                                <p class="text-[11px] uppercase tracking-[0.2em] font-black text-sky-600 mb-1"><?php echo htmlspecialchars(str_replace('_', ' ', $sec['section_type'])); ?></p>
                                <h4 class="font-black text-[#004370] mb-2"><?php echo htmlspecialchars($sec['heading']); ?></h4>
                                <p class="text-sm text-slate-600 line-clamp-3 whitespace-pre-line"><?php echo htmlspecialchars($sec['body']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-slate-500 font-medium">Chưa có phần nội dung.</p>
                <?php endif; ?>
            </div>

            <div class="bg-white rounded-[2rem] border border-slate-100 p-7 shadow-sm">
                <h3 class="text-lg font-black text-[#004370] mb-4">FAQ (<?php echo count($faqs); ?>)</h3>
                <?php if (!empty($faqs)): ?>
                    <div class="space-y-3">
                        <?php foreach ($faqs as $faq): ?>
                            <div class="border border-slate-100 rounded-xl p-4 bg-slate-50/60">
                                <p class="font-black text-slate-700 mb-1"><?php echo htmlspecialchars($faq['question']); ?></p>
                                <p class="text-sm text-slate-600"><?php echo htmlspecialchars($faq['answer']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-slate-500 font-medium">Chưa có FAQ.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
