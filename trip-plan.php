<?php 
  $currentPage = 'trip-plan.php'; 
  include 'includes/header.php'; 
  // Lấy địa điểm từ Chatbot gửi sang (nếu có)
  $dest_from_chat = isset($_GET['dest']) ? $_GET['dest'] : '';
?>

<div class="flex-1 bg-[#f8fafc] font-['Be_Vietnam_Pro'] pb-24 w-full -mt-16 relative">
    
    <div class="max-w-[1400px] mx-auto px-10 pt-32 mb-10">
        <div class="flex items-center justify-center gap-4">
            <div class="flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px] font-black">1</span>
                <span class="text-[10px] font-black text-[#004370] uppercase tracking-widest">Tư vấn Chatbot</span>
            </div>
            <div class="w-12 h-px bg-slate-200"></div>
            <div class="flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-[#004370] text-white flex items-center justify-center text-[10px] font-black">2</span>
                <span class="text-[10px] font-black text-[#004370] uppercase tracking-widest">Cấu hình AI</span>
            </div>
            <div class="w-12 h-px bg-slate-200"></div>
            <div class="flex items-center gap-2 opacity-30">
                <span class="w-6 h-6 rounded-full bg-slate-300 text-white flex items-center justify-center text-[10px] font-black">3</span>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Nhận lịch trình</span>
            </div>
        </div>
    </div>

    <div class="max-w-[1400px] mx-auto px-10 grid grid-cols-1 lg:grid-cols-12 gap-10">
        
        <div class="lg:col-span-7 space-y-8">
            <div class="bg-[#004370] rounded-[3rem] p-12 text-white relative overflow-hidden shadow-2xl">
                <div class="relative z-10">
                    <span class="bg-[#13ecda] text-slate-900 px-4 py-1.5 rounded-full text-[10px] font-black uppercase mb-6 inline-block">Trợ lý Voyager</span>
                    <h2 class="text-4xl font-black mb-6 leading-tight">Sẵn sàng tối ưu chuyến đi <?php echo $dest_from_chat ? 'đến ' . $dest_from_chat : ''; ?> của bạn?</h2>
                    <p class="text-white/70 font-medium leading-relaxed mb-8">
                        Dựa trên yêu cầu của bạn tại Chatbot, mình đã chuẩn bị sẵn các thuật toán để tính toán quãng đường và ngân sách tốt nhất.
                    </p>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="bg-white/5 p-6 rounded-2xl border border-white/10">
                            <h4 class="font-black text-sm mb-2 text-[#13ecda]">Tối ưu quãng đường</h4>
                            <p class="text-[11px] text-white/50 leading-relaxed">Sắp xếp các điểm đến theo vòng tròn để không phải quay đầu xe.</p>
                        </div>
                        <div class="bg-white/5 p-6 rounded-2xl border border-white/10">
                            <h4 class="font-black text-sm mb-2 text-[#13ecda]">Smart Budget</h4>
                            <p class="text-[11px] text-white/50 leading-relaxed">Đề xuất quán ăn và nơi ở khớp 100% với số tiền bạn định chi.</p>
                        </div>
                    </div>
                </div>
                <span class="material-symbols-outlined absolute -bottom-10 -right-10 text-[250px] text-white/5 rotate-12">smart_toy</span>
            </div>
        </div>

        <div class="lg:col-span-5">
            <form class="bg-white rounded-[3rem] p-10 shadow-xl border border-slate-100 space-y-8 sticky top-28">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4 ml-2">Điểm đến của bạn</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-5 top-1/2 -translate-y-1/2 text-slate-300">location_on</span>
                        <input type="text" value="<?php echo $dest_from_chat; ?>" placeholder="Bạn muốn đi đâu?" class="w-full bg-slate-50 border-none rounded-2xl py-5 pl-14 pr-6 text-sm font-bold text-[#004370] focus:ring-2 focus:ring-cyan-100 transition-all shadow-inner">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4 ml-2">Số ngày</label>
                        <select class="w-full bg-slate-50 border-none rounded-2xl py-5 px-6 text-sm font-bold text-[#004370] appearance-none cursor-pointer">
                            <option>2 Ngày</option>
                            <option selected>3 Ngày</option>
                            <option>4 Ngày</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4 ml-2">Ngân sách</label>
                        <select class="w-full bg-slate-50 border-none rounded-2xl py-5 px-6 text-sm font-bold text-[#004370] appearance-none cursor-pointer">
                            <option>Tiết kiệm</option>
                            <option selected>Trung bình</option>
                            <option>Cao cấp</option>
                        </select>
                    </div>
                </div>

                <button type="button" onclick="startAIProcess()" class="w-full bg-[#13ecda] text-slate-900 py-6 rounded-2xl font-black text-xs uppercase tracking-widest flex items-center justify-center gap-3 shadow-xl shadow-cyan-400/20 hover:scale-[1.02] transition-all">
                    <span class="material-symbols-outlined">auto_fix_high</span> Bắt đầu tạo lịch trình
                </button>
            </form>
        </div>
    </div>
</div>
