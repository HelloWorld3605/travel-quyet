<?php 
    $currentPage = 'privacy.php'; 
    include 'includes/header.php'; 
?>

<div class="flex-1 bg-[#f8fafc] font-['Be_Vietnam_Pro'] pb-20 w-full -mt-16">
    
    <section class="relative h-[450px] w-full overflow-hidden flex items-center justify-center bg-white border-b border-slate-50 pt-16">
        <div class="absolute inset-0 bg-gradient-to-b from-blue-50/50 to-transparent"></div>
        <div class="relative z-10 text-center px-6">
            <h1 class="text-5xl md:text-6xl font-black text-[#004370] mb-4 tracking-tighter">Chính Sách Bảo Mật</h1>
            <p class="text-slate-500 font-medium tracking-wide">An toàn cho mỗi hành trình, trọn vẹn từng trải nghiệm.</p>
        </div>
    </section>

    <div class="max-w-[1400px] mx-auto px-10 -mt-16 relative z-20">
        <div class="text-center mb-12">
            <span class="text-[10px] font-black text-sky-600 uppercase tracking-[0.4em] mb-3 block">Quyền riêng tư</span>
            <h2 class="text-3xl font-black text-[#1e293b]">Thu thập dữ liệu và Bảo mật thông tin</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100 group hover:shadow-xl transition-all">
                <div class="w-12 h-12 bg-sky-50 rounded-2xl flex items-center justify-center text-sky-600 mb-8">
                    <span class="material-symbols-outlined">badge</span>
                </div>
                <h4 class="text-lg font-black text-[#1e293b] mb-4">Thông tin định danh</h4>
                <p class="text-slate-400 text-sm leading-relaxed mb-6 font-medium">Chúng tôi thu thập các thông tin cần thiết để xác định danh tính người dùng trong hệ thống.</p>
                <ul class="text-[12px] font-bold text-slate-500 space-y-2 uppercase tracking-wider">
                    <li class="flex items-center gap-2"><span class="w-1 h-1 bg-sky-400 rounded-full"></span> TenDangNhap</li>
                    <li class="flex items-center gap-2"><span class="w-1 h-1 bg-sky-400 rounded-full"></span> Email</li>
                    <li class="flex items-center gap-2"><span class="w-1 h-1 bg-sky-400 rounded-full"></span> HoTen</li>
                </ul>
            </div>

            <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100 group hover:shadow-xl transition-all">
                <div class="w-12 h-12 bg-sky-50 rounded-2xl flex items-center justify-center text-sky-600 mb-8">
                    <span class="material-symbols-outlined">lock</span>
                </div>
                <h4 class="text-lg font-black text-[#1e293b] mb-4">Bảo mật mật khẩu</h4>
                <p class="text-slate-400 text-sm leading-relaxed font-medium">Áp dụng công nghệ mã hóa hashing tiên tiến để bảo vệ mật khẩu gốc, đảm bảo an toàn tuyệt đối.</p>
            </div>

            <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100 group hover:shadow-xl transition-all">
                <div class="w-12 h-12 bg-sky-50 rounded-2xl flex items-center justify-center text-sky-600 mb-8">
                    <span class="material-symbols-outlined">image</span>
                </div>
                <h4 class="text-lg font-black text-[#1e293b] mb-4">Dữ liệu hình ảnh</h4>
                <p class="text-slate-400 text-sm leading-relaxed font-medium">AnhDaiDien và HinhAnh trong các bài viết được lưu trữ an toàn với quyền truy cập nghiêm ngặt.</p>
            </div>
        </div>
    </div>

    <section class="max-w-[1400px] mx-auto px-10 py-24 mt-12">
        <div class="bg-white rounded-[4rem] p-12 md:p-20 shadow-sm border border-slate-100 grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
            <div class="space-y-10">
                <div>
                    <span class="text-[10px] font-black text-sky-600 uppercase tracking-[0.4em] mb-4 block">Mục đích</span>
                    <h2 class="text-4xl font-black text-[#004370] tracking-tighter mb-6">Chúng tôi sử dụng dữ liệu như thế nào?</h2>
                    <p class="text-slate-500 font-medium leading-relaxed">Thông tin của bạn giúp chúng tôi xây dựng một cộng đồng du lịch minh bạch, an toàn và cá nhân hóa sâu sắc.</p>
                </div>

                <div class="space-y-8">
                    <div class="flex gap-6 items-start">
                        <div class="w-10 h-10 bg-slate-50 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-slate-400 text-lg">fingerprint</span>
                        </div>
                        <div>
                            <h5 class="font-black text-[#1e293b] text-sm mb-1 uppercase tracking-tight">Quản lý định danh</h5>
                            <p class="text-sm text-slate-400 font-medium leading-relaxed">Sử dụng MaNguoiDung để xác thực quyền Thêm, Sửa, Xóa nội dung trên nền tảng.</p>
                        </div>
                    </div>

                    <div class="flex gap-6 items-start">
                        <div class="w-10 h-10 bg-slate-50 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-slate-400 text-lg">favorite</span>
                        </div>
                        <div>
                            <h5 class="font-black text-[#1e293b] text-sm mb-1 uppercase tracking-tight">Cá nhân hóa trải nghiệm</h5>
                            <p class="text-sm text-slate-400 font-medium leading-relaxed">Tối ưu hóa các tính năng YeuThich và BinhLuan dựa trên sở thích cá nhân.</p>
                        </div>
                    </div>

                    <div class="flex gap-6 items-start">
                        <div class="w-10 h-10 bg-slate-50 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-slate-400 text-lg">mail</span>
                        </div>
                        <div>
                            <h5 class="font-black text-[#1e293b] text-sm mb-1 uppercase tracking-tight">Tương tác và hỗ trợ</h5>
                            <p class="text-sm text-slate-400 font-medium leading-relaxed">Gửi Email thông báo về TrangThai bài viết hoặc phản hồi hỗ trợ kỹ thuật.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative">
                <div class="aspect-square bg-slate-900 rounded-[3rem] overflow-hidden shadow-2xl relative">
                    <div class="absolute inset-0 opacity-40 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-20 h-20 bg-white/10 rounded-full animate-ping absolute"></div>
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-2xl relative z-10">
                            <span class="material-symbols-outlined text-sky-600 text-3xl">location_on</span>
                        </div>
                    </div>
                    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 px-6 py-3 bg-emerald-500/90 backdrop-blur rounded-2xl flex items-center gap-3 border border-emerald-400">
                        <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
                        <span class="text-[10px] font-black text-white uppercase tracking-widest">Dữ liệu được bảo vệ</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-[1400px] mx-auto px-10 pb-20">
        <h3 class="text-3xl font-black text-[#1e293b] text-center mb-16">Cam kết của Viễn Du Kỹ Thuật Số</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white/50 p-12 rounded-[3rem] border border-slate-100 text-center">
                <span class="material-symbols-outlined text-4xl text-[#004370] mb-6 block">block</span>
                <h4 class="text-xl font-black text-[#1e293b] mb-4">Không cung cấp cho bên thứ ba</h4>
                <p class="text-slate-500 text-sm leading-relaxed font-medium">Chúng tôi tuyệt đối không bán, cho thuê hoặc chia sẻ dữ liệu cá nhân của bạn cho bất kỳ tổ chức thương mại nào bên ngoài.</p>
            </div>
            <div class="bg-white/50 p-12 rounded-[3rem] border border-slate-100 text-center">
                <span class="material-symbols-outlined text-4xl text-[#004370] mb-6 block">accessibility_new</span>
                <h4 class="text-xl font-black text-[#1e293b] mb-4">Quyền kiểm soát của người dùng</h4>
                <p class="text-slate-500 text-sm leading-relaxed font-medium">Bạn có toàn quyền truy cập, chỉnh sửa hoặc yêu cầu xóa dữ liệu của mình bất cứ lúc nào thông qua tính năng Edit Profile.</p>
            </div>
        </div>
    </div>

</div> </div> 

<?php include 'includes/footer.php'; ?>