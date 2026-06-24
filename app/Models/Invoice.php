<?php

namespace App\Models;

use App\Traits\HasActiveScope;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasActiveScope;

    protected $fillable = [
        'invoice_number', 'contract_id', 'invoice_month', 'due_date',
        'rent_amount', 'water_amount', 'electricity_amount',
        'service_fee_amount', 'discount_amount', 'previous_balance',
        'total_amount', 'paid_amount', 'status', 'notes', 'is_active',
    ];

    protected $casts = [
        'invoice_month' => 'date',
        'due_date'      => 'date',
    ];

    public function contract()
    {
        return $this->belongsTo(RentalContract::class, 'contract_id');
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getRemainingAmountAttribute(): float
    {
        return round($this->total_amount - $this->paid_amount, 2);
    }

    public static function generateInvoiceNumber(): string
    {
        $last = static::latest()->first();
        $number = $last ? (int) substr($last->invoice_number, 4) + 1 : 1;
        return 'INV-' . str_pad($number, 6, '0', STR_PAD_LEFT);
    }
}
