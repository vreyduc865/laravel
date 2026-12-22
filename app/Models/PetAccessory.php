<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PetAccessory extends Model
{
    protected $fillable = [
        'pet_id',
        'image_path',
        'is_premium',
        'is_unlocked',
        'is_equipped'
    ];

    protected function casts(): array
    {
        return [
            'is_premium' => 'boolean',
            'is_unlocked' => 'boolean',
            'is_equipped' => 'boolean',
        ];
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }
}