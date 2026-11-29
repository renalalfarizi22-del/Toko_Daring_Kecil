<?php

namespace App\Services;

use RuntimeException;

class AddressCipher
{
    private const CIPHER = 'aes-256-gcm';
    private const NONCE_LENGTH = 12;
    private const TAG_LENGTH = 16;

    /**
     * Enkripsi alamat pengiriman dengan AES-256-GCM dan nonce acak 12 byte.
     * Format keluaran biner: nonce (12B) . tag (16B) . ciphertext.
     */
    public static function encrypt(string $plaintext): string
    {
        $key = self::resolveKey();
        $nonce = random_bytes(self::NONCE_LENGTH);
        $tag = '';

        $ciphertext = openssl_encrypt(
            $plaintext,
            self::CIPHER,
            $key,
            OPENSSL_RAW_DATA,
            $nonce,
            $tag,
            '',
            self::TAG_LENGTH
        );

        if ($ciphertext === false || strlen($tag) !== self::TAG_LENGTH) {
            throw new RuntimeException('Gagal mengenkripsi alamat pengiriman.');
        }

        return $nonce . $tag . $ciphertext;
    }

    /**
     * Dekripsi payload biner (nonce 12B + tag 16B + ciphertext) menggunakan AES-256-GCM.
     */
    public static function decrypt(string $payload): string
    {
        $minLength = self::NONCE_LENGTH + self::TAG_LENGTH;

        if (strlen($payload) < $minLength) {
            throw new RuntimeException('Format data terenkripsi tidak valid.');
        }

        $key = self::resolveKey();
        $nonce = substr($payload, 0, self::NONCE_LENGTH);
        $tag = substr($payload, self::NONCE_LENGTH, self::TAG_LENGTH);
        $ciphertext = substr($payload, $minLength);

        $plaintext = openssl_decrypt(
            $ciphertext,
            self::CIPHER,
            $key,
            OPENSSL_RAW_DATA,
            $nonce,
            $tag
        );

        if ($plaintext === false) {
            throw new RuntimeException('Dekripsi alamat gagal atau data telah dimodifikasi.');
        }

        return $plaintext;
    }

    /**
     * Ambil kunci 32-byte dari APP_KEY (config/env) tanpa hardcode di kode sumber.
     */
    private static function resolveKey(): string
    {
        $configuredKey = (string) config('app.key', '');

        if ($configuredKey === '') {
            throw new RuntimeException('APP_KEY belum dikonfigurasi.');
        }

        if (str_starts_with($configuredKey, 'base64:')) {
            $decoded = base64_decode(substr($configuredKey, 7), true);
            if ($decoded === false || strlen($decoded) !== 32) {
                throw new RuntimeException('APP_KEY base64 harus menghasilkan kunci 32 byte.');
            }

            return $decoded;
        }

        if (strlen($configuredKey) !== 32) {
            throw new RuntimeException('APP_KEY harus berukuran 32 byte untuk AES-256-GCM.');
        }

        return $configuredKey;
    }
}
