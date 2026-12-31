<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'sku',
        'sort_order',
        'name',
        'category',
        'category_id',
        'unit',
        'unit_id',
        'mrp',
        'price',
        'status',
        'availability',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'mrp' => 'decimal:2',
            'price' => 'decimal:2',
        ];
    }

    public function productCategory(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function productUnit(): BelongsTo
    {
        return $this->belongsTo(ProductUnit::class, 'unit_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isActive(): bool
    {
        return $this->availability === 'Active';
    }

    public function imageUrl(): string
    {
        if (! $this->image) {
            return asset('assets/logo.jpg');
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://') || str_starts_with($this->image, 'data:')) {
            return $this->image;
        }

        return asset(ltrim($this->image, '/'));
    }
}
