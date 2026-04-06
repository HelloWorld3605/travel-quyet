<?php
require_once '../includes/middlewares/admin_middleware.php';
$admin_data = checkAdmin();

include '../config/db.php';

$currentPage = 'binh-luan.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$msg = $_GET['msg'] ?? '';

$sql = "
    SELECT
        c.comment_id,
        c.content,
        c.created_at,
        c.parent_id,
        u.full_name AS user_name,
        u.user_id,
        b.title     AS blog_title,
        b.blog_id
    FROM comments c
    LEFT JOIN users u ON c.user_id = u.user_id
    LEFT JOIN blogs b ON c.blog_id = b.blog_id
    ORDER BY c.created_at DESC
";
$result   = mysqli_query($conn, $sql);
$comments = mysqli_fetch_all($result, MYSQLI_ASSOC);

$totalComments     = count($comments);
$violationKeywords = ['quảng cáo', 'spam', 'link rác', 'xxx'];
$violationCount    = 0;
foreach ($comments as $c) {
    foreach ($violationKeywords as $kw) {
        if (stripos($c['content'], $kw) !== false) { $violationCount++; break; }
    }
}
?>

<!-- Modal xem chi tiết -->
<div id="modal-detail" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg mx-4 p-8 relative">
        <button onclick="closeModal()" class="absolute top-5 right-5 w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition-all">
            <span class="material-symbols-outlined text-slate-500">close</span>
        </button>
        <h2 class="text-lg font-black text-[#004370] mb-6 flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-500">comment</span> Chi tiết bình luận
        </h2>
        <div class="space-y-4 text-sm">
            <div class="flex gap-3">
                <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest w-24 shrink-0 pt-0.5">ID</span>
                <span id="modal-id" class="font-bold text-slate-600"></span>
            </div>
            <div class="flex gap-3">
                <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest w-24 shrink-0 pt-0.5">Người dùng</span>
                <span id="modal-user" class="font-bold text-[#004370]"></span>
            </div>
            <div class="flex gap-3">
                <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest w-24 shrink-0 pt-0.5">Bài viết</span>
                <span id="modal-post" class="font-bold text-blue-500 italic"></span>
            </div>
            <div class="flex gap-3">
                <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest w-24 shrink-0 pt-0.5">Ngày gửi</span>
                <span id="modal-date" class="font-bold text-slate-500"></span>
            </div>
            <div class="flex gap-3 items-start">
                <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest w-24 shrink-0 pt-0.5">Nội dung</span>
                <p id="modal-content" class="text-slate-700 leading-relaxed bg-slate-50 rounded-xl px-4 py-3 flex-1"></p>
            </div>
            <div id="modal-reply-wrap" class="hidden">
                <div class="flex gap-3">
                    <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest w-24 shrink-0 pt-0.5">Loại</span>
                    <span id="modal-reply" class="text-orange-500 font-bold text-xs"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast -->
<?php if ($msg === 'deleted'): ?>
<div id="toast" class="fixed bottom-8 right-8 z-50 bg-[#004370] text-white px-6 py-4 rounded-2xl shadow-xl flex items-center gap-3 font-bold text-sm">
    <span class="material-symbols-outlined text-green-400">check_circle</span> Đã xóa bình luận thành công.
</div>
<script>setTimeout(() => { const t = document.getElementById('toast'); if(t) t.remove(); }, 3000);</script>
<?php endif; ?>

<div class="p-10 font-['Be_Vietnam_Pro'] bg-[#f4f7fe] min-h-screen">

    <div class="flex justify-between items-center mb-10">
        <div>
            <h1 class="text-3xl font-black text-[#004370] tracking-tighter uppercase">Quản lý Bình luận</h1>
            <p class="text-slate-400 text-sm font-medium mt-1">Xem và kiểm duyệt các phản hồi từ cộng đồng người dùng trên hệ thống.</p>
        </div>
        <div class="flex gap-4">
            <div class="bg-white px-6 py-4 rounded-3xl shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-500">
                    <span class="material-symbols-outlined">forum</span>
                </div>
                <div>
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Tổng</p>
                    <h3 class="text-lg font-black text-[#004370]"><?php echo number_format($totalComments); ?></h3>
                </div>
            </div>
            <div class="bg-white px-6 py-4 rounded-3xl shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="w-10 h-10 bg-red-50 rounded-full flex items-center justify-center text-red-500">
                    <span class="material-symbols-outlined">report</span>
                </div>
                <div>
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Vi phạm</p>
                    <h3 class="text-lg font-black text-red-600"><?php echo $violationCount; ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">

        <div class="px-10 py-8 border-b border-slate-50 flex items-center justify-between">
            <h3 class="flex items-center gap-3 text-lg font-black text-[#004370]">
                <span class="material-symbols-outlined text-blue-500">comment_bank</span> Danh sách bình luận
            </h3>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm">search</span>
                <input type="text" placeholder="Tìm người dùng, bài viết..."
                       class="pl-10 pr-6 py-3 bg-slate-50 border-none rounded-xl text-xs font-bold text-[#004370] outline-none w-64"
                       oninput="filterTable(this.value)">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left" style="min-width: 900px;">
                <thead class="bg-white">
                    <tr class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                        <th class="px-6 py-6 w-[120px]">ID</th>
                        <th class="px-6 py-6 w-[180px]">Người dùng</th>
                        <th class="px-6 py-6 w-[160px]">Bài viết</th>
                        <th class="px-6 py-6">Nội dung bình luận</th>
                        <th class="px-6 py-6 text-center w-[130px]">Ngày gửi</th>
                        <th class="px-6 py-6 text-right w-[120px]">Thao tác</th>
                    </tr>
                </thead>
                <tbody id="comment-tbody" class="divide-y divide-slate-50">

                <?php if (empty($comments)): ?>
                <tr>
                    <td colspan="6" class="px-10 py-16 text-center text-slate-400 text-sm font-bold">
                        <span class="material-symbols-outlined text-4xl block mb-2 opacity-30">forum</span>
                        Chưa có bình luận nào.
                    </td>
                </tr>

                <?php else: ?>
                <?php foreach ($comments as $com):
                    $isViolation = false;
                    foreach ($violationKeywords as $kw) {
                        if (stripos($com['content'], $kw) !== false) { $isViolation = true; break; }
                    }

                    $dt       = new DateTime($com['created_at']);
                    $date     = $dt->format('d/m/Y');
                    $time     = $dt->format('H:i');
                    $datetime = $dt->format('d/m/Y H:i');

                    $blogTitle = $com['blog_title'] ?? 'Không rõ';
                    $blogShort = mb_strlen($blogTitle) > 28 ? mb_substr($blogTitle, 0, 28) . '...' : $blogTitle;
                    $userName  = $com['user_name'] ?? 'Ẩn danh';

                    // Dùng comment_id gốc (VARCHAR) trực tiếp, không ép kiểu
                    $rawId     = $com['comment_id'];
                    $displayId = '#C' . strtoupper(substr($rawId, 0, 8));

                    // Escape cho JS
                    $jsId      = addslashes(htmlspecialchars($displayId, ENT_QUOTES));
                    $jsUser    = addslashes(htmlspecialchars($userName, ENT_QUOTES));
                    $jsPost    = addslashes(htmlspecialchars($blogTitle, ENT_QUOTES));
                    $jsContent = addslashes(htmlspecialchars($com['content'], ENT_QUOTES));
                    $jsDate    = $datetime;
                    $jsReply   = $com['parent_id'] ? 'Trả lời bình luận #' . addslashes($com['parent_id']) : '';
                ?>
                <tr id="row-<?php echo htmlspecialchars($rawId); ?>"
                    class="transition-all comment-row <?php echo $isViolation ? 'bg-red-50/60' : 'hover:bg-slate-50/50'; ?>"
                    data-user="<?php echo strtolower(htmlspecialchars($userName)); ?>"
                    data-post="<?php echo strtolower(htmlspecialchars($blogTitle)); ?>">

                    <!-- ID -->
                    <td class="px-6 py-6 text-sm font-bold text-slate-300 whitespace-nowrap">
                        <?php echo htmlspecialchars($displayId); ?>
                    </td>

                    <!-- Người dùng -->
                    <td class="px-6 py-6 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 shrink-0">
                                <span class="material-symbols-outlined text-sm">person</span>
                            </div>
                            <div>
                                <span class="text-[14px] font-black text-[#004370] block leading-tight"><?php echo htmlspecialchars($userName); ?></span>
                                <span class="text-[10px] text-slate-400 font-medium">@user_<?php echo htmlspecialchars($com['user_id'] ?? '???'); ?></span>
                            </div>
                        </div>
                    </td>

                    <!-- Bài viết -->
                    <td class="px-6 py-6 max-w-[160px]">
                        <a href="../blog-detail.php?id=<?php echo htmlspecialchars($com['blog_id']); ?>" target="_blank"
                           title="<?php echo htmlspecialchars($blogTitle); ?>"
                           class="text-[13px] font-bold text-blue-500 italic hover:underline line-clamp-1 block">
                            <?php echo htmlspecialchars($blogShort); ?>
                        </a>
                    </td>

                    <!-- Nội dung -->
                    <td class="px-6 py-6">
                        <?php if ($isViolation): ?>
                            <span class="bg-red-700 text-white text-[9px] font-black px-2 py-0.5 rounded uppercase mb-1.5 inline-block tracking-widest">Vi phạm</span>
                            <p class="text-[13px] text-red-700 font-black italic leading-tight max-w-[260px]"><?php echo htmlspecialchars($com['content']); ?></p>
                        <?php else: ?>
                            <p class="text-[13px] text-slate-600 font-medium leading-relaxed max-w-[260px]">"<?php echo htmlspecialchars($com['content']); ?>"</p>
                        <?php endif; ?>
                        <?php if (!is_null($com['parent_id'])): ?>
                            <span class="text-[9px] text-slate-400 font-bold mt-1 inline-block">↩ Trả lời #<?php echo htmlspecialchars($com['parent_id']); ?></span>
                        <?php endif; ?>
                    </td>

                    <!-- Ngày gửi -->
                    <td class="px-6 py-6 text-center whitespace-nowrap">
                        <span class="text-[12px] font-bold text-slate-400">
                            <?php echo $date; ?><br>
                            <span class="text-[10px] opacity-50"><?php echo $time; ?></span>
                        </span>
                    </td>

                    <!-- Thao tác: chỉ còn Xem + Xóa -->
                    <td class="px-6 py-6 text-right whitespace-nowrap">
                        <div class="flex justify-end gap-2 items-center">
                            <!-- Nút Xem -->
                            <button title="Xem chi tiết"
                                    onclick="openModal('<?php echo $jsId; ?>','<?php echo $jsUser; ?>','<?php echo $jsPost; ?>','<?php echo $jsContent; ?>','<?php echo $jsDate; ?>','<?php echo $jsReply; ?>')"
                                    class="w-9 h-9 rounded-xl <?php echo $isViolation ? 'bg-blue-100' : 'border border-slate-100'; ?> text-blue-500 hover:bg-blue-50 transition-all flex items-center justify-center">
                                <span class="material-symbols-outlined text-lg">visibility</span>
                            </button>
                            <!-- Nút Xóa -->
                            <button title="Xóa"
                                    onclick="confirmDelete('<?php echo addslashes($rawId); ?>', '<?php echo $isViolation ? 'Xóa ngay bình luận vi phạm này?' : 'Xóa bình luận này?'; ?>')"
                                    class="<?php echo $isViolation
                                        ? 'bg-red-700 text-white px-4 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest flex items-center gap-1.5 shadow-lg shadow-red-200 hover:bg-red-800'
                                        : 'w-9 h-9 rounded-xl border border-slate-100 text-red-500 hover:bg-red-50 flex items-center justify-center'; ?> transition-all">
                                <span class="material-symbols-outlined text-<?php echo $isViolation ? 'sm' : 'lg'; ?>"><?php echo $isViolation ? 'delete_forever' : 'delete'; ?></span>
                                <?php if ($isViolation): ?> Xóa ngay<?php endif; ?>
                            </button>
                        </div>
                    </td>

                </tr>
                <?php endforeach; ?>
                <?php endif; ?>

                </tbody>
            </table>
        </div>

        <div class="px-10 py-8 bg-slate-50/30 border-t border-slate-50 flex justify-between items-center">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
                Hiển thị <span id="visible-count"><?php echo $totalComments; ?></span> trong <?php echo $totalComments; ?> bình luận
            </p>
        </div>

    </div>
</div>

<script>
function openModal(id, user, post, content, date, reply) {
    document.getElementById('modal-id').textContent      = id;
    document.getElementById('modal-user').textContent    = user;
    document.getElementById('modal-post').textContent    = post;
    document.getElementById('modal-content').textContent = content;
    document.getElementById('modal-date').textContent    = date;

    const replyWrap = document.getElementById('modal-reply-wrap');
    if (reply) {
        document.getElementById('modal-reply').textContent = '↩ ' + reply;
        replyWrap.classList.remove('hidden');
    } else {
        replyWrap.classList.add('hidden');
    }

    const modal = document.getElementById('modal-detail');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModal() {
    const modal = document.getElementById('modal-detail');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.getElementById('modal-detail').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

function confirmDelete(id, msg) {
    if (!confirm(msg)) return;
    window.location.href = 'xuly-binh-luan-admin.php?action=delete&id=' + encodeURIComponent(id);
}

function filterTable(query) {
    const q    = query.toLowerCase().trim();
    const rows = document.querySelectorAll('.comment-row');
    let visible = 0;
    rows.forEach(row => {
        const match = (row.dataset.user || '').includes(q) || (row.dataset.post || '').includes(q);
        row.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    const counter = document.getElementById('visible-count');
    if (counter) counter.textContent = visible;
}
</script>

<?php include 'includes/footer.php'; ?>