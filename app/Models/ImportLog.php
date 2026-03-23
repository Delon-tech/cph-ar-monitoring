<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImportLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'filename',
        'status',
        'records_processed',
        'exceptions_found',
        'duration_seconds',
    ];

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'Success' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'Failed'  => 'bg-rose-50 text-rose-700 border-rose-200',
            'Cleared' => 'bg-slate-100 text-slate-600 border-slate-200',
            default   => 'bg-slate-50 text-slate-500 border-slate-200',
        };
    }
}
