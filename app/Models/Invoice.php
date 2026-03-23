<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    protected $guarded = [];

    protected $casts = [
        'invoice_date' => 'date',
        'due_date'     => 'date',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /* ── Aging / Risk calculators ────────────────────────── */

    public static function calcAging(?string $dueDate): string
    {
        if (empty($dueDate)) {
            return 'Unknown';
        }

        try {
            $due  = Carbon::parse($dueDate);
            $days = Carbon::today()->diffInDays($due, false); // positive = future

            if ($days >= 0) return 'Current';
            if (abs($days) <= 30) return '1-30 Days';
            if (abs($days) <= 60) return '31-60 Days';
            return '60+ Days';
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }

    public static function calcRisk(string $aging): string
    {
        return match ($aging) {
            'Current'    => 'Low',
            '1-30 Days'  => 'Medium',
            '31-60 Days' => 'High',
            '60+ Days'   => 'High',
            default      => 'High',
        };
    }

    /* ── Recalculate outstanding / aging / risk / status ── */

    public function recalculate(): void
    {
        $totalPaid   = (int) $this->payments()->where('amount_paid', '>', 0)->sum('amount_paid');
        $outstanding = max(0, $this->amount - $totalPaid);
        $aging       = self::calcAging($this->due_date?->format('Y-m-d'));
        $risk        = self::calcRisk($aging);

        if ($outstanding <= 0) {
            $status = 'Paid';
        } elseif ($totalPaid > 0 && $outstanding > 0) {
            $status = 'Partially Paid';
        } else {
            $status = 'Open';
        }

        $this->update([
            'outstanding'    => $outstanding,
            'aging_category' => $aging,
            'risk_level'     => $risk,
            'status'         => $status,
        ]);
    }

    /* ── Badge accessors ─────────────────────────────────── */

    public function getAgingBadgeAttribute(): string
    {
        return match ($this->aging_category) {
            'Current'    => 'bg-green-100 text-green-800',
            '1-30 Days'  => 'bg-yellow-100 text-yellow-800',
            '31-60 Days' => 'bg-orange-100 text-orange-800',
            '60+ Days'   => 'bg-red-100 text-red-800',
            default      => 'bg-gray-100 text-gray-800',
        };
    }

    public function getRiskBadgeAttribute(): string
    {
        return match ($this->risk_level) {
            'Low'    => 'bg-green-100 text-green-800',
            'Medium' => 'bg-yellow-100 text-yellow-800',
            'High'   => 'bg-red-100 text-red-800',
            default  => 'bg-gray-100 text-gray-800',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'Paid'           => 'bg-green-100 text-green-800',
            'Partially Paid' => 'bg-yellow-100 text-yellow-800',
            'Open'           => 'bg-red-100 text-red-800',
            default          => 'bg-gray-100 text-gray-800',
        };
    }
}
