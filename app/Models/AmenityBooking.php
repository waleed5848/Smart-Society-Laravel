<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmenityBooking extends Model
{
    use HasFactory;

    protected $table = 'amenity_bookings';

    protected $fillable = [
        'amenity_id',
        'resident_id',
        'booking_date',
        'start_time',
        'end_time',
        'status',
        'notes',
    ];

    protected $casts = [
        'booking_date' => 'date',
    ];

   
    public function amenity()
    {
        return $this->belongsTo(Amenity::class, 'amenity_id');
    }

    
    public function resident()
    {
        return $this->belongsTo(User::class, 'resident_id');
    }

   
    public function user()
    {
        return $this->belongsTo(User::class, 'resident_id');
    }
}
