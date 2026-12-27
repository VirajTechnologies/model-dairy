<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductUnit extends Model
{
    protected $fillable = [
        'code',
        'name',
        'status',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'unit_id');
    }

    public function isActive(): bool
    {
        return $this->status === 'Active';
    }

    public static function nextCode(): string
    {
        $max = static::query()->pluck('code')->map(fn ($code) => (int) str_replace('UNT-', '', $code))->max();

        return 'UNT-'.str_pad((string) (($max ?: 0) + 1), 2, '0', STR_PAD_LEFT);
    }
}
