<?php 
    // 1. Kiểm tra đăng nhập
    include 'includes/middlewares/auth_middleware.php';
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    $me = checkAuth(); 
    require_once 'config/db.php';

    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    $currentPage = 'create-post.php'; 
    include 'includes/header.php'; 

    $query_cate = mysqli_query($conn, "SELECT * FROM Categories ORDER BY name ASC");
?>

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<style>
    .ck-editor__editable_inline { min-height: 400px !important; border-bottom-left-radius: 1.5rem !important; border-bottom-right-radius: 1.5rem !important; padding: 2rem !important; color: #1e293b; font-size: 15px; }
    .ck-toolbar { border-top-left-radius: 1.5rem !important; border-top-right-radius: 1.5rem !important; background: #f8fafc !important; border: 1px solid #f1f5f9 !important; padding: 0.8rem 1rem !important; }
    .ck.ck-editor__main>.ck-editor__editable:not(.ck-focused) { border: 1px solid #f1f5f9 !important; }
    .ck.ck-editor__main>.ck-editor__editable.ck-focused { border: 2px solid #d4e3ff !important; outline: none; }
</style>

<div class="bg-[#f7f9fb] min-h-screen font-['Be_Vietnam_Pro'] pb-24 pt-10">
    <div class="max-w-[1300px] mx-auto px-6 lg:px-10">
        
        <div class="mb-10">
            <h1 class="text-4xl font-black text-[#004370] tracking-tighter mb-2 uppercase">Viết Bài Mới</h1>
            <p class="text-slate-500 font-medium italic">Kể lại hành trình rực rỡ của bạn tại Việt Nam.</p>
        </div>

        <form action="xuly-tao-bai.php" method="POST" enctype="multipart/form-data" class="flex flex-col lg:flex-row gap-10">
            
            <div class="lg:w-2/3 space-y-8">
                <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">
                    <label class="block text-[11px] font-black text-[#004370] uppercase tracking-widest mb-3 ml-2">Tiêu Đề Bài Viết</label>
                    <input type="text" name="title" placeholder="Ví dụ: Hoàng hôn rực rỡ trên đỉnh Tà Xùa..." required
                        class="w-full bg-[#f2f4f6] border-none rounded-2xl py-4 px-6 text-base font-bold text-[#1e293b] outline-none focus:ring-2 focus:ring-[#d4e3ff]">
                </div>

                <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">
                    <label class="block text-[11px] font-black text-[#004370] uppercase tracking-widest mb-4 ml-2 italic underline">Nội dung câu chuyện</label>
                    <div id="editor-container" class="relative">
                        <textarea name="content" id="editor"></textarea>
                    </div>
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
                            <select name="category_id" required class="w-full bg-[#f2f4f6] border-none rounded-xl py-3.5 px-5 text-sm font-bold text-[#1e293b] outline-none cursor-pointer">
                                <option value="">Chọn danh mục</option>
                                <?php while($cate = mysqli_fetch_assoc($query_cate)): ?>
                                    <option value="<?php echo $cate['category_id']; ?>"><?php echo $cate['name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="relative">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Địa Điểm</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-blue-400 text-lg">location_on</span>
                                <input type="text" id="loc_input" placeholder="Gõ để tìm địa điểm..." autocomplete="off" required
                                    class="w-full bg-[#f2f4f6] border-none rounded-xl py-3.5 pl-12 pr-5 text-sm font-bold text-[#1e293b] outline-none focus:ring-2 focus:ring-[#d4e3ff]">
                            </div>
                            <input type="hidden" name="location_id" id="loc_id_hidden">
                            <div id="loc_suggest" class="absolute left-0 right-0 top-full mt-2 bg-white rounded-2xl shadow-2xl z-50 overflow-hidden hidden border border-slate-100 max-h-48 overflow-y-auto"></div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Chi phí (VNĐ)</label>
                            <div class="relative">
                                <input type="number" name="cost" placeholder="Ví dụ: 2500000" min="0"
                                    class="w-full bg-[#f2f4f6] border-none rounded-xl py-3.5 pl-5 pr-14 text-sm font-bold text-[#1e293b] outline-none focus:ring-2 focus:ring-[#d4e3ff]">
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-[10px] font-black text-slate-400 uppercase">VNĐ</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">
                    <h3 class="flex items-center gap-2 text-sm font-black text-[#004370] uppercase tracking-widest mb-6 border-b pb-4 border-slate-50">
                        <span class="material-symbols-outlined text-lg">photo_library</span> Hình ảnh
                    </h3>
                    
                    <div class="mb-6">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Ảnh bìa đại diện *</label>
                        <label class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-slate-200 rounded-2xl cursor-pointer bg-slate-50 hover:bg-slate-100 transition-colors relative overflow-hidden group">
                            <span id="upload_icon" class="material-symbols-outlined text-[#004370] text-3xl group-hover:scale-110 transition-transform">add_photo_alternate</span>
                            <img id="img_preview" class="absolute inset-0 w-full h-full object-cover hidden">
                            <input type="file" name="blog_image" id="file_input" class="absolute w-0 h-0 opacity-0" accept="image/*" required>
                        </label>
                    </div>

                    <div class="mb-6">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Album ảnh thêm (Không bắt buộc)</label>
                        <div class="space-y-4">
                            <input type="file" name="album[]" id="album_input" multiple accept="image/*" 
                                   class="w-full text-[10px] file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-[#d4e3ff] file:text-[#004370] hover:file:bg-blue-100 cursor-pointer">
                            
                            <div id="album_preview" class="grid grid-cols-4 gap-2"></div>
                        </div>
                    </div>

                    <button type="submit" name="btn_create" id="btn_submit_post" class="w-full bg-[#004370] text-white py-4 rounded-2xl font-black text-sm shadow-xl hover:bg-[#003050] transition-all uppercase tracking-widest flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-lg">send</span> Đăng bài ngay
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // ---- Custom Upload Adapter cho CKEditor 5 CDN ----
        // CDN Classic build không có sẵn SimpleUploadAdapter, phải tự viết
        class CKUploadAdapter {
            constructor(loader) {
                this.loader = loader;
                this.uploadUrl = 'api-upload-ck-image.php';
            }

            upload() {
                return this.loader.file.then(file => new Promise((resolve, reject) => {
                    const formData = new FormData();
                    formData.append('upload', file);

                    fetch(this.uploadUrl, {
                        method: 'POST',
                        body: formData,
                        credentials: 'same-origin'
                    })
                    .then(res => res.json())
                    .then(result => {
                        if (result && result.url) {
                            resolve({ default: result.url });
                        } else {
                            const msg = (result.error && result.error.message) ? result.error.message : 'Upload ảnh thất bại.';
                            reject(msg);
                        }
                    })
                    .catch(err => reject('Lỗi kết nối: ' + err));
                }));
            }

            abort() {}
        }

        function CKUploadAdapterPlugin(editor) {
            editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
                return new CKUploadAdapter(loader);
            };
        }

        // 1. KÍCH HOẠT CKEDITOR với custom upload adapter
        ClassicEditor.create(document.querySelector('#editor'), {
            placeholder: 'Viết nội dung bài chia sẻ của bạn tại đây (Yêu cầu ít nhất 50 ký tự)...',
            extraPlugins: [CKUploadAdapterPlugin],
        })
        .then(editor => {
            const submitBtn = document.getElementById('btn_submit_post');
            
            const counterWrap = document.createElement('div');
            counterWrap.className = 'flex justify-end mt-3';
            counterWrap.innerHTML = `
                <div class="px-5 py-2 rounded-full bg-slate-50 text-[11px] font-black uppercase tracking-widest text-slate-400 border border-slate-100 shadow-sm">
                    <span id="char_count" class="text-red-500">Cần nhập thêm 50 ký tự</span>
                </div>
            `;
            document.getElementById('editor-container').appendChild(counterWrap);
            const charSpan = document.getElementById('char_count');

            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');

            editor.model.document.on('change:data', () => {
                const data = editor.getData().replace(/<[^>]*>?/gm, '').replace(/&nbsp;/g, ' ').trim();
                const len = data.length;
                const remaining = 50 - len;

                if (remaining <= 0) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    charSpan.classList.replace('text-red-500', 'text-emerald-500');
                    charSpan.innerText = `Đã đủ điều kiện (Đang có ${len} ký tự)`;
                } else {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    charSpan.classList.replace('text-emerald-500', 'text-red-500');
                    charSpan.innerText = `Cần nhập thêm ${remaining} ký tự`;
                }
            });
        })
        .catch(error => { console.error('Lỗi tải CKEditor:', error); });

        // 2. PREVIEW ẢNH BÌA
        const fileInput = document.getElementById('file_input');
        const imgPreview = document.getElementById('img_preview');
        const uploadIcon = document.getElementById('upload_icon');
        
        fileInput.addEventListener('change', function(evt) {
            const file = this.files[0];
            if (file) {
                imgPreview.src = URL.createObjectURL(file);
                imgPreview.classList.remove('hidden');
                uploadIcon.classList.add('hidden');
            }
        });

        // 3. PREVIEW ALBUM ẢNH NHIỀU FILE
        const albumInput = document.getElementById('album_input');
        const albumPreviewContainer = document.getElementById('album_preview');

        albumInput.addEventListener('change', function() {
            albumPreviewContainer.innerHTML = ''; // Xóa ảnh cũ khi chọn lại
            Array.from(this.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'relative h-16 md:h-20 rounded-xl overflow-hidden border border-slate-100 shadow-sm';
                    div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
                    albumPreviewContainer.appendChild(div);
                }
                reader.readAsDataURL(file);
            });
        });

        // 4. AUTOCOMPLETE ĐỊA ĐIỂM
        const locInput = document.getElementById('loc_input');
        const locHidden = document.getElementById('loc_id_hidden');
        const locSuggest = document.getElementById('loc_suggest');

        locInput.addEventListener('input', function() {
            let q = this.value;
            if (q.length < 1) { locSuggest.classList.add('hidden'); return; }
            
            fetch(`api-dia-diem.php?q=${encodeURIComponent(q)}`)
                .then(res => res.json())
                .then(data => {
                    if (data.length > 0) {
                        let html = '';
                        data.forEach(item => {
                            html += `<div class="px-5 py-3 hover:bg-slate-50 cursor-pointer text-xs font-bold text-[#004370] border-b border-slate-50" 
                                          onclick="document.getElementById('loc_input').value='${item.name}'; document.getElementById('loc_id_hidden').value='${item.id}'; document.getElementById('loc_suggest').classList.add('hidden');">
                                          <span class="material-symbols-outlined text-slate-300 text-sm align-middle mr-2">location_on</span>
                                          ${item.name}
                                     </div>`;
                        });
                        locSuggest.innerHTML = html;
                        locSuggest.classList.remove('hidden');
                    } else { 
                        locSuggest.classList.add('hidden'); 
                    }
                })
                .catch(err => console.error("Lỗi API Địa điểm:", err));
        });

        document.addEventListener('click', function(e) {
            if (!locInput.contains(e.target) && !locSuggest.contains(e.target)) {
                locSuggest.classList.add('hidden');
            }
        });
    });
</script>

<?php include 'includes/footer.php'; ?>