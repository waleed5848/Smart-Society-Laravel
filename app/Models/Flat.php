<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flat extends Model
{
    protected $fillable = [
        'block_name',
        'flat_number',
        'occupancy_type',
        'status',
    ];

    public function visitors()
    {
        return $this->hasMany(Visitor::class, 'flat_id');
    }
}