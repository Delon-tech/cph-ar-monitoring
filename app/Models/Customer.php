<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $guarded = [];

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function getTotalOutstandingAttribute(): int
    {
        return (int) $this->invoices()->sum('outstanding');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'Active'   => 'bg-green-100 text-green-800',
            'Inactive' => 'bg-gray-100 text-gray-800',
            default    => 'bg-gray-100 text-gray-800',
        };
    }
}
