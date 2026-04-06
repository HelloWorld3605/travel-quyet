<?php if(isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
    <div class="bg-emerald-50 text-emerald-500 p-4 rounded-2xl mb-6 font-bold text-sm">
        ✅ Đã xóa danh mục thành công!
    </div>
<?php endif; ?>
<?php 
  // 1. Đi RA NGOÀI admin để vào config
  require_once '../config/db.php'; 

  // 2. Đi VÀO thư mục includes (vì includes đang nằm cùng cấp với file này trong admin)
  require_once 'includes/functions.php'; 

  $currentPage = 'danh-muc.php'; 

  // 3. Các file header/sidebar cũng nằm trong admin/includes
  include 'includes/header.php'; 
  include 'includes/sidebar.php'; 

  // Thực thi hàm sinh ID
  $nextID = generateNextID($conn, 'Categories', 'category_id', 'CA');
?>
<div class="p-10 font-['Be_Vietnam_Pro'] bg-[#f4f7fe] min-h-screen">
    <div class="mb-10">
        <a href="danh-muc.php" class="text-slate-400 hover:text-[#004370] flex items-center gap-2 text-xs font-black uppercase tracking-widest mb-4 transition-all">
            <span class="material-symbols-outlined text-lg">arrow_back</span> Quay lại danh sách
        </a>
        <h1 class="text-3xl font-black text-[#004370] tracking-tighter uppercase">Thêm danh mục mới</h1>
    </div>

    <div class="max-w-2xl bg-white rounded-[2.5rem] p-12 shadow-xl border border-slate-100">
        <form action="xuly-them-danh-muc.php" method="POST" class="space-y-8">
            
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2">Mã định danh (Tự động)</label>
                <input type="text" name="category_id" value="<?php echo $nextID; ?>" readonly 
                       class="w-full bg-slate-50 border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-slate-400 outline-none cursor-not-allowed">
                <p class="text-[10px] text-emerald-500 font-bold mt-2 ml-2 italic">* Hệ thống tự động cấp mã tiếp theo để đảm bảo tính duy nhất.</p>
            </div>

            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-2">Tên danh mục *</label>
                <input type="text" name="name" required placeholder="Ví dụ: Du lịch mạo hiểm, Food Tour..." 
                       class="w-full bg-white border border-slate-200 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-4 focus:ring-orange-50 focus:border-orange-400 transition-all">
            </div>

            <div class="pt-6 flex gap-4">
                <button type="submit" class="flex-1 bg-[#004370] text-white py-5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-blue-900/20 hover:bg-slate-800 transition-all flex items-center justify-center gap-3">
                    <span class="material-symbols-outlined">save</span> Lưu danh mục
                </button>
                <a href="danh-muc.php" class="px-10 py-5 rounded-2xl border border-slate-200 text-[10px] font-black text-slate-400 uppercase tracking-widest hover:bg-slate-50 transition-all flex items-center">Hủy</a>
            </div>

        </form>
    </div>
</div>