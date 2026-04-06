<?php 
    include 'config/db.php'; 
    include 'includes/header.php';

    // 1. Hứng từ khóa tìm kiếm từ thanh URL
    $keyword = isset($_GET['q']) ? mysqli_real_escape_string($conn, trim($_GET['q'])) : '';

    // 2. Câu lệnh SQL tìm kiếm
    // Tìm trong Tiêu đề bài viết HOẶC Tên địa điểm
    $sql_search = "SELECT b.*, u.full_name, u.avatar_url, c.name as cat_name, l.name as loc_name, bi.image_url as cover_img
                 FROM blogs b
                 JOIN users u ON b.user_id = u.user_id
                 JOIN categories c ON b.category_id = c.category_id
                 JOIN locations l ON b.location_id = l.location_id
                 LEFT JOIN blog_images bi ON b.blog_id = bi.blog_id AND bi.is_cover = 1
                 WHERE b.privacy_status = 'PUBLIC' 
                 AND (b.title LIKE '%$keyword%' OR l.name LIKE '%$keyword%')
                 ORDER BY b.created_at DESC";
                 
    $res_search = mysqli_query($conn, $sql_search);
    $total_results = mysqli_num_rows($res_search);
?>

<div class="bg-[#f7f9fb] min-h-screen font-['Be_Vietnam_Pro'] pb-24 pt-20">
    <div class="max-w-[1300px] mx-auto px-6 lg:px-10">
        
        <div class="mb-12 text-center">
            <h1 class="text-3xl font-black text-[#004370] tracking-tighter mb-4">
                Kết quả tìm kiếm cho: <span class="text-sky-500">"<?php echo htmlspecialchars($keyword); ?>"</span>
            </h1>
            <p class="text-slate-500 font-bold uppercase tracking-widest text-xs">
                Tìm thấy <?php echo $total_results; ?> chuyến đi phù hợp
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <?php 
            if($total_results > 0):
                while($post = mysqli_fetch_assoc($res_search)): 
                    
                    // LỚP BẢO VỆ 1: Xử lý logic PHP
                    $cover_img = $post['cover_img'] ?? '';
                    if (empty($cover_img)) {
                        // Nếu DB rỗng, lấy ảnh mặc định trên mạng
                        $cover = 'https://images.unsplash.com/photo-1524492412937-b28074a5d7da?auto=format&fit=crop&w=800&q=80';
                    } elseif (strpos($cover_img, 'http') === 0) {
                        // Nếu là link ảnh từ trang ngoài thì giữ nguyên
                        $cover = $cover_img;
                    } else {
                        // Nếu là ảnh tự up, gọt sạch đường dẫn thừa
                        $clean_cover = str_replace('../', '', $cover_img);
                        $cover = (strpos($clean_cover, 'uploads/') === 0) ? $clean_cover : 'uploads/' . $clean_cover;
                    }

                    $clean_avatar = str_replace('../', '', $post['avatar_url']);
                    $avatar = !empty($clean_avatar) ? $clean_avatar : 'assets/img/profile.png';
            ?>
            
            <a href="#" class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group flex flex-col cursor-pointer border border-slate-100">
                <div class="h-56 overflow-hidden relative">
                    <img src="<?php echo $cover; ?>" 
                         onerror="this.src='https://images.unsplash.com/photo-1524492412937-b28074a5d7da?auto=format&fit=crop&w=800&q=80'" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm text-[#004370] text-[10px] font-black px-3 py-1.5 rounded-full uppercase tracking-widest shadow-sm">
                        <?php echo htmlspecialchars($post['loc_name']); ?>
                    </div>
                </div>
                <div class="p-6 flex-1 flex flex-col">
                    <div class="flex items-center gap-2 text-sky-500 font-black text-[10px] uppercase tracking-widest mb-3">
                        <span><?php echo htmlspecialchars($post['cat_name']); ?></span>
                    </div>
                    <h3 class="text-xl font-black text-[#1e293b] mb-4 group-hover:text-sky-600 transition-colors line-clamp-2 leading-tight">
                        <?php echo htmlspecialchars($post['title']); ?>
                    </h3>
                    <div class="mt-auto flex items-center gap-3 pt-6 border-t border-slate-50">
                        <img src="<?php echo $avatar; ?>" class="w-8 h-8 rounded-full object-cover shadow-sm">
                        <div>
                            <p class="text-[11px] font-black text-[#004370] uppercase tracking-widest"><?php echo htmlspecialchars($post['full_name']); ?></p>
                            <p class="text-[10px] font-bold text-slate-400"><?php echo date('d/m/Y', strtotime($post['created_at'])); ?></p>
                        </div>
                    </div>
                </div>
            </a>

            <?php 
                endwhile; 
            else:
            ?>
                <div class="col-span-full py-20 flex flex-col items-center justify-center text-center">
                    <div class="w-24 h-24 bg-sky-50 rounded-full flex items-center justify-center mb-6">
                        <span class="material-symbols-outlined text-4xl text-sky-300">travel_explore</span>
                    </div>
                    <h3 class="text-xl font-black text-[#004370] mb-2">Không tìm thấy hành trình nào!</h3>
                    <p class="text-slate-500 text-sm max-w-md mx-auto">Chúng tôi chưa có bài viết nào về địa điểm này. Bạn hãy thử tìm kiếm với một từ khóa khác nhé.</p>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>