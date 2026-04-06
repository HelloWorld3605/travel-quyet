<?php 
  require_once '../includes/middlewares/admin_middleware.php';
  $admin_data = checkAdmin();
  include '../config/db.php';
  $currentPage = 'thong-ke.php'; 
  include 'includes/header.php'; 
  include 'includes/sidebar.php'; 

  // ===== KHOẢNG THỜI GIAN LỌC =====
  $date_from = $_GET['date_from'] ?? date('Y-m-01'); // Đầu tháng hiện tại
  $date_to   = $_GET['date_to']   ?? date('Y-m-d');  // Hôm nay

  // Tháng trước
  $prev_from = date('Y-m-01', strtotime('-1 month', strtotime($date_from)));
  $prev_to   = date('Y-m-t',  strtotime('-1 month', strtotime($date_from)));

  // ===== HÀM TÍNH % THAY ĐỔI =====
  function calc_pct($now, $prev) {
      if ($prev == 0) return $now > 0 ? 100 : 0;
      return round(($now - $prev) / $prev * 100, 1);
  }
  function pct_badge($pct) {
      $color = $pct >= 0 ? 'bg-emerald-50 text-emerald-500' : 'bg-red-50 text-red-500';
      $sign  = $pct >= 0 ? '+' : '';
      return "<span class=\"{$color} px-3 py-1 rounded-full text-[10px] font-black\">{$sign}{$pct}%</span>";
  }

  // ===== HÀM QUERY AN TOÀN =====
  function scalar_count($conn, $sql) {
      $res = mysqli_query($conn, $sql);
      if (!$res) return 0;
      $row = mysqli_fetch_assoc($res);
      return (int)($row['n'] ?? 0);
  }

  function has_column($conn, $table, $column) {
      $table = mysqli_real_escape_string($conn, $table);
      $column = mysqli_real_escape_string($conn, $column);
      $res = mysqli_query($conn, "SHOW COLUMNS FROM `{$table}` LIKE '{$column}'");
      if (!$res) return false;
      return mysqli_num_rows($res) > 0;
  }

  function count_between_safe($conn, $table, $from, $to, $extraWhere = '1=1') {
      $tableEsc = mysqli_real_escape_string($conn, $table);
      $fromEsc = mysqli_real_escape_string($conn, $from);
      $toEsc = mysqli_real_escape_string($conn, $to);

      if (!has_column($conn, $tableEsc, 'created_at')) {
          return 0;
      }

      $sql = "SELECT COUNT(*) as n FROM `{$tableEsc}` WHERE {$extraWhere} AND created_at BETWEEN '{$fromEsc}' AND '{$toEsc} 23:59:59'";
      return scalar_count($conn, $sql);
  }

  // ===== THỐNG KÊ BÀI VIẾT =====
    $posts_now = count_between_safe($conn, 'blogs', $date_from, $date_to, "privacy_status='PUBLIC'");
    $posts_prev = count_between_safe($conn, 'blogs', $prev_from, $prev_to, "privacy_status='PUBLIC'");
    $posts_total = scalar_count($conn, "SELECT COUNT(*) as n FROM blogs WHERE privacy_status='PUBLIC'");

  // ===== THỐNG KÊ BÌNH LUẬN =====
    $cmts_now = count_between_safe($conn, 'comments', $date_from, $date_to);
    $cmts_prev = count_between_safe($conn, 'comments', $prev_from, $prev_to);
    $cmts_total = scalar_count($conn, "SELECT COUNT(*) as n FROM comments");

  // ===== THỐNG KÊ LƯỢT THÍCH =====
    $likes_now = count_between_safe($conn, 'favorites', $date_from, $date_to);
    $likes_prev = count_between_safe($conn, 'favorites', $prev_from, $prev_to);
    $likes_total = scalar_count($conn, "SELECT COUNT(*) as n FROM favorites");

  // ===== THỐNG KÊ NGƯỜI DÙNG MỚI =====
    $users_now = count_between_safe($conn, 'users', $date_from, $date_to);
    $users_prev = count_between_safe($conn, 'users', $prev_from, $prev_to);

  // ===== TOP ĐỊA ĐIỂM =====
  $res_locs = mysqli_query($conn, "
      SELECT l.name, COUNT(b.blog_id) as post_count, COUNT(DISTINCT f.user_id) as like_count
      FROM Locations l
      LEFT JOIN blogs b ON b.location_id = l.location_id AND b.privacy_status = 'PUBLIC'
      LEFT JOIN favorites f ON f.blog_id = b.blog_id
      GROUP BY l.location_id, l.name
      ORDER BY post_count DESC
      LIMIT 6
  ");
  $top_locs = [];
    if ($res_locs) {
            while ($r = mysqli_fetch_assoc($res_locs)) $top_locs[] = $r;
    }

  // ===== PHÂN BỔ DANH MỤC =====
  $res_cats = mysqli_query($conn, "
      SELECT c.name, COUNT(b.blog_id) as post_count
      FROM Categories c
      LEFT JOIN blogs b ON b.category_id = c.category_id AND b.privacy_status = 'PUBLIC'
      GROUP BY c.category_id, c.name
      ORDER BY post_count DESC
  ");
  $cat_data = [];
    if ($res_cats) {
            while ($r = mysqli_fetch_assoc($res_cats)) $cat_data[] = $r;
    }

  // ===== BIỂU ĐỒ ĐƯỜNG: 12 tháng gần nhất =====
  $chart_labels = $chart_posts = $chart_cmts = $chart_likes = [];
  for ($i = 11; $i >= 0; $i--) {
      $m_start = date('Y-m-01', strtotime("-$i months"));
      $m_end   = date('Y-m-t',  strtotime("-$i months"));
      $m_label = date('m/Y',    strtotime("-$i months"));
      $chart_labels[] = $m_label;

      $chart_posts[] = count_between_safe($conn, 'blogs', $m_start, $m_end, "privacy_status='PUBLIC'");
      $chart_cmts[] = count_between_safe($conn, 'comments', $m_start, $m_end);
      $chart_likes[] = count_between_safe($conn, 'favorites', $m_start, $m_end);
  }

  // ===== DỮ LIỆU XUẤT EXCEL/PDF =====
  $export_locs = $top_locs; // dùng lại
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- SheetJS cho Excel -->
<script src="https://cdn.sheetjs.com/xlsx-0.20.1/package/dist/xlsx.full.min.js"></script>
<!-- jsPDF + autoTable cho PDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

<div class="p-10 font-['Be_Vietnam_Pro'] bg-[#f4f7fe] min-h-screen">

    <!-- Header -->
    <div class="flex flex-wrap justify-between items-center mb-10 gap-4">
        <div>
            <h1 class="text-3xl font-black text-[#004370] tracking-tighter">Báo Cáo & Thống Kê</h1>
            <p class="text-xs text-slate-400 font-bold mt-1">Dữ liệu thực từ hệ thống • Cập nhật realtime</p>
        </div>
        <form method="GET" class="flex items-center gap-3 bg-white p-2 rounded-2xl border border-slate-100 shadow-sm flex-wrap">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-slate-400 text-sm">calendar_today</span>
                <input type="date" name="date_from" value="<?php echo $date_from; ?>"
                       class="text-xs font-bold text-slate-500 outline-none p-2 cursor-pointer">
                <span class="text-slate-300 font-bold">→</span>
                <input type="date" name="date_to" value="<?php echo $date_to; ?>"
                       class="text-xs font-bold text-slate-500 outline-none p-2 cursor-pointer">
            </div>
            <button type="submit" class="bg-[#004370] text-white px-5 py-2.5 rounded-xl font-black text-[11px] uppercase tracking-widest hover:bg-slate-800 transition-all flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">filter_alt</span> Lọc
            </button>
            <button type="button" onclick="exportExcel()"
                    class="bg-emerald-500 text-white px-5 py-2.5 rounded-xl font-black text-[11px] uppercase tracking-widest hover:bg-emerald-600 transition-all flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">table_view</span> Excel
            </button>
            <button type="button" onclick="exportPDF()"
                    class="bg-red-500 text-white px-5 py-2.5 rounded-xl font-black text-[11px] uppercase tracking-widest hover:bg-red-600 transition-all flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">picture_as_pdf</span> PDF
            </button>
        </form>
    </div>

    <!-- ===== KPI CARDS ===== -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">
        <!-- Bài viết -->
        <div class="bg-white p-7 rounded-[2rem] shadow-sm border border-slate-100">
            <div class="flex justify-between items-start mb-4">
                <div class="w-11 h-11 bg-blue-50 rounded-2xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-[#004370]">article</span>
                </div>
                <?php echo pct_badge(calc_pct($posts_now, $posts_prev)); ?>
            </div>
            <h2 class="text-3xl font-black text-[#004370] mb-1"><?php echo number_format($posts_total); ?></h2>
            <p class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Tổng bài viết</p>
            <p class="text-[10px] text-slate-400 mt-1">Kỳ này: <span class="font-black text-slate-600">+<?php echo $posts_now; ?></span></p>
        </div>

        <!-- Bình luận -->
        <div class="bg-white p-7 rounded-[2rem] shadow-sm border border-slate-100">
            <div class="flex justify-between items-start mb-4">
                <div class="w-11 h-11 bg-purple-50 rounded-2xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-purple-500">chat_bubble</span>
                </div>
                <?php echo pct_badge(calc_pct($cmts_now, $cmts_prev)); ?>
            </div>
            <h2 class="text-3xl font-black text-[#004370] mb-1"><?php echo number_format($cmts_total); ?></h2>
            <p class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Tổng bình luận</p>
            <p class="text-[10px] text-slate-400 mt-1">Kỳ này: <span class="font-black text-slate-600">+<?php echo $cmts_now; ?></span></p>
        </div>

        <!-- Lượt thích -->
        <div class="bg-white p-7 rounded-[2rem] shadow-sm border border-slate-100">
            <div class="flex justify-between items-start mb-4">
                <div class="w-11 h-11 bg-red-50 rounded-2xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-red-400" style="font-variation-settings:'FILL' 1">favorite</span>
                </div>
                <?php echo pct_badge(calc_pct($likes_now, $likes_prev)); ?>
            </div>
            <h2 class="text-3xl font-black text-[#004370] mb-1"><?php echo number_format($likes_total); ?></h2>
            <p class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Tổng lượt thích</p>
            <p class="text-[10px] text-slate-400 mt-1">Kỳ này: <span class="font-black text-slate-600">+<?php echo $likes_now; ?></span></p>
        </div>

        <!-- Người dùng mới -->
        <div class="bg-white p-7 rounded-[2rem] shadow-sm border border-slate-100">
            <div class="flex justify-between items-start mb-4">
                <div class="w-11 h-11 bg-emerald-50 rounded-2xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-emerald-500">person_add</span>
                </div>
                <?php echo pct_badge(calc_pct($users_now, $users_prev)); ?>
            </div>
            <h2 class="text-3xl font-black text-[#004370] mb-1"><?php echo number_format($users_now); ?></h2>
            <p class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Người dùng mới</p>
            <p class="text-[10px] text-slate-400 mt-1">Tháng trước: <span class="font-black text-slate-600"><?php echo $users_prev; ?></span></p>
        </div>
    </div>

    <!-- ===== ROW 2: BIỂU ĐỒ ĐƯỜNG + TRÒN ===== -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-8">

        <!-- Biểu đồ đường -->
        <div class="lg:col-span-8 bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-black text-[#004370]">Tương Tác Theo Thời Gian (12 tháng)</h3>
                <div class="flex gap-4 text-[10px] font-black uppercase text-slate-400">
                    <span class="flex items-center gap-1.5"><span class="w-3 h-0.5 bg-[#004370] inline-block rounded"></span>Bài viết</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-0.5 bg-blue-400 inline-block rounded"></span>Bình luận</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-0.5 bg-red-400 inline-block rounded"></span>Lượt thích</span>
                </div>
            </div>
            <canvas id="lineChart" height="160"></canvas>
        </div>

        <!-- Biểu đồ tròn -->
        <div class="lg:col-span-4 bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 flex flex-col items-center">
            <h3 class="w-full text-lg font-black text-[#004370] mb-6">Phân Bổ Danh Mục</h3>
            <div class="w-full max-w-[240px]">
                <canvas id="doughnutChart"></canvas>
            </div>
        </div>
    </div>

    <!-- ===== ROW 3: TOP ĐỊA ĐIỂM ===== -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-8">

        <!-- Bar chart -->
        <div class="lg:col-span-7 bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
            <h3 class="text-lg font-black text-[#004370] mb-6">Địa Điểm Phổ Biến Nhất (Top 6)</h3>
            <canvas id="barChart" height="220"></canvas>
        </div>

        <!-- Bảng chi tiết địa điểm -->
        <div class="lg:col-span-5 bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
            <h3 class="text-lg font-black text-[#004370] mb-6">Chi Tiết Địa Điểm</h3>
            <div class="space-y-3" id="loc-table-preview">
                <?php foreach ($top_locs as $i => $loc): ?>
                <div class="flex justify-between items-center p-4 bg-[#f8fafc] rounded-2xl hover:bg-blue-50 transition-colors">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-xl bg-[#004370] text-white text-[10px] font-black flex items-center justify-center"><?php echo $i+1; ?></span>
                        <div>
                            <p class="font-black text-slate-800 text-sm"><?php echo htmlspecialchars($loc['name']); ?></p>
                            <p class="text-[10px] font-bold text-slate-400"><?php echo $loc['post_count']; ?> bài viết</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-1 text-red-400">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings:'FILL' 1">favorite</span>
                        <span class="text-xs font-black"><?php echo number_format($loc['like_count']); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

</div>

<script>
// ===== DỮ LIỆU TỪ PHP =====
const chartLabels  = <?php echo json_encode($chart_labels); ?>;
const chartPosts   = <?php echo json_encode($chart_posts); ?>;
const chartCmts    = <?php echo json_encode($chart_cmts); ?>;
const chartLikes   = <?php echo json_encode($chart_likes); ?>;
const locLabels    = <?php echo json_encode(array_column($top_locs, 'name')); ?>;
const locPosts     = <?php echo json_encode(array_column($top_locs, 'post_count')); ?>;
const catLabels    = <?php echo json_encode(array_column($cat_data, 'name')); ?>;
const catPosts     = <?php echo json_encode(array_column($cat_data, 'post_count')); ?>;
const dateFrom     = '<?php echo $date_from; ?>';
const dateTo       = '<?php echo $date_to; ?>';

const statsData = {
    posts_total:  <?php echo $posts_total; ?>,
    posts_now:    <?php echo $posts_now; ?>,
    cmts_total:   <?php echo $cmts_total; ?>,
    cmts_now:     <?php echo $cmts_now; ?>,
    likes_total:  <?php echo $likes_total; ?>,
    likes_now:    <?php echo $likes_now; ?>,
    users_now:    <?php echo $users_now; ?>,
};
const topLocs = <?php echo json_encode($top_locs); ?>;

// ===== CHART.JS CONFIG =====
Chart.defaults.font.family = "'Be Vietnam Pro', sans-serif";
Chart.defaults.font.weight = '700';

// Biểu đồ đường
new Chart(document.getElementById('lineChart'), {
    type: 'line',
    data: {
        labels: chartLabels,
        datasets: [
            {
                label: 'Bài viết', data: chartPosts,
                borderColor: '#004370', backgroundColor: 'rgba(0,67,112,0.07)',
                tension: 0.4, borderWidth: 2.5, fill: true, pointRadius: 3
            },
            {
                label: 'Bình luận', data: chartCmts,
                borderColor: '#60a5fa', backgroundColor: 'rgba(96,165,250,0.05)',
                tension: 0.4, borderWidth: 2.5, fill: true, pointRadius: 3
            },
            {
                label: 'Lượt thích', data: chartLikes,
                borderColor: '#f87171', backgroundColor: 'rgba(248,113,113,0.05)',
                tension: 0.4, borderWidth: 2.5, fill: true, pointRadius: 3
            }
        ]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 10 } } },
            y: { grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 } } }
        }
    }
});

// Biểu đồ tròn
const doughnutColors = ['#004370','#3b82f6','#60a5fa','#93c5fd','#bfdbfe','#e0f2fe','#0ea5e9','#0284c7'];
new Chart(document.getElementById('doughnutChart'), {
    type: 'doughnut',
    data: {
        labels: catLabels,
        datasets: [{
            data: catPosts,
            backgroundColor: doughnutColors.slice(0, catLabels.length),
            borderWidth: 0,
            cutout: '72%'
        }]
    },
    options: {
        plugins: {
            legend: {
                position: 'bottom',
                labels: { font: { size: 10, weight: 'bold' }, padding: 12, boxWidth: 10 }
            }
        }
    }
});

// Biểu đồ cột
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: locLabels,
        datasets: [{
            label: 'Số bài viết',
            data: locPosts,
            backgroundColor: locLabels.map((_, i) => i === 0 ? '#004370' : '#d4e3ff'),
            borderRadius: 10,
            barThickness: 36
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            y: { grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 } } },
            x: { grid: { display: false }, ticks: { font: { size: 10 } } }
        }
    }
});

// ===== XUẤT EXCEL =====
function exportExcel() {
    const wb = XLSX.utils.book_new();

    // Sheet 1: Tổng quan
    const overview = [
        ['BÁO CÁO THỐNG KÊ', '', ''],
        ['Kỳ báo cáo:', dateFrom + ' → ' + dateTo, ''],
        [''],
        ['Chỉ số', 'Tổng cộng', 'Trong kỳ'],
        ['Tổng bài viết', statsData.posts_total, statsData.posts_now],
        ['Tổng bình luận', statsData.cmts_total, statsData.cmts_now],
        ['Tổng lượt thích', statsData.likes_total, statsData.likes_now],
        ['Người dùng mới trong kỳ', statsData.users_now, ''],
    ];
    const ws1 = XLSX.utils.aoa_to_sheet(overview);
    ws1['!cols'] = [{wch:28},{wch:16},{wch:16}];
    XLSX.utils.book_append_sheet(wb, ws1, 'Tổng Quan');

    // Sheet 2: Top địa điểm
    const locRows = [['#', 'Địa điểm', 'Bài viết', 'Lượt thích']];
    topLocs.forEach((l, i) => locRows.push([i+1, l.name, l.post_count, l.like_count]));
    const ws2 = XLSX.utils.aoa_to_sheet(locRows);
    ws2['!cols'] = [{wch:5},{wch:20},{wch:12},{wch:12}];
    XLSX.utils.book_append_sheet(wb, ws2, 'Top Địa Điểm');

    // Sheet 3: Phân bổ danh mục
    const catRows = [['Danh mục', 'Số bài viết']];
    catLabels.forEach((c, i) => catRows.push([c, catPosts[i]]));
    const ws3 = XLSX.utils.aoa_to_sheet(catRows);
    ws3['!cols'] = [{wch:20},{wch:14}];
    XLSX.utils.book_append_sheet(wb, ws3, 'Danh Mục');

    // Sheet 4: Tương tác theo tháng
    const lineRows = [['Tháng', 'Bài viết mới', 'Bình luận mới', 'Lượt thích mới']];
    chartLabels.forEach((l, i) => lineRows.push([l, chartPosts[i], chartCmts[i], chartLikes[i]]));
    const ws4 = XLSX.utils.aoa_to_sheet(lineRows);
    ws4['!cols'] = [{wch:10},{wch:14},{wch:16},{wch:16}];
    XLSX.utils.book_append_sheet(wb, ws4, 'Tháng');

    XLSX.writeFile(wb, `baocao_${dateFrom}_${dateTo}.xlsx`);
}

// ===== XUẤT PDF =====
function exportPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });

    // Tiêu đề
    doc.setFontSize(18);
    doc.setTextColor(0, 67, 112);
    doc.text('BAO CAO THONG KE', 105, 18, { align: 'center' });

    doc.setFontSize(9);
    doc.setTextColor(120, 120, 120);
    doc.text('Ky bao cao: ' + dateFrom + '  ->  ' + dateTo, 105, 25, { align: 'center' });

    // KPI summary
    doc.autoTable({
        startY: 32,
        head: [['Chi so', 'Tong cong', 'Trong ky']],
        body: [
            ['Tong bai viet', statsData.posts_total, statsData.posts_now],
            ['Tong binh luan', statsData.cmts_total, statsData.cmts_now],
            ['Tong luot thich', statsData.likes_total, statsData.likes_now],
            ['Nguoi dung moi', statsData.users_now, ''],
        ],
        headStyles: { fillColor: [0, 67, 112], fontStyle: 'bold' },
        alternateRowStyles: { fillColor: [244, 247, 254] },
        styles: { fontSize: 9, cellPadding: 4 },
        columnStyles: { 0: { cellWidth: 80 }, 1: { cellWidth: 50, halign: 'center' }, 2: { cellWidth: 50, halign: 'center' } }
    });

    // Top địa điểm
    doc.setFontSize(12);
    doc.setTextColor(0, 67, 112);
    doc.text('Top Dia Diem Pho Bien', 14, doc.lastAutoTable.finalY + 12);
    doc.autoTable({
        startY: doc.lastAutoTable.finalY + 16,
        head: [['#', 'Dia diem', 'Bai viet', 'Luot thich']],
        body: topLocs.map((l, i) => [i+1, l.name, l.post_count, l.like_count]),
        headStyles: { fillColor: [0, 67, 112] },
        alternateRowStyles: { fillColor: [244, 247, 254] },
        styles: { fontSize: 9, cellPadding: 4 },
        columnStyles: { 0: { cellWidth: 12, halign: 'center' }, 2: { halign: 'center' }, 3: { halign: 'center' } }
    });

    // Phân bổ danh mục
    doc.setFontSize(12);
    doc.setTextColor(0, 67, 112);
    doc.text('Phan Bo Danh Muc', 14, doc.lastAutoTable.finalY + 12);
    doc.autoTable({
        startY: doc.lastAutoTable.finalY + 16,
        head: [['Danh muc', 'So bai viet']],
        body: catLabels.map((c, i) => [c, catPosts[i]]),
        headStyles: { fillColor: [0, 67, 112] },
        alternateRowStyles: { fillColor: [244, 247, 254] },
        styles: { fontSize: 9, cellPadding: 4 },
        columnStyles: { 1: { halign: 'center' } }
    });

    // Footer
    const pageCount = doc.internal.getNumberOfPages();
    for (let i = 1; i <= pageCount; i++) {
        doc.setPage(i);
        doc.setFontSize(8);
        doc.setTextColor(180, 180, 180);
        doc.text('Viet Nam Travel - Bao cao tu dong', 14, 290);
        doc.text(`Trang ${i}/${pageCount}`, 196, 290, { align: 'right' });
    }

    doc.save(`baocao_${dateFrom}_${dateTo}.pdf`);
}
</script>

<?php include 'includes/footer.php'; ?>