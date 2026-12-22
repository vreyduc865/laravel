<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiaryImage extends Model
{
    protected $fillable = [
        'diary_entry_id',
        'image_path'
    ];

    // DIARY_IMAGE N:1 DIARY_ENTRY
    public function diaryEntry(): BelongsTo
    {
        return $this->belongsTo(DiaryEntry::class);
    }
}
