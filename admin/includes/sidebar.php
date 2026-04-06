<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<?php
$currentPage = basename($_SERVER['PHP_SELF']); // dynamic href active logic
?>
<aside style="width:260px; min-width:260px; max-width:260px; position:fixed; top:0; left:0; bottom:0; z-index:50;" class="bg-white border-r border-slate-200 flex flex-col">
    <div class="p-6">
        <div class="flex items-center gap-3">
            <div class="bg-primary p-2 rounded-lg">
                <span class="material-symbols-outlined text-slate-900">travel_explore</span>
            </div>
            <div>
                <h1 class="text-lg font-bold leading-none">Việt Nam Travel</h1> 
                <p class="text-[10px] text-slate-500 mt-1 uppercase tracking-wider">Hệ thống quản trị</p>
            </div>
        </div>
        <a class="mt-4 inline-flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-black uppercase tracking-wider text-[#004370] bg-cyan-50 hover:bg-cyan-100 transition-all" href="../index.php">
            <span class="material-symbols-outlined text-[18px]">home</span>
            Quay về trang chủ
        </a>
    </div>
    <nav class="flex-1 px-4 space-y-1 mt-4 text-sm font-medium">
        <a class="menu-item flex items-center gap-3 px-3 py-3 rounded-lg <?= ($currentPage == 'index.php') ? 'sidebar-active' : 'hover:bg-slate-100' ?>" href="index.php">
            <span class="material-symbols-outlined">dashboard</span><span>Dashboard</span>
        </a>
        <a class="menu-item flex items-center gap-3 px-3 py-3 rounded-lg <?= ($currentPage == 'bai-viet.php') ? 'sidebar-active' : 'hover:bg-slate-100' ?>" href="bai-viet.php">
            <span class="material-symbols-outlined">description</span><span>Quản lý bài viết</span>
        </a>
        <a class="menu-item flex items-center gap-3 px-3 py-2.5 rounded-lg <?= ($currentPage == 'nguoi-dung.php') ? 'sidebar-active' : 'hover:bg-slate-100' ?>" href="nguoi-dung.php">
            <span class="material-symbols-outlined">group</span><span class="text-sm font-medium">Người dùng</span>
        </a>
        <a class="menu-item flex items-center gap-3 px-3 py-2.5 rounded-lg <?= ($currentPage == 'binh-luan.php') ? 'sidebar-active' : 'hover:bg-slate-100' ?>" href="binh-luan.php">
            <span class="material-symbols-outlined">forum</span><span class="text-sm font-medium">Bình luận</span>
        </a>
        <a class="menu-item flex items-center gap-3 px-3 py-2.5 rounded-lg <?= ($currentPage == 'danh-muc.php') ? 'sidebar-active' : 'hover:bg-slate-100' ?>" href="danh-muc.php">
            <span class="material-symbols-outlined">category</span><span class="text-sm font-medium">Danh mục</span>
        </a>
        <a class="menu-item flex items-center gap-3 px-3 py-2.5 rounded-lg <?= ($currentPage == 'dia-diem.php') ? 'sidebar-active' : 'hover:bg-slate-100' ?>" href="dia-diem.php">
            <span class="material-symbols-outlined">map</span><span class="text-sm font-medium">Địa điểm</span>
        </a>
        <a class="menu-item flex items-center gap-3 px-3 py-2.5 rounded-lg <?= in_array($currentPage, ['cam-nang.php', 'them-cam-nang.php', 'xem-cam-nang.php', 'sua-cam-nang.php']) ? 'sidebar-active' : 'hover:bg-slate-100' ?>" href="cam-nang.php">
            <span class="material-symbols-outlined">menu_book</span><span class="text-sm font-medium">Cẩm nang</span>
        </a>
        <a class="menu-item flex items-center gap-3 px-3 py-2.5 rounded-lg <?= ($currentPage == 'thong-ke.php') ? 'sidebar-active' : 'hover:bg-slate-100' ?>" href="thong-ke.php">
    <span class="material-symbols-outlined">analytics</span>
    <span class="text-sm font-medium">Báo cáo thống kê</span>
</a>
    </nav>
    <div class="p-4 border-t border-slate-200 mt-auto bg-slate-50/50">
        <div class="flex items-center justify-between px-2">
            <div class="flex items-center gap-3">
                <a href="doi-mat-khau.php" title="Đổi mật khẩu" class="relative group">
                    <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center font-black text-[#004370] uppercase shadow-sm group-hover:ring-2 group-hover:ring-primary transition-all">
                        <?php echo isset($_SESSION['admin_name']) ? mb_substr($_SESSION['admin_name'], 0, 1) : 'A'; ?>
                    </div>
                    <div class="absolute -bottom-1 -right-1 bg-white rounded-full w-4 h-4 flex items-center justify-center shadow-sm border border-slate-100 group-hover:text-primary">
                        <span class="material-symbols-outlined text-[10px]">settings</span>
                    </div>
                </a>
                
                <div class="overflow-hidden">
                    <p class="text-sm font-black text-[#004370] truncate w-24">
                        <?php echo isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Admin'; ?>
                    </p>
                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">
                        <?php echo isset($_SESSION['admin_role']) ? $_SESSION['admin_role'] : 'Quản trị viên'; ?>
                    </p>
                </div>
            </div>

            <a href="logout.php" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 transition-all" title="Đăng xuất">
                <span class="material-symbols-outlined text-xl">logout</span>
            </a>
        </div>
    </div>
</aside>
<main class="main-content overflow-y-auto">