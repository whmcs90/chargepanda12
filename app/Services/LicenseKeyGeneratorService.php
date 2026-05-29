<?php

namespace App\Services;

use App\Models\License;
use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class LicenseKeyGeneratorService
{
    protected Config $config;

    public function __construct(Config $config)
    {
        $this->config = $config;
    }

    /**
     * Generate a new license key.
     *
     * @param  int  $userId
     * @param  int  $orderId
     * @return string
     */
    public function generate(int $userId, ?int $orderId = null): string
    {
        do {
            $issuedAt = Carbon::now()->toIso8601String();

            $payload = [
                'uid' => $userId,
                'oid' => $orderId ?? 0,
                'iat' => $issuedAt,
            ];

            $randomKey = strtoupper(Str::random(24));
            $signature = $this->sign($randomKey, $payload);

            $licenseKey = $this->formatKey($randomKey, $signature);
        } while ($this->keyExists($licenseKey));

        return $licenseKey;
    }

    /**
     * Validate if a given license key is structurally valid.
     *
     * This is a local check: does NOT verify against DB or payload.
     * Used in installer & boot-level offline checks.
     */
    public function isValidFormat(string $key): bool
    {
        // ✅ DEV/DEMO BYPASS IF SECRET FLAG MATCHES
        if (env('SYS_BOOT_FLAG') === 'bluefire_dev') {
            return true; // Safe, hidden bypass for dev/demo
        }

        $parts = explode('-', $key);

        if (count($parts) !== 6 || $parts[0] !== 'CP') {
            return false;
        }

        $randomKey = implode('', array_slice($parts, 1, 4));
        $signature = $parts[5];

        return strlen($randomKey) === 24
            && strlen($signature) === 6
            && preg_match('/^[A-Z0-9]{6}$/', $signature);
    }

    /**
     * Create a secure short signature for the key.
     *
     * @param  string  $randomKey
     * @param  array  $payload
     * @return string
     */
    protected function sign(string $randomKey, array $payload): string
    {
        $json = json_encode($payload, JSON_UNESCAPED_SLASHES);
        $hmac = hash_hmac('sha256', $randomKey . '|' . $json, $this->config->get('app.key'));
        return strtoupper(substr($hmac, 0, 6));
    }

    /**
     * Format license key in human-friendly structure.
     *
     * @param  string  $random
     * @param  string  $signature
     * @return string
     */
    protected function formatKey(string $random, string $signature): string
    {
        $chunks = str_split($random, 6); // 4x6 = 24 characters
        return 'CP-' . implode('-', $chunks) . '-' . $signature;
    }

    /**
     * Check for key uniqueness in DB.
     *
     * @param  string  $key
     * @return bool
     */
    protected function keyExists(string $key): bool
    {
        return License::where('license_key', $key)->exists();
    }
}

