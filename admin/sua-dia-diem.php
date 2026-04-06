<?php 
  require_once '../config/db.php'; 
  $currentPage = 'dia-diem.php'; 
  include 'includes/header.php'; 
  include 'includes/sidebar.php'; 

  if (isset($_GET['id'])) {
      $id = mysqli_real_escape_string($conn, $_GET['id']);
      $sql = "SELECT * FROM Locations WHERE location_id = '$id'";
      $result = mysqli_query($conn, $sql);
      $row = mysqli_fetch_assoc($result);

      if (!$row) { die("Không tìm thấy địa điểm!"); }
  } else {
      header("Location: dia-diem.php");
      exit();
  }
?>

<div class="p-10 font-['Be_Vietnam_Pro'] bg-[#f4f7fe] min-h-screen">
    <div class="mb-10">
        <a href="dia-diem.php" class="flex items-center gap-2 text-slate-400 hover:text-[#004370] transition-colors mb-4 group text-xs font-black uppercase tracking-widest">
            <span class="material-symbols-outlined text-lg group-hover:-translate-x-1 transition-transform">arrow_back</span>
            Quay lại danh sách
        </a>
        <h1 class="text-3xl font-black text-[#004370] tracking-tighter uppercase">Chỉnh sửa địa điểm</h1>
        <p class="text-slate-400 text-sm font-medium mt-1">Cập nhật thông tin cho địa danh #<?php echo $id; ?>.</p>
    </div>

    <form action="xuly-sua-dia-diem.php" method="POST">
        <input type="hidden" name="location_id" value="<?php echo $id; ?>">

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-10 max-w-4xl mx-auto">
            <h3 class="flex items-center gap-3 text-sm font-black text-[#004370] uppercase tracking-[0.2em] mb-10 pb-4 border-b border-slate-50">
                <span class="material-symbols-outlined text-[#13ecda]">edit_location_alt</span>
                Thông tin chỉnh sửa
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Tên địa điểm *</label>
                    <input type="text" name="name" required value="<?php echo $row['name']; ?>" 
                           class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-cyan-100 transition-all">
                </div>

                <div>
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-2">Trạng thái hoạt động</label>
                    <select name="is_active" class="w-full bg-[#f8fafc] border border-slate-100 rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none cursor-pointer focus:ring-2 focus:ring-cyan-100">
                        <option value="1" <?php echo ($row['is_active'] == 1) ? 'selected' : ''; ?>>Hoạt động</option>
                        <option value="0" <?php echo ($row['is_active'] == 0) ? 'selected' : ''; ?>>Tạm dừng</option>
                    </select>
                </div>
            </div>

            <div class="mt-10 pt-8 border-t border-slate-50 flex justify-end items-center gap-6">
                <a href="dia-diem.php" class="text-[11px] font-black text-slate-400 hover:text-red-500 transition-colors uppercase tracking-widest">Hủy thay đổi</a>
                <button type="submit" class="bg-[#004370] text-white px-10 py-4 rounded-2xl font-black text-xs uppercase tracking-widest flex items-center gap-3 shadow-xl hover:bg-slate-800 transition-all">
                    <span class="material-symbols-outlined">update</span>
                    CẬP NHẬT NGAY
                </button>
            </div>
        </div>
    </form>
</div>