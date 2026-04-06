// Xử lý sự kiện đóng/mở menu ba chấm
function togglePostMenu(event, menuId) {
    // Ngăn chặn việc click truyền ra ngoài khiến menu tự đóng lại
    event.stopPropagation();
    
    const targetMenu = document.getElementById(menuId);
    
    // Đóng các menu khác (nếu có nhiều bài viết)
    document.querySelectorAll('.post-dropdown').forEach(menu => {
        if (menu.id !== menuId) {
            menu.classList.add('hidden');
        }
    });

    // Bật/tắt menu hiện tại
    if (targetMenu) {
        targetMenu.classList.toggle('hidden');
    }
}

// Tự động đóng menu khi bấm ra ngoài khoảng trống
document.addEventListener('click', function(event) {
    if (!event.target.closest('.post-menu-container')) {
        document.querySelectorAll('.post-dropdown').forEach(menu => {
            menu.classList.add('hidden');
        });
    }
});
/**
 * 1. HỘP THOẠI XÁC NHẬN XÓA
 */
function confirmDelete(event, message = "Bạn có chắc chắn muốn xóa bài viết này không?") {
    // Hiển thị hộp thoại confirm mặc định của trình duyệt
    const result = confirm(message);
    
    // Nếu người dùng chọn "Cancel" (hủy), ngăn chặn hành động chuyển trang/gửi form
    if (!result) {
        event.preventDefault();
        return false;
    }
    return true;
}

/**
 * 2. THÔNG BÁO LỖI FORM (Validation)
 */
function validateForm(formElement) {
    let isValid = true;
    const inputs = formElement.querySelectorAll('input[required], textarea[required]');

    inputs.forEach(input => {
        // Xóa thông báo lỗi cũ nếu có
        const oldError = input.parentElement.querySelector('.error-msg');
        if (oldError) oldError.remove();
        input.classList.remove('border-red-500', 'bg-red-50');

        // Kiểm tra để trống
        if (!input.value.trim()) {
            showError(input, "Trường này không được để trống");
            isValid = false;
        } 
        // Kiểm tra độ dài tiêu đề (ví dụ max 100 ký tự)
        else if (input.name === 'title' && input.value.length > 100) {
            showError(input, "Tiêu đề không được quá 100 ký tự");
            isValid = false;
        }
    });

    return isValid;
}

// Hàm phụ để hiển thị thông báo lỗi dưới ô nhập liệu
function showError(input, message) {
    input.classList.add('border-red-500', 'bg-red-50');
    const error = document.createElement('p');
    error.className = 'error-msg text-[10px] font-bold text-red-500 mt-2 ml-2 uppercase tracking-widest';
    error.innerText = message;
    input.parentElement.appendChild(error);
}