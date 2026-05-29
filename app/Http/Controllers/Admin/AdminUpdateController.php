<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\System\UpdateService;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;

class AdminUpdateController extends Controller
{
    protected UpdateService $updateService;

    public function __construct(UpdateService $updateService)
    {
        $this->updateService = $updateService;
    }

    public function index()
    {
        $title = 'ChargePanda Updates';
        $status = $this->updateService->getStatus();
        $lastCheckedAt = $this->updateService->lastCheckedAt();
        $wasSuccessful = $this->updateService->wasLastCheckSuccessful();

        return view('admin.updates', compact('title', 'status', 'lastCheckedAt', 'wasSuccessful'));
    }

    public function update(Request $request)
    {
        $status = $this->updateService->checkForUpdates(true);

        $state = $status['status'] ?? 'ok';

        if ($state === 'error') {
            Flash::error($status['message'] ?? 'Unable to refresh update status.');
        } elseif ($state === 'missing-license') {
            Flash::warning('Add your license key in Settings → Update to enable update checks.');
        } elseif ($status['update_available'] ?? false) {
            $version = $status['version'] ?? 'newer';
            Flash::success("Version {$version} is available. Review the details below to apply the update.");
        } else {
            Flash::success('ChargePanda is up to date.');
        }

        return redirect()->route('ch-admin.ch_admin_update');
    }

    public function apply(Request $request)
    {
        $request->validate([
            'confirmed_backup' => ['accepted'],
        ], [
            'confirmed_backup.accepted' => 'Please confirm that you have backed up your files and database before updating.',
        ]);

        $result = $this->updateService->applyUpdate();

        $state = $result['status'] ?? 'error';

        if ($state === 'updated') {
            $this->updateService->checkForUpdates(true);
            Flash::success($result['message'] ?? 'ChargePanda has been updated successfully.');
        } elseif ($state === 'no-update') {
            Flash::info($result['message'] ?? 'ChargePanda is already up to date.');
        } else {
            Flash::error($result['message'] ?? 'Automatic update failed. Please try again later.');
        }

        return redirect()->route('ch-admin.ch_admin_update');
    }

    public function runMigrations(Request $request)
    {
        $result = $this->updateService->runDatabaseMigrations();
        $status = $result['status'] ?? 'error';

        if ($request->wantsJson()) {
            return response()->json($result, $status === 'migrated' ? 200 : 500);
        }

        if ($status === 'migrated') {
            Flash::success($result['message'] ?? 'Database migrations completed successfully.');
        } else {
            Flash::error($result['message'] ?? 'Database migration failed. Please try again later.');
        }

        return redirect()->route('ch-admin.ch_admin_update');
    }

    public function update_status(Request $request)
    {
        $force = $request->boolean('force', false);
        $status = $this->updateService->getStatus($force);

        return response()->json($status);
    }
}
