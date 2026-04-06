
<?php 
  // 1. Kết nối CSDL
  include '../config/db.php'; 
  
  $currentPage = 'dia-diem.php'; 
  include 'includes/header.php'; 
  include 'includes/sidebar.php'; 

  // 2. Truy vấn lấy danh sách địa điểm từ bảng Locations
  $sql = "SELECT * FROM Locations ORDER BY location_id ASC";
  $result = mysqli_query($conn, $sql);

  // 3. Đếm tổng số địa điểm
  $total_sql = "SELECT COUNT(*) as total FROM Locations";
  $total_res = mysqli_query($conn, $total_sql);
  $total_data = mysqli_fetch_assoc($total_res);
  $total_count = $total_data['total'];
?>
<?php if (isset($_GET['status'])): ?>
    <div id="notification" class="fixed top-10 right-10 z-50 transform translate-y-0 transition-all duration-500">
        <?php if ($_GET['status'] == 'deleted'): ?>
            <div class="bg-red-50 border border-red-100 text-red-500 px-8 py-4 rounded-[2rem] shadow-2xl flex items-center gap-3">
                <span class="material-symbols-outlined font-black">delete_sweep</span>
                <span class="text-xs font-black uppercase tracking-widest">Đã xóa địa điểm thành công!</span>
            </div>
        <?php elseif ($_GET['status'] == 'success'): ?>
            <div class="bg-[#13ecda]/10 border border-[#13ecda]/20 text-[#004370] px-8 py-4 rounded-[2rem] shadow-2xl flex items-center gap-3">
                <span class="material-symbols-outlined font-black text-[#13ecda]">add_location_alt</span>
                <span class="text-xs font-black uppercase tracking-widest">Thêm địa điểm mới thành công!</span>
            </div>
        <?php elseif ($_GET['status'] == 'updated'): ?>
            <div class="bg-blue-50 border border-blue-100 text-blue-600 px-8 py-4 rounded-[2rem] shadow-2xl flex items-center gap-3">
                <span class="material-symbols-outlined font-black">edit_location</span>
                <span class="text-xs font-black uppercase tracking-widest">Cập nhật thông tin thành công!</span>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Hiệu ứng biến mất sau 3 giây
        setTimeout(() => {
            const notify = document.getElementById('notification');
            if (notify) {
                notify.style.opacity = '0';
                notify.style.transform = 'translateY(-20px)';
                setTimeout(() => notify.remove(), 500);
            }
        }, 3000);
    </script>
<?php endif; ?>
<div class="p-10 font-['Be_Vietnam_Pro'] bg-[#f4f7fe] min-h-screen">
    
    <div class="flex justify-between items-center mb-10">
        <div>
            <h1 class="text-3xl font-black text-[#004370] tracking-tighter">Quản lý Địa điểm</h1>
            <p class="text-slate-400 text-sm font-medium mt-1">Quản lý danh sách các địa danh trên toàn lãnh thổ Việt Nam.</p>
        </div>
        <div class="flex items-center gap-6">
            <div class="bg-white px-8 py-4 rounded-3xl shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center text-[#004370]">
                    <span class="material-symbols-outlined">map</span>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tổng địa điểm</p>
                    <h3 class="text-2xl font-black text-[#004370]"><?php echo $total_count; ?></h3>
                </div>
            </div>
            <a href="them-dia-diem.php" class="bg-[#13ecda] text-slate-900 px-8 py-4 rounded-2xl font-black flex items-center gap-3 shadow-lg shadow-cyan-400/20 hover:scale-105 transition-all">
                <span class="material-symbols-outlined font-bold">add_location_alt</span>
                THÊM ĐỊA ĐIỂM MỚI
            </a>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-10 py-8 border-b border-slate-50 flex items-center justify-between">
            <h3 class="flex items-center gap-3 text-lg font-black text-[#004370]">
                <span class="material-symbols-outlined text-blue-500">list_alt</span>
                Danh sách Địa điểm
            </h3>
            <div class="flex items-center gap-3">
                <button class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 hover:text-[#004370] transition-colors">
                    <span class="material-symbols-outlined">filter_list</span>
                </button>
                <button class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 hover:text-[#004370] transition-colors">
                    <span class="material-symbols-outlined">download</span>
                </button>
            </div>
        </div>

        <div class="overflow-x-auto px-6 pb-6">
            <table class="w-full">
                <thead>
    <tr class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
        <th class="px-6 py-6 text-left w-20">ID</th>
        <th class="px-6 py-6 text-left">Tên địa điểm</th>
        <th class="px-6 py-6 text-center">Trạng thái</th>
        <th class="px-6 py-6 text-right">Thao tác</th>
    </tr>
</thead>
                <tbody class="divide-y divide-slate-50">
    <?php 
    if(mysqli_num_rows($result) > 0):
        while($row = mysqli_fetch_assoc($result)): 
    ?>
    <tr class="group hover:bg-slate-50/50 transition-colors">
        <td class="px-6 py-6 text-sm font-bold text-slate-300">
            #<?php echo $row['location_id']; ?>
        </td>
        
        <td class="px-6 py-6">
            <span class="text-[15px] font-black text-[#004370]"><?php echo $row['name']; ?></span>
        </td>
        
        <td class="px-6 py-6 text-center">
    <?php if($row['is_active'] == 1): ?>
        <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-500">
            Hoạt động
        </span>
    <?php else: ?>
        <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-slate-100 text-slate-400">
            Tạm dừng
        </span>
    <?php endif; ?>
</td>
        
        <td class="px-6 py-6 text-right">
            <div class="flex justify-end gap-3">
                <a href="sua-dia-diem.php?id=<?php echo $row['location_id']; ?>" class="w-9 h-9 rounded-xl flex items-center justify-center border border-slate-100 text-blue-500 hover:bg-blue-500 hover:text-white transition-all">
                    <span class="material-symbols-outlined text-lg">edit</span>
                </a>
                <a href="xuly-xoa-dia-diem.php?id=<?php echo $row['location_id']; ?>" onclick="return confirm('Xóa <?php echo $row['name']; ?>?')" class="w-9 h-9 rounded-xl flex items-center justify-center border border-slate-100 text-red-500 hover:bg-red-500 hover:text-white transition-all">
                    <span class="material-symbols-outlined text-lg">delete</span>
                </a>
            </div>
        </td>
    </tr>
    <?php 
        endwhile; 
    else: 
    ?>
        <tr>
            <td colspan="4" class="py-20 text-center text-slate-400 font-bold italic">Danh sách đang trống.</td>
        </tr>
    <?php endif; ?>
</tbody>
            </table>
        </div>

        <div class="px-10 py-8 bg-slate-50/50 border-t border-slate-50 flex justify-between items-center">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Hiển thị <?php echo mysqli_num_rows($result); ?> địa điểm</p>
            <div class="flex gap-2">
                <button class="w-10 h-10 rounded-xl bg-[#004370] text-white text-xs font-black shadow-lg shadow-blue-900/20">1</button>
            </div>
        </div>
    </div>
</div>