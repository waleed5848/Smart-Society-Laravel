<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Amenity extends Model
{
    protected $table = 'amenities';

    protected $fillable = [
        'name',
        'description',
        'availability',
    ];

    public function bookings()
    {
        return $this->hasMany(AmenityBooking::class, 'amenity_id');
    }
}