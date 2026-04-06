<?php 
 
  include '../config/db.php';
  include 'includes/header.php'; 
  include 'includes/sidebar.php';

  $id = mysqli_real_escape_string($conn, $_GET['id']);
  
  // Lấy chi tiết bài viết kèm thông tin Tác giả, Danh mục, Địa điểm
  $sql = "SELECT b.*, u.full_name, u.email, c.name as cat_name, l.name as loc_name 
          FROM Blogs b
          JOIN Users u ON b.user_id = u.user_id
          JOIN Categories c ON b.category_id = c.category_id
          JOIN Locations l ON b.location_id = l.location_id
          WHERE b.blog_id = '$id'";
          
  $result = mysqli_query($conn, $sql);
  $blog = mysqli_fetch_assoc($result);

  if (!$blog) { die("Bài viết không tồn tại!"); }
?>

<div class="p-8 font-['Be_Vietnam_Pro'] bg-[#f4f7fe] min-h-screen">
    <a href="bai-viet.php" class="flex items-center gap-2 text-slate-400 hover:text-primary transition-colors mb-6 font-bold text-sm">
        <span class="material-symbols-outlined">arrow_back</span> QUAY LẠI DANH SÁCH
    </a>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-10 border-b border-slate-50 bg-slate-50/30">
            <span class="px-4 py-1.5 rounded-full bg-cyan-100 text-cyan-600 text-[10px] font-black uppercase tracking-widest">
                <?php echo $blog['cat_name']; ?>
            </span>
            <h1 class="text-4xl font-black text-[#004370] mt-4 mb-6 leading-tight"><?php echo $blog['title']; ?></h1>
            
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center font-black text-[#004370]">
                        <?php echo mb_substr($blog['full_name'], 0, 1); ?>
                    </div>
                    <div>
                        <p class="text-sm font-black text-[#004370]"><?php echo $blog['full_name']; ?></p>
                        <p class="text-[10px] text-slate-400 font-bold"><?php echo $blog['email']; ?></p>
                    </div>
                </div>
                <div class="h-10 w-[1px] bg-slate-200"></div>
                <div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Địa điểm</p>
                    <p class="text-sm font-black text-cyan-500"><?php echo $blog['loc_name']; ?></p>
                </div>
                <div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Ngày đăng</p>
                    <p class="text-sm font-black text-slate-700"><?php echo date('d/m/Y', strtotime($blog['created_at'])); ?></p>
                </div>
            </div>
        </div>

        <div class="p-10">
            <div class="flex items-center gap-2 mb-8 p-4 bg-orange-50 rounded-2xl border border-orange-100 w-fit">
                <span class="material-symbols-outlined text-orange-500">payments</span>
                <span class="text-sm font-black text-orange-700">Chi phí dự kiến: <?php echo number_format($blog['cost_per_person']); ?> VNĐ / người</span>
            </div>

            <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed text-lg">
                <?php echo nl2br($blog['content']); ?>
            </div>
        </div>

        <div class="p-10 bg-slate-50 border-t border-slate-100 flex justify-end gap-4">
            <a href="xuly-xoa-bai-viet.php?id=<?php echo $blog['blog_id']; ?>" 
               onclick="return confirm('Bạn có chắc chắn muốn xóa bài viết này không?')"
               class="px-8 py-4 bg-red-500 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-red-200 hover:scale-105 transition-all">
                Xóa bài viết này
            </a>
        </div>
    </div>
</div>