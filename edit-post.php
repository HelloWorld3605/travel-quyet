<?php
session_start();
include 'config/db.php';
include 'includes/helpers.php';
include 'includes/middlewares/auth_middleware.php';
checkAuth();
include 'includes/header.php';

$blog_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';
$u_id = $_SESSION['user_id'];

$res = mysqli_query($conn, "SELECT * FROM Blogs WHERE blog_id = '$blog_id' AND user_id = '$u_id'");
$post = mysqli_fetch_assoc($res);
if (!$post) { echo "<script>alert('Bạn không có quyền chỉnh sửa bài này!'); window.location.href='profile.php';</script>"; exit(); }

$query_cate = mysqli_query($conn, "SELECT * FROM Categories ORDER BY name ASC");

// Lấy ảnh bìa hiện tại
$res_cover = mysqli_query($conn, "SELECT image_url FROM blog_images WHERE blog_id = '$blog_id' AND is_cover = 1 LIMIT 1");
$cover = mysqli_fetch_assoc($res_cover);
$current_cover = get_img_url($cover['image_url'] ?? '');
?>

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<style>
    .ck-editor__editable_inline { min-height: 350px !important; border-bottom-left-radius: 1.5rem !important; border-bottom-right-radius: 1.5rem !important; padding: 2rem !important; }
    .ck-toolbar { border-top-left-radius: 1.5rem !important; border-top-right-radius: 1.5rem !important; background: #f8fafc !important; border: 1px solid #f1f5f9 !important; }
</style>

<div class="bg-[#f7f9fb] min-h-screen font-['Be_Vietnam_Pro'] pb-24 pt-10">
    <div class="max-w-[1300px] mx-auto px-6 lg:px-10">

        <div class="mb-10 flex items-center gap-4">
            <a href="post-detail.php?id=<?php echo $blog_id; ?>" class="text-slate-400 hover:text-primary transition-colors">
                <span class="material-symbols-outlined text-2xl">arrow_back</span>
            </a>
            <div>
                <h1 class="text-4xl font-black text-[#004370] tracking-tighter uppercase">Chỉnh Sửa Bài Viết</h1>
                <p class="text-slate-400 text-sm italic mt-1">Cập nhật hành trình của bạn.</p>
            </div>
        </div>

        <form action="xuly-bai-viet.php" method="POST" enctype="multipart/form-data" class="flex flex-col lg:flex-row gap-10">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="blog_id" value="<?php echo $blog_id; ?>">

            <div class="lg:w-2/3 space-y-8">
                <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">
                    <label class="block text-[11px] font-black text-[#004370] uppercase tracking-widest mb-3 ml-2">Tiêu Đề</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required
                        class="w-full bg-[#f2f4f6] border-none rounded-2xl py-4 px-6 text-base font-bold text-[#1e293b] outline-none focus:ring-2 focus:ring-[#d4e3ff]">
                </div>

                <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">
                    <label class="block text-[11px] font-black text-[#004370] uppercase tracking-widest mb-4 ml-2 italic underline">Nội dung</label>
                    <textarea name="content" id="editor"><?php echo htmlspecialchars($post['content']); ?></textarea>
                </div>
            </div>

            <div class="lg:w-1/3 space-y-8">
                <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">
                    <h3 class="flex items-center gap-2 text-sm font-black text-[#004370] uppercase tracking-widest mb-6 border-b pb-4 border-slate-50">
                        <span class="material-symbols-outlined text-lg">tune</span> Cài đặt
                    </h3>
                    <div class="space-y-5">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Danh Mục</label>
                            <select name="category_id" required class="w-full bg-[#f2f4f6] border-none rounded-xl py-3.5 px-5 text-sm font-bold text-[#1e293b] outline-none">
                                <?php while($cate = mysqli_fetch_assoc($query_cate)): ?>
                                    <option value="<?php echo $cate['category_id']; ?>" <?php echo ($post['category_id'] == $cate['category_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cate['name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Chi phí (VNĐ)</label>
                            <input type="number" name="cost" value="<?php echo $post['cost_per_person']; ?>" min="0"
                                class="w-full bg-[#f2f4f6] border-none rounded-xl py-3.5 px-5 text-sm font-bold text-[#1e293b] outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Trạng thái</label>
                            <select name="privacy_status" class="w-full bg-[#f2f4f6] border-none rounded-xl py-3.5 px-5 text-sm font-bold text-[#1e293b] outline-none">
                                <option value="PUBLIC" <?php echo ($post['privacy_status'] === 'PUBLIC') ? 'selected' : ''; ?>>Công khai</option>
                                <option value="PRIVATE" <?php echo ($post['privacy_status'] === 'PRIVATE') ? 'selected' : ''; ?>>Riêng tư</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">
                    <h3 class="flex items-center gap-2 text-sm font-black text-[#004370] uppercase tracking-widest mb-4">
                        <span class="material-symbols-outlined text-lg">photo_library</span> Ảnh bìa
                    </h3>

                    <?php if ($current_cover): ?>
                    <div class="mb-4 rounded-2xl overflow-hidden h-36">
                        <img src="<?php echo htmlspecialchars($current_cover); ?>" class="w-full h-full object-cover" alt="Ảnh bìa hiện tại">
                    </div>
                    <p class="text-[10px] text-slate-400 font-bold mb-3 ml-1">Ảnh bìa hiện tại. Chọn ảnh mới để thay thế.</p>
                    <?php endif; ?>

                    <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-slate-200 rounded-2xl cursor-pointer bg-slate-50 hover:bg-slate-100 transition-colors relative overflow-hidden">
                        <span class="material-symbols-outlined text-[#004370] text-3xl">add_photo_alternate</span>
                        <p class="text-[10px] font-black text-slate-400 mt-1">Thay ảnh bìa (tùy chọn)</p>
                        <input type="file" name="blog_image" class="hidden" accept="image/*">
                    </label>

                    <button type="submit" class="w-full mt-6 bg-[#004370] text-white py-4 rounded-2xl font-black text-sm shadow-xl hover:bg-[#003050] transition-all uppercase tracking-widest flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-lg">save</span> Lưu thay đổi
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    ClassicEditor.create(document.querySelector('#editor')).catch(err => console.error(err));

    // Preview ảnh bìa trước khi upload
    document.querySelector('input[name="blog_image"]').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function(event) {
            // Xóa preview cũ nếu có
            const oldPreview = document.getElementById('new-cover-preview');
            if (oldPreview) oldPreview.remove();

            // Tạo preview mới
            const wrapper = document.createElement('div');
            wrapper.id = 'new-cover-preview';
            wrapper.className = 'mt-3 rounded-2xl overflow-hidden h-36 relative';
            wrapper.innerHTML = `
                <img src="${event.target.result}" class="w-full h-full object-cover">
                <span class="absolute top-2 left-2 bg-emerald-500 text-white text-[10px] font-black px-2 py-1 rounded-lg uppercase">Ảnh mới</span>
            `;

            // Chèn preview sau input file
            e.target.closest('label').insertAdjacentElement('afterend', wrapper);
        };
        reader.readAsDataURL(file);
    });
</script>

<?php include 'includes/footer.php'; ?>