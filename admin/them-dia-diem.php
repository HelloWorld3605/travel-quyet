<?php 
  include '../config/db.php'; 
  $currentPage = 'dia-diem.php'; 
  include 'includes/header.php'; 
  include 'includes/sidebar.php'; 
?>

<div class="p-10 font-['Be_Vietnam_Pro'] bg-[#f4f7fe] min-h-screen">
    <div class="mb-10">
        <h1 class="text-3xl font-black text-[#004370] tracking-tighter uppercase mb-2">Thêm Địa Điểm Mới</h1>
        <a href="dia-diem.php" class="text-slate-400 text-sm font-bold flex items-center gap-2 hover:text-[#004370] transition-colors w-max">
            <span class="material-symbols-outlined text-lg">arrow_back</span> Quay lại danh sách
        </a>
    </div>

    <div class="bg-white max-w-2xl rounded-[2.5rem] shadow-sm border border-slate-100 p-10">
        
        <?php if(isset($_GET['error'])): ?>
            <div class="bg-red-50 text-red-500 p-4 rounded-2xl text-sm font-bold mb-6 flex items-center gap-2">
                <span class="material-symbols-outlined">error</span> 
                <?php 
                    if($_GET['error'] == 'empty') echo "Vui lòng nhập tên địa điểm!";
                    elseif($_GET['error'] == 'exists') echo "Địa điểm này đã có trong hệ thống!";
                ?>
            </div>
        <?php endif; ?>

        <form action="xuly-them-dia-diem.php" method="POST" class="space-y-6">
            <div>
                <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Tên địa điểm (Tỉnh/Thành phố)</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-5 top-1/2 -translate-y-1/2 text-blue-500">location_on</span>
                    <input type="text" name="name" required placeholder="Ví dụ: Hà Giang, Phú Quốc..." 
                           class="w-full bg-[#f2f4f6] border-none rounded-2xl py-4 pl-14 pr-6 text-sm font-black text-[#004370] focus:ring-2 focus:ring-cyan-100 outline-none transition-all">
                </div>
            </div>
            
            <button type="submit" class="w-full bg-[#13ecda] text-slate-900 py-4 rounded-2xl font-black flex justify-center items-center gap-3 shadow-lg shadow-cyan-400/20 hover:scale-[1.02] transition-transform uppercase tracking-widest mt-4">
                <span class="material-symbols-outlined">add_location</span> Lưu địa điểm
            </button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>