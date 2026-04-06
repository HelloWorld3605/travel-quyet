<?php
class JWTHelper {
    private static $secret_key = "QUAN_KA_KA_SECRET_KEY_123"; // Chìa khóa bí mật

    // 1. Tạo Access Token (Hạn ngắn)
    public static function createToken($data, $exp = 3600) { 
        $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);
        $payload = json_encode(array_merge($data, ['exp' => time() + $exp]));
        
        $base64UrlHeader = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
        $base64UrlPayload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));
        
        $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, self::$secret_key, true);
        $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));
        
        return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
    }

    // 2. Tạo Refresh Token (Hạn dài - 7 ngày)
    public static function createRefreshToken($data) {
        return self::createToken($data, 604800); 
    }

    // 3. Kiểm tra & Giải mã Token
    public static function decodeToken($token) {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return false;
        
        list($header, $payload, $signature) = $parts;
        $validSignature = hash_hmac('sha256', $header . "." . $payload, self::$secret_key, true);
        $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($validSignature));

        if ($base64UrlSignature !== $signature) return false;

        $payloadData = json_decode(base64_decode($payload), true);
        if ($payloadData['exp'] < time()) return false; 

        return $payloadData;
    }
} // <--- Dấu đóng Class phải nằm cuối cùng như thế này!
?>