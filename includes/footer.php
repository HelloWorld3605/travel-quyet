<style>
    .site-footer {
        background: var(--header-bg);
        border-top: 1px solid var(--header-border);
    }

    .site-footer-title {
        color: var(--header-logo);
    }

    .site-footer-text,
    .site-footer-link {
        color: var(--header-text);
    }

    .site-footer-link:hover {
        color: var(--header-hover);
    }

    .site-footer-divider {
        border-color: var(--header-border);
    }

    .site-footer-copy {
        color: var(--header-panel-muted);
    }
</style>

<footer class="site-footer py-16 mt-20">
    <div class="max-w-7xl mx-auto px-6 flex flex-col items-center">
        
        <div class="flex flex-col md:flex-row justify-center gap-16 md:gap-32 w-full mb-12">
            
            <div class="max-w-sm flex flex-col items-center md:items-start text-center md:text-left">
                <h3 class="site-footer-title text-xl font-black tracking-widest uppercase mb-4">Việt Nam Travel</h3>
                <p class="site-footer-text text-sm font-medium leading-relaxed mb-6">
                    Khám phá vẻ đẹp tiềm ẩn của Việt Nam thông qua những góc nhìn chân thực và đầy cảm hứng của cộng đồng yêu dịch chuyển.
                </p>
                
                <div class="flex items-center gap-5 justify-center md:justify-start">
                    <a href="#" class="opacity-50 hover:opacity-100 hover:-translate-y-1 hover:scale-110 transition-all duration-300">
                        <img src="https://cdn.simpleicons.org/facebook/004370" class="w-6 h-6" alt="Facebook">
                    </a>
                    <a href="#" class="opacity-50 hover:opacity-100 hover:-translate-y-1 hover:scale-110 transition-all duration-300">
                        <img src="https://cdn.simpleicons.org/instagram/004370" class="w-6 h-6" alt="Instagram">
                    </a>
                    <a href="#" class="opacity-50 hover:opacity-100 hover:-translate-y-1 hover:scale-110 transition-all duration-300">
                        <img src="https://cdn.simpleicons.org/threads/004370" class="w-6 h-6" alt="Threads">
                    </a>
                </div>
            </div>

           <div class="flex flex-col gap-4">
    <h4 class="site-footer-title text-[12px] font-black uppercase tracking-[0.2em] mb-2">Liên kết nhanh</h4>
    
    <a href="about-us.php" class="site-footer-link text-[13px] font-bold hover:translate-x-1 transition-all duration-300 flex items-center gap-2">
        VỀ CHÚNG TÔI
    </a>

    <a href="contact.php" class="site-footer-link text-[13px] font-bold hover:translate-x-1 transition-all duration-300 flex items-center gap-2">
        LIÊN HỆ
    </a>

    <a href="privacy.php" class="site-footer-link text-[13px] font-bold hover:translate-x-1 transition-all duration-300 flex items-center gap-2">
        CHÍNH SÁCH BẢO MẬT
    </a>

    <a href="terms.php" class="site-footer-link text-[13px] font-bold hover:translate-x-1 transition-all duration-300 flex items-center gap-2">
        ĐIỀU KHOẢN
    </a>
</div>
            
        </div>

        <div class="site-footer-divider w-full border-t pt-8 text-center">
            <p class="site-footer-copy text-[10px] font-bold uppercase tracking-widest">
                © 2026 Việt Nam Travel. Khám phá vẻ đẹp Việt Nam.
            </p>
        </div>
        
    </div>
</footer>
<script src="assets/js/main.js"></script>
<div class="fixed bottom-8 right-8 z-[100] font-['Be_Vietnam_Pro']">
    
    <div id="chat-window" class="hidden w-[380px] bg-white rounded-[2.5rem] shadow-2xl border border-slate-100 overflow-hidden absolute bottom-24 right-0 transition-all duration-500 scale-75 opacity-0 origin-bottom-right">
        
        <div class="bg-[#004370] p-7 flex items-center justify-between text-white relative">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center shadow-lg">
                    <span class="text-3xl font-black text-[#004370]">V</span>
                </div>
                <div>
                    <h5 class="font-black text-sm uppercase tracking-widest">TripGenie</h5>
                    <p class="text-xs text-white/70 font-medium">Bạn cần hỗ trợ điều gì?</p>
                </div>
            </div>
            <button onclick="toggleChat()" class="material-symbols-outlined text-white/50 hover:text-white transition-colors">close</button>
            <div class="absolute -bottom-3 right-6 px-4 py-1.5 bg-emerald-500 text-white text-[9px] font-black rounded-lg uppercase tracking-widest flex items-center gap-1.5 shadow-md">
                <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span> Hỗ trợ trực tuyến
            </div>
        </div>

        <div class="h-[400px] overflow-y-auto p-8 space-y-6 bg-[#f4f7fe]">
            
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-[#004370] flex flex-shrink-0 items-center justify-center text-white text-xs font-black">V</div>
                <div class="max-w-[80%]">
                    <div class="bg-white p-4 rounded-3xl rounded-bl-xl shadow-sm border border-slate-50 text-sm text-slate-700 font-medium leading-relaxed">
                        Chào bạn! Mình là TripGenie, trợ lý ảo của Việt Nam Travel. Hôm nay mình có thể giúp gì cho bạn?
                    </div>
                    <span class="text-[10px] text-slate-300 font-medium mt-1.5 ml-2 block">18:02</span>
                </div>
            </div>

            <div class="flex justify-end items-start gap-3">
                <div class="max-w-[80%] text-right">
                    <div class="bg-[#13ecda] text-slate-900 p-4 rounded-3xl rounded-br-xl shadow-sm text-sm font-medium leading-relaxed">
                        Bạn có thể gợi ý cho mình một số địa điểm "chill chill" ở Hà Giang được không?
                    </div>
                    <span class="text-[10px] text-slate-300 font-medium mt-1.5 mr-2 block">18:03</span>
                </div>
                <div class="w-8 h-8 rounded-full bg-slate-100 flex-shrink-0 flex items-center justify-center text-slate-400">
                    <span class="material-symbols-outlined text-sm">person</span>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-[#004370] flex-shrink-0 items-center justify-center text-white text-xs font-black">V</div>
                <div class="max-w-[80%]">
                    <div class="bg-white p-4 rounded-3xl rounded-bl-xl shadow-sm border border-slate-50 text-sm text-slate-700 font-medium leading-relaxed">
                        Tuyệt vời! Hà Giang mùa này đang rất đẹp. Bạn có thể tham khảo: Mã Pí Lèng, Đồng Văn, Hẻm Tu Sản...
                    </div>
                    <span class="text-[10px] text-slate-300 font-medium mt-1.5 ml-2 block">18:02</span>
                </div>
            </div>

        </div>

        <div class="p-6 bg-white border-t border-slate-50 flex items-center gap-3">
            <input type="text" placeholder="Nhập câu hỏi của bạn..." class="flex-1 px-5 py-3.5 bg-[#f4f7fe] rounded-2xl text-sm font-medium text-[#004370] outline-none placeholder:text-slate-300 focus:ring-2 focus:ring-cyan-100 transition-all">
            <button class="bg-[#13ecda] text-slate-900 w-12 h-12 rounded-full flex items-center justify-center shadow-lg shadow-cyan-400/20 hover:scale-110 transition-transform">
                <span class="material-symbols-outlined">send</span>
            </button>
        </div>
    </div>

    <button id="chat-bubble" onclick="toggleChat()" class="w-20 h-20 rounded-full bg-[#004370] shadow-2xl flex items-center justify-center transition-all duration-300 hover:scale-110 hover:bg-slate-800 group relative">
        <span class="text-4xl font-black text-white group-hover:hidden">V</span>
        <span class="material-symbols-outlined text-4xl text-white hidden group-hover:block">forum</span>
        <div class="absolute inset-0 rounded-full animate-ping bg-[#004370]/30 -z-10"></div>
    </button>
</div>

<script>
// Logic Bật/Tắt Chatbot
function toggleChat() {
    const windowEl = document.getElementById('chat-window');
    const bubble = document.getElementById('chat-bubble');

    if(windowEl.classList.contains('hidden')) {
        windowEl.classList.remove('hidden');
        setTimeout(() => {
            windowEl.classList.remove('scale-75', 'opacity-0');
            windowEl.classList.add('scale-100', 'opacity-100');
            initChat(); // Khởi tạo phiên khi mở lên
        }, 10);
        bubble.classList.add('scale-75'); 
    } else {
        windowEl.classList.remove('scale-100', 'opacity-100');
        windowEl.classList.add('scale-75', 'opacity-0');
        setTimeout(() => {
            windowEl.classList.add('hidden');
        }, 500);
        bubble.classList.remove('scale-75'); 
    }
}

// Xử lý Logic Chat
const chatContainer = document.querySelector('#chat-window .overflow-y-auto');
const chatInput = document.querySelector('#chat-window input');
const sendBtn = document.querySelector('#chat-window button.bg-\\[\\#13ecda\\]'); // Nút gửi
let isInit = false;

// Format thời gian hiện tại HH:MM
function getTime() {
    const now = new Date();
    return now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
}

// Hàm thêm tin nhắn vào UI
function appendMessage(sender, htmlContent) {
    const time = getTime();
    let msgDiv = document.createElement('div');
    
    if (sender === 'user') {
        msgDiv.className = 'flex justify-end items-start gap-3 mb-6';
        msgDiv.innerHTML = `
            <div class="max-w-[80%] text-right">
                <div class="bg-[#13ecda] text-slate-900 p-4 rounded-3xl rounded-br-xl shadow-sm text-sm font-medium leading-relaxed">
                    ${htmlContent}
                </div>
                <span class="text-[10px] text-slate-300 font-medium mt-1.5 mr-2 block">${time}</span>
            </div>
            <div class="w-8 h-8 rounded-full bg-slate-100 flex-shrink-0 flex items-center justify-center text-slate-400">
                <span class="material-symbols-outlined text-sm">person</span>
            </div>
        `;
    } else {
        msgDiv.className = 'flex items-start gap-3 mb-6 bot-message';
        msgDiv.innerHTML = `
            <div class="w-8 h-8 rounded-full bg-[#004370] flex-shrink-0 items-center justify-center text-white text-xs font-black shadow-md">V</div>
            <div class="max-w-[80%]">
                <div class="bg-white p-4 rounded-3xl rounded-bl-xl shadow-sm border border-slate-50 text-sm text-slate-700 font-medium leading-relaxed">
                    ${htmlContent}
                </div>
                <span class="text-[10px] text-slate-300 font-medium mt-1.5 ml-2 block">${time}</span>
            </div>
        `;
    }
    chatContainer.appendChild(msgDiv);
    chatContainer.scrollTop = chatContainer.scrollHeight;
}

// Hiển thị trạng thái "Đang gõ..." (Dấu 3 chấm)
function showTypingIndicator() {
    const time = getTime();
    let typingDiv = document.createElement('div');
    typingDiv.id = 'typing-indicator';
    typingDiv.className = 'flex items-start gap-3 mb-6';
    typingDiv.innerHTML = `
        <div class="w-8 h-8 rounded-full bg-[#004370] flex-shrink-0 items-center justify-center text-white text-xs font-black shadow-md">V</div>
        <div class="max-w-[80%]">
            <div class="bg-white p-4 rounded-3xl rounded-bl-xl shadow-sm border border-slate-50 flex items-center gap-1 h-12 w-16 justify-center">
                <div class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce"></div>
                <div class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                <div class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
            </div>
        </div>
    `;
    chatContainer.appendChild(typingDiv);
    chatContainer.scrollTop = chatContainer.scrollHeight;
}

function removeTypingIndicator() {
    const indicator = document.getElementById('typing-indicator');
    if (indicator) indicator.remove();
}

// Gọi API khởi tạo
async function initChat() {
    if (isInit) return;
    chatContainer.innerHTML = ''; // Xóa placeholder tĩnh trong HTML ban đầu
    showTypingIndicator();
    
    let formData = new FormData();
    formData.append('action', 'init');

    try {
        const response = await fetch('chat_api.php', { method: 'POST', body: formData });
        const data = await response.json();
        removeTypingIndicator();
        
        if (data.status === 'auth_required') {
            appendMessage('bot', data.message + '<br><br><a href="login.php" class="bg-[#004370] text-white px-4 py-2 rounded-lg text-xs mt-2 inline-block">Đăng nhập ngay</a>');
        } else {
            appendMessage('bot', data.message.replace(/\n/g, '<br>'));
            isInit = true;
        }
    } catch (error) {
        removeTypingIndicator();
        appendMessage('bot', 'Hệ thống đang bảo trì, vui lòng thử lại sau.');
    }
}

// Gửi tin nhắn
async function sendMessage() {
    const text = chatInput.value.trim();
    if (!text) return;

    // 1. Hiển thị tin nhắn User
    appendMessage('user', text);
    chatInput.value = '';
    
    // 2. Hiển thị 3 chấm loading
    showTypingIndicator();

    // 3. Gửi Backend xử lý
    let formData = new FormData();
    formData.append('action', 'chat');
    formData.append('message', text);

    try {
        const response = await fetch('chat_api.php', { method: 'POST', body: formData });
        const data = await response.json();
        removeTypingIndicator();

        if (data.status === 'auth_required') {
            appendMessage('bot', data.message + '<br><br><a href="login.php" class="bg-[#004370] text-white px-4 py-2 rounded-lg text-xs mt-2 inline-block">Đăng nhập</a>');
        } else if (data.status === 'error') {
            appendMessage('bot', `<span class="text-red-500">${data.message}</span>`);
        } else {
            // Hiển thị tin nhắn AI (có chứa các Hyperlink bài blog đã được backend gắn)
            appendMessage('bot', data.message);
            
            // Xử lý nghiệp vụ bổ sung: Nếu user hỏi "lên kế hoạch", "lịch trình", hiển thị nút chuyển sang trang trip-plan
            if(text.toLowerCase().includes('lịch trình') || text.toLowerCase().includes('kế hoạch')) {
                let btnHtml = `<br><br><a href="trip-plan.php?dest=Gợi ý từ AI" class="bg-[#13ecda] text-slate-900 font-bold px-4 py-2 rounded-xl text-xs inline-flex items-center gap-1"><span class="material-symbols-outlined text-sm">map</span> Tạo lịch trình chi tiết</a>`;
                appendMessage('bot', 'Mình có thể giúp bạn đưa những gợi ý này vào công cụ tối ưu lịch trình. Bạn có muốn thử không?' + btnHtml);
            }
        }
    } catch (error) {
        removeTypingIndicator();
        appendMessage('bot', `<span class="text-red-500">Mất kết nối tới máy chủ. Vui lòng kiểm tra lại mạng.</span>`);
    }
}

// Bắt sự kiện Click nút gửi và nhấn Enter
sendBtn.addEventListener('click', sendMessage);
chatInput.addEventListener('keypress', function (e) {
    if (e.key === 'Enter') {
        sendMessage();
    }
});

// Khi thoát/đóng tab, gọi API dọn dẹp ngữ cảnh
window.addEventListener('beforeunload', () => {
    let formData = new FormData();
    formData.append('action', 'clear');
    navigator.sendBeacon('chat_api.php', formData);
});
</script>
</body>
</html>