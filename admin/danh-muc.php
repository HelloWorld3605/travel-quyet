
<?php 
  // 1. Kết nối CSDL
  include '../config/db.php'; 
  
  $currentPage = 'danh-muc.php'; 
  include 'includes/header.php'; 
  include 'includes/sidebar.php'; 

  // 2. Truy vấn lấy danh sách danh mục
  $sql = "SELECT * FROM Categories ORDER BY category_id ASC";
  $result = mysqli_query($conn, $sql);

  // 3. Đếm tổng số danh mục
  $total_sql = "SELECT COUNT(*) as total FROM Categories";
  $total_res = mysqli_query($conn, $total_sql);
  $total_data = mysqli_fetch_assoc($total_res);
  $total_count = $total_data['total'];
?>

<?php if (isset($_GET['status'])): ?>
    <div id="notification" class="fixed top-10 right-10 z-50">
        <?php if ($_GET['status'] == 'deleted'): ?>
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-600 px-8 py-4 rounded-[2rem] shadow-xl flex items-center gap-3 animate-bounce">
                <span class="material-symbols-outlined font-black">check_circle</span>
                <span class="text-xs font-black uppercase tracking-widest">Đã xóa danh mục thành công!</span>
            </div>
        <?php elseif ($_GET['status'] == 'success'): ?>
            <div class="bg-cyan-50 border border-cyan-200 text-[#004370] px-8 py-4 rounded-[2rem] shadow-xl flex items-center gap-3 animate-bounce">
                <span class="material-symbols-outlined font-black">verified</span>
                <span class="text-xs font-black uppercase tracking-widest">Thêm danh mục mới thành công!</span>
            </div>
        <?php endif; ?>
    </div>
    <script>
        setTimeout(() => {
            const notify = document.getElementById('notification');
            if (notify) {
                notify.style.opacity = '0';
                notify.style.transition = 'all 0.5s ease';
                setTimeout(() => notify.remove(), 500);
            }
        }, 3000);
    </script>
<?php endif; ?>

<div class="p-10 font-['Be_Vietnam_Pro'] bg-[#f4f7fe] min-h-screen">
    
    <div class="flex justify-between items-center mb-10">
        <div>
            <h1 class="text-3xl font-black text-[#004370] tracking-tighter uppercase">Quản lý Danh mục</h1>
            <p class="text-slate-400 text-sm font-medium mt-1">Phân loại các chủ đề bài viết trên hệ thống Việt Nam Travel.</p>
        </div>
        <div class="flex items-center gap-6">
            <div class="bg-white px-8 py-4 rounded-3xl shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="w-12 h-12 bg-orange-50 rounded-full flex items-center justify-center text-orange-500">
                    <span class="material-symbols-outlined">category</span>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tổng loại</p>
                    <h3 class="text-2xl font-black text-[#004370]"><?php echo $total_count; ?></h3>
                </div>
            </div>
            <a href="them-danh-muc.php" class="bg-[#13ecda] text-slate-900 px-8 py-4 rounded-2xl font-black flex items-center gap-3 shadow-lg shadow-cyan-400/20 hover:scale-105 transition-all">
                <span class="material-symbols-outlined font-bold">add_circle</span>
                THÊM DANH MỤC MỚI
            </a>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-10 py-8 border-b border-slate-50 flex items-center justify-between">
            <h3 class="flex items-center gap-3 text-lg font-black text-[#004370]">
                <span class="material-symbols-outlined text-orange-400">shelves</span>
                Danh sách Phân loại
            </h3>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-sm">search</span>
                <input type="text" placeholder="Tìm tên danh mục..." class="pl-10 pr-6 py-2 bg-slate-50 border-none rounded-xl text-xs font-bold text-[#004370] outline-none w-64 focus:ring-2 focus:ring-orange-100">
            </div>
        </div>

        <div class="overflow-x-auto px-6 pb-6">
            <table class="w-full">
                <thead>
                    <tr class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                        <th class="px-10 py-6 text-left w-32">Mã ID</th>
                        <th class="px-6 py-6 text-left">Tên danh mục chủ đề</th>
                        <th class="px-10 py-6 text-right w-32">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="group hover:bg-slate-50 transition-colors">
                            <td class="px-10 py-6 text-sm font-bold text-slate-300"><?php echo $row['category_id']; ?></td>
                            <td class="px-6 py-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-2 h-2 rounded-full bg-orange-400"></div>
                                    <span class="text-[15px] font-black text-[#004370]"><?php echo $row['name']; ?></span>
                                </div>
                            </td>
                            <td class="px-10 py-6 text-right flex justify-end gap-2">
    <a href="sua-danh-muc.php?id=<?php echo $row['category_id']; ?>" class="inline-flex w-10 h-10 rounded-xl items-center justify-center bg-white border border-slate-100 text-blue-500 hover:bg-blue-50 hover:text-blue-700 transition-all shadow-sm">
        <span class="material-symbols-outlined text-lg">edit</span>
    </a>
    <a href="xuly-xoa-danh-muc.php?id=<?php echo $row['category_id']; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục: <?php echo $row['name']; ?>?')" class="inline-flex w-10 h-10 rounded-xl items-center justify-center bg-white border border-slate-100 text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-sm">
        <span class="material-symbols-outlined text-lg">delete</span>
    </a>
</td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center py-20 text-slate-400 font-bold italic">
                                <span class="material-symbols-outlined text-4xl block mb-2 opacity-20">inventory_2</span>
                                Chưa có danh mục nào trong hệ thống.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="px-10 py-8 bg-slate-50/50 border-t border-slate-50 flex justify-between items-center">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
                Hiển thị <?php echo mysqli_num_rows($result); ?> danh mục
            </p>
            <div class="flex gap-2">
                <button class="w-10 h-10 rounded-xl bg-[#004370] text-white text-xs font-black shadow-lg shadow-blue-900/20">1</button>
            </div>
        </div>
    </div>
</div>