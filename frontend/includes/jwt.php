<?php
/**
 * JWT helper - tự viết thuần PHP (HS256), không cần composer.
 * Theo workflow: payload { userId, role }.
 */

class JWT
{
    /**
     * Tạo JWT token
     * @param array $payload dữ liệu payload, ví dụ ['userId' => 1, 'role' => 'admin']
     * @param int $expireSeconds thời gian hết hạn tính bằng giây
     */
    public static function encode(array $payload, int $expireSeconds = JWT_EXPIRE): string
    {
        $header = self::base64UrlEncode(json_encode(['typ' => 'JWT', 'alg' => 'HS256']));

        $payload['iat'] = time();
        $payload['exp'] = time() + $expireSeconds;
        $payloadEncoded = self::base64UrlEncode(json_encode($payload));

        $signature = hash_hmac('sha256', "$header.$payloadEncoded", JWT_SECRET, true);
        $signatureEncoded = self::base64UrlEncode($signature);

        return "$header.$payloadEncoded.$signatureEncoded";
    }

    /**
     * Decode + verify JWT. Trả về payload (array) nếu hợp lệ, false nếu không hợp lệ/hết hạn.
     */
    public static function decode(?string $token)
    {
        if (!$token) return false;

        $parts = explode('.', $token);
        if (count($parts) !== 3) return false;

        [$header, $payload, $signature] = $parts;

        $validSignature = self::base64UrlEncode(
            hash_hmac('sha256', "$header.$payload", JWT_SECRET, true)
        );

        if (!hash_equals($validSignature, $signature)) {
            return false; // Token bị giả mạo / sai secret
        }

        $payloadData = json_decode(self::base64UrlDecode($payload), true);
        if (!$payloadData) return false;

        if (isset($payloadData['exp']) && time() > $payloadData['exp']) {
            return false; // Token hết hạn
        }

        return $payloadData;
    }

    private static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode(string $data): string
    {
        return base64_decode(strtr($data, '-_', '+/'));
    }
}
