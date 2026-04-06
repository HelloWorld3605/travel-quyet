<?php
// Lấy danh mục từ CSDL
$res_sidebar_cats = mysqli_query($conn, "SELECT * FROM Categories ORDER BY name ASC");
$sidebar_cats = [];
while ($r = mysqli_fetch_assoc($res_sidebar_cats)) {
    $sidebar_cats[] = $r;
}

// Lấy địa điểm từ CSDL
$res_sidebar_locs = mysqli_query($conn, "SELECT * FROM Locations ORDER BY name ASC");
$sidebar_locs = [];
while ($r = mysqli_fetch_assoc($res_sidebar_locs)) {
    $sidebar_locs[] = $r;
}

// Map icon cho danh mục theo tên (fallback nếu không có icon trong CSDL)
function get_cat_icon($name) {
    $name = mb_strtolower($name, 'UTF-8');
    if (str_contains($name, 'biển') || str_contains($name, 'đảo'))  return 'waves';
    if (str_contains($name, 'vùng cao') || str_contains($name, 'núi')) return 'terrain';
    if (str_contains($name, 'phượt') || str_contains($name, 'xe'))  return 'directions_bike';
    if (str_contains($name, 'ẩm thực') || str_contains($name, 'đồ ăn')) return 'restaurant';
    if (str_contains($name, 'văn hóa') || str_contains($name, 'lịch sử')) return 'museum';
    if (str_contains($name, 'nghỉ') || str_contains($name, 'resort')) return 'spa';
    if (str_contains($name, 'rừng'))  return 'forest';
    if (str_contains($name, 'thành phố') || str_contains($name, 'đô thị')) return 'location_city';
    return 'explore'; // icon mặc định
}

// Active filter từ URL
$active_cat = $_GET['category'] ?? '';
$active_loc = $_GET['location'] ?? '';

// Số danh mục hiển thị mặc định trước khi "Xem thêm"
$cat_show = 3;
$loc_show = 4;
?>

<script>
function toggleList(id, btn) {
    const list = document.getElementById(id);
    const icon = btn.querySelector('.toggle-icon');
    const label = btn.querySelector('.toggle-label');
    if (list.classList.contains('hidden')) {
        list.classList.remove('hidden');
        icon.innerText = 'expand_less';
        if (label) label.innerText = 'Thu gọn';
    } else {
        list.classList.add('hidden');
        icon.innerText = 'expand_more';
        if (label) label.innerText = 'Tất cả';
    }
}
</script>

<aside class="hidden lg:flex flex-col h-screen sticky top-0 w-80 bg-white dark:bg-slate-950 font-['Be_Vietnam_Pro'] text-sm border-none shadow-sm z-40 overflow-y-auto no-scrollbar pb-10">

    <!-- Top space removed for cleaner look -->
    <div class="pt-8 mb-2"></div>

    <!-- ===== DANH MỤC ===== -->
    <div class="px-6 space-y-2">
        <div class="flex items-center justify-between px-4 mb-4">
            <p class="text-[10px] font-[900] uppercase tracking-[0.3em] text-slate-400">Danh Mục</p>
            <?php if (count($sidebar_cats) > $cat_show): ?>
            <button onclick="toggleList('more-categories', this)"
                    class="text-[9px] font-[900] text-[#004370] hover:text-[#13ecda] uppercase tracking-widest transition-colors flex items-center gap-1 outline-none">
                <span class="toggle-label">Tất cả</span>
                <span class="material-symbols-outlined text-[14px] toggle-icon">expand_more</span>
            </button>
            <?php endif; ?>
        </div>

        <!-- Nút "Tất cả danh mục" -->
        <a href="index.php?<?php echo http_build_query(array_merge($_GET, ['category' => '', 'page' => 1])); ?>"
           class="flex items-center space-x-5 px-6 py-3 rounded-[2rem] font-[800] text-[11px] uppercase tracking-widest transition-all
                  <?php echo empty($active_cat) ? 'bg-[#eefcfb] text-[#004370] shadow-sm' : 'text-slate-400 hover:bg-slate-50 hover:text-[#004370]'; ?>">
            <span class="material-symbols-outlined text-lg">apps</span>
            <span>Tất cả</span>
        </a>

        <?php foreach (array_slice($sidebar_cats, 0, $cat_show) as $cat): 
            $is_active = ($active_cat == $cat['category_id']);
            $icon = isset($cat['icon']) && !empty($cat['icon']) ? $cat['icon'] : get_cat_icon($cat['name']);
            $href = 'index.php?' . http_build_query(array_merge($_GET, ['category' => $cat['category_id'], 'page' => 1]));
        ?>
        <a href="<?php echo htmlspecialchars($href); ?>"
           class="flex items-center space-x-5 px-6 py-4 rounded-[2rem] font-[<?php echo $is_active ? '900' : '700'; ?>] text-[12px] uppercase tracking-widest transition-all hover:scale-105
                  <?php echo $is_active ? 'bg-[#eefcfb] text-[#004370] shadow-sm' : 'text-slate-400 hover:bg-slate-50 hover:text-[#004370]'; ?>">
            <span class="material-symbols-outlined text-lg"><?php echo htmlspecialchars($icon); ?></span>
            <span><?php echo htmlspecialchars($cat['name']); ?></span>
        </a>
        <?php endforeach; ?>

        <!-- Phần ẩn: danh mục còn lại -->
        <?php if (count($sidebar_cats) > $cat_show): ?>
        <div id="more-categories" class="hidden space-y-2 pt-1">
            <?php foreach (array_slice($sidebar_cats, $cat_show) as $cat):
                $is_active = ($active_cat == $cat['category_id']);
                $icon = isset($cat['icon']) && !empty($cat['icon']) ? $cat['icon'] : get_cat_icon($cat['name']);
                $href = 'index.php?' . http_build_query(array_merge($_GET, ['category' => $cat['category_id'], 'page' => 1]));
            ?>
            <a href="<?php echo htmlspecialchars($href); ?>"
               class="flex items-center space-x-5 px-6 py-4 rounded-[2rem] font-[<?php echo $is_active ? '900' : '700'; ?>] text-[12px] uppercase tracking-widest transition-all hover:scale-105
                      <?php echo $is_active ? 'bg-[#eefcfb] text-[#004370] shadow-sm' : 'text-slate-400 hover:bg-slate-50 hover:text-[#004370]'; ?>">
                <span class="material-symbols-outlined text-lg"><?php echo htmlspecialchars($icon); ?></span>
                <span><?php echo htmlspecialchars($cat['name']); ?></span>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Mở sẵn nếu đang filter danh mục nằm trong phần ẩn -->
        <?php if (!empty($active_cat)):
            $hidden_cat_ids = array_column(array_slice($sidebar_cats, $cat_show), 'category_id');
            if (in_array($active_cat, $hidden_cat_ids)): ?>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const el = document.getElementById('more-categories');
                    if (el) {
                        el.classList.remove('hidden');
                        const btn = document.querySelector('[onclick="toggleList(\'more-categories\', this)"]');
                        if (btn) {
                            btn.querySelector('.toggle-icon').innerText = 'expand_less';
                            const lbl = btn.querySelector('.toggle-label');
                            if (lbl) lbl.innerText = 'Thu gọn';
                        }
                    }
                });
            </script>
            <?php endif;
        endif; ?>
    </div>

    <!-- ===== ĐỊA ĐIỂM ===== -->
    <div class="px-6 pt-10 space-y-1">
        <div class="flex items-center justify-between px-4 mb-4">
            <p class="text-[10px] font-[900] uppercase tracking-[0.3em] text-slate-400">Địa Điểm</p>
            <?php if (count($sidebar_locs) > $loc_show): ?>
            <button onclick="toggleList('more-locations', this)"
                    class="text-[9px] font-[900] text-[#004370] hover:text-[#13ecda] uppercase tracking-widest transition-colors flex items-center gap-1 outline-none">
                <span class="toggle-label">Tất cả</span>
                <span class="material-symbols-outlined text-[14px] toggle-icon">expand_more</span>
            </button>
            <?php endif; ?>
        </div>

        <!-- Nút "Tất cả địa điểm" -->
        <a href="index.php?<?php echo http_build_query(array_merge($_GET, ['location' => '', 'page' => 1])); ?>"
           class="flex items-center space-x-5 px-8 py-3 font-[800] text-[13px] uppercase transition-colors group
                  <?php echo empty($active_loc) ? 'text-[#004370]' : 'text-slate-500 hover:text-[#004370]'; ?>">
            <span class="w-1.5 h-1.5 rounded-full <?php echo empty($active_loc) ? 'bg-[#004370]' : 'bg-[#13ecda] opacity-0 group-hover:opacity-100'; ?> transition-opacity"></span>
            <span>Tất cả</span>
        </a>

        <?php foreach (array_slice($sidebar_locs, 0, $loc_show) as $loc):
            $is_active = ($active_loc == $loc['location_id']);
            $href = 'index.php?' . http_build_query(array_merge($_GET, ['location' => $loc['location_id'], 'page' => 1]));
        ?>
        <a href="<?php echo htmlspecialchars($href); ?>"
           class="flex items-center space-x-5 px-8 py-3 font-[800] text-[13px] uppercase transition-colors group
                  <?php echo $is_active ? 'text-[#004370]' : 'text-slate-500 hover:text-[#004370]'; ?>">
            <span class="w-1.5 h-1.5 rounded-full <?php echo $is_active ? 'bg-[#004370]' : 'bg-[#13ecda] opacity-0 group-hover:opacity-100'; ?> transition-opacity"></span>
            <span><?php echo htmlspecialchars($loc['name']); ?></span>
        </a>
        <?php endforeach; ?>

        <!-- Phần ẩn: địa điểm còn lại -->
        <?php if (count($sidebar_locs) > $loc_show): ?>
        <div id="more-locations" class="hidden space-y-1 pt-1">
            <?php foreach (array_slice($sidebar_locs, $loc_show) as $loc):
                $is_active = ($active_loc == $loc['location_id']);
                $href = 'index.php?' . http_build_query(array_merge($_GET, ['location' => $loc['location_id'], 'page' => 1]));
            ?>
            <a href="<?php echo htmlspecialchars($href); ?>"
               class="flex items-center space-x-5 px-8 py-3 font-[800] text-[13px] uppercase transition-colors group
                      <?php echo $is_active ? 'text-[#004370]' : 'text-slate-500 hover:text-[#004370]'; ?>">
                <span class="w-1.5 h-1.5 rounded-full <?php echo $is_active ? 'bg-[#004370]' : 'bg-[#13ecda] opacity-0 group-hover:opacity-100'; ?> transition-opacity"></span>
                <span><?php echo htmlspecialchars($loc['name']); ?></span>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Mở sẵn nếu đang filter địa điểm nằm trong phần ẩn -->
        <?php if (!empty($active_loc)):
            $hidden_loc_ids = array_column(array_slice($sidebar_locs, $loc_show), 'location_id');
            if (in_array($active_loc, $hidden_loc_ids)): ?>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const el = document.getElementById('more-locations');
                    if (el) {
                        el.classList.remove('hidden');
                        const btn = document.querySelector('[onclick="toggleList(\'more-locations\', this)"]');
                        if (btn) {
                            btn.querySelector('.toggle-icon').innerText = 'expand_less';
                            const lbl = btn.querySelector('.toggle-label');
                            if (lbl) lbl.innerText = 'Thu gọn';
                        }
                    }
                });
            </script>
            <?php endif;
        endif; ?>
        <?php endif; ?>
    </div>

</aside>