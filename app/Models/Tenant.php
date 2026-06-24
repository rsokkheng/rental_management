<?php

namespace App\Models;

use App\Traits\HasActiveScope;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    use HasActiveScope;

    protected $fillable = [
        'name', 'email', 'phone', 'id_number', 'id_type', 'address',
        'date_of_birth', 'gender', 'emergency_contact_name',
        'emergency_contact_phone', 'occupation', 'photo', 'notes', 'is_active',
    ];

    protected $casts = ['date_of_birth' => 'date'];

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

    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class);
    }
}
