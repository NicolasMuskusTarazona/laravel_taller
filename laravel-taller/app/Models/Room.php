<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = ['space_id', 'name', 'capacity'];

    public function amenities()
    {
        return $this->belongsToMany(Amenity::class);
    }

    public function space()
    {
        return $this->belongsTo(Space::class);
    }
}
