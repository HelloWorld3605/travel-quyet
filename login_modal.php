<?php 
    $currentPage = 'login'; 
    // Thường trang login sẽ không include header chuẩn để tránh phân tâm
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập | Việt Nam Travel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@100;300;400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
        body { font-family: 'Be_Vietnam_Pro', sans-serif; }
    </style>
</head>
<body class="bg-slate-50">

<div class="min-h-screen flex">
    
    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-[#004370]">
        <img src="https://images.unsplash.com/photo-1509017174183-0b7e0278f1ec?w=1200" 
             class="absolute inset-0 w-full h-full object-cover opacity-60 scale-110 hover:scale-100 transition-transform duration-[10s]">
        
        <div class="absolute inset-0 bg-gradient-to-b from-[#004370]/40 to-[#004370]"></div>

        <div class="relative z-10 m-auto max-w-lg text-center px-10">
            <h2 class="text-5xl font-black text-white mb-6 tracking-tighter italic">Việt Nam Travel</h2>
            <p class="text-xl text-white/80 font-medium leading-relaxed italic">
                "Hành trình vạn dặm luôn bắt đầu bằng một bước chân... và một tài khoản Voyager."
            </p>
            <div class="mt-12 flex justify-center gap-4">
                <div class="w-2 h-2 rounded-full bg-[#13ecda]"></div>
                <div class="w-2 h-2 rounded-full bg-white/20"></div>
                <div class="w-2 h-2 rounded-full bg-white/20"></div>
            </div>
        </div>
    </div>

    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 md:p-16 bg-white">
        <div class="w-full max-w-[440px]">
            
            <div class="mb-12 text-center lg:text-left">
                <a href="index.php" class="inline-flex items-center gap-2 mb-8 group">
                    <div class="w-10 h-10 bg-[#004370] rounded-xl flex items-center justify-center text-white shadow-lg group-hover:rotate-12 transition-transform">
                        <span class="material-symbols-outlined text-2xl">rocket_launch</span>
                    </div>
                    <span class="text-xl font-black text-[#004370] tracking-tighter uppercase">Voyager</span>
                </a>
                <h3 class="text-4xl font-black text-[#004370] tracking-tighter mb-3">Chào mừng trở lại!</h3>
                <p class="text-slate-400 font-medium text-sm">Vui lòng đăng nhập để tiếp tục khám phá lịch trình AI.</p>
            </div>

            <form action="dang_ky_tai_khoan/xuly_dang_nhap.php" method="POST" class="space-y-6">
                
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1">Email hoặc Tên đăng nhập</label>
                    <div class="relative group">
                        <span class="material-symbols-outlined absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-[#004370] transition-colors">person</span>
                        <input type="text" name="username" required 
                               placeholder="maitam@tmu.edu.vn" 
                               class="w-full bg-slate-50 border border-slate-100 rounded-2xl py-4.5 pl-14 pr-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-blue-100 focus:bg-white transition-all">
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-3 px-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Mật khẩu</label>
                        <a href="#" class="text-[10px] font-black text-blue-500 uppercase tracking-widest hover:underline">Quên mật khẩu?</a>
                    </div>
                    <div class="relative group">
                        <span class="material-symbols-outlined absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-[#004370] transition-colors">lock</span>
                        <input type="password" name="password" required 
                               placeholder="••••••••" 
                               class="w-full bg-slate-50 border border-slate-100 rounded-2xl py-4.5 pl-14 pr-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-blue-100 focus:bg-white transition-all">
                    </div>
                </div>

                <label class="flex items-center gap-3 cursor-pointer group w-fit">
                    <input type="checkbox" class="w-5 h-5 rounded-lg border-slate-200 text-[#004370] focus:ring-[#004370]">
                    <span class="text-xs font-bold text-slate-500 group-hover:text-slate-700">Duy trì đăng nhập</span>
                </label>

                <button type="submit" 
                        class="w-full bg-[#004370] text-white py-5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-blue-900/20 hover:bg-slate-800 hover:translate-y-[-2px] active:translate-y-0 transition-all flex items-center justify-center gap-3">
                    Đăng nhập <span class="material-symbols-outlined text-sm">login</span>
                </button>

                <div class="relative py-4">
                    <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-100"></div></div>
                    <div class="relative flex justify-center text-[10px] uppercase font-black text-slate-300 tracking-widest"><span class="bg-white px-4">Hoặc tiếp tục với</span></div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <button type="button" class="flex items-center justify-center gap-3 py-4 border border-slate-100 rounded-2xl hover:bg-slate-50 transition-all">
                        <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5">
                        <span class="text-xs font-bold text-slate-600">Google</span>
                    </button>
                    <button type="button" class="flex items-center justify-center gap-3 py-4 border border-slate-100 rounded-2xl hover:bg-slate-50 transition-all">
                        <img src="https://www.svgrepo.com/show/475647/facebook-color.svg" class="w-5 h-5">
                        <span class="text-xs font-bold text-slate-600">Facebook</span>
                    </button>
                </div>
            </form>

            <p class="mt-12 text-center text-sm font-medium text-slate-400">
                Chưa có tài khoản? 
                <a href="register.php" class="text-[#004370] font-black hover:underline uppercase tracking-tighter ml-1">Đăng ký ngay</a>
            </p>

        </div>
    </div>
</div>

</body>
</html>