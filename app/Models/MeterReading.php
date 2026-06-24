<?php

namespace App\Models;

use App\Traits\HasActiveScope;
use Illuminate\Database\Eloquent\Model;

class MeterReading extends Model
{
    use HasActiveScope;

    protected $fillable = [
        'contract_id', 'room_id', 'reading_month',
        'water_previous', 'water_current',
        'electricity_previous', 'electricity_current',
        'water_rate', 'electricity_rate', 'notes', 'recorded_by', 'is_active',
    ];

    protected $casts = ['reading_month' => 'date'];

    public function contract()
    {
        return $this->belongsTo(RentalContract::class, 'contract_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function getWaterUsageAttribute(): float
    {
        return max(0, $this->water_current - $this->water_previous);
    }

    public function getElectricityUsageAttribute(): float
    {
        return max(0, $this->electricity_current - $this->electricity_previous);
    }

    public function getWaterChargeAttribute(): float
    {
        $rate = $this->water_rate ?? optional(UtilityRate::currentRate('water'))->rate_per_unit ?? 0;
        return round($this->water_usage * $rate, 2);
    }

    public function getElectricityChargeAttribute(): float
    {
        $rate = $this->electricity_rate ?? optional(UtilityRate::currentRate('electricity'))->rate_per_unit ?? 0;
        return round($this->electricity_usage * $rate, 2);
    }
}
