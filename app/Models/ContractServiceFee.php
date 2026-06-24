<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContractServiceFee extends Model
{
    protected $fillable = ['contract_id', 'service_fee_id', 'custom_amount', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function contract()
    {
        return $this->belongsTo(RentalContract::class, 'contract_id');
    }

    public function serviceFee()
    {
        return $this->belongsTo(ServiceFee::class);
    }

    public function getEffectiveAmountAttribute(): float
    {
        return $this->custom_amount ?? $this->serviceFee->amount;
    }
}
