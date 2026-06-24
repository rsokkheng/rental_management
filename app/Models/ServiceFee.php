<?php

namespace App\Models;

use App\Traits\HasActiveScope;
use Illuminate\Database\Eloquent\Model;

class ServiceFee extends Model
{
    use HasActiveScope;
    protected $fillable = ['name', 'description', 'fee_type', 'amount', 'unit_label', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function contracts()
    {
        return $this->belongsToMany(RentalContract::class, 'contract_service_fees')
            ->withPivot('custom_amount', 'is_active')
            ->withTimestamps();
    }
}
