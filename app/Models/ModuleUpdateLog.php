<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * ModuleUpdateLog
 *
 * Tracks every update attempt for an installed module.
 * Created at `pending` status and updated as the update progresses.
 */
class ModuleUpdateLog extends Model
{
    protected $fillable = [
        'module_slug',
        'from_version',
        'to_version',
        'status',
        'error_message',
        'changelog',
        'initiated_by',
        'finished_at',
    ];

    protected $casts = [
        'finished_at' => 'datetime',
    ];

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    public function scopeForModule($query, string $slug)
    {
        return $query->where('module_slug', $slug);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public function isFinished(): bool
    {
        return in_array($this->status, ['completed', 'failed', 'rolled_back'], true);
    }

    public function markCompleted(string $changelog = ''): void
    {
        $this->update([
            'status'      => 'completed',
            'changelog'   => $changelog ?: $this->changelog,
            'finished_at' => now(),
        ]);
    }

    public function markFailed(string $error): void
    {
        $this->update([
            'status'        => 'failed',
            'error_message' => $error,
            'finished_at'   => now(),
        ]);
    }

    public function markRolledBack(string $error): void
    {
        $this->update([
            'status'        => 'rolled_back',
            'error_message' => $error,
            'finished_at'   => now(),
        ]);
    }
}
