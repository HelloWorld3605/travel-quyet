<?php 
    $currentPage = 'contact.php'; 
    include 'includes/header.php'; 
?>

<div class="flex-1 bg-[#f8fafc] font-['Be_Vietnam_Pro'] pb-20 w-full">
    
    <section class="relative h-[450px] w-full overflow-hidden flex items-center justify-center bg-slate-200">
        <div class="absolute inset-0 bg-gradient-to-b from-slate-300 to-[#f8fafc]"></div>
        <div class="relative z-10 text-center px-6">
            <h1 class="text-5xl md:text-6xl font-black text-[#004370] mb-4 tracking-tighter">Liên Hệ Với Chúng Tôi</h1>
            <p class="text-slate-500 font-medium max-w-2xl mx-auto">Bắt đầu hành trình khám phá Việt Nam cùng đội ngũ chuyên gia tận tâm</p>
        </div>
    </section>

    <div class="max-w-[1400px] mx-auto px-10 -mt-32 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <div class="lg:col-span-5 space-y-8">
                <div class="bg-white rounded-[2.5rem] p-4 shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden group">
                    <div class="aspect-square rounded-[2rem] bg-slate-100 relative overflow-hidden">
                        <img src="https://api.mapbox.com/styles/v1/mapbox/light-v10/static/105.8412,21.0285,15/800x800?access_token=your_token" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700">
                        <div class="absolute inset-0 flex items-center justify-center p-8 text-center">
                            <div class="bg-white/90 backdrop-blur-md p-6 rounded-3xl shadow-2xl border border-white">
                                <span class="material-symbols-outlined text-sky-600 text-3xl mb-2">location_on</span>
                                <h5 class="text-sm font-black text-[#004370] mb-1 uppercase tracking-tighter">Đại học Thương mại (TMU)</h5>
                                <p class="text-[10px] text-slate-500 font-bold mb-3 uppercase tracking-widest">79 Hồ Tùng Mậu, Mai Dịch, Cầu Giấy, Hà Nội</p>
                                <a href="https://maps.app.goo.gl/..." target="_blank" class="text-[11px] font-black text-sky-600 hover:text-sky-700 underline tracking-widest uppercase">Xem trên bản đồ lớn</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-slate-100 space-y-8">
                    <h3 class="text-xl font-black text-[#004370] italic">Thông Tin Liên Lạc</h3>
                    
                    <div class="space-y-6">
                        <div class="flex gap-5 items-start">
                            <div class="w-12 h-12 bg-sky-50 rounded-2xl flex items-center justify-center text-sky-600 flex-shrink-0">
                                <span class="material-symbols-outlined">map</span>
                            </div>
                            <div>
                                <h6 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Địa chỉ</h6>
                                <p class="text-sm font-bold text-[#1e293b] leading-relaxed">Trường Đại học Thương mại (TMU) - 79 Hồ Tùng Mậu, Cầu Giấy, Hà Nội</p>
                            </div>
                        </div>

                        <div class="flex gap-5 items-start">
                            <div class="w-12 h-12 bg-sky-50 rounded-2xl flex items-center justify-center text-sky-600 flex-shrink-0">
                                <span class="material-symbols-outlined">call</span>
                            </div>
                            <div>
                                <h6 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Số điện thoại</h6>
                                <p class="text-sm font-bold text-[#1e293b]">0367641277</p>
                            </div>
                        </div>

                        <div class="flex gap-5 items-start">
                            <div class="w-12 h-12 bg-sky-50 rounded-2xl flex items-center justify-center text-sky-600 flex-shrink-0">
                                <span class="material-symbols-outlined">mail</span>
                            </div>
                            <div>
                                <h6 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Email</h6>
                                <p class="text-sm font-bold text-[#1e293b]">maithanhtam040505@gmail.com</p>
                            </div>
                        </div>

                        <div class="flex gap-5 items-start">
                            <div class="w-12 h-12 bg-sky-50 rounded-2xl flex items-center justify-center text-sky-600 flex-shrink-0">
                                <span class="material-symbols-outlined">schedule</span>
                            </div>
                            <div>
                                <h6 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Thời gian hỗ trợ</h6>
                                <p class="text-sm font-bold text-[#1e293b]">Thứ 2 - Thứ 7 (8:00 - 18:00)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-8">
                <div class="bg-white rounded-[3rem] p-12 shadow-sm border border-slate-100 h-full">
                    <h3 class="text-3xl font-black text-[#004370] tracking-tighter mb-4">Gửi Tin Nhắn</h3>
                    <p class="text-slate-400 text-sm font-medium mb-10">Chúng tôi sẽ phản hồi yêu cầu của bạn trong vòng 24 giờ làm việc.</p>

                    <form action="xuly-lien-he.php" method="POST" onsubmit="return validateForm(this)" class="space-y-6">
                        <div class="grid grid-cols-2 gap-6">
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Họ và tên *</label>
                                <input type="text" name="name" required placeholder="Nguyễn Văn A" class="w-full bg-[#f2f4f6] border-none rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-sky-100 transition-all">
                            </div>
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Địa chỉ Email *</label>
                                <input type="email" name="email" required placeholder="example@gmail.com" class="w-full bg-[#f2f4f6] border-none rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none focus:ring-2 focus:ring-sky-100 transition-all">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Chủ đề</label>
                            <select name="subject" class="w-full bg-[#f2f4f6] border-none rounded-2xl py-4 px-6 text-sm font-bold text-[#004370] outline-none appearance-none cursor-pointer">
                                <option>Hợp tác nội dung</option>
                                <option>Báo cáo lỗi</option>
                                <option>Góp ý phát triển</option>
                                <option>Khác</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Nội dung tin nhắn</label>
                            <textarea name="message" required rows="6" placeholder="Bạn cần hỗ trợ điều gì..." class="w-full bg-[#f2f4f6] border-none rounded-2xl py-5 px-6 text-sm font-medium text-[#004370] outline-none focus:ring-2 focus:ring-sky-100 transition-all resize-none"></textarea>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="bg-[#004370] text-white px-10 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-800 transition-all shadow-xl shadow-[#004370]/20 flex items-center gap-3">
                                Gửi yêu cầu <span class="material-symbols-outlined text-sm">send</span>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100">
                    <h6 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6 px-2 text-center md:text-left">Kết nối mạng xã hội</h6>
                    <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100">
    <a href="https://www.facebook.com/mai.tam.582856" 
       target="_blank" 
       class="w-full bg-[#1877f2] text-white px-6 py-4 rounded-2xl font-black text-[11px] uppercase tracking-widest flex items-center justify-center gap-3 hover:bg-[#166fe5] hover:shadow-lg transition-all no-underline">
        
        <span class="material-symbols-outlined text-[18px]">facebook</span> 
        MAI TÂM - VIỆT NAM TRAVEL
    </a>
</div>
                </div>
            </div>
        </div>
    </div>
</div>

</div> 

<?php include 'includes/footer.php'; ?>