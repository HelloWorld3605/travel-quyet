<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Việt Nam Travel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;900&family=Montserrat:wght@900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 
                        sans: ['Be Vietnam Pro', 'sans-serif'],
                        brand: ['Montserrat', 'sans-serif']
                    },
                    animation: {
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-900 text-[#191c1e] overflow-x-hidden min-h-screen w-full flex items-center justify-center p-6 lg:p-12 relative font-sans">
    
    <!-- Background Image Layer -->
    <div class="fixed inset-0 z-0">
        <img src="uploads/background.jpg" class="w-full h-full object-cover opacity-80">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-900/60 via-slate-900/30 to-blue-900/40 backdrop-blur-[3px]"></div>
    </div>

    <div class="relative z-10 flex w-full max-w-7xl bg-white/70 backdrop-blur-2xl border border-white/30 rounded-[3.5rem] shadow-[0_40px_100px_-20px_rgba(0,0,0,0.5)] overflow-hidden">
            
            <div class="hidden lg:flex lg:w-1/2 relative min-h-[700px] bg-slate-900/20">
                <img src="uploads/background.jpg" class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-40">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent"></div>
                
                <div class="relative h-full flex flex-col justify-between p-20 text-white z-10">
                    <div>
                        <h1 class="text-6xl font-black leading-[1.1] mb-6 max-w-2xl tracking-tighter text-white drop-shadow-[0_0_20px_rgba(255,255,255,0.4)]">
                            Hành trình bắt đầu từ đây.
                        </h1>
                        <p class="text-xl font-bold text-white/90 leading-relaxed max-w-xl italic drop-shadow-[0_2px_10px_rgba(0,0,0,0.5)]">
                            Tham gia cộng đồng hơn 50,000 khách du lịch chia sẻ những trải nghiệm thực tế từ mọi ngóc ngách của dải đất hình chữ S.
                        </p>
                    </div>

                    <div class="mt-auto">
                        <span class="font-brand text-5xl font-black italic tracking-tighter bg-gradient-to-r from-white via-white to-sky-300 bg-clip-text text-transparent drop-shadow-[0_10px_10px_rgba(0,0,0,0.5)] animate-pulse-slow">VIỆT NAM TRAVEL</span>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-1/2 flex items-center justify-center p-10 lg:p-20">
                
                <div class="max-w-[480px] w-full">
                    <h2 class="text-5xl font-black text-[#004370] mb-4 tracking-tighter">Chào mừng trở lại</h2>
                    <p class="text-slate-400 text-base font-bold mb-12 leading-relaxed">Vui lòng nhập thông tin để truy cập nhật ký du lịch của bạn.</p>

                    <form action="dang_ky_tai_khoan/xuly_dang_nhap.php" method="POST" class="space-y-6">
                        <div>
                            <label class="block text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-4">Địa chỉ Email</label>
                            <input type="email" name="email" placeholder="Nhập email của bạn..." required
                                class="w-full bg-[#f2f4f6] border-none rounded-[1.5rem] py-5 px-6 outline-none focus:ring-2 focus:ring-[#d4e3ff] transition-all text-sm font-black text-[#004370]">
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-3 px-4">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">Mật khẩu</label>
                                <a href="forgot-password.php" class="text-[10px] font-black text-[#13ecda] hover:text-[#004370] uppercase tracking-widest transition-colors">
                                    Quên mật khẩu?
                                </a>
                            </div>
                            <input type="password" name="password" placeholder="••••••••" required
                                class="w-full bg-[#f2f4f6] border-none rounded-[1.5rem] py-5 px-6 outline-none focus:ring-2 focus:ring-[#d4e3ff] transition-all text-sm font-black text-[#004370]">
                        </div>

                        <div class="flex items-center gap-3 px-4 pt-2">
                            <input type="checkbox" id="remember" class="w-5 h-5 rounded-md border-slate-300 text-[#004370] focus:ring-[#004370]">
                            <label for="remember" class="text-[12px] font-bold text-slate-500 cursor-pointer">Duy trì đăng nhập trong 30 ngày</label>
                        </div>

                        <button type="submit" class="w-full bg-[#004370] text-white py-5 mt-4 rounded-[1.5rem] font-black text-sm shadow-xl shadow-[#004370]/20 hover:bg-[#003050] transition-all uppercase tracking-[0.2em]">
                            Đăng nhập
                        </button>
                    </form>
                    
                    <div class="mt-8 flex items-center justify-center gap-4">
                        <div class="h-[1px] bg-slate-200 flex-1"></div>
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Hoặc</span>
                        <div class="h-[1px] bg-slate-200 flex-1"></div>
                    </div>

                    <div class="mt-6">
                        <a href="dang_ky_tai_khoan/xuly_google.php" class="w-full flex items-center justify-center gap-3 bg-white border border-slate-200 text-[#004370] py-4 rounded-[1.5rem] font-black text-sm hover:bg-slate-50 transition-all shadow-sm active:scale-95">
                            <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5" alt="Google Logo">
                            Đăng nhập bằng Google
                        </a>
                    </div>
                    
                    <p class="text-center mt-12 text-[11px] font-bold text-slate-400 uppercase tracking-widest">
                        Bạn chưa có tài khoản? <a href="register.php" class="text-[#004370] hover:text-[#13ecda] transition-colors font-black ml-1">Tạo tài khoản</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>