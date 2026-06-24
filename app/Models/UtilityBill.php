<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UtilityBill extends Model
{
    protected $fillable = [
        'contract_id', 'billing_month', 'electricity_previous', 'electricity_current',
        'electricity_unit_price', 'water_previous', 'water_current', 'water_unit_price',
        'extra_charges', 'extra_description', 'total_amount', 'due_date', 'status',
    ];

    protected $casts = [
        'billing_month' => 'date',
        'due_date'      => 'date',
    ];

    public function contract()
    {
        return $this->belongsTo(RentalContract::class, 'contract_id');
    }

    public function calculateTotal(): float
    {
        $electricity = ($this->electricity_current - $this->electricity_previous) * $this->electricity_unit_price;
        $water = ($this->water_current - $this->water_previous) * $this->water_unit_price;
        return $electricity + $water + $this->extra_charges;
    }
}
