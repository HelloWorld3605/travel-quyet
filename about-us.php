<?php 
    $currentPage = 'about-us.php'; 
    include 'includes/header.php'; 
?>

<div class="flex-1 bg-white font-['Be_Vietnam_Pro'] pb-20 w-full">
    
    <section class="relative h-[650px] w-full overflow-hidden flex items-center justify-center">
        <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=1600" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="relative z-10 text-center px-6">
            <h1 class="text-5xl md:text-8xl font-black text-white mb-6 tracking-tighter italic drop-shadow-2xl">Việt Nam Travel</h1>
            <p class="text-xl md:text-2xl text-white/90 font-medium italic tracking-widest">"Đi thật chất, Chia sẻ thật lòng."</p>
        </div>
    </section>

    <section class="max-w-[1400px] mx-auto px-10 py-24">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
            <div class="relative">
                <div class="aspect-[4/3] rounded-[3rem] overflow-hidden shadow-2xl rotate-2 border-8 border-white">
                    <img src="https://images.unsplash.com/photo-1528127269322-539801943592?w=800" class="w-full h-full object-cover">
                </div>
                <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-sky-100 rounded-full -z-10"></div>
            </div>

            <div class="space-y-12">
                <div>
                    <span class="text-[11px] font-black text-sky-600 uppercase tracking-[0.3em] mb-4 block">Hành trình của chúng tôi</span>
                    <h2 class="text-5xl font-black text-[#004370] tracking-tighter mb-6">Tầm nhìn & Sứ mệnh</h2>
                </div>

                <div class="space-y-10">
                    <div class="border-l-4 border-sky-500 pl-8">
                        <h4 class="text-xl font-black text-[#1e293b] mb-3">Tầm nhìn</h4>
                        <p class="text-slate-500 leading-relaxed font-medium">Trở thành nền tảng chia sẻ trải nghiệm du lịch tự túc uy tín hàng đầu tại Việt Nam, nơi mọi hành trình đều được số hóa một cách chân thực nhất.</p>
                    </div>

                    <div class="border-l-4 border-sky-200 pl-8">
                        <h4 class="text-xl font-black text-[#1e293b] mb-3">Sứ mệnh</h4>
                        <p class="text-slate-500 leading-relaxed font-medium">Kết nối cộng đồng những người yêu xê dịch, giúp họ lên kế hoạch chuyến đi thông minh hơn thông qua những chia sẻ thực tế về lịch trình và chi phí.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-slate-50 py-24">
        <div class="max-w-[1400px] mx-auto px-10 text-center">
            <h2 class="text-4xl font-black text-[#004370] tracking-tighter mb-20 relative inline-block">
                Giá trị cốt lõi
                <span class="absolute -bottom-4 left-1/2 -translate-x-1/2 w-16 h-1 bg-sky-500"></span>
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-left">
                <div class="bg-white p-12 rounded-[2.5rem] shadow-sm hover:shadow-xl transition-all group border border-slate-100">
                    <div class="w-14 h-14 bg-sky-50 rounded-2xl flex items-center justify-center text-sky-600 mb-8 group-hover:bg-sky-600 group-hover:text-white transition-colors">
                        <span class="material-symbols-outlined">verified_user</span>
                    </div>
                    <h4 class="text-xl font-black text-[#1e293b] mb-4">Tính trung thực</h4>
                    <p class="text-slate-400 text-sm leading-relaxed font-medium">Mọi bài viết đều dựa trên trải nghiệm thực tế. Chúng tôi tôn trọng sự thật trong từng góc máy và câu chữ.</p>
                </div>

                <div class="bg-white p-12 rounded-[2.5rem] shadow-sm hover:shadow-xl transition-all group border border-slate-100">
                    <div class="w-14 h-14 bg-sky-50 rounded-2xl flex items-center justify-center text-sky-600 mb-8 group-hover:bg-sky-600 group-hover:text-white transition-colors">
                        <span class="material-symbols-outlined">payments</span>
                    </div>
                    <h4 class="text-xl font-black text-[#1e293b] mb-4">Minh bạch chi phí</h4>
                    <p class="text-slate-400 text-sm leading-relaxed font-medium">Cung cấp bảng kê chi tiết để người dùng có cái nhìn chính xác về ngân sách cho mỗi chuyến đi.</p>
                </div>

                <div class="bg-white p-12 rounded-[2.5rem] shadow-sm hover:shadow-xl transition-all group border border-slate-100">
                    <div class="w-14 h-14 bg-sky-50 rounded-2xl flex items-center justify-center text-sky-600 mb-8 group-hover:bg-sky-600 group-hover:text-white transition-colors">
                        <span class="material-symbols-outlined">forum</span>
                    </div>
                    <h4 class="text-xl font-black text-[#1e293b] mb-4">Kết nối cộng đồng</h4>
                    <p class="text-slate-400 text-sm leading-relaxed font-medium">Tạo môi trường tương tác văn minh. Mỗi chia sẻ của bạn là một đóng góp quý báu.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-[1400px] mx-auto px-10 py-24 mb-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            <div class="lg:col-span-4 space-y-8">
                <h2 class="text-4xl font-black text-[#004370] tracking-tighter">Đội ngũ phát triển</h2>
                <p class="text-slate-500 font-medium leading-relaxed">Nhóm sinh viên Hệ thống thông tin (MIS) - Lớp MIS - TMU. Những người trẻ đam mê công nghệ và du lịch từ Đại học Thương mại.</p>
                
                <div class="bg-[#004370] p-10 rounded-[2.5rem] text-white shadow-xl shadow-blue-900/10">
                    <p class="italic text-base leading-relaxed opacity-90">"Chúng mình xây dựng Việt Nam Travel từ chính nhu cầu tìm kiếm thông tin của sinh viên – Cần sự chính xác, tiết kiệm và trải nghiệm thực."</p>
                </div>
            </div>

            <div class="lg:col-span-8 grid grid-cols-2 md:grid-cols-5 gap-8">
                <?php 
                $members = [
                    ['name' => 'Nguyễn Văn A', 'role' => 'Team Leader'],
                    ['name' => 'Trần Thị B', 'role' => 'UX Designer'],
                    ['name' => 'Lê Hoàng C', 'role' => 'Developer'],
                    ['name' => 'Phạm Diệu D', 'role' => 'Content Editor'],
                    ['name' => 'Hoàng Minh E', 'role' => 'MIS Analyst']
                ];
                foreach($members as $m): 
                ?>
                <div class="text-center group">
                    <div class="aspect-square rounded-[2rem] overflow-hidden bg-slate-100 border border-slate-100 mb-4 shadow-sm group-hover:shadow-md transition-all">
                        <img src="assets/img/profile.png" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700">
                    </div>
                    <h5 class="font-black text-[#1e293b] text-sm"><?php echo $m['name']; ?></h5>
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-1"><?php echo $m['role']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</div>

</div> 

<?php include 'includes/footer.php'; ?>