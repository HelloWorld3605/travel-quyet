<?php 
  require_once '../config/db.php'; 
  $currentPage = 'users'; 
  include 'includes/header.php'; 
  include 'includes/sidebar.php'; 
?>

<div class="p-10 font-['Be_Vietnam_Pro'] bg-[#f4f7fe] min-h-screen">
    <div class="mb-10">
        <a href="nguoi-dung.php" class="flex items-center gap-2 text-slate-400 hover:text-[#004370] transition-colors mb-4 group text-xs font-black uppercase tracking-widest">
            <span class="material-symbols-outlined text-lg group-hover:-translate-x-1 transition-transform">arrow_back</span>
            Quay lại danh sách
        </a>
        <h1 class="text-3xl font-black text-[#004370] tracking-tighter uppercase">Thêm thành viên mới</h1>
        <p class="text-slate-400 text-sm font-medium mt-1">Tạo tài khoản quản trị hoặc người dùng mới cho hệ thống.</p>
    </div>

    <form action="xuly-them-nguoi-dung.php" method="POST">
        <div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 p-12 max-w-4xl mx-auto">
            <h3 class="flex items-center gap-3 text-sm font-black text-[#004370] uppercase tracking-[0.2em] mb-10 pb-4 border-b border-slate-50">
                <span class="material-symbols-outlined text-cyan-500">person_add</span>
                Thông tin tài khoản
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Họ và tên *</label>
                    <input type="text" name="full_name" required placeholder="Ví dụ: Nguyễn Văn A" 
                           class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-4 focus:ring-cyan-50 transition-all">
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Địa chỉ Email *</label>
                    <input type="email" name="email" required placeholder="anv@gmail.com" 
                           class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-4 focus:ring-cyan-50 transition-all">
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Tên đăng nhập (Username) *</label>
                    <input type="text" name="username" required placeholder="anv_admin" 
                           class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-4 focus:ring-cyan-50 transition-all">
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Mật khẩu khởi tạo *</label>
                    <input type="password" name="password" required placeholder="••••••••" 
                           class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-4 focus:ring-cyan-50 transition-all">
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Phân quyền vai trò</label>
                    <select name="role" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-black text-[#004370] outline-none cursor-pointer focus:ring-4 focus:ring-cyan-50 transition-all">
                        <option value="USER">USER (Người dùng thường)</option>
                        <option value="ADMIN" selected>ADMIN (Quản trị viên)</option>
                        <option value="EDITOR">EDITOR (Biên tập viên)</option>
                    </select>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-slate-50 flex justify-end items-center gap-6">
                <a href="nguoi-dung.php" class="text-[11px] font-black text-slate-400 hover:text-red-500 transition-colors uppercase tracking-widest">Hủy bỏ</a>
                <button type="submit" class="bg-[#004370] text-white px-10 py-4 rounded-2xl font-black text-xs uppercase tracking-widest flex items-center gap-3 shadow-xl hover:bg-slate-800 transition-all">
                    <span class="material-symbols-outlined">how_to_reg</span>
                    XÁC NHẬN THÊM
                </button>
            </div>
        </div>
    </form>
</div>