<?php

namespace App\Models;

use App\Traits\HasActiveScope;
use Illuminate\Database\Eloquent\Model;

class UtilityRate extends Model
{
    use HasActiveScope;
    protected $fillable = [
        'type', 'rate_per_unit', 'minimum_charge',
        'effective_from', 'effective_to', 'notes', 'is_active',
    ];

    protected $casts = [
        'effective_from' => 'date',
        'effective_to'   => 'date',
        'is_active'      => 'boolean',
    ];

    public static function currentRate(string $type): ?self
    {
        return static::where('type', $type)
            ->where('is_active', true)
            ->where('effective_from', '<=', now())
            ->where(function ($q) {
                $q->whereNull('effective_to')->orWhere('effective_to', '>=', now());
            })
            ->orderByDesc('effective_from')
            ->first();
    }
}
