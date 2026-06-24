<?php

namespace App\Models;

use App\Traits\HasActiveScope;
use Illuminate\Database\Eloquent\Model;

class MaintenanceRequest extends Model
{
    use HasActiveScope;

    protected $fillable = [
        'room_id', 'tenant_id', 'title', 'description',
        'priority', 'status', 'resolution_notes', 'completed_at', 'is_active',
    ];

    protected $casts = ['completed_at' => 'datetime'];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
