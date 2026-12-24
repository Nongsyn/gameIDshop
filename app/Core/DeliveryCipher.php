<?php

class DeliveryCipher
{
    public static function encrypt(string $plainText): string
    {
        $key = self::key();
        $nonce = random_bytes(12);
        $tag = '';
        $cipherText = openssl_encrypt($plainText, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $nonce, $tag);
        if ($cipherText === false) {
            throw new RuntimeException('ไม่สามารถเข้ารหัสข้อมูลส่งมอบได้');
        }

        return 'v1:' . base64_encode($nonce . $tag . $cipherText);
    }

    public static function decrypt(string $value): string
    {
        if (!str_starts_with($value, 'v1:')) {
            throw new RuntimeException('ข้อมูลส่งมอบมีรูปแบบที่ไม่รองรับ');
        }

        $payload = base64_decode(substr($value, 3), true);
        if ($payload === false || strlen($payload) < 28) {
            throw new RuntimeException('ข้อมูลส่งมอบเสียหาย');
        }

        $plainText = openssl_decrypt(
            substr($payload, 28),
            'aes-256-gcm',
            self::key(),
            OPENSSL_RAW_DATA,
            substr($payload, 0, 12),
            substr($payload, 12, 16)
        );
        if ($plainText === false) {
            throw new RuntimeException('ไม่สามารถถอดรหัสข้อมูลส่งมอบได้ กรุณาตรวจสอบ APP_KEY');
        }

        return $plainText;
    }

    private static function key(): string
    {
        $configuredKey = getenv('APP_KEY');
        if ($configuredKey === false || $configuredKey === '') {
            throw new RuntimeException('กรุณากำหนด APP_KEY ก่อนจัดการข้อมูลส่งมอบ');
        }

        if (str_starts_with($configuredKey, 'base64:')) {
            $decoded = base64_decode(substr($configuredKey, 7), true);
            if ($decoded === false || strlen($decoded) < 32) {
                throw new RuntimeException('APP_KEY แบบ base64 ต้องถอดรหัสได้อย่างน้อย 32 ไบต์');
            }
            return substr(hash('sha256', $decoded, true), 0, 32);
        }

        return hash('sha256', $configuredKey, true);
    }
}
