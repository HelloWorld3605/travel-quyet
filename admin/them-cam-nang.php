<?php
include '../config/db.php';
$currentPage = 'them-cam-nang.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$sectionConfigs = [
    'TONG_QUAN' => 'Tổng quan',
    'DI_CHUYEN' => 'Di chuyển',
    'LUU_TRU' => 'Lưu trú',
    'AN_UONG' => 'Ăn uống',
    'LICH_TRINH' => 'Lịch trình',
    'CHI_PHI' => 'Chi phí',
    'LUU_Y' => 'Lưu ý',
];

$hasError = isset($_GET['error']) && $_GET['error'] === 'empty';
?>

<div class="p-10 font-['Be_Vietnam_Pro'] bg-[#f4f7fe] min-h-screen">
    <div class="mb-10">
        <a href="cam-nang.php" class="flex items-center gap-2 text-slate-400 hover:text-[#004370] transition-colors mb-4 group text-xs font-black uppercase tracking-widest">
            <span class="material-symbols-outlined text-lg group-hover:-translate-x-1 transition-transform">arrow_back</span>
            Quay lại danh sách
        </a>
        <h1 class="text-3xl font-black text-[#004370] tracking-tighter uppercase">Thêm cẩm nang</h1>
        <p class="text-slate-400 text-sm font-medium mt-1">Tạo mới cẩm nang và nội dung theo từng phần.</p>
    </div>

    <?php if ($hasError): ?>
        <div class="mb-6 bg-red-50 border border-red-100 text-red-600 px-6 py-4 rounded-2xl font-bold text-sm">
            Vui lòng nhập đầy đủ Tiêu đề, Tóm tắt và Tỉnh thành.
        </div>
    <?php endif; ?>

    <form action="xuly-them-cam-nang.php" method="POST" enctype="multipart/form-data">
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-10 max-w-6xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Tiêu đề</label>
                    <input type="text" name="title" required class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100 transition-all" placeholder="Nhập tiêu đề cẩm nang">
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Slug (tự động nếu bỏ trống)</label>
                    <input type="text" name="slug" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100 transition-all" placeholder="vi-du-cam-nang-da-lat">
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Tỉnh thành</label>
                    <input type="text" name="province" required class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100 transition-all" placeholder="Đà Nẵng, Hà Nội...">
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Vùng</label>
                    <select name="region" required class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none cursor-pointer focus:ring-2 focus:ring-cyan-100">
                        <option value="BAC">Miền Bắc</option>
                        <option value="TRUNG">Miền Trung</option>
                        <option value="NAM">Miền Nam</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Thời điểm đẹp</label>
                    <input type="text" name="best_time" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100 transition-all" placeholder="Tháng 9 đến tháng 12">
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Ngân sách tối thiểu</label>
                    <input type="number" name="budget_min" min="0" value="0" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100 transition-all">
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Ngân sách tối đa</label>
                    <input type="number" name="budget_max" min="0" value="0" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100 transition-all">
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Trạng thái</label>
                    <select name="status" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none cursor-pointer focus:ring-2 focus:ring-cyan-100">
                        <option value="DRAFT">Nháp</option>
                        <option value="PUBLISHED">Công khai</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Tóm tắt</label>
                    <textarea name="summary" rows="5" required class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-medium text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100 transition-all" placeholder="Tóm tắt ngắn gọn cẩm nang..."></textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Ảnh cover (upload)</label>
                    <input type="file" name="cover_image_file" accept="image/*" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-3 px-4 text-sm font-medium text-slate-600 outline-none file:mr-4 file:rounded-lg file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-xs file:font-black file:text-[#004370]">
                </div>
            </div>

            <div class="mt-10 pt-8 border-t border-slate-50">
                <h2 class="text-xl font-black text-[#004370] mb-6">Nội dung các phần</h2>
                <div class="grid grid-cols-1 gap-6">
                    <?php foreach ($sectionConfigs as $sectionType => $label): ?>
                        <div class="rounded-2xl border border-slate-100 bg-slate-50/40 p-6">
                            <p class="text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3">Phần <?php echo htmlspecialchars($label); ?></p>

                            <input type="text" name="section_heading[<?php echo $sectionType; ?>]" class="w-full mb-3 bg-white border border-slate-100 rounded-xl py-3 px-4 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100" placeholder="Tiêu đề phần <?php echo htmlspecialchars($label); ?>">

                            <textarea name="section_body[<?php echo $sectionType; ?>]" rows="4" class="w-full bg-white border border-slate-100 rounded-xl py-3 px-4 text-sm font-medium text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100" placeholder="Nội dung phần <?php echo htmlspecialchars($label); ?>..."></textarea>

                            <div class="mt-3">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Ảnh section (có thể chọn nhiều)</label>
                                <input type="file" name="section_images[<?php echo $sectionType; ?>][]" accept="image/*" multiple class="w-full bg-white border border-slate-100 rounded-xl py-2.5 px-3 text-sm font-medium text-slate-600 outline-none file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:text-[11px] file:font-black file:text-[#004370]">
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="mt-10 pt-8 border-t border-slate-50 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Câu hỏi FAQ</label>
                    <input type="text" name="faq_question" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100 transition-all" placeholder="Câu hỏi thường gặp">
                </div>
                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Câu trả lời FAQ</label>
                    <input type="text" name="faq_answer" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100 transition-all" placeholder="Câu trả lời ngắn gọn">
                </div>
            </div>

            <div class="mt-10 pt-8 border-t border-slate-50 flex justify-end items-center gap-6">
                <a href="cam-nang.php" class="text-[11px] font-black text-slate-400 hover:text-red-500 transition-colors uppercase tracking-widest">Hủy</a>
                <button type="submit" class="bg-[#004370] text-white px-10 py-4 rounded-2xl font-black text-xs uppercase tracking-widest flex items-center gap-3 shadow-xl hover:bg-slate-800 transition-all">
                    <span class="material-symbols-outlined">add_circle</span>
                    TẠO CẨM NANG
                </button>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
