<?php 
    include 'config/db.php'; 
    include 'includes/header.php';

    // 1. KHỞI TẠO BIẾN TÌM KIẾM
    $search_condition = "";
    $keyword = "";

    // 2. BẮT TỪ KHÓA TỪ FORM (Nếu người dùng có bấm tìm kiếm)
    if (isset($_GET['q']) && trim($_GET['q']) !== '') {
        $keyword = mysqli_real_escape_string($conn, trim($_GET['q']));
        // Tìm trong Tiêu đề HOẶC Tên địa điểm
        $search_condition = " AND (b.title LIKE '%$keyword%' OR l.name LIKE '%$keyword%') ";
    }

    // 3. LẤY DANH SÁCH BÀI VIẾT (Áp dụng bộ lọc nếu có)
    $sql_list = "SELECT b.*, u.full_name, u.avatar_url, c.name as cat_name, l.name as loc_name, bi.image_url as cover_img
                 FROM blogs b
                 JOIN users u ON b.user_id = u.user_id
                 JOIN categories c ON b.category_id = c.category_id
                 JOIN locations l ON b.location_id = l.location_id
                 LEFT JOIN blog_images bi ON b.blog_id = bi.blog_id AND bi.is_cover = 1
                 WHERE b.privacy_status = 'PUBLIC' 
                 $search_condition
                 ORDER BY b.created_at DESC"; 
    
    // Nếu KHÔNG tìm kiếm thì mới giới hạn lấy 4 bài mới nhất cho gọn trang chủ
    // Nếu CÓ tìm kiếm thì bỏ LIMIT để hiển thị toàn bộ kết quả phù hợp
    if (empty($keyword)) {
        $sql_list .= " LIMIT 4";
    }

    $res_list = mysqli_query($conn, $sql_list);
    $total_results = mysqli_num_rows($res_list);
?>

<main class="pt-16 pb-24 md:pb-0">

<?php if (empty($keyword)): ?>
<section class="relative h-[550px] lg:h-[600px] w-full flex items-center justify-center overflow-hidden mt-2">
    <div class="absolute inset-0 bg-[#004370]/20 z-10"></div>
    <img alt="Vịnh Hạ Long" class="absolute inset-0 w-full h-full object-cover" src="https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=1600&q=80"/>
    <div class="relative z-20 w-full max-w-4xl px-6 text-center">
        <h1 class="text-4xl md:text-6xl font-black text-white mb-8 tracking-tight leading-tight">
            Tìm kiếm cảm hứng<br/>cho chuyến đi kế tiếp
        </h1>
        
        <form action="" method="GET" class="relative max-w-2xl mx-auto group">
            <div class="absolute inset-0 bg-white/10 backdrop-blur-xl rounded-full scale-105 opacity-0 group-focus-within:opacity-100 transition-all"></div>
            <div class="relative bg-white/90 backdrop-blur-md rounded-full p-2 flex items-center shadow-2xl">
                <span class="material-symbols-outlined ml-4 text-slate-400">search</span>
                <input name="q" value="<?php echo htmlspecialchars($keyword); ?>" class="w-full bg-transparent border-none focus:ring-0 px-4 text-[#1e293b] placeholder-slate-400 outline-none font-bold" placeholder="Bạn muốn đi đâu ở Việt Nam? (VD: Hà Nội, Đà Lạt...)" type="text" required/>
                <button type="submit" class="bg-[#004370] hover:bg-[#003050] text-white px-8 py-3 rounded-full font-bold transition-all transform active:scale-95">
                    Tìm kiếm
                </button>
            </div>
        </form>
    </div>
</section>

<section class="max-w-7xl mx-auto px-6 py-24">
    <div class="flex justify-between items-end mb-12">
        <div>
            <h2 class="text-3xl font-black text-[#004370] mb-2">Hành trình ba miền</h2>
            <p class="text-slate-500 font-medium text-sm">Khám phá vẻ đẹp đặc trưng từ Bắc chí Nam</p>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 h-auto md:h-[500px]">
        <div class="md:col-span-8 group relative overflow-hidden rounded-3xl shadow-sm cursor-pointer">
            <img alt="Miền Bắc" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://picsum.photos/seed/mienbac/1200/800"/>
            <div class="absolute inset-0 bg-gradient-to-t from-[#004370]/90 via-transparent to-transparent"></div>
            <div class="absolute bottom-8 left-8">
                <span class="bg-white/20 backdrop-blur-md text-white text-xs px-3 py-1 rounded-full uppercase tracking-widest font-bold mb-3 inline-block">Mù Cang Chải</span>
                <h3 class="text-4xl font-black text-white">Miền Bắc</h3>
                <p class="text-white/80 mt-2 max-w-md text-sm">Vẻ đẹp hùng vĩ của những cung đường đèo và ruộng bậc thang mùa lúa chín.</p>
            </div>
        </div>
        <div class="md:col-span-4 grid grid-rows-2 gap-6">
            <div class="group relative overflow-hidden rounded-3xl shadow-sm cursor-pointer">
                <img alt="Miền Trung" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://picsum.photos/seed/mientrung/800/600"/>
                <div class="absolute inset-0 bg-gradient-to-t from-[#004370]/90 via-transparent to-transparent"></div>
                <div class="absolute bottom-6 left-6">
                    <h3 class="text-2xl font-black text-white">Miền Trung</h3>
                    <p class="text-white/80 text-xs mt-1">Di sản văn hóa và những bờ biển xanh ngắt.</p>
                </div>
            </div>
            <div class="group relative overflow-hidden rounded-3xl shadow-sm cursor-pointer">
                <img alt="Miền Nam" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://picsum.photos/seed/miennam/800/600"/>
                <div class="absolute inset-0 bg-gradient-to-t from-[#004370]/90 via-transparent to-transparent"></div>
                <div class="absolute bottom-6 left-6">
                    <h3 class="text-2xl font-black text-white">Miền Nam</h3>
                    <p class="text-white/80 text-xs mt-1">Sông nước hữu tình và nhịp sống đô thị sôi động.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; // Kết thúc ẩn Hero Section ?>

<section class="max-w-7xl mx-auto px-6 <?php echo empty($keyword) ? 'py-12' : 'py-24'; ?>">
    
    <?php if (!empty($keyword)): ?>
        <form action="" method="GET" class="relative max-w-3xl mx-auto mb-12">
            <div class="relative bg-white border border-slate-200 rounded-full p-2 flex items-center shadow-sm hover:shadow-md transition-shadow">
                <span class="material-symbols-outlined ml-4 text-slate-400">search</span>
                <input name="q" value="<?php echo htmlspecialchars($keyword); ?>" class="w-full bg-transparent border-none focus:ring-0 px-4 text-[#1e293b] placeholder-slate-400 outline-none font-bold" placeholder="Tìm kiếm địa điểm, bài viết..." type="text" required/>
                <button type="submit" class="bg-[#004370] text-white px-8 py-3 rounded-full font-bold hover:bg-[#003050] transition-colors">
                    Tìm kiếm
                </button>
            </div>
        </form>

        <div class="mb-12 text-center">
            <h2 class="text-3xl font-black text-[#1e293b]">
                Kết quả tìm kiếm cho: "<span class="text-[#004370]"><?php echo htmlspecialchars($keyword); ?></span>"
            </h2>
            <p class="text-slate-500 font-medium text-sm mt-2">Tìm thấy <?php echo $total_results; ?> bài viết trải nghiệm</p>
        </div>
    <?php else: ?>
        <h2 class="text-3xl font-black text-[#004370] mb-12">Bài viết mới nhất</h2>
    <?php endif; ?>


    <div class="space-y-16">
        <?php 
        $count = 0;
        if($total_results > 0):
            while($post = mysqli_fetch_assoc($res_list)): 
                
                // Thuật toán đổi chiều: Bài chẵn ảnh trái, bài lẻ ảnh phải
                $flex_class = ($count % 2 != 0) ? 'md:flex-row-reverse' : 'md:flex-row';
                $arrow_icon = ($count % 2 != 0) ? 'arrow_back' : 'arrow_forward';
                $hover_arrow = ($count % 2 != 0) ? 'group-hover:-translate-x-2' : 'group-hover:translate-x-2';
                
                // Xử lý đường dẫn ảnh
                $clean_cover = str_replace('../', '', $post['cover_img']);
                if (!empty($clean_cover)) {
                    $cover = (strpos($clean_cover, 'uploads/') === 0) ? $clean_cover : 'uploads/' . $clean_cover;
                } else {
                    $cover = 'assets/img/default.jpg';
                }
                
                $clean_avatar = str_replace('../', '', $post['avatar_url']);
                // Dùng API tạo avatar ngẫu nhiên theo tên nếu không có avatar
                if (empty($clean_avatar)) {
                    $avatar = 'https://ui-avatars.com/api/?name=' . urlencode($post['full_name']) . '&background=004370&color=fff';
                } else {
                    $avatar = $clean_avatar;
                }
                
                // Tính thời gian đọc
                $word_count = str_word_count(strip_tags($post['content']));
                $read_time = max(1, ceil($word_count / 200)); 

                $short_desc = mb_substr(strip_tags($post['content']), 0, 150) . '...';
        ?>

        <a href="post-detail.php?id=<?php echo $post['blog_id']; ?>" class="flex flex-col <?php echo $flex_class; ?> gap-10 items-center group cursor-pointer block">
            <div class="w-full md:w-1/2 aspect-video overflow-hidden rounded-2xl relative shadow-sm">
                <img alt="Cover" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105" src="<?php echo $cover; ?>"/>
                
                <?php if ($count == 0 && empty($keyword)): ?>
                <div class="absolute top-4 right-4 bg-sky-500 text-white text-[10px] uppercase tracking-widest font-black px-4 py-1.5 rounded-full shadow-md">
                    Mới nhất
                </div>
                <?php endif; ?>
            </div>
            
            <div class="w-full md:w-1/2">
                <div class="flex items-center gap-3 text-sky-600 font-black text-[10px] uppercase tracking-widest mb-4">
                    <span><?php echo htmlspecialchars($post['cat_name']); ?></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">location_on</span> <?php echo htmlspecialchars($post['loc_name']); ?></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                    <span><?php echo $read_time; ?> Phút Đọc</span>
                </div>
                
                <h3 class="text-3xl font-black text-[#004370] mb-4 group-hover:text-sky-600 transition-colors leading-tight">
                    <?php echo htmlspecialchars($post['title']); ?>
                </h3>
                
                <p class="text-slate-500 text-sm mb-8 leading-relaxed font-medium">
                    <?php echo $short_desc; ?>
                </p>
                
                <div class="flex items-center justify-between pt-6 border-t border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-slate-100 border border-slate-200 overflow-hidden shadow-sm">
                            <img alt="Author" class="w-full h-full object-cover" src="<?php echo $avatar; ?>"/>
                        </div>
                        <div>
                            <p class="text-xs font-black text-[#004370] uppercase tracking-widest"><?php echo htmlspecialchars($post['full_name']); ?></p>
                            <p class="text-[10px] font-bold text-slate-400"><?php echo date('d/m/Y', strtotime($post['created_at'])); ?></p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-[#004370] <?php echo $hover_arrow; ?> transition-transform bg-sky-50 p-2 rounded-full"><?php echo $arrow_icon; ?></span>
                </div>
            </div>
        </a>

        <?php 
            $count++;
            endwhile; 
        else:
        ?>
            <div class="text-center py-24 bg-slate-50 rounded-[3rem] border border-slate-100 shadow-sm w-full mt-8">
                <span class="material-symbols-outlined text-6xl text-slate-300 mb-4 block">travel_explore</span>
                <h3 class="text-xl font-black text-slate-600 uppercase tracking-widest">Không tìm thấy hành trình nào!</h3>
                <p class="text-slate-500 mt-2 font-medium">Rất tiếc, chưa có bài viết nào liên quan đến "<?php echo htmlspecialchars($keyword); ?>".<br>Thử tìm kiếm với một từ khóa khác nhé.</p>
                <a href="kham-pha.php" class="inline-block mt-6 bg-[#004370] text-white px-8 py-3 rounded-full font-bold hover:bg-[#003050] transition-colors">Quay lại danh sách</a>
            </div>
        <?php endif; ?>

    </div>
</section>

</main>
<?php include 'includes/footer.php'; ?>