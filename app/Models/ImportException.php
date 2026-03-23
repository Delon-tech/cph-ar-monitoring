<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportException extends Model
{
    protected $guarded = [];

    public function getErrorTypeBadgeAttribute(): string
    {
        $red    = ['CUSTOMER_NOT_FOUND', 'CUSTOMER_NULL', 'ORPHAN_PAYMENT', 'AMOUNT_NEGATIVE', 'INV_NULL'];
        $orange = ['DUPLICATE_INV_NO', 'DUPLICATE_PAY_ID', 'DUE_BEFORE_INV', 'DUPLICATE_CUSTOMER_CODE'];
        $yellow = ['INVALID_DATE', 'AMOUNT_ZERO', 'DUE_DATE_NULL', 'AMOUNT_NULL', 'STATUS_NONSTANDARD'];

        if (in_array($this->error_type, $red))    return 'bg-red-100 text-red-800';
        if (in_array($this->error_type, $orange))  return 'bg-orange-100 text-orange-800';
        if (in_array($this->error_type, $yellow))  return 'bg-yellow-100 text-yellow-800';

        return 'bg-gray-100 text-gray-800';
    }
}
