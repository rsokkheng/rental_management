<?php

namespace App\Models;

use App\Traits\HasActiveScope;
use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    use HasActiveScope;
    protected $fillable = ['name', 'code', 'address', 'total_floors', 'description', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}
