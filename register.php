<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - Việt Nam Travel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Be Vietnam Pro', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-[#f7f9fb] text-[#191c1e] overflow-x-hidden">

    <div class="min-h-screen w-full flex items-center justify-center p-6 lg:p-12">
        
        <div class="flex w-full max-w-7xl bg-white rounded-[3.5rem] shadow-[0_40px_80px_-20px_rgba(0,67,112,0.12)] overflow-hidden">
            
            <div class="hidden lg:flex lg:w-1/2 relative min-h-[800px] items-center justify-center bg-slate-50">
                <div class="absolute inset-0 z-0">
                    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1600" class="w-full h-full object-cover opacity-20">
                    <div class="absolute inset-0 bg-[#004370]/10 mix-blend-multiply"></div>
                </div>
                
                <div class="relative z-10 w-full max-w-lg p-12">
                    <div class="bg-white p-3 shadow-2xl rounded-xl border-[8px] border-white transform -rotate-3 hover:rotate-0 transition-transform duration-500">
                        <img src="https://images.unsplash.com/photo-1504457047772-27faf1c00561?w=800" class="w-full aspect-[4/5] object-cover rounded-lg">
                    </div>
                    
                    <div class="mt-16 text-[#004370]">
                        <h1 class="text-5xl font-black leading-[1.1] mb-6 tracking-tighter">Ghi lại hành trình trên mọi chân trời.</h1>
                        <p class="text-lg text-slate-500 font-bold leading-relaxed italic">
                            Tham gia cộng đồng những nhà thám hiểm và chia sẻ những câu chuyện định nghĩa chuyến phiêu lưu của bạn.
                        </p>
                        
                        <div class="flex gap-16 mt-12 border-t border-slate-200 pt-8">
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Thành viên</p>
                                <p class="text-4xl font-black text-[#004370]">50k<span class="text-[#13ecda]">+</span></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Điểm đến</p>
                                <p class="text-4xl font-black text-[#004370]">120<span class="text-[#13ecda]">+</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-1/2 flex flex-col justify-center px-8 md:px-24 py-16 relative bg-white">
                
                <div class="max-w-[480px] w-full mx-auto">
                    <h2 class="text-5xl font-black text-[#004370] mb-4 tracking-tighter">Tạo tài khoản</h2>
                    <p class="text-slate-400 font-bold mb-12 text-base">Bắt đầu hành trình của bạn với Việt Nam Travel ngay hôm nay.</p>

                    <form action="dang_ky_tai_khoan/xu_ly_dang_ky.php" method="POST" enctype="multipart/form-data" class="space-y-6">
                        <div>
                            <label class="block text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-4">Họ và tên</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-6 top-1/2 -translate-y-1/2 text-slate-400">person</span>
                                <input type="text" name="fullname" placeholder="Nguyễn Văn A" required
                                    class="w-full bg-[#f2f4f6] border-none rounded-[1.5rem] py-5 pl-14 pr-6 outline-none focus:ring-2 focus:ring-[#d4e3ff] transition-all text-sm font-black text-[#004370]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-4">Địa chỉ Email</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-6 top-1/2 -translate-y-1/2 text-slate-400">mail</span>
                                <input type="email" name="email" placeholder="email@example.com" required
                                    class="w-full bg-[#f2f4f6] border-none rounded-[1.5rem] py-5 pl-14 pr-6 outline-none focus:ring-2 focus:ring-[#d4e3ff] transition-all text-sm font-black text-[#004370]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-4">Mật khẩu</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-6 top-1/2 -translate-y-1/2 text-slate-400">lock</span>
                                <input type="password" name="password" placeholder="••••••••" required
                                    class="w-full bg-[#f2f4f6] border-none rounded-[1.5rem] py-5 pl-14 pr-6 outline-none focus:ring-2 focus:ring-[#d4e3ff] transition-all text-sm font-black text-[#004370]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-4">Ảnh đại diện</label>
                            <label class="flex flex-col items-center justify-center w-full h-36 border-2 border-dashed border-[#d4e3ff] rounded-[1.5rem] cursor-pointer hover:bg-sky-50 transition-all bg-[#f2f4f6]">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <span class="material-symbols-outlined text-[#004370] text-3xl mb-3">cloud_upload</span>
                                    <p class="text-xs font-black text-[#004370]">Nhấp để tải lên <span class="font-bold text-slate-400">hoặc kéo thả</span></p>
                                    <p class="text-[10px] font-bold text-slate-400 mt-2 uppercase tracking-widest">SVG, PNG, JPG (Tối đa 2MB)</p>
                                </div>
                                <input type="file" name="avatar" class="hidden" />
                            </label>
                        </div>

                        <button type="submit" class="w-full bg-[#004370] text-white py-5 mt-4 rounded-[1.5rem] font-black text-sm shadow-xl shadow-[#004370]/20 hover:bg-[#003050] transition-all uppercase tracking-[0.2em] flex items-center justify-center gap-3 active:scale-95">
                            Đăng ký <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </button>
                    </form>

                    <p class="text-center mt-10 text-[11px] font-bold text-slate-400 uppercase tracking-widest">
                        Đã có tài khoản? <a href="login.php" class="text-[#004370] hover:text-[#13ecda] transition-colors font-black ml-1">Đăng nhập ngay</a>
                    </p>

                    <div class="flex justify-center gap-8 mt-16 text-[9px] font-black text-slate-300 uppercase tracking-[0.2em]">
                        <a href="#" class="hover:text-slate-500 transition-colors">Chính sách bảo mật</a>
                        <a href="#" class="hover:text-slate-500 transition-colors">Điều khoản dịch vụ</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script>
    // Lấy cái thẻ input file
    const fileInput = document.querySelector('input[name="avatar"]');
    
    // Lấy cái dòng chữ "Nhấp để tải lên..."
    const textHienThi = fileInput.previousElementSibling.querySelector('p.text-xs');

    // Bắt sự kiện khi người dùng chọn file xong
    fileInput.addEventListener('change', function(e) {
        if (e.target.files.length > 0) {
            // Lấy tên cái ảnh vừa chọn
            const tenFile = e.target.files[0].name;
            // Đổi dòng chữ thành tên ảnh + tô màu xanh lá cho phấn khởi
            textHienThi.innerHTML = `Đã chọn ảnh: <span class="text-green-600 font-bold">${tenFile}</span>`;
        }
    });
</script>
</body>
</html>