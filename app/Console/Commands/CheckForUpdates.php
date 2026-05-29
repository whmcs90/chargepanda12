<?php

namespace App\Console\Commands;

use App\Services\System\UpdateService;
use Illuminate\Console\Command;

class CheckForUpdates extends Command
{
    protected $signature = 'cp:check-updates {--force : Force a remote update status refresh}';

    protected $description = 'Check for ChargePanda updates and cache the latest status.';

    public function handle(UpdateService $updateService): int
    {
        $status = $updateService->checkForUpdates((bool) $this->option('force'));
        $state = $status['status'] ?? 'ok';

        if ($state === 'error') {
            $this->error($status['message'] ?? 'Unable to contact the update service.');

            return self::FAILURE;
        }

        if ($state === 'missing-license') {
            $this->warn('License key missing. Configure it via the admin panel to enable update checks.');

            return self::SUCCESS;
        }

        if ($status['update_available'] ?? false) {
            $this->info(sprintf('Update available: version %s (%s).', $status['version'] ?? 'unknown', $status['type'] ?? 'major'));
        } else {
            $this->info('ChargePanda is up to date.');
        }

        return self::SUCCESS;
    }
}
