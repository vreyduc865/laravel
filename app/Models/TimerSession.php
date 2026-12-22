<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimerSession extends Model
{
    protected $fillable = [
        'user_id',
        'session_type',
        'duration',
        'start_time',
        'end_time'
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
        ];
    }

    // TIMER_SESSION N:1 USER
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
