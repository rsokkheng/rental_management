<?php

namespace App\Models;

use App\Traits\HasActiveScope;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasActiveScope;

    protected $fillable = [
        'invoice_id', 'contract_id', 'amount', 'payment_date',
        'payment_method', 'reference_number', 'notes', 'received_by', 'is_active',
    ];

    protected $casts = ['payment_date' => 'date'];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function contract()
    {
        return $this->belongsTo(RentalContract::class, 'contract_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
