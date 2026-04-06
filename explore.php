<?php
include 'config/db.php';
include 'includes/helpers.php';
include 'includes/header.php';

$location = trim($_GET['location'] ?? ($_GET['q'] ?? ''));
$budget = trim($_GET['budget'] ?? '');
$guide_slug = trim($_GET['guide'] ?? '');

$budget_ranges = [
    'under_1m' => [0, 1000000],
    '1m_3m' => [1000000, 3000000],
    '3m_5m' => [3000000, 5000000],
    'over_5m' => [5000000, 1000000000],
];

$budget_labels = [
    'under_1m' => 'Dưới 1 triệu',
    '1m_3m' => '1 - 3 triệu',
    '3m_5m' => '3 - 5 triệu',
    'over_5m' => 'Trên 5 triệu',
];

$region_labels = [
    'BAC' => 'Miền Bắc',
    'TRUNG' => 'Miền Trung',
    'NAM' => 'Miền Nam',
];

if (!array_key_exists($budget, $budget_ranges)) {
    $budget = '';
}

function h($text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function guide_cover($image)
{
    if (!empty($image)) {
        $raw = (string)$image;
        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }

        $clean = str_replace('..\\', '', $raw);
        $clean = str_replace('../', '', $clean);
        $clean = ltrim($clean, '/\\');

        $candidate = $clean;
        if (!str_starts_with($candidate, 'uploads/')) {
            $candidate = 'uploads/' . ltrim(str_replace('uploads/', '', $candidate), '/\\');
        }

        $absolutePath = __DIR__ . '/' . $candidate;
        if (is_file($absolutePath)) {
            return BASE_URL . $candidate;
        }
    }
    return 'https://images.unsplash.com/photo-1483683804023-6ccdb62f86ef?auto=format&fit=crop&w=1400&q=80';
}

function section_image($image)
{
    if (!empty($image)) {
        $raw = (string)$image;
        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }

        $clean = str_replace('..\\', '', $raw);
        $clean = str_replace('../', '', $clean);
        $clean = ltrim($clean, '/\\');

        $candidate = $clean;
        if (!str_starts_with($candidate, 'uploads/')) {
            $candidate = 'uploads/' . ltrim(str_replace('uploads/', '', $candidate), '/\\');
        }

        $absolutePath = __DIR__ . '/' . $candidate;
        if (is_file($absolutePath)) {
            return BASE_URL . $candidate;
        }
    }
    return '';
}

function placeholder_image($label = 'Cẩm nang du lịch')
{
    $safeLabel = htmlspecialchars((string)$label, ENT_QUOTES, 'UTF-8');
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="1400" height="900" viewBox="0 0 1400 900">'
        . '<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1">'
        . '<stop stop-color="#0b3b64" offset="0%"/><stop stop-color="#1f7aa6" offset="100%"/>'
        . '</linearGradient></defs>'
        . '<rect width="1400" height="900" fill="url(#g)"/>'
        . '<circle cx="1160" cy="150" r="210" fill="rgba(255,255,255,0.14)"/>'
        . '<circle cx="230" cy="760" r="260" fill="rgba(255,255,255,0.10)"/>'
        . '<text x="80" y="780" fill="white" font-family="Segoe UI, Arial" font-size="56" font-weight="700">'
        . $safeLabel
        . '</text></svg>';
    return 'data:image/svg+xml;base64,' . base64_encode($svg);
}

$guide_detail = null;
$guide_sections = [];
$section_images_map = [];
$guide_faqs = [];
$related_guides = [];
$per_page = 9;
$current_page = max(1, (int)($_GET['page'] ?? 1));
$total_pages = 1;

function build_explore_query(array $extra = []): string
{
    $params = array_merge($_GET, $extra);
    return http_build_query(array_filter($params, static fn($v) => $v !== '' && $v !== null));
}

if ($guide_slug !== '') {
    $safe_slug = mysqli_real_escape_string($conn, $guide_slug);
    $sql_detail = "SELECT * FROM travel_guides WHERE slug = '$safe_slug' AND status = 'PUBLISHED' LIMIT 1";
    $res_detail = mysqli_query($conn, $sql_detail);

    if ($res_detail && mysqli_num_rows($res_detail) > 0) {
        $guide_detail = mysqli_fetch_assoc($res_detail);
        $guide_id = mysqli_real_escape_string($conn, $guide_detail['guide_id']);

        $sql_sections = "SELECT section_id, section_type, heading, image_url, body, sort_order
                         FROM travel_guide_sections
                         WHERE guide_id = '$guide_id'
                         ORDER BY sort_order ASC, section_id ASC";
        $res_sections = mysqli_query($conn, $sql_sections);
        if ($res_sections) {
            while ($row = mysqli_fetch_assoc($res_sections)) {
                $guide_sections[] = $row;
            }
        }

        $sql_section_images = "SELECT si.section_id, si.image_url
                               FROM travel_guide_section_images si
                               JOIN travel_guide_sections s ON s.section_id = si.section_id
                               WHERE s.guide_id = '$guide_id'
                               ORDER BY si.sort_order ASC, si.section_image_id ASC";
        $res_section_images = mysqli_query($conn, $sql_section_images);
        if ($res_section_images) {
            while ($img = mysqli_fetch_assoc($res_section_images)) {
                $sid = (int)$img['section_id'];
                if (!isset($section_images_map[$sid])) {
                    $section_images_map[$sid] = [];
                }
                $section_images_map[$sid][] = $img['image_url'];
            }
        }

        $sql_faq = "SELECT question, answer, sort_order
                    FROM travel_guide_faqs
                    WHERE guide_id = '$guide_id'
                    ORDER BY sort_order ASC, faq_id ASC";
        $res_faq = mysqli_query($conn, $sql_faq);
        if ($res_faq) {
            while ($row = mysqli_fetch_assoc($res_faq)) {
                $guide_faqs[] = $row;
            }
        }

        $guide_region = mysqli_real_escape_string($conn, $guide_detail['region']);
        $sql_related = "SELECT guide_id, title, slug, summary, cover_image_url, province, best_time
                        FROM travel_guides
                        WHERE status = 'PUBLISHED'
                          AND guide_id <> '$guide_id'
                          AND region = '$guide_region'
                        ORDER BY updated_at DESC
                        LIMIT 4";
        $res_related = mysqli_query($conn, $sql_related);
        if ($res_related) {
            while ($row = mysqli_fetch_assoc($res_related)) {
                $related_guides[] = $row;
            }
        }
    }
}

$guides = [];
$total_results = 0;

if ($guide_detail === null) {
    $where = ["status = 'PUBLISHED'"];

    if ($location !== '') {
        $safe_location = mysqli_real_escape_string($conn, $location);
        $where[] = "(province LIKE '%$safe_location%' OR title LIKE '%$safe_location%' OR summary LIKE '%$safe_location%')";
    }

    if ($budget !== '') {
        [$min_budget, $max_budget] = $budget_ranges[$budget];
        $min_budget = (int)$min_budget;
        $max_budget = (int)$max_budget;
        $where[] = "(budget_max >= $min_budget AND budget_min <= $max_budget)";
    }

    $where_sql = implode(' AND ', $where);

    $sql_total = "SELECT COUNT(*) AS total FROM travel_guides WHERE $where_sql";
    $res_total = mysqli_query($conn, $sql_total);
    $total_results = $res_total ? (int)(mysqli_fetch_assoc($res_total)['total'] ?? 0) : 0;
    $total_pages = max(1, (int)ceil($total_results / $per_page));

    if ($current_page > $total_pages) {
        $current_page = $total_pages;
    }

    $offset = ($current_page - 1) * $per_page;

    $sql_guides = "SELECT guide_id, title, slug, summary, cover_image_url, province, region, best_time, budget_min, budget_max, updated_at
                   FROM travel_guides
                   WHERE $where_sql
                   ORDER BY updated_at DESC
                   LIMIT $per_page OFFSET $offset";
    $res_guides = mysqli_query($conn, $sql_guides);

    if ($res_guides) {
        while ($row = mysqli_fetch_assoc($res_guides)) {
            $guides[] = $row;
        }
    }
}
?>

<style>
    .explore-guide-grid .site-sync-card {
        max-width: none !important;
        width: 100% !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
</style>

<main class="pt-0 pb-24 md:pb-0 min-h-screen bg-gradient-to-b from-[#f3f8ff] via-[#f8fbff] to-white">

<?php if ($guide_detail !== null): ?>
    <section class="relative h-[100svh] w-full overflow-hidden">
        <img alt="Cover cẩm nang" class="absolute inset-0 w-full h-full object-cover" src="<?php echo h(guide_cover($guide_detail['cover_image_url'])); ?>" onerror="this.onerror=null;this.src='<?php echo h(placeholder_image('Cẩm nang du lịch')); ?>';"/>
        <div class="absolute inset-0 bg-gradient-to-t from-[#012640]/95 via-[#012640]/65 to-[#012640]/20"></div>
        <div class="relative z-10 max-w-6xl mx-auto px-6 h-[100svh] flex flex-col items-center justify-center text-center">
            <a href="explore.php" class="inline-flex w-max items-center gap-2 text-white/90 hover:text-white text-sm font-bold mb-4">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span> Quay lại danh sách cẩm nang
            </a>
            <div class="flex flex-wrap justify-center gap-2 mb-4">
                <span class="text-[11px] uppercase tracking-[0.2em] font-black bg-white/20 text-white px-3 py-1 rounded-full backdrop-blur-sm"><?php echo h($region_labels[$guide_detail['region']] ?? $guide_detail['region']); ?></span>
                <span class="text-[11px] uppercase tracking-[0.2em] font-black bg-white/20 text-white px-3 py-1 rounded-full backdrop-blur-sm"><?php echo h($guide_detail['province']); ?></span>
            </div>
            <h1 class="text-4xl lg:text-6xl font-black text-white leading-tight max-w-4xl"><?php echo h($guide_detail['title']); ?></h1>
            <p class="text-white/85 text-sm lg:text-base font-medium mt-4 max-w-3xl leading-relaxed"><?php echo h($guide_detail['summary']); ?></p>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <aside class="lg:col-span-4 space-y-4">
                <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm">
                    <h3 class="text-xs uppercase tracking-[0.2em] font-black text-[#004370] mb-4">Thông tin nhanh</h3>
                    <div class="space-y-3 text-sm font-semibold text-slate-600">
                        <div class="flex items-center justify-between gap-4">
                            <span>Thời điểm đẹp</span>
                            <span class="text-[#004370] text-right"><?php echo h($guide_detail['best_time'] ?: 'Đang cập nhật'); ?></span>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <span>Ngân sách gợi ý</span>
                            <span class="text-[#004370] text-right"><?php echo number_format((int)$guide_detail['budget_min']); ?> - <?php echo number_format((int)$guide_detail['budget_max']); ?> VND</span>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <span>Danh mục</span>
                            <span class="text-[#004370] text-right">Cẩm nang du lịch</span>
                        </div>
                    </div>
                </div>

                <div class="bg-[#004370] text-white rounded-3xl p-6 shadow-lg shadow-[#004370]/20">
                    <h3 class="font-black text-lg mb-2">Mẹo nhỏ cho bạn</h3>
                    <p class="text-sm text-white/85 leading-relaxed">Lưu cẩm nang này trước chuyến đi để tra cứu nhanh lịch trình, chi phí và các lưu ý địa phương ngay cả khi mạng yếu.</p>
                </div>
            </aside>

            <div class="lg:col-span-8 space-y-6">
                <?php if (!empty($guide_sections)): ?>
                    <?php foreach ($guide_sections as $sec): ?>
                        <article class="bg-white border border-slate-100 rounded-3xl p-7 shadow-sm">
                            <p class="text-[11px] uppercase tracking-[0.2em] font-black text-sky-600 mb-2"><?php echo h(str_replace('_', ' ', $sec['section_type'])); ?></p>
                            <h2 class="text-2xl font-black text-[#004370] mb-3"><?php echo h($sec['heading']); ?></h2>
                            <?php
                                $sectionId = (int)($sec['section_id'] ?? 0);
                                $gallery = $section_images_map[$sectionId] ?? [];
                                if (empty($gallery) && !empty($sec['image_url'])) {
                                    $gallery[] = $sec['image_url'];
                                }
                            ?>
                            <?php if (!empty($gallery)): ?>
                                <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <?php foreach ($gallery as $imgPath): ?>
                                        <?php $sec_image = section_image($imgPath); ?>
                                        <?php if ($sec_image !== ''): ?>
                                            <div class="rounded-2xl overflow-hidden border border-slate-100 bg-slate-50">
                                                <img src="<?php echo h($sec_image); ?>" alt="Ảnh minh họa <?php echo h($sec['heading']); ?>" class="w-full h-52 object-cover" onerror="this.onerror=null;this.src='<?php echo h(placeholder_image('Nội dung cẩm nang')); ?>';"/>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <p class="text-slate-600 leading-relaxed font-medium whitespace-pre-line"><?php echo h($sec['body']); ?></p>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm text-center">
                        <span class="material-symbols-outlined text-5xl text-slate-300">menu_book</span>
                        <p class="text-slate-500 font-bold mt-3">Cẩm nang này đang được cập nhật nội dung chi tiết.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-12 bg-white border border-slate-100 rounded-3xl p-7 shadow-sm">
            <h2 class="text-2xl font-black text-[#004370] mb-6">Câu hỏi thường gặp</h2>
            <?php if (!empty($guide_faqs)): ?>
                <div class="space-y-4">
                    <?php foreach ($guide_faqs as $faq): ?>
                        <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100">
                            <h3 class="font-black text-slate-700 mb-2"><?php echo h($faq['question']); ?></h3>
                            <p class="text-sm text-slate-600 font-medium leading-relaxed"><?php echo h($faq['answer']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-slate-500 font-medium">Chưa có mục hỏi đáp cho cẩm nang này.</p>
            <?php endif; ?>
        </div>

        <?php if (!empty($related_guides)): ?>
            <div class="mt-12">
                <h2 class="text-2xl font-black text-[#004370] mb-6">Cẩm nang cùng khu vực</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php foreach ($related_guides as $item): ?>
                        <a href="explore.php?guide=<?php echo urlencode($item['slug']); ?>" class="group bg-white border border-slate-100 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                            <div class="h-44 overflow-hidden">
                                <img src="<?php echo h(guide_cover($item['cover_image_url'])); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Cover cẩm nang liên quan" onerror="this.onerror=null;this.src='<?php echo h(placeholder_image('Cẩm nang liên quan')); ?>';"/>
                            </div>
                            <div class="p-5">
                                <h3 class="text-lg font-black text-[#004370] mb-2 line-clamp-2"><?php echo h($item['title']); ?></h3>
                                <p class="text-sm text-slate-500 font-medium line-clamp-2"><?php echo h($item['summary']); ?></p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </section>

<?php else: ?>
    <section class="relative h-[calc(100svh-4rem)] min-h-[620px] w-full flex items-center justify-center overflow-hidden">
        <img alt="Khám phá Việt Nam" class="absolute inset-0 w-full h-full object-cover" src="https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=1800&q=80"/>
        <div class="absolute inset-0 bg-gradient-to-r from-[#012640]/85 via-[#012640]/60 to-[#012640]/40"></div>

        <div class="relative z-20 w-full max-w-5xl px-6 text-center text-white">
            <p class="text-[11px] uppercase tracking-[0.3em] font-black mb-5">Cẩm nang du lịch Việt Nam</p>
            <h1 class="text-4xl md:text-6xl font-black leading-tight mb-6">Đọc trước khi đi<br/>để đi tự tin hơn</h1>
            <p class="text-white/80 max-w-2xl mx-auto font-medium mb-9">Tìm cẩm nang theo địa điểm và ngân sách phù hợp. Không trùng luồng bài viết cộng đồng ở trang chủ.</p>

            <form action="" method="GET" class="relative max-w-3xl mx-auto">
                <div class="bg-white/90 backdrop-blur-md rounded-[2rem] p-2 md:p-3 flex flex-col md:flex-row md:items-center gap-2 shadow-2xl">
                    <div class="flex items-center px-3 w-full md:flex-1 md:w-auto min-w-0">
                        <span class="material-symbols-outlined text-slate-400">search</span>
                        <input name="location" value="<?php echo h($location); ?>" class="w-full bg-transparent border-none focus:ring-0 px-3 text-[#1e293b] placeholder-slate-400 outline-none font-bold" placeholder="Nhập địa điểm (VD: Hà Nội, Đà Nẵng...)" type="text"/>
                    </div>

                    <div class="relative w-full md:w-auto md:shrink-0">
                        <select name="budget" class="w-full md:w-auto md:min-w-[190px] md:shrink-0 whitespace-nowrap bg-slate-100 text-slate-700 border-none rounded-2xl px-4 py-3 text-sm font-bold focus:ring-2 focus:ring-sky-200">
                            <option value="">Tất cả ngân sách</option>
                            <?php foreach ($budget_labels as $code => $label): ?>
                                <option value="<?php echo h($code); ?>" <?php echo $budget === $code ? 'selected' : ''; ?>><?php echo h($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="w-full md:w-auto md:shrink-0 whitespace-nowrap bg-[#004370] hover:bg-[#003050] text-white px-8 py-3 rounded-2xl font-black transition-colors uppercase tracking-wider text-xs">
                        Khám phá ngay
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-16">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
            <div>
                <h2 class="text-3xl font-black text-[#004370]">Kho cẩm nang du lịch</h2>
                <p class="text-slate-500 font-medium text-sm mt-2">
                    Tìm thấy <?php echo (int)$total_results; ?> cẩm nang phù hợp
                    <?php if ($location !== ''): ?>
                        với địa điểm "<?php echo h($location); ?>"
                    <?php endif; ?>
                    <?php if ($budget !== ''): ?>
                        <?php echo $location !== '' ? ' và ' : ' với '; ?>ngân sách "<?php echo h($budget_labels[$budget] ?? ''); ?>"
                    <?php endif; ?>.
                </p>
            </div>
            <a href="create-post.php" class="inline-flex items-center gap-2 text-sm font-black text-slate-500 hover:text-[#004370]">
                <span class="material-symbols-outlined text-[18px]">edit_note</span> Viết trải nghiệm cá nhân
            </a>
        </div>

        <?php if (!empty($guides)): ?>
            <div class="explore-guide-grid grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-7">
                <?php foreach ($guides as $item): ?>
                    <a href="explore.php?guide=<?php echo urlencode($item['slug']); ?>" class="group site-sync-card bg-white overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 block">
                        <div class="site-sync-media w-full overflow-hidden relative" style="aspect-ratio: 16/10;">
                            <img src="<?php echo h(guide_cover($item['cover_image_url'])); ?>" alt="Ảnh cẩm nang" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" onerror="this.onerror=null;this.src='<?php echo h(placeholder_image('Cẩm nang du lịch')); ?>';"/>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-black/20 to-transparent pointer-events-none"></div>
                            <div class="absolute left-4 bottom-4 flex gap-2">
                                <span class="bg-white/20 backdrop-blur-sm text-white text-[10px] px-2.5 py-1 rounded-full uppercase tracking-wider font-black"><?php echo h($region_labels[$item['region']] ?? $item['region']); ?></span>
                                <span class="bg-white/20 backdrop-blur-sm text-white text-[10px] px-2.5 py-1 rounded-full font-black"><?php echo h($item['province']); ?></span>
                            </div>
                        </div>

                        <div class="p-5 flex flex-col min-h-0">
                            <h3 class="text-lg font-black text-[#004370] leading-tight mb-2 overflow-hidden" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;"><?php echo h($item['title']); ?></h3>
                            <p class="text-sm text-slate-500 font-medium leading-relaxed overflow-hidden" style="display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;"><?php echo h($item['summary']); ?></p>

                            <div class="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-[11px] uppercase tracking-wider text-slate-400 font-black">Ngân sách</p>
                                    <p class="text-xs font-black text-slate-700"><?php echo number_format((int)$item['budget_min']); ?> - <?php echo number_format((int)$item['budget_max']); ?> VND</p>
                                </div>
                                <span class="material-symbols-outlined text-[#004370] bg-sky-50 p-2 rounded-full group-hover:translate-x-1 transition-transform">arrow_forward</span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if ($total_pages > 1): ?>
                <div class="mt-12 flex flex-wrap items-center justify-center gap-2">
                    <?php
                        $prev_page = max(1, $current_page - 1);
                        $next_page = min($total_pages, $current_page + 1);
                    ?>

                    <a href="explore.php?<?php echo h(build_explore_query(['page' => $prev_page])); ?>"
                       class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 text-sm font-black <?php echo $current_page <= 1 ? 'pointer-events-none opacity-40' : 'hover:bg-slate-50'; ?>">
                        Trước
                    </a>

                    <?php
                        $start_page = max(1, $current_page - 2);
                        $end_page = min($total_pages, $current_page + 2);
                        for ($p = $start_page; $p <= $end_page; $p++):
                    ?>
                        <a href="explore.php?<?php echo h(build_explore_query(['page' => $p])); ?>"
                           class="min-w-[40px] text-center px-3 py-2 rounded-xl border text-sm font-black transition-colors <?php echo $p === $current_page ? 'bg-[#004370] border-[#004370] text-white' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'; ?>">
                            <?php echo $p; ?>
                        </a>
                    <?php endfor; ?>

                    <a href="explore.php?<?php echo h(build_explore_query(['page' => $next_page])); ?>"
                       class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 text-sm font-black <?php echo $current_page >= $total_pages ? 'pointer-events-none opacity-40' : 'hover:bg-slate-50'; ?>">
                        Sau
                    </a>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="text-center py-20 bg-white rounded-[2rem] border border-slate-100 shadow-sm">
                <span class="material-symbols-outlined text-6xl text-slate-300 mb-4 block">travel_explore</span>
                <h3 class="text-xl font-black text-slate-600 uppercase tracking-widest">Chưa có cẩm nang phù hợp</h3>
                <p class="text-slate-500 mt-2 font-medium">Thử tìm kiếm với địa điểm khác hoặc đổi mức ngân sách.</p>
                <a href="explore.php" class="inline-block mt-6 bg-[#004370] text-white px-8 py-3 rounded-full font-bold hover:bg-[#003050] transition-colors">Xóa bộ lọc</a>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>

</main>
<?php include 'includes/footer.php'; ?>
