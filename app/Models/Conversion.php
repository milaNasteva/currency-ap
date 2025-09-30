<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversion extends Model
{
    protected $fillable = [
        'source_currency', 'target_currency',
        'value', 'converted_value', 'exchange_rate', 'provider', 'meta'
    ];

    protected $casts = [
        'value' => 'decimal:6',
        'converted_value' => 'decimal:6',
        'exchange_rate' => 'decimal:8',
        'meta' => 'array',
    ];
}
