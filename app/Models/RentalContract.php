<?php

namespace App\Models;

use App\Traits\HasActiveScope;
use Illuminate\Database\Eloquent\Model;

class RentalContract extends Model
{
    use HasActiveScope;

    protected $fillable = [
        'contract_number', 'room_id', 'tenant_id', 'start_date', 'end_date',
        'monthly_rent', 'deposit_amount', 'deposit_paid_at',
        'water_rate_per_unit', 'electricity_rate_per_unit', 'status', 'notes', 'is_active',
    ];

    protected $casts = [
        'start_date'      => 'date',
        'end_date'        => 'date',
        'deposit_paid_at' => 'date',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'contract_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'contract_id');
    }

    public function meterReadings()
    {
        return $this->hasMany(MeterReading::class, 'contract_id');
    }

    public function serviceFees()
    {
        return $this->belongsToMany(ServiceFee::class, 'contract_service_fees')
            ->withPivot('custom_amount', 'is_active')
            ->withTimestamps();
    }

    public function contractServiceFees()
    {
        return $this->hasMany(ContractServiceFee::class, 'contract_id');
    }

    public function assignments()
    {
        return $this->hasMany(RoomAssignment::class);
    }

    public static function generateContractNumber(): string
    {
        $last = static::latest()->first();
        $number = $last ? (int) substr($last->contract_number, 4) + 1 : 1;
        return 'CTR-' . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    public function getOutstandingBalanceAttribute(): float
    {
        return $this->invoices()
            ->whereIn('status', ['unpaid', 'partial'])
            ->sum('total_amount')
            - $this->invoices()
            ->whereIn('status', ['unpaid', 'partial'])
            ->sum('paid_amount');
    }
}
