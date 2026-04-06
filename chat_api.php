<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/env.php';

// ==========================================
// CẤU HÌNH DATABASE
// ==========================================
$db_host = 'localhost';
$db_port = 3306; 
$db_name = 'travel_blog_db';
$db_user = 'root';
$db_pass = '123456';
$openai_api_key = env('OPENAI_API_KEY', '');

if ($openai_api_key === '') {
    echo json_encode(['status' => 'error', 'message' => 'Thiếu cấu hình OPENAI_API_KEY trong file .env']);
    exit;
}

try {
    $dsn = "mysql:host=$db_host;port=$db_port;dbname=$db_name;charset=utf8mb4";
    $pdo = new PDO($dsn, $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Lỗi kết nối CSDL: ' . $e->getMessage()]);
    exit;
}

$action = $_POST['action'] ?? '';

// ==========================================
// XÁC THỰC PHIÊN LÀM VIỆC (Duyệt khách vãng lai)
// ==========================================
$is_logged_in = isset($_SESSION['user_id']) || isset($_SESSION['email']);

if (!$is_logged_in && $action !== 'clear') {
    echo json_encode([
        'status' => 'auth_required',
        'message' => 'Vui lòng đăng nhập hoặc đăng ký tài khoản để sử dụng tính năng AI nhằm lưu trữ lịch sử cá nhân hóa.'
    ]);
    exit;
}

// ==========================================
// KHỞI TẠO CỬA SỔ & LỜI CHÀO CÁ NHÂN HÓA
// ==========================================
if ($action === 'init') {
    $username = $_SESSION['fullname'] ?? $_SESSION['name'] ?? 'bạn';
    $welcome_msg = "Chào $username! Mình là TripGenie, trợ lý ảo của Việt Nam Travel.\n\n💡 *Gợi ý cho bạn:*\n- Tìm chuyến đi 3 ngày 2 đêm xuất phát từ Hà Nội dưới 3 triệu đồng.\n- Gợi ý lịch trình Foodtour Huế.";
    
    if (!isset($_SESSION['chat_history'])) {
        $_SESSION['chat_history'] =[];
    }
    echo json_encode(['status' => 'success', 'message' => $welcome_msg]);
    exit;
}

// ==========================================
// DỌN DẸP BỘ NHỚ NGỮ CẢNH (Giải phóng tài nguyên)
// ==========================================
if ($action === 'clear') {
    unset($_SESSION['chat_history']);
    echo json_encode(['status' => 'success']);
    exit;
}

// ==========================================
// TIẾP NHẬN & XỬ LÝ CÂU HỎI
// ==========================================
if ($action === 'chat') {
    $user_message = trim($_POST['message'] ?? '');
    if (empty($user_message)) exit;

    // -------------------------------------------------------------------------
    // BƯỚC 1: TIỀN XỬ LÝ (BÓC TÁCH TỪ KHÓA: ĐỊA ĐIỂM, MỨC GIÁ, DANH MỤC)
    // -------------------------------------------------------------------------
    // Bóc tách nhanh các con số (ngân sách) và các cụm từ (địa điểm, danh mục)
    preg_match_all('/\b\d+(?:\.\d+)*(?:tr|triệu|k|ngàn|nghìn)?\b/i', $user_message, $price_matches);
    $words = explode(' ', mb_strtolower($user_message, 'UTF-8'));
    
    // Loại bỏ các từ nối vô nghĩa, chỉ giữ từ khóa quan trọng > 3 ký tự
    $stop_words =['muốn', 'tìm', 'một', 'chuyến', 'đi', 'với', 'cho', 'có', 'thể', 'của', 'ở', 'đến', 'từ'];
    $keywords = array_filter($words, function($w) use ($stop_words) {
        $w = trim($w);
        return mb_strlen($w, 'UTF-8') >= 3 && !in_array($w, $stop_words);
    });

    // -------------------------------------------------------------------------
    // BƯỚC 2: TRUY VẤN CƠ SỞ DỮ LIỆU NỘI BỘ (3 ĐẾN 5 BÀI BLOG CÔNG KHAI)
    // -------------------------------------------------------------------------
    $context_data = "";
    $db_items =[];
    
    if (!empty($keywords)) {
        $likes = implode(' OR ', array_fill(0, count($keywords), 'title LIKE ? OR content LIKE ?'));
        $params = [];
        foreach ($keywords as $k) {
            $params[] = "%$k%";
            $params[] = "%$k%";
        }
        
        // Rút trích: Tiêu đề, địa điểm (location_id), chi phí trung bình, trích dẫn nội dung ngắn
        $sql = "SELECT blog_id, title, location_id, cost_per_person, SUBSTRING(content, 1, 250) as snippet 
                FROM blogs 
                WHERE privacy_status = 'PUBLIC' AND ($likes) 
                ORDER BY created_at DESC 
                LIMIT 5"; // Lấy ra tối đa 5 bài nổi bật nhất
                
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if ($results) {
            $context_data = "DỮ LIỆU CÁC BÀI BLOG THỰC TẾ TRONG HỆ THỐNG:\n";
            foreach ($results as $row) {
                $db_items[] = $row;
                $cost = is_numeric($row['cost_per_person']) ? number_format($row['cost_per_person']) . " VNĐ" : "Đang cập nhật";
                $context_data .= "- Tiêu đề: {$row['title']} | Địa điểm: {$row['location_id']} | Chi phí trung bình: {$cost} | Trích dẫn ngắn: {$row['snippet']}...\n";
            }
        }
    }

    // -------------------------------------------------------------------------
    // BƯỚC 3: ĐÓNG GÓI PROMPT CÓ NGỮ CẢNH (KÈM NHẬN DIỆN ĐẠO ĐỨC/LẠC ĐỀ)
    // -------------------------------------------------------------------------
    $system_prompt = "Bạn là trợ lý AI mảng du lịch của Việt Nam Travel.
    YÊU CẦU NGHIỆP VỤ NGHIÊM NGẶT:
    1. Trả lời tư vấn chuyến đi dựa trên[DỮ LIỆU CÁC BÀI BLOG THỰC TẾ] ở dưới (nếu có) để khớp với tiêu chí của người dùng.
    2. Nếu người dùng cố tình nhập các câu hỏi vi phạm tiêu chuẩn đạo đức, chứa từ ngữ thô tục hoặc hỏi những vấn đề không liên quan đến du lịch, BẠN PHẢI TỰ ĐỘNG TỪ CHỐI LỊCH SỰ và yêu cầu họ quay lại chủ đề trọng tâm của trang web. Không giải đáp bất kỳ chủ đề nào ngoài du lịch.
    3. Trả lời mạch lạc, xưng 'mình' và gọi 'bạn'.";

    $messages = [["role" => "system", "content" => $system_prompt]];

    // Nạp toàn bộ chuỗi tin nhắn hỏi và đáp trước đó (Bộ nhớ ngữ cảnh)
    if (isset($_SESSION['chat_history'])) {
        foreach ($_SESSION['chat_history'] as $hist) {
            $messages[] = $hist;
        }
    }

    // Gói dữ liệu lấy từ Database và câu hỏi gốc
    $current_prompt = $context_data . "\nCâu hỏi của người dùng: " . $user_message;
    $messages[] = ["role" => "user", "content" => $current_prompt];

    // -------------------------------------------------------------------------
    // BƯỚC 4: GỌI API & THIẾT LẬP BỘ ĐẾM THỜI GIAN (30 GIÂY)
    // -------------------------------------------------------------------------
    $ch = curl_init('https://api.openai.com/v1/chat/completions');
    $payload = json_encode([
        'model' => 'gpt-3.5-turbo',
        'messages' => $messages,
        'temperature' => 0.7
    ]);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER,[
        'Content-Type: application/json',
        'Authorization: Bearer ' . $openai_api_key
    ]);
    
    // Nếu thời gian chờ vượt quá 30 giây mà không nhận được phản hồi
    curl_setopt($ch, CURLOPT_TIMEOUT, 30); 

    $response = curl_exec($ch);
    
    // Ngắt kết nối và trả về thông báo xin lỗi tránh treo trình duyệt
    if(curl_errno($ch)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Rất xin lỗi bạn, hiện tại máy chủ AI hoặc kết nối mạng đang gặp sự cố. Vui lòng thử lại sau giây lát nhé!'
        ]);
        curl_close($ch);
        exit;
    }
    curl_close($ch);

    $ai_data = json_decode($response, true);
    $ai_text = $ai_data['choices'][0]['message']['content'] ?? 'Xin lỗi, mình gặp chút khó khăn khi xử lý câu hỏi này.';

    // -------------------------------------------------------------------------
    // BƯỚC 5: HẬU XỬ LÝ (TỰ ĐỘNG CHUYỂN TÊN TIÊU ĐỀ THÀNH ĐƯỜNG DẪN HYPERLINK)
    // -------------------------------------------------------------------------
    if (!empty($db_items)) {
        foreach ($db_items as $item) {
            $title = $item['title'];
            // Đường dẫn đến trang chi tiết bài review
            $url = "post-detail.php?id=" . $item['blog_id']; 
            
            // Dò tìm cụm từ trong câu trả lời trùng khớp với tiêu đề bài blog
            $link_html = "<a href='{$url}' target='_blank' class='text-[#004370] font-black underline hover:text-[#13ecda] transition-colors'>" . $title . "</a>";
            $ai_text = str_replace($title, $link_html, $ai_text);
        }
    }

    // -------------------------------------------------------------------------
    // BƯỚC 6: LƯU TRỮ VÀO BỘ NHỚ NGỮ CẢNH CỦA PHIÊN LÀM VIỆC
    // -------------------------------------------------------------------------
    $_SESSION['chat_history'][] =["role" => "user", "content" => $user_message];
    $_SESSION['chat_history'][] =["role" => "assistant", "content" => $ai_text];

    // Đẩy đoạn văn bản phản hồi hoàn chỉnh lên cửa sổ trò chuyện
    $ai_text_formatted = nl2br(preg_replace('/(?:\r\n|\r|\n)/', '<br>', $ai_text));

    echo json_encode([
        'status' => 'success',
        'message' => $ai_text_formatted
    ]);
}
?>