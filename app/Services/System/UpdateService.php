<?php

namespace App\Services\System;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use ZipArchive;
use Throwable;

class UpdateService
{
    private const CACHE_KEY = 'update.cache';
    private const CACHE_EXPIRES_AT_KEY = 'update.cache_expires_at';
    private const LAST_CHECK_AT_KEY = 'update.last_check_at';
    private const LAST_CHECK_SUCCESS_KEY = 'update.last_check_successful';
    private const LICENSE_KEY = 'update.license_key';

    private const MODULE_UPDATE_CACHE_KEY        = 'module.update_cache';
    private const MODULE_UPDATE_CACHE_EXPIRES_KEY = 'module.update_cache_expires_at';
    private const CATALOG_CACHE_KEY              = 'module.catalog_cache';
    private const CATALOG_CACHE_EXPIRES_KEY      = 'module.catalog_cache_expires_at';

    public function currentVersion(): string
    {
        return (string) config('app.version', '1.1.0');
    }

    public function getLicenseKey(): ?string
    {
        $stored = $this->getSetting(self::LICENSE_KEY);

        if (blank($stored)) {
            return null;
        }

        try {
            return decrypt($stored);
        } catch (\Throwable $exception) {
            Log::warning('Unable to decrypt stored update license key.', [
                'exception' => $exception->getMessage(),
            ]);

            return null;
        }
    }

    public function hasLicense(): bool
    {
        return true;
    }

    public function lastCheckedAt(): ?Carbon
    {
        $value = $this->getSetting(self::LAST_CHECK_AT_KEY);

        if (blank($value)) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable $exception) {
            return null;
        }
    }

    public function wasLastCheckSuccessful(): bool
    {
        return (bool) $this->getSetting(self::LAST_CHECK_SUCCESS_KEY, false);
    }

    public function getStatus(bool $force = false): array
    {
        if (! $force && ! $this->shouldRefresh()) {
            if ($cached = $this->getCachedStatus()) {
                return $this->decorateStatus($cached);
            }
        }

        return $this->checkForUpdates($force);
    }

    public function checkForUpdates(bool $force = false): array
    {
        return $this->decorateStatus([
            'status' => 'ok',
            'update_available' => false,
            'message' => 'Your version of ChargePanda is up to date.',
            'version' => $this->currentVersion(),
            'support_active' => true,
        ], true);
    }

    public function applyUpdate(): array
    {
        $status = $this->checkForUpdates(true);

        if (($status['status'] ?? 'ok') !== 'ok') {
            return array_merge($status, [
                'status' => 'error',
                'message' => $status['message'] ?? 'Unable to verify update status.',
            ]);
        }

        if (! ($status['update_available'] ?? false)) {
            return array_merge($status, [
                'status' => 'no-update',
                'message' => 'ChargePanda is already running the latest version.',
            ]);
        }

        if (! ($status['support_active'] ?? false)) {
            return array_merge($status, [
                'status' => 'error',
                'message' => $status['message'] ?? 'An active support plan is required to install updates.',
            ]);
        }

        if (blank($status['download_url'] ?? null)) {
            return array_merge($status, [
                'status' => 'error',
                'message' => 'No download URL was provided for the available update.',
            ]);
        }

        $this->extendExecutionWindow();

        $tempDirectory = storage_path('app/update-temp/' . (string) Str::uuid());
        $archivePath = $tempDirectory . DIRECTORY_SEPARATOR . 'package.zip';
        $extractPath = $tempDirectory . DIRECTORY_SEPARATOR . 'extracted';

        try {
            File::makeDirectory($tempDirectory, 0755, true, true);

            $archive = $this->downloadArchive($status['download_url'], $archivePath);

            $this->validateChecksum($archive, $status['checksum'] ?? null, $status['checksum_algorithm'] ?? null);

            $sourcePath = $this->extractArchive($archive, $extractPath);

            $this->replaceApplicationFiles($sourcePath);

            if (filled($status['version'] ?? null)) {
                $this->updateEnvVersion($status['version']);
            }

            $this->runMigrations();
        } catch (\Throwable $exception) {
            Log::error('Automatic update failed.', [
                'download_url' => $status['download_url'] ?? null,
                'exception' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);

            return array_merge($status, [
                'status' => 'error',
                'message' => 'Automatic update failed. Please check the logs for details.',
            ]);
        } finally {
            $this->cleanupTemporaryDirectory($tempDirectory);
        }

        $freshStatus = $this->checkForUpdates(true);

        return array_merge($freshStatus, [
            'status' => 'updated',
            'message' => 'ChargePanda has been updated to version ' . ($status['version'] ?? 'latest') . '.',
        ]);
    }

    public function runDatabaseMigrations(): array
    {
        try {
            $this->extendExecutionWindow();
            $this->runMigrations();

            return [
                'status' => 'migrated',
                'message' => 'Database migrations completed successfully.',
            ];
        } catch (Throwable $exception) {
            Log::error('Manual database migration failed.', [
                'exception' => $exception->getMessage(),
            ]);

            $message = 'Database migration failed. Please review the logs for details.';

            if (config('app.debug')) {
                $message .= ' Error: ' . $exception->getMessage();
            }

            return [
                'status' => 'error',
                'message' => $message,
            ];
        }
    }

    protected function normalizeResponse(?array $response): array
    {
        $response = $response ?? [];

        return [
            'status' => 'ok',
            'update_available' => (bool) Arr::get($response, 'update_available', false),
            'version' => Arr::get($response, 'version'),
            'type' => Arr::get($response, 'type'),
            'download_url' => Arr::get($response, 'download_url'),
            'checksum' => Arr::get($response, 'checksum'),
            'checksum_algorithm' => Arr::get($response, 'checksum_algorithm'),
            'changelog' => Arr::get($response, 'changelog'),
            'released_at' => Arr::get($response, 'released_at'),
            'support_active' => (bool) Arr::get($response, 'support_active', false),
            'support_expires_at' => Arr::get($response, 'support_expires_at'),
            'message' => Arr::get($response, 'message'),
            'latest_version' => Arr::get($response, 'latest_version'),
            'latest_released_at' => Arr::get($response, 'latest_released_at'),
            'available_version'     => Arr::get($response, 'available_version'),
            'available_released_at' => Arr::get($response, 'available_released_at'),
            'modules'               => Arr::get($response, 'modules', []),
        ];
    }

    protected function decorateStatus(array $status, ?bool $hasLicense = null): array
    {
        $status['status'] = $status['status'] ?? 'ok';
        $status['update_available'] = (bool) ($status['update_available'] ?? false);
        $status['current_version'] = $status['current_version'] ?? $this->currentVersion();
        $status['license_key_present'] = $hasLicense ?? $this->hasLicense();
        $status['checked_at'] = $status['checked_at'] ?? Carbon::now()->toIso8601String();

        return $status;
    }

    protected function shouldRefresh(): bool
    {
        $expiresAt = $this->getSetting(self::CACHE_EXPIRES_AT_KEY);

        if (blank($expiresAt)) {
            return true;
        }

        try {
            return Carbon::now()->greaterThan(Carbon::parse($expiresAt));
        } catch (\Throwable $exception) {
            return true;
        }
    }

    protected function getCachedStatus(): ?array
    {
        $payload = $this->getSetting(self::CACHE_KEY);

        if (blank($payload)) {
            return null;
        }

        $decoded = json_decode($payload, true);

        return is_array($decoded) ? $decoded : null;
    }

    protected function storeStatus(array $status, bool $successful): void
    {
        $now = Carbon::now();
        $ttl = max(config('update.cache_ttl', 1800), 0);
        $expiresAt = $ttl === 0 ? null : $now->copy()->addSeconds($ttl)->toIso8601String();

        $status['checked_at'] = $status['checked_at'] ?? $now->toIso8601String();

        Setting::updateSettings([
            'update' => [
                'cache'                => json_encode($status),
                'last_check_at'        => $now->toIso8601String(),
                'cache_expires_at'     => $expiresAt,
                'last_check_successful' => $successful ? 1 : 0,
            ],
            'module' => [
                'update_cache'            => json_encode($status['modules'] ?? []),
                'update_cache_expires_at' => $expiresAt,
            ],
        ]);
    }

    protected function getSetting(string $key, $default = null)
    {
        $value = setting($key);

        return $value ?? $default;
    }

    protected function endpoint(): string
    {
        $base = rtrim((string) config('core.central_server_url', ''), '/');
        $path = ltrim((string) config('update.check_path', ''), '/');

        if ($base && $path) {
            return $base . '/' . $path;
        }

        return $base ?: $path;
    }

    public function getModuleUpdateCache(): array
    {
        $payload = $this->getSetting(self::MODULE_UPDATE_CACHE_KEY);

        if (blank($payload)) {
            return [];
        }

        $decoded = json_decode($payload, true);

        return is_array($decoded) ? $decoded : [];
    }

    public function getCatalog(bool $force = false): array
    {
        return [
            'modules' => [],
            'status' => 'ok',
            'message' => 'OK'
        ];
      }
       

    protected function buildModulePayload(): array
    {
        return \App\Models\Module::whereNotNull('slug')
            ->get(['slug', 'version'])
            ->map(fn ($m) => ['slug' => $m->slug, 'version' => $m->version ?? '0.0.0'])
            ->values()
            ->all();
    }

    protected function shouldRefreshCatalog(): bool
    {
        $expiresAt = $this->getSetting(self::CATALOG_CACHE_EXPIRES_KEY);

        if (blank($expiresAt)) {
            return true;
        }

        try {
            return Carbon::now()->greaterThan(Carbon::parse($expiresAt));
        } catch (\Throwable $e) {
            return true;
        }
    }

    protected function getCachedCatalog(): ?array
    {
        $payload = $this->getSetting(self::CATALOG_CACHE_KEY);

        if (blank($payload)) {
            return null;
        }

        $decoded = json_decode($payload, true);

        return is_array($decoded) ? $decoded : null;
    }

    protected function storeCatalog(array $data): void
    {
        $ttl       = (int) config('update.module_catalog_cache_ttl', 21600);
        $expiresAt = $ttl > 0 ? Carbon::now()->addSeconds($ttl)->toIso8601String() : null;

        Setting::updateSettings([
            'module' => [
                'catalog_cache'            => json_encode($data),
                'catalog_cache_expires_at' => $expiresAt,
            ],
        ]);
    }

    protected function extendExecutionWindow(): void
    {
        $limit = (int) config('update.operation_time_limit', 0);

        if ($limit < 0) {
            $limit = 0;
        }

        if (! function_exists('set_time_limit')) {
            return;
        }

        try {
            @set_time_limit($limit);
        } catch (\Throwable $exception) {
            Log::debug('Unable to adjust update execution time limit.', [
                'exception' => $exception->getMessage(),
            ]);
        }
    }

    protected function downloadArchive(string $url, string $destination): string
    {
        $response = Http::timeout(config('update.download_timeout', 60))
            ->retry(
                max(config('update.download_retry_attempts', 1), 1),
                max(config('update.download_retry_sleep', 1000), 0),
            )
            ->withHeaders(['Accept' => 'application/octet-stream'])
            ->get($url);

        if (! $response->successful()) {
            throw new RuntimeException('Failed to download the update package.');
        }

        $contents = $response->body();

        if ($contents === '' || $contents === null) {
            throw new RuntimeException('Received an empty update package.');
        }

        $directory = dirname($destination);

        if (! File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        if (File::put($destination, $contents) === false) {
            throw new RuntimeException('Unable to write the downloaded update package to disk.');
        }

        return $destination;
    }

    protected function validateChecksum(string $archivePath, ?string $expected, ?string $algorithm): void
    {
        if (blank($expected)) {
            return;
        }

        $algorithm = strtolower($algorithm ?? 'sha256');

        if (! in_array($algorithm, hash_algos(), true)) {
            throw new RuntimeException(sprintf('Unsupported checksum algorithm: %s.', $algorithm));
        }

        $actual = hash_file($algorithm, $archivePath);

        if ($actual === false || ! hash_equals($expected, $actual)) {
            throw new RuntimeException('Downloaded update failed checksum verification.');
        }
    }

    protected function extractArchive(string $archivePath, string $destination): string
    {
        if (! extension_loaded('zip')) {
            throw new RuntimeException('The PHP zip extension is required to extract update packages.');
        }

        if (! File::exists($destination)) {
            File::makeDirectory($destination, 0755, true);
        }

        $zip = new ZipArchive();

        if ($zip->open($archivePath) !== true) {
            throw new RuntimeException('Unable to open the downloaded update archive.');
        }

        if (! $zip->extractTo($destination)) {
            $zip->close();

            throw new RuntimeException('Failed to extract the update archive.');
        }

        $zip->close();

        return $this->resolveArchiveRoot($destination);
    }

    protected function resolveArchiveRoot(string $extractedPath): string
    {
        $entries = array_values(array_filter(scandir($extractedPath) ?: [], function ($entry) {
            return ! in_array($entry, ['.', '..'], true);
        }));

        if (count($entries) === 1) {
            $candidate = $extractedPath . DIRECTORY_SEPARATOR . $entries[0];

            if (is_dir($candidate)) {
                return $candidate;
            }
        }

        return $extractedPath;
    }

    protected function replaceApplicationFiles(string $source): void
    {
        $source = rtrim($source, DIRECTORY_SEPARATOR);

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($source, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        $prefix = $source . DIRECTORY_SEPARATOR;

        foreach ($iterator as $item) {
            $relative = ltrim(Str::after($item->getPathname(), $prefix), DIRECTORY_SEPARATOR);

            if ($relative === '' || $this->shouldSkipPath($relative)) {
                continue;
            }

            $target = base_path(str_replace('/', DIRECTORY_SEPARATOR, str_replace(chr(92), '/', $relative)));

            if ($item->isDir()) {
                if (! File::exists($target)) {
                    File::makeDirectory($target, 0755, true);
                }

                continue;
            }

            $parent = dirname($target);

            if (! File::exists($parent)) {
                File::makeDirectory($parent, 0755, true);
            }

            if (! File::copy($item->getPathname(), $target)) {
                throw new RuntimeException("Failed to copy file: {$relative}");
            }
        }
    }

    protected function shouldSkipPath(string $relativePath): bool
    {
        $normalized = ltrim(str_replace(chr(92), '/', $relativePath), '/');

        return $normalized === '.env';
    }

    protected function updateEnvVersion(string $version): void
    {
        $envPath = base_path('.env');

        if (! File::exists($envPath)) {
            return;
        }

        $contents = File::get($envPath);

        if (str_contains($contents, 'APP_VERSION=')) {
            $contents = preg_replace('/^APP_VERSION=.*/m', 'APP_VERSION=' . $version, $contents);
        } else {
            $contents = rtrim($contents) . "\nAPP_VERSION=" . $version . "\n";
        }

        File::put($envPath, $contents);

        // Update the runtime environment so env('APP_VERSION') returns the new
        // value within this process before any config reload can happen.
        putenv("APP_VERSION={$version}");
        $_ENV['APP_VERSION'] = $version;
        $_SERVER['APP_VERSION'] = $version;

        Artisan::call('config:clear');

        // Set in-memory config AFTER clearing so it is definitively the last write.
        config(['app.version' => $version]);
    }

    protected function runMigrations(): void
    {
        Artisan::call('migrate', ['--force' => true]);
    }

    protected function cleanupTemporaryDirectory(string $directory): void
    {
        if (File::isDirectory($directory)) {
            File::deleteDirectory($directory);

            return;
        }

        if (File::exists($directory)) {
            File::delete($directory);
        }
    }
}
