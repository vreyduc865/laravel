<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiaryEntry extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'content',
        'color',
        'date'
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    // DIARY_ENTRY N:1 USER
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // DIARY_ENTRY 1:N DIARY_IMAGE
    public function images(): HasMany
    {
        return $this->hasMany(DiaryImage::class);
    }
}
