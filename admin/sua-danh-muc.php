<?php 
  include '../config/db.php'; 
  $currentPage = 'danh-muc.php'; 
  include 'includes/header.php'; 
  include 'includes/sidebar.php'; 

  // Lấy ID từ URL
  if (!isset($_GET['id'])) {
      header("Location: danh-muc.php");
      exit();
  }

  $id = mysqli_real_escape_string($conn, $_GET['id']);
  $query = mysqli_query($conn, "SELECT * FROM Categories WHERE category_id = '$id'");
  
  if (mysqli_num_rows($query) == 0) {
      echo "<script>alert('Không tìm thấy danh mục!'); window.location.href='danh-muc.php';</script>";
      exit();
  }
  
  $category = mysqli_fetch_assoc($query);
?>

<div class="p-10 font-['Be_Vietnam_Pro'] bg-[#f4f7fe] min-h-screen">
    <div class="mb-10">
        <h1 class="text-3xl font-black text-[#004370] tracking-tighter uppercase mb-2">Chỉnh Sửa Danh Mục</h1>
        <a href="danh-muc.php" class="text-slate-400 text-sm font-bold flex items-center gap-2 hover:text-[#004370] transition-colors w-max">
            <span class="material-symbols-outlined text-lg">arrow_back</span> Quay lại danh sách
        </a>
    </div>

    <div class="bg-white max-w-2xl rounded-[2.5rem] shadow-sm border border-slate-100 p-10">
        
        <?php if(isset($_GET['error'])): ?>
            <div class="bg-red-50 text-red-500 p-4 rounded-2xl text-sm font-bold mb-6 flex items-center gap-2">
                <span class="material-symbols-outlined">error</span> 
                <?php 
                    if($_GET['error'] == 'empty') echo "Vui lòng nhập tên danh mục!";
                    elseif($_GET['error'] == 'exists') echo "Tên danh mục này đã bị trùng với danh mục khác!";
                ?>
            </div>
        <?php endif; ?>

        <form action="xuly-sua-danh-muc.php" method="POST" class="space-y-6">
            
            <input type="hidden" name="category_id" value="<?php echo $category['category_id']; ?>">

            <div>
                <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Mã Danh Mục (Không thể đổi)</label>
                <input type="text" value="<?php echo $category['category_id']; ?>" disabled 
                       class="w-full bg-slate-100 border-none rounded-2xl py-4 px-5 text-sm font-bold text-slate-400 cursor-not-allowed">
            </div>

            <div>
                <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Tên danh mục chủ đề</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-5 top-1/2 -translate-y-1/2 text-blue-500">edit_square</span>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required 
                           class="w-full bg-[#f2f4f6] border-none rounded-2xl py-4 pl-14 pr-6 text-sm font-black text-[#004370] focus:ring-2 focus:ring-blue-100 outline-none transition-all">
                </div>
            </div>
            
            <button type="submit" class="w-full bg-[#004370] text-white py-4 rounded-2xl font-black flex justify-center items-center gap-3 shadow-lg shadow-[#004370]/20 hover:bg-slate-800 transition-colors uppercase tracking-widest mt-4">
                <span class="material-symbols-outlined">update</span> Cập nhật danh mục
            </button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>