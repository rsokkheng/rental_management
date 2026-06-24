<?php

namespace App\Models;

use App\Traits\HasActiveScope;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasActiveScope;

    protected $fillable = [
        'building_id', 'room_type_id', 'room_number', 'floor',
        'area_sqm', 'price_per_month', 'status', 'description', 'photo', 'is_active',
    ];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    public function contracts()
    {
        return $this->hasMany(RentalContract::class);
    }

    public function activeContract()
    {
        return $this->hasOne(RentalContract::class)->where('status', 'active')->latest();
    }

    public function assignments()
    {
        return $this->hasMany(RoomAssignment::class);
    }

    public function activeAssignment()
    {
        return $this->hasOne(RoomAssignment::class)->where('status', 'active')->latest();
    }

    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class);
    }

    public function meterReadings()
    {
        return $this->hasMany(MeterReading::class);
    }

    public function getFullNumberAttribute(): string
    {
        return $this->building ? $this->building->code . '-' . $this->room_number : $this->room_number;
    }
}
