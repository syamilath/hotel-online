<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['room_type_id', 'room_number', 'status', 'price_per_night', 'image'];
    protected $appends = ['image_url', 'description'];

    public function type()
    {
        return $this->belongsTo(RoomType::class, 'room_type_id');
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : asset('img/kamar1.png');
    }

    public function getDescriptionAttribute()
    {
        return $this->type ? $this->type->description : null;
    }
}
