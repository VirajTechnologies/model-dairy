<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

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

    public function scopeVisibleToEmployee(Builder $query, int $employeeId): Builder
    {
        return $query->where(function (Builder $shops) use ($employeeId) {
            $shops->whereNull('employee_id')->orWhere('employee_id', $employeeId);
        });
    }

    public function isVisibleToEmployee(int $employeeId): bool
    {
        return $this->employee_id === null || (int) $this->employee_id === $employeeId;
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function collections(): HasMany
    {
        return $this->hasMany(Collection::class);
    }

    public function scopeDueWithAging(Builder $query): Builder
    {
        $lastCredit = Order::query()
            ->select('shop_id')
            ->selectRaw('MAX(created_at) as last_credit_at')
            ->where('status', 'Confirmed')
            ->where('payment_mode', 'Credit')
            ->groupBy('shop_id');

        return $query
            ->from('shops')
            ->where('shops.credit_due', '>', 0)
            ->leftJoinSub($lastCredit, 'last_credit', 'last_credit.shop_id', '=', 'shops.id')
            ->select('shops.*')
            ->addSelect('last_credit.last_credit_at');
    }

    public function scopeAging(Builder $query, string $aging): Builder
    {
        $days = static::agingDaysSql();

        return match ($aging) {
            '15+ Days' => $query->whereRaw($days.' >= 15'),
            '7+ Days' => $query->whereRaw($days.' >= 7 AND '.$days.' < 15'),
            'Current' => $query->whereRaw($days.' < 7'),
            default => $query,
        };
    }

    public static function agingDaysSql(): string
    {
        return 'DATEDIFF(CURDATE(), DATE(CASE
            WHEN shops.last_paid_on IS NULL THEN COALESCE(last_credit.last_credit_at, shops.created_at)
            WHEN last_credit.last_credit_at IS NOT NULL AND DATE(last_credit.last_credit_at) > shops.last_paid_on THEN last_credit.last_credit_at
            ELSE shops.last_paid_on
        END))';
    }

    public function agingLabel(): string
    {
        if ((float) $this->credit_due <= 0) {
            return 'Settled';
        }

        $loadedCredit = $this->getAttribute('last_credit_at');
        $lastCredit = $loadedCredit
            ? Carbon::parse($loadedCredit)
            : $this->orders()
                ->where('status', 'Confirmed')
                ->where('payment_mode', 'Credit')
                ->latest()
                ->first()?->created_at;

        $anchor = $this->last_paid_on ?: $lastCredit ?: $this->created_at;
        if ($this->last_paid_on && $lastCredit && $lastCredit->toDateString() > $this->last_paid_on->toDateString()) {
            $anchor = $lastCredit;
        }

        $days = $anchor ? abs(Carbon::parse($anchor)->startOfDay()->diffInDays(now()->startOfDay())) : 0;

        if ($days >= 15) {
            return '15+ Days';
        }

        if ($days >= 7) {
            return '7+ Days';
        }

        return 'Current';
    }
}
