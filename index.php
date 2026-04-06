<?php 
    session_start();
    include 'config/db.php';
    include 'includes/helpers.php';
    include 'includes/header.php';

    // ---- Lấy danh sách địa điểm & danh mục cho filter ----
    $res_locs = mysqli_query($conn, "SELECT * FROM locations ORDER BY name ASC");
    $res_cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
    $hero_location_total = $res_locs ? mysqli_num_rows($res_locs) : 0;
    $hero_category_total = $res_cats ? mysqli_num_rows($res_cats) : 0;

    // ---- Lấy tham số tìm kiếm từ URL ----
    $search_kw    = trim($_GET['kw'] ?? '');
    $search_loc   = $_GET['location'] ?? '';
    $search_cat   = $_GET['category'] ?? '';
    $search_min   = $_GET['min_cost'] ?? '';
    $search_max   = $_GET['max_cost'] ?? '';
    $sort_by      = $_GET['sort'] ?? 'newest';

    // ---- Phân trang ----
    $per_page    = 9;
    $current_page = max(1, intval($_GET['page'] ?? 1));
    $offset      = ($current_page - 1) * $per_page;

    // ---- Build điều kiện WHERE ----
    $where = ["b.privacy_status = 'PUBLIC'"];

    if (!empty($search_kw)) {
        $kw = mysqli_real_escape_string($conn, $search_kw);
        $where[] = "(b.title LIKE '%$kw%' OR b.content LIKE '%$kw%')";
    }
    if (!empty($search_loc)) {
        $loc = mysqli_real_escape_string($conn, $search_loc);
        $where[] = "b.location_id = '$loc'";
    }
    if (!empty($search_cat)) {
        $cat = mysqli_real_escape_string($conn, $search_cat);
        $where[] = "b.category_id = '$cat'";
    }
    if ($search_min !== '') {
        $min = intval($search_min);
        $where[] = "b.cost_per_person >= $min";
    }
    if ($search_max !== '') {
        $max = intval($search_max);
        $where[] = "b.cost_per_person <= $max";
    }

    $where_sql = implode(' AND ', $where);

    // ---- Sắp xếp ----
    $order_sql = match($sort_by) {
        'oldest'   => 'b.created_at ASC',
        'popular'  => 'COALESCE(fav.heart_count, 0) DESC, b.created_at DESC',
        default    => 'b.created_at DESC',
    };

    // ---- Đếm tổng để phân trang ----
    $res_count = mysqli_query($conn, "
        SELECT COUNT(DISTINCT b.blog_id) as total
        FROM blogs b
        JOIN users u ON b.user_id = u.user_id
        JOIN categories c ON b.category_id = c.category_id
        JOIN locations l ON b.location_id = l.location_id
        WHERE $where_sql
    ");
    if (!$res_count) {
        error_log('index.php count query failed: ' . mysqli_error($conn));
    }
    $total_posts = $res_count ? (mysqli_fetch_assoc($res_count)['total'] ?? 0) : 0;
    $total_pages = ceil($total_posts / $per_page);

    // ---- Query chính ----
    $sql_list = "
        SELECT
            b.*,
            u.full_name,
            u.avatar_url,
            c.name as cat_name,
            l.name as loc_name,
            cover.image_url,
            COALESCE(fav.heart_count, 0) as heart_count
        FROM blogs b
        JOIN users u ON b.user_id = u.user_id
        JOIN categories c ON b.category_id = c.category_id
        JOIN locations l ON b.location_id = l.location_id
        LEFT JOIN (
            SELECT blog_id, MAX(image_url) as image_url
            FROM blog_images
            WHERE is_cover = 1
            GROUP BY blog_id
        ) cover ON b.blog_id = cover.blog_id
        LEFT JOIN (
            SELECT
                blog_id COLLATE utf8mb4_0900_ai_ci as blog_id,
                COUNT(DISTINCT user_id) as heart_count
            FROM favorites
            GROUP BY blog_id COLLATE utf8mb4_0900_ai_ci
        ) fav ON b.blog_id = fav.blog_id
        WHERE $where_sql
        ORDER BY $order_sql
        LIMIT $per_page OFFSET $offset
    ";
    $res_list = mysqli_query($conn, $sql_list);
    if (!$res_list) {
        error_log('index.php list query failed: ' . mysqli_error($conn));
    }

    // ---- Build query string cho pagination (giữ nguyên filter) ----
    function build_query($extra = []) {
        $params = array_merge($_GET, $extra);
        unset($params['page']);
        return http_build_query(array_filter($params, fn($v) => $v !== ''));
    }
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap');

/* Đặt hình nền toàn trang & overlay mờ (Glassmorphism hiệu ứng giống login.php) */
body {
    background: url('https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=1600&q=80') no-repeat center center fixed !important;
    background-size: cover !important;
}

body::before {
    content: '';
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    /* Phủ một lớp màu xanh đen đậm sâu hơn và làm mờ khung cảnh để chữ trắng nổi bật 100% */
    background: linear-gradient(to bottom, rgba(0, 20, 40, 0.85), rgba(0, 40, 70, 0.95));
    backdrop-filter: blur(3px); /* Làm nhoè nhẹ background gắt */
    z-index: -1;
}

/* Áp dụng chữ màu trắng ngà cho khu vực Sidebar và Main content để dễ nhìn trên nền tối */
main h1, main h2, main h3, main h4, main p, main span:not(.material-symbols-outlined), main a, main label, 
aside h1, aside h2, aside h3, aside p, aside span:not(.material-symbols-outlined), aside a, aside label {
    color: #f8fafc !important;
}

/* Sidebar trong suốt tối màu để phân biệt với nội dung */
aside {
    background: rgba(0, 0, 0, 0.25) !important;
    backdrop-filter: blur(12px);
    border-right: 1px solid rgba(255, 255, 255, 0.05) !important;
}
aside a:hover, aside button:hover {
    background: rgba(255, 255, 255, 0.15) !important;
}
aside .bg-\[\#eefcfb\] {
    background: rgba(255, 255, 255, 0.2) !important;
    border-left: 3px solid #60a5fa; /* Thêm vạch xanh dương nhạt để nhấn mạnh mục đang chọn */
}

/* Thẻ form tìm kiếm, Box bài viết, Phân trang */
form.bg-white, .group.bg-white, .bg-slate-50 {
    background: rgba(255, 255, 255, 0.08) !important;
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3) !important;
}

.blog-card {
    border: 12px solid #ffffff !important;
    border-color: #ffffff !important;
    box-sizing: border-box;
}

/* Input, Select của tìm kiếm */
form input, form select, form .bg-\[\#f8fafc\] {
    background: rgba(255, 255, 255, 0.1) !important;
    color: white !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
}
form select option {
    background: #004370 !important;
    color: white !important;
}

/* Nút Lọc */
form button.bg-\[\#004370\] {
    background: rgba(255, 255, 255, 0.2) !important;
    color: white !important;
}
form button.bg-\[\#004370\]:hover {
    background: rgba(255, 255, 255, 0.3) !important;
}

/* Trạng thái danh mục / địa điểm trên thẻ blog */
.bg-white\/80 {
    background: rgba(255, 255, 255, 0.2) !important;
    backdrop-filter: blur(8px);
}

/* Phân trang trong suốt */
.gap-2.mb-16 a {
    background: rgba(255, 255, 255, 0.1) !important;
    border-color: rgba(255, 255, 255, 0.2) !important;
}
.gap-2.mb-16 a.bg-\[\#004370\] {
    background: rgba(255, 255, 255, 0.3) !important;
}

.hero-slider-shell {
    background:
        radial-gradient(circle at 14% 18%, rgba(34, 211, 238, 0.24), transparent 22%),
        radial-gradient(circle at 82% 16%, rgba(251, 191, 36, 0.18), transparent 20%),
        linear-gradient(135deg, #021220 0%, #03223a 45%, #04111f 100%);
}

.hero-slider-shell::before,
.hero-slider-shell::after {
    content: '';
    position: absolute;
    inset: 0;
    pointer-events: none;
}

.hero-slider-shell::before {
    background:
        linear-gradient(120deg, rgba(2, 12, 27, 0.92) 0%, rgba(2, 18, 34, 0.82) 28%, rgba(2, 17, 31, 0.2) 62%, rgba(2, 17, 31, 0.58) 100%),
        radial-gradient(circle at 24% 50%, rgba(14, 165, 233, 0.16), transparent 34%);
    z-index: 11;
}

.hero-slider-shell::after {
    background-image:
        linear-gradient(rgba(255, 255, 255, 0.06) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.06) 1px, transparent 1px);
    background-size: 120px 120px;
    mask-image: linear-gradient(115deg, transparent 0%, rgba(0, 0, 0, 0.88) 22%, rgba(0, 0, 0, 0.3) 72%, transparent 100%);
    opacity: 0.28;
    z-index: 12;
}

.hero-backdrop-image {
    transform: translateY(3%) scale(1.01);
    filter: saturate(1.1) contrast(1.08);
    object-position: center center;
}

.hero-3d-stage {
    position: absolute;
    inset: 0;
    z-index: 30;
    pointer-events: none;
}

.hero-3d-glow {
    position: absolute;
    right: 6%;
    top: 8%;
    width: min(38vw, 520px);
    height: min(38vw, 520px);
    border-radius: 9999px;
    background:
        radial-gradient(circle, rgba(125, 211, 252, 0.34) 0%, rgba(14, 165, 233, 0.16) 40%, transparent 72%);
    filter: blur(10px);
    opacity: 1;
    z-index: 30;
}

.hero-3d-canvas {
    position: absolute;
    inset: -4% -1% -2% auto;
    width: min(70%, 1020px);
    height: 108%;
    z-index: 31;
    pointer-events: auto;
}

.hero-3d-canvas canvas {
    width: 100% !important;
    height: 100% !important;
    display: block;
    pointer-events: auto;
    touch-action: none;
}

.hero-kicker {
    background: rgba(226, 232, 240, 0.92);
    color: #082f49 !important;
    box-shadow: 0 16px 42px rgba(15, 23, 42, 0.24);
}

.hero-title-script,
.hero-title-script span {
    font-family: 'Great Vibes', cursive !important;
    font-weight: 400 !important;
    letter-spacing: 0 !important;
    line-height: 1.05 !important;
}

.hero-left-block {
    transform: translateY(64px);
}

.hero-title-script {
    font-size: clamp(2.4rem, 6vw, 4.8rem) !important;
}

@media (max-width: 768px) {
    .hero-left-block {
        transform: translateY(66px);
    }
}

.hero-top-chip {
    color: rgba(226, 232, 240, 0.84) !important;
    border: 1px solid rgba(148, 163, 184, 0.28);
    background: rgba(15, 23, 42, 0.18);
    backdrop-filter: blur(14px);
}

.hero-copy {
    color: rgba(226, 232, 240, 0.82) !important;
}

.hero-cta-primary {
    background: linear-gradient(135deg, #67e8f9 0%, #fef08a 100%);
    color: #082f49 !important;
    box-shadow: 0 22px 44px rgba(103, 232, 249, 0.24);
}

.hero-cta-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 28px 56px rgba(103, 232, 249, 0.3);
}

.hero-cta-secondary {
    color: #f8fafc !important;
    background: rgba(15, 23, 42, 0.26);
    border: 1px solid rgba(191, 219, 254, 0.26);
    backdrop-filter: blur(14px);
}

.hero-cta-secondary:hover {
    transform: translateY(-2px);
    background: rgba(15, 23, 42, 0.38);
}

.hero-stat-card {
    background: linear-gradient(180deg, rgba(8, 47, 73, 0.58) 0%, rgba(15, 23, 42, 0.48) 100%);
    border: 1px solid rgba(148, 163, 184, 0.22);
    backdrop-filter: blur(18px);
    box-shadow: 0 24px 48px rgba(2, 6, 23, 0.16);
}

.hero-stat-label,
.hero-stat-copy {
    color: rgba(226, 232, 240, 0.8) !important;
}

.hero-stat-card strong {
    color: #f8fafc;
    display: block;
}

@media (max-width: 1024px) {
    .hero-3d-canvas {
        inset: 2% -7% -2% auto;
        width: 80%;
        height: 92%;
    }
       .hero-left-block {
        transform: translateY(66px);
    }
}

@media (max-width: 767px) {
    .hero-slider-shell::before {
        background: linear-gradient(180deg, rgba(2, 12, 27, 0.32) 0%, rgba(2, 12, 27, 0.58) 34%, rgba(2, 12, 27, 0.94) 100%);
    }

    .hero-slider-shell::after {
        mask-image: linear-gradient(180deg, transparent 0%, rgba(0, 0, 0, 0.18) 32%, rgba(0, 0, 0, 0.88) 100%);
        background-size: 72px 72px;
    }

    .hero-3d-glow {
        right: 50%;
        top: auto;
        bottom: 12%;
        transform: translateX(50%);
        width: 280px;
        height: 280px;
        opacity: 0.7;
    }

    .hero-3d-canvas {
        inset: auto -18% -8% -8%;
        width: auto;
        height: 54%;
        opacity: 0.86;
    }
}

</style>

<main class="w-full overflow-x-hidden">

        <!-- Hero Banner -->
        <section class="hero-slider-shell relative h-[100svh] min-h-[100svh] w-full overflow-hidden -mt-16 mb-8 group border-y border-white/15">
            
            <!-- Ảnh nền cố định -->
            <div class="absolute inset-0 w-full h-full bg-slate-900">
                <img class="hero-backdrop-image absolute inset-0 w-full h-full object-cover" src="assets/img/b%E1%BA%A7u%20tr%E1%BB%9Di.jpg" alt="Toan canh bau troi Viet Nam">
            </div>

            <div class="hero-3d-stage" aria-hidden="true">
                <div class="hero-3d-glow"></div>
                <div id="hero-plane-viewer" class="hero-3d-canvas"></div>
            </div>

            <!-- Nội dung Hero -->
            <div class="absolute inset-0 z-20 flex items-center px-6 py-8 md:px-12 md:py-10 lg:px-20 lg:py-12">
                <div class="hero-left-block w-full max-w-3xl lg:max-w-[52%] lg:pr-10 pointer-events-auto">
                    <h1 class="hero-title-script text-4xl md:text-5xl lg:text-6xl font-black tracking-[-0.05em] leading-[0.98] text-white drop-shadow-[0_18px_42px_rgba(0,0,0,0.36)]">
                        Bay qua Việt Nam,
                        <span class="block text-cyan-100">chọn hành trình đáng nhớ.</span>
                    </h1>
                    <p class="hero-copy mt-4 text-sm md:text-base lg:text-lg font-medium leading-relaxed max-w-xl">
Mỗi chuyến đi là một câu chuyện. Khám phá vẻ đẹp Việt Nam theo cách của riêng bạn.                    </p>

                    <div class="flex flex-wrap gap-3 mt-8 pointer-events-auto">
                        <a href="explore.php" class="hero-cta-primary inline-flex items-center gap-2 px-6 py-3 rounded-2xl text-sm font-black uppercase tracking-[0.18em] transition-all duration-300">
                            <span class="material-symbols-outlined text-[18px]">travel_explore</span>
                            Khám Phá Ngay
                        </a>
                    </div>
                </div>

            </div>
        </section>

        <div class="px-6 md:px-12 lg:px-20 pb-8">

        <!-- === QUICK DESTINATION CHIPS === -->
        <div class="flex flex-wrap gap-3 mb-8" id="quick-destinations">
            <span class="text-xs font-black text-white/60 uppercase tracking-widest self-center mr-2">Khám phá nhanh:</span>
            <?php
            $quick_destinations = [
                ['label' => '✈️ Đà Lạt',    'loc' => 'Da Lat'],
                ['label' => '🏖️ Đà Nẵng',   'loc' => 'Da Nang'],
                ['label' => '⛵ Hạ Long',    'loc' => 'Ha Long'],
                ['label' => '🌴 Phú Quốc',   'loc' => 'Phu Quoc'],
                ['label' => '🏙️ Hà Nội',    'loc' => 'Ha Noi'],
                ['label' => '🌆 Hội An',     'loc' => 'Hoi An'],
                ['label' => '🌊 Nha Trang',  'loc' => 'Nha Trang'],
                ['label' => '🏔️ Sapa',       'loc' => 'Sa Pa'],
            ];
            mysqli_data_seek($res_locs, 0);
            $all_locs = [];
            while ($l = mysqli_fetch_assoc($res_locs)) {
                $all_locs[mb_strtolower($l['name'], 'UTF-8')] = $l['location_id'];
            }
            foreach ($quick_destinations as $dest):
                $loc_id = '';
                foreach ($all_locs as $name => $id) {
                    if (str_contains($name, mb_strtolower(explode(' ', $dest['loc'])[0], 'UTF-8'))) {
                        $loc_id = $id; break;
                    }
                }
                $is_active = ($search_loc == $loc_id && !empty($loc_id));
                $chip_href = 'index.php?' . http_build_query(['location' => $loc_id, 'page' => 1]);
            ?>
            <a href="<?php echo htmlspecialchars($chip_href); ?>"
               class="px-4 py-2 rounded-full text-sm font-bold transition-all duration-200 border backdrop-blur-sm
                      <?php echo $is_active
                          ? 'bg-white text-[#004370] border-white shadow-lg scale-105'
                          : 'bg-white/10 text-white border-white/20 hover:bg-white/25 hover:border-white/40 hover:scale-105'; ?>">
                <?php echo $dest['label']; ?>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- ===== SEARCH & FILTER ===== -->
        <form method="GET" action="index.php" class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 mb-8">
            <!-- Hàng 1: Từ khoá + nút -->
            <div class="flex gap-3 mb-4">
                <div class="relative flex-1">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl">search</span>
                    <input type="text" name="kw" value="<?php echo htmlspecialchars($search_kw); ?>"
                           placeholder="Tìm kiếm bài viết..."
                           class="w-full pl-11 pr-4 py-3 bg-[#f8fafc] rounded-2xl text-sm font-medium outline-none border border-slate-100 focus:ring-2 focus:ring-[#d4e3ff]">
                </div>
                <button type="submit"
                        class="px-7 py-3 bg-[#004370] text-white text-sm font-black uppercase tracking-widest rounded-2xl hover:bg-[#003050] transition-colors flex items-center gap-2">
                    <span class="material-symbols-outlined text-base">filter_alt</span> Lọc
                </button>
                <?php if (!empty($search_kw) || !empty($search_loc) || !empty($search_cat) || $search_min !== '' || $search_max !== ''): ?>
                <a href="index.php"
                   class="px-5 py-3 bg-slate-100 text-slate-500 text-sm font-black uppercase tracking-widest rounded-2xl hover:bg-slate-200 transition-colors flex items-center gap-2">
                    <span class="material-symbols-outlined text-base">close</span> Xoá lọc
                </a>
                <?php endif; ?>
            </div>

            <!-- Hàng 2: Địa điểm + Danh mục + Khoảng giá + Sắp xếp -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <!-- Địa điểm -->
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base">location_on</span>
                    <select name="location"
                            class="w-full pl-9 pr-4 py-2.5 bg-[#f8fafc] rounded-xl text-sm font-medium outline-none border border-slate-100 focus:ring-2 focus:ring-[#d4e3ff] appearance-none">
                        <option value="">Tất cả địa điểm</option>
                        <?php
                        mysqli_data_seek($res_locs, 0);
                        while ($loc = mysqli_fetch_assoc($res_locs)):
                        ?>
                        <option value="<?php echo $loc['location_id']; ?>"
                            <?php echo ($search_loc == $loc['location_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($loc['name']); ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Danh mục -->
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base">category</span>
                    <select name="category"
                            class="w-full pl-9 pr-4 py-2.5 bg-[#f8fafc] rounded-xl text-sm font-medium outline-none border border-slate-100 focus:ring-2 focus:ring-[#d4e3ff] appearance-none">
                        <option value="">Tất cả danh mục</option>
                        <?php
                        mysqli_data_seek($res_cats, 0);
                        while ($cat = mysqli_fetch_assoc($res_cats)):
                        ?>
                        <option value="<?php echo $cat['category_id']; ?>"
                            <?php echo ($search_cat == $cat['category_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Khoảng giá -->
                <div class="flex gap-2 items-center">
                    <div class="relative flex-1">
                        <input type="number" name="min_cost" value="<?php echo htmlspecialchars($search_min); ?>"
                               placeholder="Chi phí từ"
                               class="w-full px-3 py-2.5 bg-[#f8fafc] rounded-xl text-sm font-medium outline-none border border-slate-100 focus:ring-2 focus:ring-[#d4e3ff]">
                    </div>
                    <span class="text-slate-300 font-bold">–</span>
                    <div class="relative flex-1">
                        <input type="number" name="max_cost" value="<?php echo htmlspecialchars($search_max); ?>"
                               placeholder="đến"
                               class="w-full px-3 py-2.5 bg-[#f8fafc] rounded-xl text-sm font-medium outline-none border border-slate-100 focus:ring-2 focus:ring-[#d4e3ff]">
                    </div>
                </div>

                <!-- Sắp xếp -->
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base">sort</span>
                    <select name="sort"
                            class="w-full pl-9 pr-4 py-2.5 bg-[#f8fafc] rounded-xl text-sm font-medium outline-none border border-slate-100 focus:ring-2 focus:ring-[#d4e3ff] appearance-none">
                        <option value="newest"  <?php echo $sort_by === 'newest'  ? 'selected' : ''; ?>>Mới nhất</option>
                        <option value="oldest"  <?php echo $sort_by === 'oldest'  ? 'selected' : ''; ?>>Cũ nhất</option>
                        <option value="popular" <?php echo $sort_by === 'popular' ? 'selected' : ''; ?>>Phổ biến nhất</option>
                    </select>
                </div>
            </div>
        </form>

        <!-- Kết quả tìm kiếm -->
        <?php if (!empty($search_kw) || !empty($search_loc) || !empty($search_cat) || $search_min !== '' || $search_max !== ''): ?>
        <div class="flex items-center gap-2 mb-6">
            <span class="material-symbols-outlined text-[#004370]">info</span>
            <p class="text-sm font-bold text-slate-500">
                Tìm thấy <span class="text-[#004370] font-black"><?php echo $total_posts; ?></span> bài viết
                <?php if (!empty($search_kw)): ?>
                    cho "<span class="text-[#004370]"><?php echo htmlspecialchars($search_kw); ?></span>"
                <?php endif; ?>
            </p>
        </div>
        <?php endif; ?>

        <!-- Blog Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8 mb-10">
        <?php if ($res_list && mysqli_num_rows($res_list) > 0): ?>
            <?php while ($post = mysqli_fetch_assoc($res_list)): 
                $cover_src  = get_img_url($post['image_url']);
                $avatar_src = get_img_url($post['avatar_url'],
                    'https://ui-avatars.com/api/?name=' . urlencode($post['full_name']) . '&background=004370&color=fff'
                );
            ?>
            <a href="post-detail.php?id=<?php echo $post['blog_id']; ?>"
                    class="group blog-card bg-white rounded-none overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/10 block max-w-[340px] w-full mx-auto">
                <div class="relative aspect-square overflow-hidden bg-slate-100">
                    <?php if (!empty($cover_src)): ?>
                        <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                             src="<?php echo htmlspecialchars($cover_src); ?>" alt="">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200">
                            <span class="material-symbols-outlined text-slate-300 text-6xl">landscape</span>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($post['cost_per_person'])): ?>
                        <span class="absolute top-4 right-4 bg-dark/90 backdrop-blur-md text-slate-700 text-xs font-bold px-3 py-1.5 rounded-lg">
                            ~ <?php echo number_format($post['cost_per_person']); ?> VNĐ
                        </span>
                    <?php endif; ?>

                    <div class="absolute bottom-4 left-4 flex gap-2">
                        <span class="bg-white/80 backdrop-blur-sm text-primary text-[10px] font-bold px-2 py-0.5 rounded uppercase"><?php echo htmlspecialchars($post['cat_name']); ?></span>
                        <span class="bg-white/80 backdrop-blur-sm text-primary text-[10px] font-bold px-2 py-0.5 rounded uppercase"><?php echo htmlspecialchars($post['loc_name']); ?></span>
                    </div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-slate-800 mb-3 leading-tight group-hover:text-primary transition-colors line-clamp-2">
                        <?php echo htmlspecialchars($post['title']); ?>
                    </h3>
                    <div class="flex items-center justify-between mt-4">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 rounded-full overflow-hidden bg-slate-100 flex-shrink-0">
                                <img src="<?php echo htmlspecialchars($avatar_src); ?>" class="w-full h-full object-cover" alt="">
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-700"><?php echo htmlspecialchars($post['full_name']); ?></p>
                                <p class="text-[10px] text-slate-400"><?php echo date('d/m/Y', strtotime($post['created_at'])); ?></p>
                            </div>
                        </div>
                        <?php if (!empty($post['heart_count'])): ?>
                        <div class="flex items-center gap-1 text-red-400">
                            <span class="material-symbols-outlined text-sm" style="font-variation-settings:'FILL' 1">favorite</span>
                            <span class="text-xs font-bold"><?php echo $post['heart_count']; ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </a>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-span-3 text-center py-20 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
                <span class="material-symbols-outlined text-slate-300 text-6xl block mb-4">search_off</span>
                <p class="text-slate-400 font-bold">Không tìm thấy bài viết nào.</p>
                <a href="index.php" class="text-primary font-black underline mt-2 block">Xem tất cả bài viết</a>
            </div>
        <?php endif; ?>
        </div>

        <!-- ===== PHÂN TRANG ===== -->
        <?php if ($total_pages > 1): ?>
        <div class="flex items-center justify-center gap-2 mb-16">
            <?php
            $qs = build_query();

            // Nút Trước
            if ($current_page > 1): ?>
            <a href="?<?php echo $qs; ?>&page=<?php echo $current_page - 1; ?>"
               class="flex items-center gap-1 px-4 py-2 bg-white border border-slate-200 text-slate-500 text-sm font-bold rounded-xl hover:border-[#004370] hover:text-[#004370] transition-colors">
                <span class="material-symbols-outlined text-base">chevron_left</span> Trước
            </a>
            <?php endif; ?>

            <?php
            // Số trang
            $start = max(1, $current_page - 2);
            $end   = min($total_pages, $current_page + 2);

            if ($start > 1): ?>
                <a href="?<?php echo $qs; ?>&page=1"
                   class="px-4 py-2 bg-white border border-slate-200 text-slate-500 text-sm font-bold rounded-xl hover:border-[#004370] hover:text-[#004370] transition-colors">1</a>
                <?php if ($start > 2): ?>
                    <span class="px-2 text-slate-400 font-bold">...</span>
                <?php endif; ?>
            <?php endif; ?>

            <?php for ($p = $start; $p <= $end; $p++): ?>
            <a href="?<?php echo $qs; ?>&page=<?php echo $p; ?>"
               class="px-4 py-2 text-sm font-black rounded-xl transition-colors border
                      <?php echo $p === $current_page
                          ? 'bg-[#004370] text-white border-[#004370]'
                          : 'bg-white border-slate-200 text-slate-500 hover:border-[#004370] hover:text-[#004370]'; ?>">
                <?php echo $p; ?>
            </a>
            <?php endfor; ?>

            <?php if ($end < $total_pages): ?>
                <?php if ($end < $total_pages - 1): ?>
                    <span class="px-2 text-slate-400 font-bold">...</span>
                <?php endif; ?>
                <a href="?<?php echo $qs; ?>&page=<?php echo $total_pages; ?>"
                   class="px-4 py-2 bg-white border border-slate-200 text-slate-500 text-sm font-bold rounded-xl hover:border-[#004370] hover:text-[#004370] transition-colors"><?php echo $total_pages; ?></a>
            <?php endif; ?>

            <!-- Nút Sau -->
            <?php if ($current_page < $total_pages): ?>
            <a href="?<?php echo $qs; ?>&page=<?php echo $current_page + 1; ?>"
               class="flex items-center gap-1 px-4 py-2 bg-white border border-slate-200 text-slate-500 text-sm font-bold rounded-xl hover:border-[#004370] hover:text-[#004370] transition-colors">
                Sau <span class="material-symbols-outlined text-base">chevron_right</span>
            </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        </div>
</main>

<script type="module" src="assets/js/home-hero-3d.js?v=<?php echo filemtime(__DIR__ . '/assets/js/home-hero-3d.js'); ?>"></script>
<?php include 'includes/footer.php'; ?>
