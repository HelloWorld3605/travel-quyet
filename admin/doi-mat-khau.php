<?php include 'includes/check-login.php'; ?>
<?php 
  require_once '../config/db.php';
  $currentPage = 'profile'; // Hoặc tạo mới tag tùy ý
  include 'includes/header.php'; 
  include 'includes/sidebar.php'; 
?>

<div class="p-10 font-['Be_Vietnam_Pro'] bg-[#f4f7fe] min-h-screen text-slate-900">
    <div class="max-w-xl mx-auto bg-white p-12 rounded-[3rem] shadow-sm border border-slate-100">
        <div class="text-center mb-10">
            <div class="w-20 h-20 bg-primary/10 rounded-3xl flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-4xl text-[#004370]">lock_reset</span>
            </div>
            <h1 class="text-2xl font-black text-[#004370] tracking-tighter uppercase">Đổi mật khẩu</h1>
            <p class="text-slate-400 text-sm mt-2">Cập nhật mật khẩu định kỳ để bảo mật tài khoản.</p>
        </div>

        <?php if(isset($_GET['error'])): ?>
            <div class="bg-red-50 text-red-500 p-4 rounded-2xl text-xs font-bold mb-6 flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">error</span>
                <?php 
                    if($_GET['error'] == 'wrong') echo "Mật khẩu hiện tại không chính xác!";
                    if($_GET['error'] == 'mismatch') echo "Mật khẩu mới không khớp nhau!";
                ?>
            </div>
        <?php endif; ?>

        <form action="xuly-doi-mat-khau.php" method="POST" class="space-y-6">
            <div>
                <label class="block text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2">Mật khẩu hiện tại</label>
                <input type="password" name="old_password" required placeholder="••••••••" 
                       class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold outline-none focus:ring-4 focus:ring-primary/20 transition-all">
            </div>

            <div>
                <label class="block text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2">Mật khẩu mới</label>
                <input type="password" name="new_password" required placeholder="Tối thiểu 6 ký tự" 
                       class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold outline-none focus:ring-4 focus:ring-primary/20 transition-all text-emerald-600">
            </div>

            <div>
                <label class="block text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2">Nhập lại mật khẩu mới</label>
                <input type="password" name="confirm_password" required placeholder="••••••••" 
                       class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold outline-none focus:ring-4 focus:ring-primary/20 transition-all text-emerald-600">
            </div>

            <button type="submit" class="w-full bg-[#004370] text-white py-5 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl hover:bg-slate-800 transition-all mt-4">
                Cập nhật mật khẩu
            </button>
        </form>
    </div>
</div>