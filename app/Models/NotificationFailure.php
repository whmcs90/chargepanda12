<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationFailure extends Model
{
    use HasFactory;

    protected $fillable = [
        'notification_type',
        'notifiable_type',
        'notifiable_id',
        'channel',
        'exception',
        'data',
        'is_fixed',
        'retry_count',
    ];

    protected $casts = [
        'data' => 'array',
        'is_fixed' => 'boolean',
    ];
}
