<?php 
    $currentPage = 'terms.php'; 
    include 'includes/header.php'; 
?>

<div class="flex-1 bg-[#f8fafc] font-['Be_Vietnam_Pro'] pb-20 w-full -mt-16">
    
    <section class="relative h-[500px] w-full overflow-hidden flex items-center justify-center pt-16">
        <img src="https://images.unsplash.com/photo-1528127269322-539801943592?w=1600" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-[#004370]/60 backdrop-blur-[2px]"></div>
        
        <div class="relative z-10 text-center px-6 max-w-4xl">
            <h1 class="text-5xl md:text-7xl font-black text-white mb-6 tracking-tighter">Điều Khoản Sử Dụng</h1>
            <p class="text-lg md:text-xl text-white/80 font-medium leading-relaxed">
                Hợp đồng pháp lý giữa bạn và Việt Nam Travel nhằm đảm bảo môi trường trải nghiệm di sản văn minh và trung thực.
            </p>
        </div>
    </section>

    <div class="max-w-[1400px] mx-auto px-10 -mt-20 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <div class="bg-white p-10 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-50 transition-all hover:-translate-y-2">
                <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-[#004370] mb-8">
                    <span class="material-symbols-outlined">verified_user</span>
                </div>
                <h4 class="text-xl font-black text-[#1e293b] mb-6">1. Quy định Nội dung</h4>
                <ul class="space-y-5">
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-sky-500 text-sm mt-1">check_circle</span>
                        <p class="text-sm text-slate-500 font-medium leading-relaxed">Tuân thủ đầy đủ các quy định pháp luật hiện hành của Việt Nam về an ninh mạng.</p>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-sky-500 text-sm mt-1">check_circle</span>
                        <p class="text-sm text-slate-500 font-medium leading-relaxed">Ưu tiên tính xác thực: Các bài viết phải dựa trên trải nghiệm thực tế (Local Knowledge).</p>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-sky-500 text-sm mt-1">check_circle</span>
                        <p class="text-sm text-slate-500 font-medium leading-relaxed">Tiêu chuẩn hình ảnh: Sử dụng ảnh rõ nét, không mờ nhòe và thuộc quyền sở hữu chính chủ.</p>
                    </li>
                </ul>
            </div>

            <div class="bg-white p-10 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-50 transition-all hover:-translate-y-2">
                <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-[#004370] mb-8">
                    <span class="material-symbols-outlined">assignment_ind</span>
                </div>
                <h4 class="text-xl font-black text-[#1e293b] mb-6">2. Trách nhiệm Người dùng</h4>
                <ul class="space-y-5">
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-sky-500 text-sm mt-1">check_circle</span>
                        <p class="text-sm text-slate-500 font-medium leading-relaxed">Cung cấp dữ liệu <span class="font-bold text-[#1e293b]">ChiPhi</span> chính xác để hỗ trợ cộng đồng lên kế hoạch.</p>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-sky-500 text-sm mt-1">check_circle</span>
                        <p class="text-sm text-slate-500 font-medium leading-relaxed">Bảo mật thông tin <span class="font-bold text-[#1e293b]">TenDangNhap</span> và <span class="font-bold text-[#1e293b]">MatKhau</span>, không chia sẻ cho bên thứ ba.</p>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-sky-500 text-sm mt-1">check_circle</span>
                        <p class="text-sm text-slate-500 font-medium leading-relaxed">Tương tác văn minh tại mục <span class="font-bold text-[#1e293b]">BinhLuan</span>, tôn trọng đa dạng văn hóa vùng miền.</p>
                    </li>
                </ul>
            </div>

            <div class="bg-white p-10 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-50 transition-all hover:-translate-y-2">
                <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-[#004370] mb-8">
                    <span class="material-symbols-outlined">admin_panel_settings</span>
                </div>
                <h4 class="text-xl font-black text-[#1e293b] mb-6">3. Quyền hạn Admin</h4>
                <ul class="space-y-5">
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-sky-500 text-sm mt-1">check_circle</span>
                        <p class="text-sm text-slate-500 font-medium leading-relaxed">Kiểm duyệt <span class="font-bold text-[#1e293b]">TrangThai</span> bài viết trước khi hiển thị công khai trên hệ thống.</p>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-sky-500 text-sm mt-1">check_circle</span>
                        <p class="text-sm text-slate-500 font-medium leading-relaxed">Quản lý <span class="font-bold text-[#1e293b]">NguoiDung</span>: Có quyền tạm khóa tài khoản vi phạm tiêu chuẩn cộng đồng.</p>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-sky-500 text-sm mt-1">check_circle</span>
                        <p class="text-sm text-slate-500 font-medium leading-relaxed">Điều chỉnh dữ liệu thô (metadata) để đảm bảo tính thẩm mỹ và nhất quán của blog.</p>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <section class="max-w-[1400px] mx-auto px-10 py-24">
        <div class="bg-white rounded-[3rem] p-12 md:p-16 border border-slate-100 shadow-sm relative overflow-hidden">
            <div class="absolute left-0 top-0 bottom-0 w-2 bg-[#004370]"></div>
            
            <h3 class="text-3xl font-black text-[#004370] mb-10 tracking-tight">Cam kết của chúng tôi</h3>
            <p class="text-slate-500 font-medium mb-12 leading-relaxed max-w-4xl text-lg">
                Việt Nam Travel không chỉ là một trang tin tức, mà là một cộng đồng dành cho những tâm hồn yêu mến vẻ đẹp dải đất hình chữ S. Mọi nội dung đăng tải đều được chúng tôi trân trọng và bảo vệ quyền sở hữu trí tuệ.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-16">
                <div class="space-y-4">
                    <div class="flex items-center gap-3 text-[#004370]">
                        <span class="material-symbols-outlined">shield</span>
                        <h5 class="font-black uppercase text-xs tracking-widest">Bảo mật dữ liệu</h5>
                    </div>
                    <p class="text-sm text-slate-400 font-medium leading-relaxed">Chúng tôi cam kết không sử dụng thông tin cá nhân của người dùng cho các mục đích thương mại không lành mạnh hoặc cung cấp cho bên thứ ba không liên quan.</p>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center gap-3 text-[#004370]">
                        <span class="material-symbols-outlined">update</span>
                        <h5 class="font-black uppercase text-xs tracking-widest">Cập nhật điều khoản</h5>
                    </div>
                    <p class="text-sm text-slate-400 font-medium leading-relaxed">Các điều khoản này có thể được cập nhật theo sự phát triển của công nghệ và luật pháp. Chúng tôi sẽ thông báo đến người dùng qua email.</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-4">
                <button class="bg-[#004370] text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest flex items-center gap-3 hover:bg-slate-800 transition-all shadow-xl shadow-[#004370]/20">
                    <span class="material-symbols-outlined text-sm">done_all</span> Tôi đồng ý với điều khoản
                </button>
                <button class="bg-slate-100 text-slate-600 px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest flex items-center gap-3 hover:bg-slate-200 transition-all">
                    <span class="material-symbols-outlined text-sm">help</span> Cần hỗ trợ thêm
                </button>
            </div>
        </div>
    </section>

</div>

</div> 

<?php include 'includes/footer.php'; ?>