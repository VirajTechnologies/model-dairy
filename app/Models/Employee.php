<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Employee extends Authenticatable
{
    protected $fillable = [
        'emp_code',
        'name',
        'phone',
        'username',
        'pin',
        'plain_pin',
        'printer_status',
        'last_lat',
        'last_lng',
        'last_accuracy',
        'last_location_at',
        'status',
    ];

    protected $hidden = [
        'pin',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'pin' => 'hashed',
            'last_lat' => 'float',
            'last_lng' => 'float',
            'last_accuracy' => 'integer',
            'last_location_at' => 'datetime',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->pin;
    }

    public function shops(): HasMany
    {
        return $this->hasMany(Shop::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function collections(): HasMany
    {
        return $this->hasMany(Collection::class);
    }

    public function locations(): HasMany
    {
        return $this->hasMany(EmployeeLocation::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'Active';
    }
}
