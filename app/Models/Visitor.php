<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'flat_id',
        'user_id',
        'visitor_name',
        'phone',
        'vehicle_number',
        'gate_pass_code',
        'valid_from',
        'valid_until',
        'visit_date',
        'time_range',
        'purpose',
        'entry_type',
        'status',
    ];

    protected $casts = [
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'visit_date' => 'date',
    ];

    public function flat()
    {
        return $this->belongsTo(Flat::class, 'flat_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function gateLogs()
    {
        return $this->hasMany(GateLog::class, 'visitor_id');
    }
}
