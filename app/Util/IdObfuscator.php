<?php

namespace App\Util;

use Illuminate\Support\Str;

final class IdObfuscator
{
    private const PREFIX = 'gid://chargepanda/Order/';
    private const ENCODED_PREFIX = 'o_'; // for URL-friendliness

    /**
     * Encode an order ID into a Shopify-style obfuscated ID.
     */
    public static function encode(int $id): string
    {
        $raw = self::PREFIX . $id;
        $base64 = base64_encode($raw);

        // Make it URL-safe and add a prefix
        return self::ENCODED_PREFIX . rtrim(strtr($base64, '+/', '-_'), '=');
    }

    /**
     * Decode the obfuscated ID back to the original order ID.
     */
    public static function decode(string $input): ?int
    {
        if (!Str::startsWith($input, self::ENCODED_PREFIX)) {
            return null;
        }

        $encoded = Str::after($input, self::ENCODED_PREFIX);

        // Restore base64 encoding
        $base64 = strtr($encoded, '-_', '+/');
        $base64 = str_pad($base64, strlen($base64) % 4 === 0 ? strlen($base64) : strlen($base64) + 4 - strlen($base64) % 4, '=', STR_PAD_RIGHT);

        $decoded = base64_decode($base64, true);

        if (!$decoded || !Str::startsWith($decoded, self::PREFIX)) {
            return null;
        }

        $id = Str::after($decoded, self::PREFIX);

        return ctype_digit($id) ? (int) $id : null;
    }
}
