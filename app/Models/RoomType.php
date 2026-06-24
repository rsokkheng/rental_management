<?php

namespace App\Models;

use App\Traits\HasActiveScope;
use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    use HasActiveScope;

    protected $fillable = ['name', 'description', 'base_price', 'capacity', 'amenities', 'is_active'];

    protected $casts = ['amenities' => 'array'];

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}
