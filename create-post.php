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
    .create-shell {
        background:
            radial-gradient(1200px 400px at 100% -5%, #dbeafe 0%, rgba(219, 234, 254, 0) 65%),
            radial-gradient(1000px 500px at -10% 15%, #e0f2fe 0%, rgba(224, 242, 254, 0) 70%),
            linear-gradient(180deg, #f8fbff 0%, #f3f8ff 50%, #f7f9fb 100%);
    }

    .create-card {
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(2px);
        border: 1px solid #e8eef7;
        box-shadow: 0 18px 45px -28px rgba(10, 32, 72, 0.28);
    }

    .floating-ring {
        position: absolute;
        border-radius: 9999px;
        pointer-events: none;
        z-index: 0;
        filter: blur(0.3px);
    }

    .field-label {
        letter-spacing: 0.12em;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #37618a;
        margin-bottom: 0.55rem;
    }

    .field-hint {
        font-size: 12px;
        color: #64748b;
        margin-top: 0.45rem;
        line-height: 1.45;
    }

    .soft-input {
        width: 100%;
        background: #f3f6fa;
        border: 1px solid #e7edf5;
        border-radius: 0.95rem;
        color: #1e293b;
        font-weight: 600;
        outline: none;
        transition: all 0.2s ease;
    }

    .soft-input:focus {
        border-color: #bfdbfe;
        box-shadow: 0 0 0 3px rgba(191, 219, 254, 0.45);
        background: #ffffff;
    }

    .upload-dropzone {
        background-image: linear-gradient(135deg, #f8fbff 0%, #eff6ff 100%);
        transition: all 0.2s ease;
    }

    .upload-dropzone:hover {
        border-color: #93c5fd;
        background-image: linear-gradient(135deg, #eff6ff 0%, #eaf4ff 100%);
    }

    .ck-editor__editable_inline { min-height: 400px !important; border-bottom-left-radius: 1.2rem !important; border-bottom-right-radius: 1.2rem !important; padding: 1.7rem !important; color: #1e293b; font-size: 15px; }
    .ck-toolbar { border-top-left-radius: 1.2rem !important; border-top-right-radius: 1.2rem !important; background: #f8fafc !important; border: 1px solid #e6edf6 !important; padding: 0.75rem 0.95rem !important; }
    .ck.ck-editor__main>.ck-editor__editable:not(.ck-focused) { border: 1px solid #e6edf6 !important; }
    .ck.ck-editor__main>.ck-editor__editable.ck-focused { border: 2px solid #bfdbfe !important; outline: none; }
</style>

<div class="create-shell relative min-h-screen font-['Be_Vietnam_Pro'] pb-24 pt-10 overflow-hidden">
    <span class="floating-ring w-72 h-72 bg-blue-100/50 -top-16 -left-16"></span>
    <span class="floating-ring w-60 h-60 bg-cyan-100/55 top-24 right-[-80px]"></span>
    <div class="relative z-10 max-w-[1320px] mx-auto px-5 lg:px-10">
        
        <div class="mb-10 lg:mb-12">
            <div class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white/80 px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-[0.2em] text-[#1d4f7a] shadow-sm">
                <span class="material-symbols-outlined text-sm">edit_square</span>
                Tạo bài viết hành trình
            </div>
            <h1 class="mt-4 text-3xl sm:text-4xl lg:text-5xl font-black text-[#003a63] tracking-tight leading-tight">Viết Bài Mới</h1>
            <p class="mt-3 max-w-2xl text-slate-600 font-medium leading-relaxed">Ghi lại câu chuyện của bạn với nội dung rõ ràng, ảnh đẹp và thông tin hữu ích để truyền cảm hứng cho cộng đồng du lịch.</p>
        </div>

        <form action="xuly-tao-bai.php" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-8">
            
            <div class="lg:col-span-8 space-y-7">
                <div class="create-card rounded-[1.65rem] p-6 md:p-8">
                    <label class="field-label block ml-1">Tiêu Đề Bài Viết</label>
                    <input type="text" name="title" placeholder="Ví dụ: Hoàng hôn rực rỡ trên đỉnh Tà Xùa..." required
                        class="soft-input py-4 px-5 md:px-6 text-base rounded-2xl">
                    <p class="field-hint">Tiêu đề ngắn gọn, có điểm nhấn sẽ giúp bài viết thu hút hơn trên trang chủ.</p>
                </div>

                <div class="create-card rounded-[1.65rem] p-6 md:p-8">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <label class="field-label block ml-1 mb-0">Nội dung câu chuyện</label>
                        <span class="text-[11px] font-extrabold uppercase tracking-[0.15em] text-slate-400">Tối thiểu 50 ký tự</span>
                    </div>
                    <div id="editor-container" class="relative">
                        <textarea name="content" id="editor"></textarea>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-7 lg:sticky lg:top-24 self-start">
                <div class="create-card rounded-[1.65rem] p-6 md:p-7">
                    <h3 class="flex items-center gap-2 text-sm font-black text-[#004370] uppercase tracking-widest mb-6 border-b pb-4 border-slate-100">
                        <span class="material-symbols-outlined text-lg">tune</span> Cài đặt
                    </h3>
                    <div class="space-y-5">
                        <div>
                            <label class="field-label block ml-1">Danh Mục</label>
                            <select name="category_id" required class="soft-input py-3.5 px-4 text-sm cursor-pointer">
                                <option value="">Chọn danh mục</option>
                                <?php while($cate = mysqli_fetch_assoc($query_cate)): ?>
                                    <option value="<?php echo $cate['category_id']; ?>"><?php echo $cate['name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="relative">
                            <label class="field-label block ml-1">Địa Điểm</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-blue-400 text-lg">location_on</span>
                                <input type="text" id="loc_input" placeholder="Gõ để tìm địa điểm..." autocomplete="off" required
                                    class="soft-input py-3.5 pl-12 pr-5 text-sm">
                            </div>
                            <input type="hidden" name="location_id" id="loc_id_hidden">
                            <div id="loc_suggest" class="absolute left-0 right-0 top-full mt-2 bg-white rounded-2xl shadow-2xl z-50 overflow-hidden hidden border border-slate-100 max-h-48 overflow-y-auto"></div>
                        </div>

                        <div>
                            <label class="field-label block ml-1">Chi phí (VNĐ)</label>
                            <div class="relative">
                                <input type="number" name="cost" placeholder="Ví dụ: 2500000" min="0"
                                    class="soft-input py-3.5 pl-5 pr-14 text-sm">
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-[10px] font-black text-slate-400 uppercase">VNĐ</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="create-card rounded-[1.65rem] p-6 md:p-7">
                    <h3 class="flex items-center gap-2 text-sm font-black text-[#004370] uppercase tracking-widest mb-6 border-b pb-4 border-slate-100">
                        <span class="material-symbols-outlined text-lg">photo_library</span> Hình ảnh
                    </h3>
                    
                    <div class="mb-6">
                        <label class="field-label block ml-1">Ảnh bìa đại diện *</label>
                        <label class="upload-dropzone flex flex-col items-center justify-center w-full h-44 border-2 border-dashed border-slate-200 rounded-2xl cursor-pointer transition-colors relative overflow-hidden group">
                            <span id="upload_icon" class="material-symbols-outlined text-[#004370] text-3xl group-hover:scale-110 transition-transform">add_photo_alternate</span>
                            <span class="mt-2 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Tải lên ảnh bìa rõ nét</span>
                            <img id="img_preview" class="absolute inset-0 w-full h-full object-cover hidden">
                            <input type="file" name="blog_image" id="file_input" class="absolute w-0 h-0 opacity-0" accept="image/*" required>
                        </label>
                    </div>

                    <div class="mb-6">
                        <label class="field-label block ml-1">Album ảnh thêm (Không bắt buộc)</label>
                        <div class="space-y-4">
                            <input type="file" name="album[]" id="album_input" multiple accept="image/*" 
                                   class="w-full text-[11px] text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-[#dbeafe] file:text-[#004370] hover:file:bg-blue-100 cursor-pointer">
                            
                            <div id="album_preview" class="grid grid-cols-4 gap-2"></div>
                        </div>
                    </div>

                    <button type="submit" name="btn_create" id="btn_submit_post" class="w-full bg-gradient-to-r from-[#004370] to-[#0d5a8a] text-white py-4 rounded-2xl font-black text-sm shadow-xl hover:from-[#003a63] hover:to-[#0a4f79] transition-all uppercase tracking-widest flex items-center justify-center gap-2">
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