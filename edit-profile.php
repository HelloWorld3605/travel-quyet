<?php
session_start();
require_once 'config/db.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT full_name, email, avatar_url FROM Users WHERE user_id = ?");
$stmt->bind_param("s", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Đảm bảo đường dẫn ảnh chuẩn (Xóa ../ nếu có)
$clean_avatar = str_replace('../', '', $user['avatar_url']);
$avatar = !empty($clean_avatar) ? $clean_avatar : 'assets/img/profile.png';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa hồ sơ - Việt Nam Travel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['Be Vietnam Pro', 'sans-serif'] } } } }
    </script>
</head>
<body class="bg-slate-900/40 backdrop-blur-sm min-h-screen flex items-center justify-center p-4 antialiased">

    <div class="bg-white w-full max-w-[500px] max-h-[90vh] overflow-y-auto rounded-[2rem] shadow-2xl flex flex-col transform transition-all custom-scrollbar">
        
        <div class="flex justify-between items-center p-6 border-b border-slate-100 sticky top-0 bg-white z-10">
            <h2 class="text-xl font-black text-[#004370] tracking-tight">Chỉnh sửa hồ sơ</h2>
            <a href="profile.php" class="text-slate-400 hover:text-red-500 transition-colors bg-slate-50 hover:bg-red-50 p-2 rounded-full flex items-center justify-center">
                <span class="material-symbols-outlined text-lg">close</span>
            </a>
        </div>

        <form action="xuly-edit-profile.php" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            
            <div class="flex flex-col items-center justify-center mb-2">
                <div class="relative group cursor-pointer">
                    <img id="avatar_preview" src="<?php echo htmlspecialchars($avatar); ?>" class="w-24 h-24 rounded-full object-cover shadow-md border-4 border-white group-hover:opacity-80 transition-opacity" alt="Avatar">
                    
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
                        <span class="material-symbols-outlined text-white drop-shadow-md">photo_camera</span>
                    </div>
                    
                    <input type="file" id="avatar_input" name="avatar_file" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                </div>
                <p class="text-[11px] font-bold text-[#004370] mt-3">Click vào ảnh để tải lên (Tối đa 10MB)</p>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Họ và tên</label>
                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required
                        class="w-full bg-[#f2f4f6] border-none rounded-xl py-3.5 px-5 text-sm font-bold text-[#004370] focus:ring-2 focus:ring-[#d4e3ff] outline-none transition-all">
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Email</label>
                    <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly disabled
                        class="w-full bg-slate-100/50 border-none rounded-xl py-3.5 px-5 text-sm font-bold text-slate-400 cursor-not-allowed outline-none">
                </div>
            </div>

            <div class="flex gap-4 pt-4 sticky bottom-0 bg-white pb-2">
                <button type="submit" name="btn_save" class="flex-1 bg-[#004370] text-white py-3.5 rounded-xl font-black text-sm hover:bg-[#003050] transition-colors shadow-lg shadow-[#004370]/20 active:scale-95">
                    Lưu thay đổi
                </button>
            </div>
        </form>
    </div>

    <script>
        const avatarInput = document.getElementById('avatar_input');
        const avatarPreview = document.getElementById('avatar_preview');

        avatarInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const imageUrl = URL.createObjectURL(file);
                avatarPreview.src = imageUrl;
            }
        });
    </script>
</body>
</html>