<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shop extends Model
{
    protected $fillable = [
        'shop_code',
        'name',
        'owner',
        'phone',
        'city',
        'address',
        'employee_id',
        'credit_due',
        'last_paid_on',
    ];

    protected function casts(): array
    {
        return [
            'credit_due' => 'decimal:2',
            'last_paid_on' => 'date',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function collections(): HasMany
    {
        return $this->hasMany(Collection::class);
    }

    public function agingLabel(): string
    {
        if ((float) $this->credit_due <= 0) {
            return 'Settled';
        }

        $lastCredit = $this->orders()
            ->where('status', 'Confirmed')
            ->where('payment_mode', 'Credit')
            ->latest()
            ->first()?->created_at;

        $anchor = $this->last_paid_on ?: $lastCredit ?: $this->created_at;
        if ($this->last_paid_on && $lastCredit && $lastCredit->gt($this->last_paid_on)) {
            $anchor = $lastCredit;
        }

        $days = $anchor ? abs($anchor->diffInDays(now())) : 0;

        if ($days >= 15) {
            return '15+ Days';
        }

        if ($days >= 7) {
            return '7+ Days';
        }

        return 'Current';
    }
}
